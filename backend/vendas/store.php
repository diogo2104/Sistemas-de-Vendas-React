<?php

require_once __DIR__ . '/../config/http.php';
api_request(['POST']);
$dados = api_json_body();


require_once __DIR__ . '/validation.php';
require_once __DIR__ . '/money.php';

$observacao = api_text($dados['observacao'] ?? '');
$itens = $dados['itens'] ?? [];
$vencimento = $dados['vencimento'] ?? null;
$tipo_pagamento = $dados['tipo_pagamento'] ?? 'avista';

try {
    $cliente_id = sale_integer($dados['cliente_id'] ?? null, 1);
    $forma_pagamento_id = isset($dados['forma_pagamento_id']) ? sale_integer($dados['forma_pagamento_id'], 1) : null;
    $desconto = sale_cents($dados['desconto'] ?? 0);
    $acrescimo = sale_cents($dados['acrescimo'] ?? 0);
    $quantidades = sale_quantities($itens);
    if (!in_array($tipo_pagamento, ['avista', 'aprazo'], true)) {
        throw new InvalidArgumentException('Tipo de pagamento inválido.');
    }
    if ($tipo_pagamento === 'aprazo') {
        if (!is_string($vencimento) || !preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D', $vencimento, $date)
            || !checkdate((int) $date[2], (int) $date[3], (int) $date[1])) {
            throw new InvalidArgumentException('Vencimento inválido.');
        }
    }
} catch (InvalidArgumentException $e) {
    api_error(400, $e->getMessage());
}

require_once __DIR__ . '/../config/database.php';

try {
    $pdo->beginTransaction();
    $valor_total_itens = 0;
    $produtos = [];
    // Lock each product once, in stable ID order, and validate the aggregate quantity.
    $stmtProduto = $pdo->prepare("SELECT * FROM produtos WHERE id = :id LIMIT 1 FOR UPDATE");
    foreach ($quantidades as $produto_id => $quantidade) {
        $stmtProduto->execute([':id' => $produto_id]);
        $produto = $stmtProduto->fetch(PDO::FETCH_ASSOC);
        if (!$produto || (int) $produto['quantidade'] < $quantidade) {
            throw new DomainException('Produto indisponível ou estoque insuficiente.');
        }
        $produtos[$produto_id] = $produto;
        $valor_total_itens = sale_checked_cents($valor_total_itens + sale_line_cents(sale_cents($produto['preco_venda']), $quantidade));
    }

    $valor_total = sale_total_cents($valor_total_itens, $desconto, $acrescimo);

    $stmtVenda = $pdo->prepare("
        INSERT INTO vendas (
            cliente_id,
            forma_pagamento_id,
            valor_total,
            desconto,
            acrescimo,
            tipo_pagamento,
            observacao
        ) VALUES (
            :cliente_id,
            :forma_pagamento_id,
            :valor_total,
            :desconto,
            :acrescimo,
            :tipo_pagamento,
            :observacao
        )
    ");

    $stmtVenda->execute([
        ':cliente_id' => $cliente_id,
        ':forma_pagamento_id' => $forma_pagamento_id,
        ':valor_total' => sale_decimal($valor_total),
        ':desconto' => sale_decimal($desconto),
        ':acrescimo' => sale_decimal($acrescimo),
        ':tipo_pagamento' => $tipo_pagamento,
        ':observacao' => $observacao !== '' ? $observacao : null
    ]);

    $venda_id = $pdo->lastInsertId();

    foreach ($itens as $item) {
        $produto_id = $item['produto_id'] ?? null;
        $quantidade = (int) ($item['quantidade'] ?? 0);

        $produto = $produtos[(int) $produto_id];

        $preco_unitario = sale_cents($produto['preco_venda']);
        $subtotal = sale_line_cents($preco_unitario, $quantidade);

        $stmtItem = $pdo->prepare("
            INSERT INTO itens_venda (
                venda_id,
                produto_id,
                quantidade,
                preco_unitario,
                subtotal
            ) VALUES (
                :venda_id,
                :produto_id,
                :quantidade,
                :preco_unitario,
                :subtotal
            )
        ");

        $stmtItem->execute([
            ':venda_id' => $venda_id,
            ':produto_id' => $produto_id,
            ':quantidade' => $quantidade,
            ':preco_unitario' => sale_decimal($preco_unitario),
            ':subtotal' => sale_decimal($subtotal)
        ]);

        $stmtUpdateProduto = $pdo->prepare("
            UPDATE produtos
            SET quantidade = quantidade - :quantidade
            WHERE id = :id AND quantidade >= :minimo
        ");
        $stmtUpdateProduto->execute([
            ':quantidade' => $quantidade,
            ':minimo' => $quantidade,
            ':id' => $produto_id
        ]);
        if ($stmtUpdateProduto->rowCount() !== 1) {
            throw new DomainException('Estoque insuficiente.');
        }

        $stmtMovimentacao = $pdo->prepare("
            INSERT INTO movimentacoes_estoque (
                produto_id,
                tipo,
                quantidade,
                observacao
            ) VALUES (
                :produto_id,
                'saida',
                :quantidade,
                :observacao
            )
        ");

        $stmtMovimentacao->execute([
            ':produto_id' => $produto_id,
            ':quantidade' => $quantidade,
            ':observacao' => "Saída por venda #{$venda_id}"
        ]);
    }

    if ($tipo_pagamento === 'aprazo') {
        if (!$vencimento) {
            throw new Exception('Vencimento é obrigatório para vendas a prazo.');
        }

        $stmtConta = $pdo->prepare("
            INSERT INTO contas_receber (
                venda_id,
                cliente_id,
                descricao,
                valor,
                vencimento,
                status
            ) VALUES (
                :venda_id,
                :cliente_id,
                :descricao,
                :valor,
                :vencimento,
                'pendente'
            )
        ");

        $stmtConta->execute([
            ':venda_id' => $venda_id,
            ':cliente_id' => $cliente_id,
            ':descricao' => "Venda a prazo #{$venda_id}",
            ':valor' => sale_decimal($valor_total),
            ':vencimento' => $vencimento
        ]);
    }

    $pdo->commit();

    http_response_code(201);
    echo json_encode([
        'mensagem' => 'Venda registrada com sucesso.',
        'venda_id' => $venda_id,
        'valor_total' => $valor_total / 100
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    if ($e instanceof DomainException) {
        api_error(409, $e->getMessage());
    }
    if ($e instanceof InvalidArgumentException) {
        api_error(400, $e->getMessage());
    }
    api_server_error('Erro ao registrar venda');
}

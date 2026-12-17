<?php

require_once __DIR__ . '/../config/http.php';
api_request(['DELETE', 'POST']);
require_once __DIR__ . '/validation.php';
$dados = api_json_body();

$id = api_id($dados['id'] ?? null);

if (!$id) {
    http_response_code(400);
    echo json_encode([
        'erro' => 'ID da venda é obrigatório.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once __DIR__ . '/../config/database.php';

try {
    $pdo->beginTransaction();

    $stmtVenda = $pdo->prepare("SELECT * FROM vendas WHERE id = :id LIMIT 1 FOR UPDATE");
    $stmtVenda->execute([':id' => $id]);
    $venda = $stmtVenda->fetch(PDO::FETCH_ASSOC);

    if (!$venda) {
        throw new DomainException('Venda não encontrada.');
    }

    // Lock receivables before any stock or accounting changes.
    $stmtReceivables = $pdo->prepare("SELECT status FROM contas_receber WHERE venda_id = :venda_id FOR UPDATE");
    $stmtReceivables->execute([':venda_id' => $id]);
    if (!sale_can_reverse_receivables($stmtReceivables->fetchAll(PDO::FETCH_COLUMN))) {
        throw new DomainException('Venda com conta recebida ou situação financeira não pendente. Realize o estorno financeiro antes.');
    }

    $stmtItens = $pdo->prepare("SELECT * FROM itens_venda WHERE venda_id = :venda_id ORDER BY produto_id");
    $stmtItens->execute([':venda_id' => $id]);
    $itens = $stmtItens->fetchAll(PDO::FETCH_ASSOC);

    foreach ($itens as $item) {
        $produto_id = $item['produto_id'];
        $quantidade = (int)$item['quantidade'];

        $stmtProduto = $pdo->prepare("SELECT * FROM produtos WHERE id = :id LIMIT 1 FOR UPDATE");
        $stmtProduto->execute([':id' => $produto_id]);
        $produto = $stmtProduto->fetch(PDO::FETCH_ASSOC);

        if ($produto) {
            $stmtUpdateProduto = $pdo->prepare("
                UPDATE produtos
                SET quantidade = quantidade + :quantidade
                WHERE id = :id
            ");

            $stmtUpdateProduto->execute([
                ':quantidade' => $quantidade,
                ':id' => $produto_id
            ]);

            $stmtMovimentacao = $pdo->prepare("
                INSERT INTO movimentacoes_estoque (
                    produto_id,
                    tipo,
                    quantidade,
                    observacao
                ) VALUES (
                    :produto_id,
                    'entrada',
                    :quantidade,
                    :observacao
                )
            ");

            $stmtMovimentacao->execute([
                ':produto_id' => $produto_id,
                ':quantidade' => $quantidade,
                ':observacao' => "Estorno da venda #{$id}"
            ]);
        } else {
            throw new DomainException('Produto da venda indisponível para estorno.');
        }
    }

    $stmtConta = $pdo->prepare("DELETE FROM contas_receber WHERE venda_id = :venda_id");
    $stmtConta->execute([':venda_id' => $id]);

    $stmtDeleteItens = $pdo->prepare("DELETE FROM itens_venda WHERE venda_id = :venda_id");
    $stmtDeleteItens->execute([':venda_id' => $id]);

    $stmtDeleteVenda = $pdo->prepare("DELETE FROM vendas WHERE id = :id");
    $stmtDeleteVenda->execute([':id' => $id]);

    $pdo->commit();

    echo json_encode([
        'mensagem' => 'Venda excluída e estoque reprocessado com sucesso.'
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    if ($e instanceof DomainException) {
        api_error(409, $e->getMessage());
    }
    api_server_error('Erro ao excluir venda');
}

<?php

require_once __DIR__ . '/../config/http.php';
api_request(['PUT', 'POST']);
$dados = api_json_body();


$id = api_id($dados['id'] ?? null);
$nome = api_text($dados['nome'] ?? '');
$descricao = api_text($dados['descricao'] ?? '');
$categoria_id = $dados['categoria_id'] ?? null;
$fornecedor_id = $dados['fornecedor_id'] ?? null;
$quantidade = $dados['quantidade'] ?? 0;
$quantidade_minima = $dados['quantidade_minima'] ?? 0;
$preco_custo = $dados['preco_custo'] ?? null;
$preco_venda = $dados['preco_venda'] ?? null;
$imagem = api_text($dados['imagem'] ?? '');
$ativo = isset($dados['ativo']) ? (int) $dados['ativo'] : 1;

if (!$id) {
    http_response_code(400);
    echo json_encode([
        'erro' => 'ID do produto é obrigatório.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($nome === '') {
    http_response_code(400);
    echo json_encode([
        'erro' => 'O nome do produto é obrigatório.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!$categoria_id) {
    http_response_code(400);
    echo json_encode([
        'erro' => 'A categoria é obrigatória.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!$fornecedor_id) {
    http_response_code(400);
    echo json_encode([
        'erro' => 'O fornecedor é obrigatório.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($preco_custo === null || $preco_venda === null) {
    http_response_code(400);
    echo json_encode([
        'erro' => 'Preço de custo e preço de venda são obrigatórios.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once __DIR__ . '/../config/database.php';

try {
    $stmt = $pdo->prepare("
        UPDATE produtos
        SET nome = :nome,
            descricao = :descricao,
            categoria_id = :categoria_id,
            fornecedor_id = :fornecedor_id,
            quantidade = :quantidade,
            quantidade_minima = :quantidade_minima,
            preco_custo = :preco_custo,
            preco_venda = :preco_venda,
            imagem = :imagem,
            ativo = :ativo
        WHERE id = :id
    ");

    $stmt->execute([
        ':id' => $id,
        ':nome' => $nome,
        ':descricao' => $descricao !== '' ? $descricao : null,
        ':categoria_id' => $categoria_id,
        ':fornecedor_id' => $fornecedor_id,
        ':quantidade' => (int) $quantidade,
        ':quantidade_minima' => (int) $quantidade_minima,
        ':preco_custo' => $preco_custo,
        ':preco_venda' => $preco_venda,
        ':imagem' => $imagem !== '' ? $imagem : null,
        ':ativo' => $ativo
    ]);

    echo json_encode([
        'mensagem' => 'Produto atualizado com sucesso.'
    ], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    api_server_error('Erro ao atualizar produto');
}

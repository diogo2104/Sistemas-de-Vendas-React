<?php

require_once __DIR__ . '/../config/http.php';
api_request(['GET']);


$id = api_id($_GET['id'] ?? null);

if (!$id) {
    http_response_code(400);
    echo json_encode([
        'erro' => 'ID do produto não informado.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once __DIR__ . '/../config/database.php';

try {
    $sql = "
        SELECT
            p.*,
            c.nome AS categoria_nome,
            f.nome AS fornecedor_nome
        FROM produtos p
        LEFT JOIN categorias c ON c.id = p.categoria_id
        LEFT JOIN fornecedores f ON f.id = p.fornecedor_id
        WHERE p.id = :id
        LIMIT 1
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    $produto = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$produto) {
        http_response_code(404);
        echo json_encode([
            'erro' => 'Produto não encontrado.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    echo json_encode($produto, JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    api_server_error('Erro ao buscar produto');
}

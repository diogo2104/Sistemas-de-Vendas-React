<?php

require_once __DIR__ . '/../config/http.php';
api_request(['GET']);


$id = api_id($_GET['id'] ?? null);

if (!$id) {
    http_response_code(400);
    echo json_encode(['erro' => 'ID da categoria não informado.'], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once __DIR__ . '/../config/database.php';

try {
    $stmt = $pdo->prepare("SELECT * FROM categorias WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    $categoria = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$categoria) {
        http_response_code(404);
        echo json_encode(['erro' => 'Categoria não encontrada.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    echo json_encode($categoria, JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    api_server_error('Erro ao buscar categoria');
}

<?php

require_once __DIR__ . '/../config/http.php';
api_request(['DELETE', 'POST']);
$dados = api_json_body();

$id = api_id($dados['id'] ?? null);

if (!$id) {
    http_response_code(400);
    echo json_encode([
        'erro' => 'ID do produto é obrigatório.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once __DIR__ . '/../config/database.php';

try {
    $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    echo json_encode([
        'mensagem' => 'Produto excluído com sucesso.'
    ], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    api_server_error('Erro ao excluir produto');
}

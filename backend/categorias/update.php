<?php

require_once __DIR__ . '/../config/http.php';
api_request(['PUT', 'POST']);
$dados = api_json_body();


$id = api_id($dados['id'] ?? null);
$nome = api_text($dados['nome'] ?? '');

if (!$id) {
    http_response_code(400);
    echo json_encode(['erro' => 'ID da categoria é obrigatório.'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($nome === '') {
    http_response_code(400);
    echo json_encode(['erro' => 'O nome da categoria é obrigatório.'], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once __DIR__ . '/../config/database.php';

try {
    $stmt = $pdo->prepare("UPDATE categorias SET nome = :nome WHERE id = :id");
    $stmt->execute([
        ':id' => $id,
        ':nome' => $nome
    ]);

    echo json_encode(['mensagem' => 'Categoria atualizada com sucesso.'], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    api_server_error('Erro ao atualizar categoria');
}

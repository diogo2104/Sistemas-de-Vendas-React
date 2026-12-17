<?php

require_once __DIR__ . '/../config/http.php';
api_request(['POST']);
$dados = api_json_body();

$nome = api_text($dados['nome'] ?? '');

if ($nome === '') {
    http_response_code(400);
    echo json_encode(['erro' => 'O nome da categoria é obrigatório.'], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once __DIR__ . '/../config/database.php';

try {
    $stmt = $pdo->prepare("INSERT INTO categorias (nome) VALUES (:nome)");
    $stmt->execute([':nome' => $nome]);

    http_response_code(201);
    echo json_encode([
        'mensagem' => 'Categoria cadastrada com sucesso.',
        'id' => $pdo->lastInsertId()
    ], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    api_server_error('Erro ao cadastrar categoria');
}

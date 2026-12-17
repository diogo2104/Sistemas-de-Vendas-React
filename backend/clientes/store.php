<?php

require_once __DIR__ . '/../config/http.php';
api_request(['POST']);
$dados = api_json_body();


$nome = api_text($dados['nome'] ?? '');
$cpf = api_text($dados['cpf'] ?? '');
$telefone = api_text($dados['telefone'] ?? '');
$email = api_text($dados['email'] ?? '');
$endereco = api_text($dados['endereco'] ?? '');

if ($nome === '') {
    http_response_code(400);
    echo json_encode([
        'erro' => 'O campo nome é obrigatório.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once __DIR__ . '/../config/database.php';

try {
    $stmt = $pdo->prepare("
        INSERT INTO clientes (nome, cpf, telefone, email, endereco)
        VALUES (:nome, :cpf, :telefone, :email, :endereco)
    ");

    $stmt->execute([
        ':nome' => $nome,
        ':cpf' => $cpf !== '' ? $cpf : null,
        ':telefone' => $telefone !== '' ? $telefone : null,
        ':email' => $email !== '' ? $email : null,
        ':endereco' => $endereco !== '' ? $endereco : null
    ]);

    http_response_code(201);
    echo json_encode([
        'mensagem' => 'Cliente cadastrado com sucesso.',
        'id' => $pdo->lastInsertId()
    ], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    api_server_error('Erro ao cadastrar cliente');
}

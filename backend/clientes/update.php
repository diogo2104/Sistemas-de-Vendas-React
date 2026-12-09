<?php

require_once __DIR__ . '/../config/http.php';
api_request(['PUT', 'POST']);
$dados = api_json_body();


$id = api_id($dados['id'] ?? null);
$nome = api_text($dados['nome'] ?? '');
$cpf = api_text($dados['cpf'] ?? '');
$telefone = api_text($dados['telefone'] ?? '');
$email = api_text($dados['email'] ?? '');
$endereco = api_text($dados['endereco'] ?? '');

if (!$id) {
    http_response_code(400);
    echo json_encode([
        'erro' => 'ID do cliente é obrigatório.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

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
        UPDATE clientes
        SET nome = :nome,
            cpf = :cpf,
            telefone = :telefone,
            email = :email,
            endereco = :endereco
        WHERE id = :id
    ");

    $stmt->execute([
        ':id' => $id,
        ':nome' => $nome,
        ':cpf' => $cpf !== '' ? $cpf : null,
        ':telefone' => $telefone !== '' ? $telefone : null,
        ':email' => $email !== '' ? $email : null,
        ':endereco' => $endereco !== '' ? $endereco : null
    ]);

    echo json_encode([
        'mensagem' => 'Cliente atualizado com sucesso.'
    ], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    api_server_error('Erro ao atualizar cliente');
}

<?php

require_once __DIR__ . '/../config/http.php';
api_request(['PUT', 'POST']);
$dados = api_json_body();


$id = api_id($dados['id'] ?? null);
$nome = api_text($dados['nome'] ?? '');
$telefone = api_text($dados['telefone'] ?? '');
$email = api_text($dados['email'] ?? '');
$endereco = api_text($dados['endereco'] ?? '');

if (!$id) {
    http_response_code(400);
    echo json_encode(['erro' => 'ID do fornecedor é obrigatório.'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($nome === '') {
    http_response_code(400);
    echo json_encode(['erro' => 'O nome do fornecedor é obrigatório.'], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once __DIR__ . '/../config/database.php';

try {
    $stmt = $pdo->prepare("
        UPDATE fornecedores
        SET nome = :nome,
            telefone = :telefone,
            email = :email,
            endereco = :endereco
        WHERE id = :id
    ");

    $stmt->execute([
        ':id' => $id,
        ':nome' => $nome,
        ':telefone' => $telefone !== '' ? $telefone : null,
        ':email' => $email !== '' ? $email : null,
        ':endereco' => $endereco !== '' ? $endereco : null
    ]);

    echo json_encode(['mensagem' => 'Fornecedor atualizado com sucesso.'], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    api_server_error('Erro ao atualizar fornecedor');
}

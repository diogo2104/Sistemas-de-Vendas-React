<?php

require_once __DIR__ . '/../config/http.php';
api_request(['GET']);


require_once __DIR__ . '/../config/database.php';

try {
    $stmt = $pdo->query("SELECT * FROM fornecedores ORDER BY id DESC");
    $fornecedores = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($fornecedores, JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    api_server_error('Erro ao buscar fornecedores');
}

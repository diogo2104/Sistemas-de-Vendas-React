<?php

require_once __DIR__ . '/../config/http.php';
api_request(['GET']);


require_once __DIR__ . '/../config/database.php';

try {
    $stmt = $pdo->query("SELECT * FROM categorias ORDER BY id DESC");
    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($categorias, JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    api_server_error('Erro ao buscar categorias');
}

<?php

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/database_settings.php';

try {
    $env = [];
    foreach (['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASSWORD', 'DB_PORT'] as $name) {
        $env[$name] = getenv($name);
    }
    $settings = database_settings($env);
    $pdo = new PDO(
        $settings['dsn'],
        $settings['user'],
        $settings['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException | InvalidArgumentException $e) {
    error_log('Database connection/configuration failed.');
    http_response_code(500);
    echo json_encode(['erro' => 'Erro ao conectar ao banco de dados'], JSON_UNESCAPED_UNICODE);
    exit;
}

<?php

header('Content-Type: application/json; charset=utf-8');

// Configuration is injected by the PHP server or process environment.
// Do not store real credentials in source control.
$host = getenv('DB_HOST');
$dbname = getenv('DB_NAME');
$user = getenv('DB_USER');
$password = getenv('DB_PASSWORD');
$port = getenv('DB_PORT');
$port = $port === false ? '3306' : $port;

try {
    if ($host === false || $host === '' || $dbname === false || $dbname === ''
        || $user === false || $user === '' || $password === false || $password === ''
        || filter_var($port, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]) === false
        || !preg_match('/^[a-zA-Z0-9_-]+$/D', $dbname)
        || preg_match('/[;\x00-\x20]/', $host)) {
        throw new RuntimeException('Invalid database configuration');
    }

    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $user,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException | RuntimeException $e) {
    error_log('Database connection/configuration failed.');
    http_response_code(500);
    echo json_encode(['erro' => 'Erro ao conectar ao banco de dados'], JSON_UNESCAPED_UNICODE);
    exit;
}

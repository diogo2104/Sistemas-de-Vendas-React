<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../config/database_settings.php';

$base = ['DB_HOST' => '127.0.0.1', 'DB_NAME' => 'demo_db', 'DB_USER' => 'demo', 'DB_PASSWORD' => 'synthetic-only'];
$checks = 0;
foreach ([false, '1', '65535'] as $port) {
    $settings = database_settings(array_merge($base, ['DB_PORT' => $port]));
    $expectedPort = $port === false ? '3306' : $port;
    if ($settings['dsn'] !== "mysql:host=127.0.0.1;port=$expectedPort;dbname=demo_db;charset=utf8mb4"
        || $settings['user'] !== 'demo' || $settings['password'] !== 'synthetic-only') {
        throw new RuntimeException('Unexpected database settings');
    }
    $checks++;
}
foreach ([['DB_HOST' => false], ['DB_HOST' => 'localhost;port=1'], ['DB_HOST' => "host\n"],
    ['DB_NAME' => 'bad;name'], ['DB_USER' => ''], ['DB_PASSWORD' => ''],
    ['DB_PORT' => '0'], ['DB_PORT' => '65536'], ['DB_PORT' => 'abc'], ['DB_PORT' => '']] as $invalid) {
    try {
        database_settings(array_merge($base, $invalid));
    } catch (InvalidArgumentException $error) {
        $checks++;
        continue;
    }
    throw new RuntimeException('Invalid settings were accepted');
}
echo "Database settings: $checks checks passed\n";

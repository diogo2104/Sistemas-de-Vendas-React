<?php

// Validate configuration independently of PDO or network availability.
function database_settings(array $env): array
{
    $host = $env['DB_HOST'] ?? false;
    $dbname = $env['DB_NAME'] ?? false;
    $user = $env['DB_USER'] ?? false;
    $password = $env['DB_PASSWORD'] ?? false;
    $port = $env['DB_PORT'] ?? false;
    $port = $port === false ? '3306' : $port;

    foreach ([$host, $dbname, $user, $password] as $value) {
        if (!is_string($value) || $value === '') {
            throw new InvalidArgumentException('Invalid database configuration');
        }
    }
    if (filter_var($port, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]) === false
        || !preg_match('/^[a-zA-Z0-9_-]+$/D', $dbname)
        || preg_match('/[;\x00-\x20]/', $host)) {
        throw new InvalidArgumentException('Invalid database configuration');
    }

    return [
        'dsn' => "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        'user' => $user,
        'password' => $password,
    ];
}

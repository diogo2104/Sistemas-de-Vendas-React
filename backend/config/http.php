<?php

const API_MAX_JSON_BYTES = 1048576;

function api_error(int $status, string $message): void
{
    http_response_code($status);
    echo json_encode(['erro' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

function api_request(array $methods): void
{
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('Vary: Origin');
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    $allowed = array_filter(array_map('trim', explode(',', getenv('API_ALLOWED_ORIGINS') ?: '')));
    if ($origin !== '') {
        if (!in_array($origin, $allowed, true)) {
            api_error(403, 'Origem não permitida.');
        }
        header('Access-Control-Allow-Origin: ' . $origin);
    }
    $allow = implode(', ', array_merge($methods, ['OPTIONS']));
    header('Allow: ' . $allow);
    header('Access-Control-Allow-Methods: ' . $allow);
    header('Access-Control-Allow-Headers: Content-Type');
    $method = $_SERVER['REQUEST_METHOD'] ?? '';
    if ($method === 'OPTIONS') {
        $requested = $_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD'] ?? '';
        if ($requested !== '' && !in_array($requested, $methods, true)) {
            api_error(405, 'Método não permitido.');
        }
        http_response_code(204);
        exit;
    }
    if (!in_array($method, $methods, true)) {
        api_error(405, 'Método não permitido.');
    }
}

function api_json_body(): array
{
    $type = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '', 2)[0]));
    if ($type !== 'application/json') {
        api_error(415, 'Envie um objeto JSON.');
    }
    // Bound the read even when Content-Length is absent or inaccurate.
    $length = $_SERVER['CONTENT_LENGTH'] ?? '';
    if (is_numeric($length) && (float) $length > API_MAX_JSON_BYTES) {
        api_error(413, 'Requisição muito grande.');
    }
    $raw = file_get_contents('php://input', false, null, 0, API_MAX_JSON_BYTES + 1);
    if ($raw !== false && strlen($raw) > API_MAX_JSON_BYTES) {
        api_error(413, 'Requisição muito grande.');
    }
    if ($raw === false || !str_starts_with(ltrim($raw), '{')) {
        api_error(400, 'JSON inválido.');
    }
    try {
        $data = json_decode($raw, true, 64, JSON_THROW_ON_ERROR);
    } catch (JsonException $e) {
        api_error(400, 'JSON inválido.');
    }
    if (!is_array($data)) {
        api_error(400, 'JSON inválido.');
    }
    return $data;
}

function api_text($value): string
{
    if (!is_string($value)) {
        api_error(400, 'Campo de texto inválido.');
    }
    return trim($value);
}

function api_id($value): int
{
    if ((!is_int($value) && !is_string($value))
        || filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
        api_error(400, 'Identificador inválido.');
    }
    return (int) $value;
}

function api_server_error(string $message): void
{
    // Do not expose database errors or request data in responses/logs.
    error_log('API operation failed.');
    api_error(500, $message);
}

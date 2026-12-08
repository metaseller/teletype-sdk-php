<?php

declare(strict_types=1);

header('Content-Type: application/json');

if (require __DIR__ . '/remaining-api.php') {
    return;
}

if (require __DIR__ . '/project-settings.php') {
    return;
}

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$data = match ($path) {
    '/project/details' => [
        'id' => 'project-fixture',
        'name' => 'Проект',
        'domain' => 'fixture',
        'owner_id' => 'operator-owner',
        'url' => 'https://example.invalid',
        'createdAt' => ['timestamp' => 1],
    ],
    '/project/operators' => [
        ['id' => 'operator-first', 'name' => 'Первый', 'last_name' => 'Оператор', 'roles' => ['operator']],
        ['id' => 'operator-owner', 'name' => 'Второй', 'last_name' => 'Владелец', 'roles' => ['owner']],
    ],
    '/echo' => [
        'method' => $_SERVER['REQUEST_METHOD'],
        'query' => $_GET,
        'body' => $_POST,
        'app' => $_SERVER['HTTP_X_APP_NAME'] ?? null,
        'trace' => $_SERVER['HTTP_X_TRACE_ID'] ?? null,
        'content_type' => $_SERVER['CONTENT_TYPE'] ?? null,
    ],
    '/scalar' => false,
    default => null,
};

if ($path === '/error') {
    echo json_encode(['success' => false, 'error' => ['message' => 'Fixture error', 'code' => 422]], JSON_THROW_ON_ERROR);
} elseif (in_array($path, ['/api-errors', '/api-errors-http', '/api-errors-empty'], true)) {
    if ($path === '/api-errors-http') {
        http_response_code(403);
    }

    echo json_encode([
        'success' => false,
        'data' => null,
        'errors' => $path === '/api-errors-empty' ? [] : [
            ['code' => 400, 'message' => 'Fixture cause'],
            ['code' => 403, 'message' => 'Fixture access denied'],
        ],
        'errorsType' => 'ForbiddenException',
    ], JSON_THROW_ON_ERROR);
} elseif ($path === '/rate-limited') {
    header('X-Rate-Limit-Limit: 3');
    header('X-Rate-Limit-Remaining: 0');
    header('X-Rate-Limit-Reset: 2');

    echo json_encode([
        'success' => false,
        'data' => null,
        'errors' => [['code' => 429, 'message' => 'Rate limit exceeded']],
        'errorsType' => 'TooManyRequestsException',
    ], JSON_THROW_ON_ERROR);
} elseif ($path === '/invalid-json') {
    echo '{';
} elseif ($path === '/http-error') {
    http_response_code(503);
    echo '{}';
} else {
    echo json_encode(['success' => true, 'data' => $data, 'errors' => [], 'errorsType' => null], JSON_THROW_ON_ERROR);
}

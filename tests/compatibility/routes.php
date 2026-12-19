<?php

declare(strict_types=1);

use Symfony\Component\Yaml\Yaml;

/**
 * Проверка HTTP-методов и маршрутов Public API по спецификации OpenAPI
 *
 * Подключается из runtime.php после выполнения запросов к локальному HTTP-серверу
 *
 * @see https://teletype.app/help/api/
 */
require __DIR__ . '/../../vendor/autoload.php';

$specification = Yaml::parseFile($argv[1]);
assert(!empty($specification['paths']), 'В спецификации отсутствуют маршруты Public API');

rewind($requests);
$routes = array_unique(explode(PHP_EOL, trim(stream_get_contents($requests))));
$unexpected = $routes;
$missing = [];
$count = 0;
$http_methods = ['get', 'post', 'put', 'patch', 'delete', 'head', 'options', 'trace'];

foreach ($specification['paths'] as $path => $operations) {
    foreach ($operations as $method => $operation) {
        if (!in_array($method, $http_methods, true) || in_array('Webhooks', $operation['tags'] ?? [], true)) {
            continue;
        }

        $route = strtoupper($method) . ' ' . $path;
        $parts = preg_split('~\{[^/{}]+\}~', $route);
        $pattern = implode('[^/]+', array_map(static fn(string $part): string => preg_quote($part, '~'), $parts));
        $matches = preg_grep('~^' . $pattern . '$~', $routes);

        if (!$matches) {
            $missing[] = $route;
        }

        $unexpected = array_diff($unexpected, $matches);
        $count++;
    }
}

// Для этих двух операций сервер также поддерживает GET, в документации указан только POST
$additional_routes = ['GET /message/delete/message-one', 'GET /dialog/auto-assign-operator/dialog-one'];
$unexpected = array_diff($unexpected, $additional_routes);
$missing = array_merge($missing, array_diff($additional_routes, $routes));

$errors = [];
if ($missing) {
    $errors[] = 'Нет запросов SDK для операций Public API: ' . implode(', ', $missing);
}
if ($unexpected) {
    $errors[] = 'В спецификации отсутствуют запросы SDK: ' . implode(', ', $unexpected);
}
assert(!$errors, implode(PHP_EOL, $errors));
echo 'OK: Public API routes (' . $count . ')' . PHP_EOL;

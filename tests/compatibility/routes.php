<?php

declare(strict_types=1);

use Symfony\Component\Yaml\Yaml;

/**
 * Проверка HTTP-методов, маршрутов и форматов запросов Public API по спецификации OpenAPI
 *
 * Подключается из runtime.php после выполнения запросов к локальному HTTP-серверу
 *
 * @see https://teletype.app/help/api/
 */
require __DIR__ . '/../../vendor/autoload.php';

$specification = Yaml::parseFile($argv[1]);
assert(!empty($specification['paths']), 'В спецификации отсутствуют маршруты Public API');

rewind($requests);
$content_types = [];
while (($line = fgets($requests)) !== false) {
    [$route, $content_type] = explode("\t", rtrim($line, "\r\n"));
    $content_types[$route][$content_type] = true;
}

$routes = array_keys($content_types);
$errors = [];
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

        $content = $operation['requestBody']['content'] ?? [];
        foreach ($matches as $match) {
            if ($content && ($invalid = array_diff_key($content_types[$match], $content))) {
                $errors[] = $route . ': Content-Type ' . implode(', ', array_keys($invalid)) . ', ожидается ' . implode(', ', array_keys($content));
            }
        }

        $unexpected = array_diff($unexpected, $matches);
        $count++;
    }
}

if ($missing) {
    $errors[] = 'Нет запросов SDK для операций Public API: ' . implode(', ', $missing);
}
if ($unexpected) {
    $errors[] = 'В спецификации отсутствуют запросы SDK: ' . implode(', ', $unexpected);
}
assert(!$errors, implode(PHP_EOL, $errors));
echo 'OK: Public API routes (' . $count . ')' . PHP_EOL;

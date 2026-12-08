<?php

declare(strict_types=1);

/**
 * Контракт безопасных cURL-настроек; подключается из runtime.php
 *
 * @see Metaseller\TeletypeApp\ClientConnection
 */
$defaults = new Metaseller\TeletypeApp\ClientConnection();
assert($defaults->getClientOptions()[CURLOPT_SSL_VERIFYPEER] === true);
assert($defaults->getClientOptions()[CURLOPT_SSL_VERIFYHOST] === 2);
$connection->updateClientOptions([CURLOPT_TIMEOUT => 77, CURLOPT_CONNECTTIMEOUT => 9]);
assert($connection->getClientOptions()[CURLOPT_TIMEOUT] === 77);
assert($connection->getClientOptions()[CURLOPT_CONNECTTIMEOUT] === 9);
assert($connection->getClientOptions()[CURLOPT_SSL_VERIFYPEER] === true);
assert($connection->getClientOptions()[CURLOPT_SSL_VERIFYHOST] === 2);
assert($sdk->projectService->request('echo', [], 'GET')['method'] === 'GET');

// Пользовательские заголовки объединяются с заголовками SDK; одноимённые заголовки SDK имеют приоритет
$connection->updateClientOptions([CURLOPT_HTTPHEADER => ['X-Trace-Id: fixture-trace', 'x-app-name: user-override', 'Content-Type: text/plain']]);
$echo = $sdk->projectService->request('echo', ['message' => 'headers'], 'POST');
assert($echo['trace'] === 'fixture-trace', 'Пользовательский заголовок не должен теряться');
assert($echo['app'] === 'fixture-app', 'X-App-Name SDK должен заменять одноимённый пользовательский заголовок');
assert(str_starts_with((string) $echo['content_type'], 'multipart/form-data'), 'Content-Type SDK должен иметь приоритет');
assert($echo['body']['message'] === 'headers');

$header_lines = [];
$connection->updateClientOptions([CURLOPT_HTTPHEADER => [], CURLOPT_HEADERFUNCTION => static function ($curl_handle, string $line) use (&$header_lines): int {
    $header_lines[] = $line;

    return strlen($line);
}]);
assert($sdk->projectService->request('echo', [], 'GET')['trace'] === null);
assert($header_lines !== [], 'Пользовательский CURLOPT_HEADERFUNCTION должен вызываться');
$connection->setClientOptions([CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2]);

// X-App-Name: явное значение применяется без токена, null сохраняет значение переданного соединения
$custom_connection = (new Metaseller\TeletypeApp\ClientConnection())->setAppName('connection-app');
Metaseller\TeletypeApp\TeletypeServices::create('fixture-token', null, $custom_connection);
assert($custom_connection->getAppName() === 'connection-app', 'null не должен затирать X-App-Name соединения');
Metaseller\TeletypeApp\TeletypeServices::create('fixture-token', '', $custom_connection);
assert($custom_connection->getAppName() === 'connection-app', 'Пустая строка не должна затирать X-App-Name соединения');
assert((new Metaseller\TeletypeApp\TeletypeServices(null, 'tokenless-app'))->getClientConnection()->getAppName() === 'tokenless-app');
assert((new Metaseller\TeletypeApp\TeletypeServices())->getClientConnection()->getAppName() === Metaseller\TeletypeApp\ClientConnection::DEFAULT_APP_NAME);
Metaseller\TeletypeApp\TeletypeServices::create('fixture-token', 'explicit-app', $custom_connection);
assert($custom_connection->getAppName() === 'explicit-app');

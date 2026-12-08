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

<?php

declare(strict_types=1);

use Metaseller\TeletypeApp\ClientConnection;
use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\exceptions\TeletypeForbiddenException;
use Metaseller\TeletypeApp\exceptions\TeletypeLibraryException;
use Metaseller\TeletypeApp\models\TeletypeOperator;
use Metaseller\TeletypeApp\TeletypeServices;

/**
 * Проверка транспорта и моделей на локальном HTTP-сервере без внешних API
 *
 * @see TeletypeServices
 * @see Metaseller\TeletypeApp\services\TeletypeProjectService
 * @see Metaseller\TeletypeApp\models\TeletypeModel
 */
// Запуск: php -d zend.assertions=1 -d assert.exception=1 tests/compatibility/runtime.php
if (ini_get('zend.assertions') !== '1') {
    throw new RuntimeException('Для проверки необходимо включить zend.assertions=1');
}

spl_autoload_register(static function (string $class_name): void {
    $prefix = 'Metaseller\\TeletypeApp\\';

    if (str_starts_with($class_name, $prefix)) {
        require __DIR__ . '/../../src/' . str_replace('\\', '/', substr($class_name, strlen($prefix))) . '.php';
    }
});

$socket = stream_socket_server('tcp://127.0.0.1:0', $error_code, $error_message);
assert(is_resource($socket), 'Не удалось зарезервировать порт локального HTTP-сервера');
$address = stream_socket_get_name($socket, false);
fclose($socket);

$log = tmpfile();
$requests = tmpfile();
$process = proc_open(
    [PHP_BINARY, '-S', $address, __DIR__ . '/fixtures/public-api.php'],
    [0 => ['pipe', 'r'], 1 => $requests, 2 => $log],
    $pipes
);
assert(is_resource($process), 'Не удалось запустить локальный HTTP-сервер');
fclose($pipes[0]);

try {
    $ready = false;

    for ($attempt = 0; $attempt < 100; $attempt++) {
        $connection_check = @stream_socket_client('tcp://' . $address, $error_code, $error_message, 0.1);

        if (is_resource($connection_check)) {
            fclose($connection_check);
            $ready = true;
            break;
        }

        usleep(10000);
    }

    assert($ready, 'Локальный HTTP-сервер не запустился');

    $connection = (new ClientConnection())
        ->setApiBaseUrl('http://' . $address)
        ->setClientOptions([CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2])
    ;
    $sdk = TeletypeServices::create('fixture-token', 'fixture-app', $connection);
    require __DIR__ . '/connection-options.php';
    $service = $sdk->projectService;
    assert($sdk->projectService === $service, 'Фабрика должна повторно использовать сервис');

    $project = $service->getProject();
    assert($project->id === 'project-fixture', 'Проект должен получить идентификатор из API');
    assert($project->ownerId === 'operator-owner', 'owner_id должен отображаться в ownerId');
    assert($project->asArray() === [
        'id' => 'project-fixture', 'name' => 'Проект', 'domain' => 'fixture',
        'ownerId' => 'operator-owner', 'url' => 'https://example.invalid', 'createdAt' => ['timestamp' => 1],
    ], 'Сериализация должна использовать публичные имена полей SDK');
    assert(json_decode($project->asJson(), true, 512, JSON_THROW_ON_ERROR) === $project->asArray());

    $operators = $service->getOperators();
    assert(count($operators) === 2, 'Нельзя потерять второй элемент коллекции');
    assert($operators[0]->id === 'operator-first' && $operators[0]->lastName === 'Оператор');
    assert($operators[1]->id === 'operator-owner' && $operators[1]->lastName === 'Владелец');
    assert($operators[0]->email === null, 'Отсутствующее поле должно оставаться null');
    assert($service->getOperators()[0] === $operators[0], 'Повторный вызов должен использовать кэш');
    assert($project->owner === $operators[1], 'Владелец должен находиться среди всех операторов');
    assert($service->getOperators(true)[0] !== $operators[0], 'refresh должен обновлять модели');

    $echo = $service->request('echo', ['filter' => 'name'], ' get ');
    assert($echo['method'] === 'GET' && $echo['query']['filter'] === 'name');
    assert($echo['app'] === 'fixture-app' && $echo['query']['token'] === 'fixture-token');
    $echo = $service->request('echo', ['message' => 'Привет'], 'POST');
    assert($echo['method'] === 'POST' && $echo['body']['message'] === 'Привет');
    assert($service->request('scalar', [], 'GET') === false, 'Транспорт допускает скалярное data');
    assert(is_string($service->request('echo', [], 'GET', false)), 'Можно получить сырой JSON');
    assert($service->request('http-error', [], 'GET', true, false) === null);

    try {
        $service->request('error', ['filter' => 'diagnostic', 'token' => 'caller-fixture'], 'GET');
        throw new RuntimeException('Ожидалось API-исключение');
    } catch (TeletypeBadRequestExceptionWithContext $exception) {
        assert($exception->getErrorCode() === '422', 'Числовой код старого API должен сохраняться как строка');
        assert($exception->getErrorMessage() === 'Fixture error');
        assert(!array_key_exists('token', $exception->getRequestPayload()));
        assert($exception->getExceptionContext()['request_payload'] === ['filter' => 'diagnostic']);
        assert($exception->getErrorText() === 'Fixture error');
        assert($exception->getResponseHttpStatusCode() === 200);
    }

    foreach (['api-errors' => 200, 'api-errors-http' => 403] as $method => $http_status) {
        try {
            $service->request($method, [], 'GET');
            throw new RuntimeException('Ожидалось исключение текущего Public API');
        } catch (TeletypeBadRequestExceptionWithContext $exception) {
            assert($exception->getErrorCode() === '403', 'Нужно сохранить код последней ошибки серверной цепочки');
            assert($exception->getErrorMessage() === 'Fixture access denied');
            assert($exception->getErrorText() === 'Fixture access denied', 'API-ошибка не должна подменяться ошибкой соединения');
            assert($exception->getErrorType() === 'ForbiddenException');
            assert($exception->getResponseHttpStatusCode() === $http_status);
            assert($exception->getErrors() === [
                ['code' => 400, 'message' => 'Fixture cause'],
                ['code' => 403, 'message' => 'Fixture access denied'],
            ], 'Нужно сохранить обе ошибки в исходном порядке');
            assert($exception->getExceptionContext()['errors'] === $exception->getErrors());
            assert($exception->getExceptionContext()['error_type'] === 'ForbiddenException');
        }

        assert($service->request($method, [], 'GET', true, false) === null, 'raise=false должен подавлять API-ошибки');
    }

    try {
        $service->request('api-errors-empty', [], 'GET');
        throw new RuntimeException('Ожидалось исключение при пустом списке ошибок');
    } catch (TeletypeBadRequestExceptionWithContext $exception) {
        assert($exception->getErrorCode() === null);
        assert($exception->getErrorText() === 'Teletype api call error');
        assert($exception->getErrorType() === 'ForbiddenException');
        assert($exception->getErrors() === []);
    }

    try {
        $service->request('rate-limited', [], 'GET');
        throw new RuntimeException('Ожидалось исключение превышения лимита');
    } catch (TeletypeBadRequestExceptionWithContext $exception) {
        assert($exception->isRateLimitExceeded(), 'TooManyRequestsException должен распознаваться как превышение лимита');
        assert($exception->getResponseHttpStatusCode() === 200);
        assert($exception->getRateLimitLimit() === 3);
        assert($exception->getRateLimitRemaining() === 0, 'Нулевой остаток должен сохраняться, а не превращаться в null');
        assert($exception->getRateLimitReset() === 2);
        assert($exception->getExceptionContext()['rate_limit'] === ['limit' => 3, 'remaining' => 0, 'reset' => 2]);
    }

    try {
        $service->request('api-errors', [], 'GET');
    } catch (TeletypeBadRequestExceptionWithContext $exception) {
        assert(!$exception->isRateLimitExceeded());
        assert($exception->getRateLimitLimit() === null && $exception->getRateLimitRemaining() === null && $exception->getRateLimitReset() === null);
        assert(!array_key_exists('rate_limit', $exception->getExceptionContext()), 'Без заголовков лимита ключ rate_limit не нужен');
    }

    $restored = new TeletypeBadRequestExceptionWithContext(exception_context: ['rate_limit' => ['limit' => 5, 'remaining' => 0, 'reset' => 1]]);
    assert($restored->getRateLimitLimit() === 5 && $restored->getRateLimitRemaining() === 0 && $restored->getRateLimitReset() === 1);

    $raw_error = $service->request('api-errors', [], 'GET', false);
    assert(json_decode($raw_error, true, 512, JSON_THROW_ON_ERROR)['errorsType'] === 'ForbiddenException');

    foreach ([
        'http-error' => ['status' => 503, 'text' => 'Bad instance http response status'],
        'invalid-json' => ['status' => 200, 'text' => 'Bad instance response body. Invalid API response'],
    ] as $method => $expected) {
        try {
            $service->request($method, [], 'GET');
            throw new RuntimeException('Ожидалась ошибка HTTP или формата ответа');
        } catch (TeletypeBadRequestExceptionWithContext $exception) {
            assert($exception->getResponseHttpStatusCode() === $expected['status']);
            assert($exception->getErrorText() === $expected['text']);
        }
    }

    $project->name = 'Новое имя';
    assert($project->asArray()['name'] === 'Новое имя');

    try {
        $project->unknown;
        throw new RuntimeException('Ожидалась ошибка неизвестного свойства');
    } catch (TeletypeLibraryException $exception) {
        assert($exception->getCode() === 500);
    }

    $sdk->updateAppName('changed-app');
    assert($sdk->projectService !== $service, 'Обновление конфигурации должно сбрасывать сервис');
    assert($sdk->projectService->request('echo', [], 'GET')['app'] === 'changed-app');

    $sdk->updateApiToken('other-token');
    assert($service->getOperators()[0]->id === 'other-operator', 'Сохранённый сервис должен использовать новый токен');
    $connection->setApiToken('fixture-token');
    assert($service->getOperators()[0]->id === 'operator-first', 'Смена токена соединения должна сбрасывать кэш');
    $connection->updateClientOptions([CURLOPT_HTTPHEADER => ['X-Auth-Token: other-token']]);
    assert($service->getOperators()[0]->id === 'other-operator', 'Токен в заголовке имеет приоритет');
    $connection->updateClientOptions([CURLOPT_HTTPHEADER => []]);

    try {
        (new TeletypeServices())->projectService->request('echo', [], 'GET', true, false);
        throw new RuntimeException('Ожидалась ошибка отсутствующего токена');
    } catch (TeletypeForbiddenException $exception) {
        assert($exception->getCode() === 403);
    }

    $previous = new Error('Fixture error');
    assert((new TeletypeLibraryException(previous: $previous))->getPrevious() === $previous);
    $context_exception = new TeletypeBadRequestExceptionWithContext(exception_context: ['request_id' => 'fixture-id']);
    assert($context_exception->getExceptionContext()['request_id'] === 'fixture-id');
    $context_exception->setResponseContent(['fixture' => true]);
    assert($context_exception->getResponseContent() === ['fixture' => true]);

    $operator = TeletypeOperator::instantiateModel($sdk, ['id' => 'local-operator']);
    assert($operator instanceof TeletypeOperator && $operator->id === 'local-operator');
    require __DIR__ . '/project-settings.php';
    require __DIR__ . '/clients-and-dialogs.php';
    require __DIR__ . '/messages-and-catalogs.php';
    require __DIR__ . '/integration-templates.php';

    if (isset($argv[1])) {
        require __DIR__ . '/routes.php';
    }

    echo 'OK: SDK compatibility checks on PHP ' . PHP_VERSION . PHP_EOL;
} finally {
    proc_terminate($process);
    proc_close($process);
    fclose($requests);
    fclose($log);
}

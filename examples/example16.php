<?php

declare(strict_types=1);

use Metaseller\TeletypeApp\ClientConnection;
use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\TeletypeServices;

/**
 * Замена URL вебхука и списка подписок проекта
 *
 * Сценарий заменяет URL получателя и весь список подписок, затем читает состояние API.
 * Это настройка проекта, а не пример обработки входящего вебхука.
 * Пустой URL отключает получателя, пустой массив снимает все подписки. Выполнение изменяет настройки.
 *
 * Запуск из корня репозитория: php ./examples/example16.php
 *
 * @see https://teletype.app/help/api/#tag/Project
 */
require __DIR__ . '/../vendor/autoload.php';

/** Токен Public API вашего проекта: https://panel.teletype.app/settings/public-api */
$token = '<Your Teletype App Public Api Token>';

$webhook_url = 'https://your-domain.example/webhook';
$active_webhooks = ['new message', 'close dialog'];

/** Настраиваем HTTPS и создаём фабрику сервисов SDK. */
$connection = (new ClientConnection())->setClientOptions([
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
]);
$teletype_app = TeletypeServices::create($token, null, $connection);

try {
    /** updatePublicApi заменяет оба значения целиком, а не добавляет события к существующим. */
    $updated = $teletype_app->projectService->updatePublicApi($webhook_url, $active_webhooks);
    echo 'Результат сохранения настроек:' . PHP_EOL;
    var_dump($updated);

    $api_status = $teletype_app->projectService->getApiStatus();
    echo 'URL, подписки и счётчик ошибок после изменения:' . PHP_EOL;
    var_dump($api_status->asArray());
} catch (Throwable $e) {
    echo 'Ошибка выполнения примера:' . PHP_EOL;
    if ($e instanceof TeletypeBadRequestExceptionWithContext) {
        // Полный getExceptionContext() содержит токен запроса, поэтому выводим только диагностику.
        var_dump([
            'httpStatus' => $e->getResponseHttpStatusCode(),
            'errorCode' => $e->getErrorCode(),
            'errorType' => $e->getErrorType(),
            'message' => str_replace($token, '[hidden]', $e->getErrorMessage() ?? $e->getErrorText() ?? $e->getMessage()),
        ]);
    } else {
        var_dump(str_replace($token, '[hidden]', $e->getMessage()));
    }
    exit(1);
}

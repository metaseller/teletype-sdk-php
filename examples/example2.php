<?php

declare(strict_types=1);

use Metaseller\TeletypeApp\ClientConnection;
use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\TeletypeServices;

/**
 * Баланс, тариф и состояние Public API
 *
 * Сценарий только читает данные: узнаёт баланс, оплаченные опции и настройки API.
 * Для запуска достаточно заменить $token. Результаты выводятся в stdout.
 *
 * Запуск из корня репозитория: php ./examples/example2.php
 *
 * @see https://teletype.app/help/api/#tag/Project
 */
require __DIR__ . '/../vendor/autoload.php';

/** Токен Public API вашего проекта: https://panel.teletype.app/settings/public-api */
$token = '<Your Teletype App Public Api Token>';


/** Настраиваем HTTPS и создаём фабрику сервисов SDK. */
$connection = (new ClientConnection())->setClientOptions([
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
]);
$teletype_app = TeletypeServices::create($token, null, $connection);

try {
    /** Баланс в копейках, остаток пробного периода и дата оплаченности проекта. */
    $balance = $teletype_app->projectService->getBalance();
    echo 'Баланс проекта:' . PHP_EOL;
    var_dump($balance->asArray());

    /** Тариф содержит оплаченные опции, пакеты, доступные средства и сведения об автоплатеже. */
    $tariff = $teletype_app->projectService->getTariff();
    echo 'Тариф проекта:' . PHP_EOL;
    var_dump($tariff->asArray());

    /** Статус API показывает URL получателя, подписки и количество ошибок доставки вебхуков. */
    $api_status = $teletype_app->projectService->getApiStatus();
    echo 'Состояние Public API:' . PHP_EOL;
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

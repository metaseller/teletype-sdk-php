<?php

declare(strict_types=1);

use Metaseller\TeletypeApp\ClientConnection;
use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\TeletypeServices;

/**
 * Создание диалога по получателю и отправка первого сообщения
 *
 * Сценарий создаёт или находит диалог по ключам получателя, затем отправляет сообщение.
 * Пропишите id канала и подходящий его источнику ключ получателя. Выполнение отправляет реальное сообщение.
 *
 * Запуск из корня репозитория: php ./examples/example6.php
 *
 * @see https://teletype.app/help/api/#tag/Channels
 * @see https://teletype.app/help/api/#tag/Dialogs
 * @see https://teletype.app/help/api/#tag/Messages
 */
require __DIR__ . '/../vendor/autoload.php';

/** Токен Public API вашего проекта: https://panel.teletype.app/settings/public-api */
$token = '<Your Teletype App Public Api Token>';

$channel_id = '<Channel id>';

/** Для номерного канала нужен clientPhone; другим источникам могут требоваться clientEmail или clientUsername. */
$recipient = [
    'clientPhone' => '<Client phone>',
];
$message_text = 'Здравствуйте! Это тестовое сообщение через PHP SDK.';

/** Настраиваем HTTPS и создаём фабрику сервисов SDK. */
$connection = (new ClientConnection())->setClientOptions([
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
]);
$teletype_app = TeletypeServices::create($token, null, $connection);

try {
    /** createDialog возвращает id и URL найденного или созданного диалога. */
    $dialog = $teletype_app->channelService->createDialog($channel_id, $recipient);
    echo 'Диалог:' . PHP_EOL;
    var_dump($dialog->asArray());

    /** Отправляем сообщение в полученный диалог через сервис сообщений. */
    $result = $teletype_app->messageService->sendMessage($dialog->id, [
        'text' => $message_text,
    ]);
    echo 'Идентификаторы созданных сообщений:' . PHP_EOL;
    var_dump($result->ids);

    /** Полученные ids означают создание сообщений; доставка в мессенджер может быть асинхронной. */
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

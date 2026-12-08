<?php

declare(strict_types=1);

use Metaseller\TeletypeApp\ClientConnection;
use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\TeletypeServices;

/**
 * Отправка шаблона WhatsApp Edna
 *
 * Сценарий отправляет шаблон в существующий диалог канала WhatsApp Edna.
 * Пропишите id канала, диалога и шаблона; все они должны относиться к одному каналу.
 * Переменные зависят от конкретного шаблона. Выполнение отправляет реальное сообщение.
 *
 * Запуск из корня репозитория: php ./examples/example13.php
 *
 * @see https://teletype.app/help/api/#tag/Channels
 */
require __DIR__ . '/../vendor/autoload.php';

/** Токен Public API вашего проекта: https://panel.teletype.app/settings/public-api */
$token = '<Your Teletype App Public Api Token>';

$channel_id = '<WhatsApp Edna channel id>';
$dialog_id = '<Dialog id>';
$template_id = '<Template id>';

/** Замените name переменной из вашего шаблона; для шаблона без переменных используйте []. */
$template_params = [
    'text_variables' => ['name' => 'Иван'],
];
$template_options = [
    'priority' => 'NORMAL',
    'sendDelay' => 0,
    'comment' => 'Отправка из примера PHP SDK',
];

/** Настраиваем HTTPS и создаём фабрику сервисов SDK. */
$connection = (new ClientConnection())->setClientOptions([
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
]);
$teletype_app = TeletypeServices::create($token, null, $connection);

try {
    /** SDK сохраняет вложенность template_params и template_options в multipart POST. */
    $result = $teletype_app->channelService->sendWhatsappEdnaTemplate(
        $channel_id,
        $dialog_id,
        $template_id,
        $template_params,
        $template_options
    );
    echo 'Результат отправки шаблона:' . PHP_EOL;
    var_dump($result->asArray());
    echo 'Идентификаторы созданных сообщений:' . PHP_EOL;
    var_dump($result->ids);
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

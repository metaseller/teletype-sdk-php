<?php

declare(strict_types=1);

use Metaseller\TeletypeApp\ClientConnection;
use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\TeletypeServices;

/**
 * Отправка сообщения с вложением в существующий диалог
 *
 * Сценарий отправляет текст и при необходимости файл или ссылку на вложение.
 * Пропишите id диалога. Для файла задайте $file_path, для ссылки — $attachment_url.
 * Выполнение отправляет реальное сообщение; файл имеет приоритет, если заполнены оба источника.
 *
 * Запуск из корня репозитория: php ./examples/example7.php
 *
 * @see https://teletype.app/help/api/#tag/Messages
 */
require __DIR__ . '/../vendor/autoload.php';

/** Токен Public API вашего проекта: https://panel.teletype.app/settings/public-api */
$token = '<Your Teletype App Public Api Token>';

$dialog_id = '<Dialog id>';
$message_text = 'Здравствуйте! Это сообщение из примера PHP SDK.';

/** Пустые значения означают отсутствие вложения и цитаты. */
$file_path = ''; // Например: __DIR__ . '/document.pdf'
$attachment_url = ''; // Например: 'https://your-domain.example/document.pdf'
$replied_message_id = ''; // Внешний id сообщения, на которое отвечаем.

/** Настраиваем HTTPS и создаём фабрику сервисов SDK. */
$connection = (new ClientConnection())->setClientOptions([
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
]);
$teletype_app = TeletypeServices::create($token, null, $connection);

try {
    $params = ['text' => $message_text];
    if ($file_path !== '') {
        if (!is_file($file_path) || !is_readable($file_path)) {
            throw new RuntimeException('Файл вложения не существует или недоступен для чтения');
        }
        /** CURLFile обеспечивает загрузку локального файла через multipart/form-data. */
        $params['file'] = new CURLFile(realpath($file_path));
    } elseif ($attachment_url !== '') {
        $params['url'] = $attachment_url;
    }
    if ($replied_message_id !== '') {
        $params['replied_message_id'] = $replied_message_id;
    }

    $result = $teletype_app->messageService->sendMessage($dialog_id, $params);
    echo 'Ответ метода отправки:' . PHP_EOL;
    var_dump($result->asArray());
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

<?php

declare(strict_types=1);

use Metaseller\TeletypeApp\ClientConnection;
use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\TeletypeServices;

/**
 * Редактирование и удаление тестового сообщения
 *
 * Сценарий сначала меняет текст, затем удаляет то же сообщение.
 * Укажите id собственного тестового сообщения. Источник канала должен поддерживать обе операции.
 * Оба вызова изменяют данные сервера; удаление выполняется после успешного редактирования.
 *
 * Запуск из корня репозитория: php ./examples/example8.php
 *
 * @see https://teletype.app/help/api/#tag/Messages
 */
require __DIR__ . '/../vendor/autoload.php';

/** Токен Public API вашего проекта: https://panel.teletype.app/settings/public-api */
$token = '<Your Teletype App Public Api Token>';

$message_id = '<Test message id>';
$new_text = 'Исправленный текст тестового сообщения.';

/** Настраиваем HTTPS и создаём фабрику сервисов SDK. */
$connection = (new ClientConnection())->setClientOptions([
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
]);
$teletype_app = TeletypeServices::create($token, null, $connection);

try {
    /** updateMessage принимает id сообщения и новый текст. */
    $updated = $teletype_app->messageService->updateMessage($message_id, $new_text);
    echo 'Результат редактирования:' . PHP_EOL;
    var_dump($updated);

    if (!$updated) {
        echo 'Редактирование не выполнено, удаление пропущено.' . PHP_EOL;
        return;
    }

    /** deleteMessage отправляет POST по умолчанию и возвращает bool из data ответа. */
    $deleted = $teletype_app->messageService->deleteMessage($message_id);
    echo 'Результат удаления:' . PHP_EOL;
    var_dump($deleted);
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

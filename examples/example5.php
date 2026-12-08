<?php

declare(strict_types=1);

use Metaseller\TeletypeApp\ClientConnection;
use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\TeletypeServices;

/**
 * Диалог, его сессии и история сообщений
 *
 * Сценарий читает последнюю сессию диалога, страницу всех сессий и страницу сообщений.
 * Пропишите id агрегированного диалога. Ничего не отправляет и не помечает прочитанным.
 *
 * Запуск из корня репозитория: php ./examples/example5.php
 *
 * @see https://teletype.app/help/api/#tag/Dialogs
 * @see https://teletype.app/help/api/#tag/Messages
 */
require __DIR__ . '/../vendor/autoload.php';

/** Токен Public API вашего проекта: https://panel.teletype.app/settings/public-api */
$token = '<Your Teletype App Public Api Token>';

/** Идентификатор агрегированного диалога, не sessionId отдельного обращения. */
$dialog_id = '<Dialog id>';
$page_number = 1;
$page_size = 20;

/** Настраиваем HTTPS и создаём фабрику сервисов SDK. */
$connection = (new ClientConnection())->setClientOptions([
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
]);
$teletype_app = TeletypeServices::create($token, null, $connection);

try {
    /** getDialog возвращает подробности последней сессии: sessionId, operator, client, categoryId. */
    $last_session = $teletype_app->dialogService->getDialog($dialog_id);
    echo 'Последняя сессия диалога:' . PHP_EOL;
    var_dump($last_session->asArray());

    /** Один диалог может состоять из нескольких сессий (обращений). */
    $sessions_page = $teletype_app->dialogService->getSessions($dialog_id, [
        'page' => $page_number,
        'pageSize' => $page_size,
    ]);
    echo 'Страница сессий:' . PHP_EOL;
    var_dump($sessions_page->asArray());

    /** История включает текст, вложения, автора и цитируемое сообщение. */
    $messages_page = $teletype_app->messageService->getMessages([
        'dialogId' => $dialog_id,
        'page' => $page_number,
        'pageSize' => $page_size,
    ]);
    echo 'Сообщений на странице: ' . count($messages_page->items) . PHP_EOL;
    foreach ($messages_page->items as $message) {
        var_dump($message->asArray());
    }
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

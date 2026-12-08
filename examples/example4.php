<?php

declare(strict_types=1);

use Metaseller\TeletypeApp\ClientConnection;
use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\TeletypeServices;

/**
 * Профиль клиента, кастомные поля, заметки и последний диалог
 *
 * Сценарий только читает данные существующего клиента.
 * Пропишите внешний id клиента. Дополнительные фильтры последнего диалога можно задать ниже.
 *
 * Запуск из корня репозитория: php ./examples/example4.php
 *
 * @see https://teletype.app/help/api/#tag/Clients
 * @see https://teletype.app/help/api/#tag/Notes
 */
require __DIR__ . '/../vendor/autoload.php';

/** Токен Public API вашего проекта: https://panel.teletype.app/settings/public-api */
$token = '<Your Teletype App Public Api Token>';

/** Внешний идентификатор клиента, а не внутренний числовой id БД. */
$client_id = '<Client id>';

/** При необходимости задайте channelId, channelType или onlyActive. */
$dialog_filters = [];

/** Настраиваем HTTPS и создаём фабрику сервисов SDK. */
$connection = (new ClientConnection())->setClientOptions([
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
]);
$teletype_app = TeletypeServices::create($token, null, $connection);

try {
    /** Подробный профиль с контактами, тегами и дополнительной информацией. */
    $client = $teletype_app->clientService->getClient($client_id);
    echo 'Профиль клиента:' . PHP_EOL;
    var_dump($client->asArray());

    /** Здесь ключами служат внешние имена настроенных в проекте кастомных полей. */
    $custom_fields = $teletype_app->clientService->getCustomFields($client_id);
    echo 'Кастомные поля:' . PHP_EOL;
    var_dump($custom_fields);

    /** getNotes возвращает модели заметок с текстом, автором и временем создания. */
    $notes = $teletype_app->clientService->getNotes($client_id);
    echo 'Заметок: ' . count($notes) . PHP_EOL;
    foreach ($notes as $note) {
        var_dump($note->asArray());
    }

    /** Ищем последний диалог; при отсутствии диалога сервер вернёт API-ошибку. */
    $last_dialog = $teletype_app->clientService->getLastDialog($client_id, $dialog_filters);
    echo 'Последний диалог:' . PHP_EOL;
    var_dump($last_dialog->asArray());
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

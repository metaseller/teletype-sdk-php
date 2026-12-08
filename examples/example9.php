<?php

declare(strict_types=1);

use Metaseller\TeletypeApp\ClientConnection;
use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\TeletypeServices;

/**
 * Изменение клиента: имя, кастомные поля, тег и заметка
 *
 * Сценарий изменяет имя клиента, значения кастомных полей, добавляет тег и создаёт заметку.
 * Пропишите id клиента, существующий tag_id и реальные внешние имена полей вашего проекта.
 * Изменения независимы: ошибка позднего вызова не отменяет уже выполненные запросы.
 *
 * Запуск из корня репозитория: php ./examples/example9.php
 *
 * @see https://teletype.app/help/api/#tag/Clients
 * @see https://teletype.app/help/api/#tag/Tags
 * @see https://teletype.app/help/api/#tag/Notes
 */
require __DIR__ . '/../vendor/autoload.php';

/** Токен Public API вашего проекта: https://panel.teletype.app/settings/public-api */
$token = '<Your Teletype App Public Api Token>';

$client_id = '<Client id>';
$tag_id = '<Tag id>';
$new_name = 'Тестовый клиент';

/** Замените loyalty и orders_count именами полей, настроенных в проекте. */
$custom_field_values = [
    'loyalty' => true,
    'orders_count' => 1,
];
$note_text = 'Клиент обработан через PHP SDK.';

/** Настраиваем HTTPS и создаём фабрику сервисов SDK. */
$connection = (new ClientConnection())->setClientOptions([
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
]);
$teletype_app = TeletypeServices::create($token, null, $connection);

try {
    $client = $teletype_app->clientService->updateClient($client_id, ['name' => $new_name]);
    echo 'Обновлённый профиль:' . PHP_EOL;
    var_dump($client->asArray());

    /** Словарь передаётся под серверным POST-параметром values автоматически. */
    $values = $teletype_app->clientService->setCustomFields($client_id, $custom_field_values);
    echo 'Сохранённые значения кастомных полей:' . PHP_EOL;
    var_dump($values);

    $tag_added = $teletype_app->clientService->addTag($client_id, $tag_id);
    echo 'Результат добавления тега:' . PHP_EOL;
    var_dump($tag_added);

    /** createNote возвращает только id созданной заметки, а getNotes — её содержимое. */
    $created_note = $teletype_app->clientService->createNote($client_id, $note_text);
    echo 'Созданная заметка:' . PHP_EOL;
    var_dump($created_note->asArray());
    echo 'Заметки клиента после создания:' . PHP_EOL;
    foreach ($teletype_app->clientService->getNotes($client_id) as $note) {
        var_dump($note->asArray());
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

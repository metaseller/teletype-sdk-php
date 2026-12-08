<?php

declare(strict_types=1);

use Metaseller\TeletypeApp\ClientConnection;
use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\TeletypeServices;

/**
 * Группа операторов: просмотр, участник, супервизор и канал
 *
 * Сценарий читает группу, добавляет оператора, выдаёт ему права супервизора,
 * присоединяет канал и задаёт видимость чужих диалогов. Требуется тарифная опция Groups.
 * Пропишите id существующих группы, оператора проекта и канала. Выполнение изменяет связи и права.
 *
 * Запуск из корня репозитория: php ./examples/example11.php
 *
 * @see https://teletype.app/help/api/#tag/Groups
 */
require __DIR__ . '/../vendor/autoload.php';

/** Токен Public API вашего проекта: https://panel.teletype.app/settings/public-api */
$token = '<Your Teletype App Public Api Token>';

$group_id = '<Group id>';
$operator_id = '<Operator id>';
$channel_id = '<Channel id>';
$can_view_other_dialogs = false;

/** Настраиваем HTTPS и создаём фабрику сервисов SDK. */
$connection = (new ClientConnection())->setClientOptions([
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
]);
$teletype_app = TeletypeServices::create($token, null, $connection);

try {
    $group = $teletype_app->groupService->getGroup($group_id);
    echo 'Группа до изменения:' . PHP_EOL;
    var_dump($group->asArray());

    /** Сначала оператор должен стать участником группы, затем можно менять его права. */
    $member_added = $teletype_app->groupService->addMember($group_id, $operator_id);
    echo 'Оператор добавлен:' . PHP_EOL;
    var_dump($member_added);
    $supervisor_set = $teletype_app->groupService->setSupervisor($group_id, $operator_id, true);
    echo 'Права супервизора установлены:' . PHP_EOL;
    var_dump($supervisor_set);

    /** Видимость настраивается для уже присоединённого канала. */
    $channel_added = $teletype_app->groupService->addChannel($group_id, $channel_id);
    echo 'Канал добавлен:' . PHP_EOL;
    var_dump($channel_added);
    $visibility_set = $teletype_app->groupService->setChannelVisibility($group_id, $channel_id, $can_view_other_dialogs);
    echo 'Результат изменения видимости:' . PHP_EOL;
    var_dump($visibility_set);

    echo 'Группа после изменения:' . PHP_EOL;
    var_dump($teletype_app->groupService->getGroup($group_id)->asArray());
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

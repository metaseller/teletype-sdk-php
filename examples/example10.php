<?php

declare(strict_types=1);

use Metaseller\TeletypeApp\ClientConnection;
use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\TeletypeServices;

/**
 * Обработка диалога оператором и закрытие
 *
 * Сценарий назначает оператора и категорию, помечает сообщения прочитанными,
 * отмечает диалог отвеченным и закрывает его. Укажите тестовый диалог, оператора и категорию.
 * Каждый запрос изменяет состояние отдельно; общей транзакции между запросами нет.
 *
 * Запуск из корня репозитория: php ./examples/example10.php
 *
 * @see https://teletype.app/help/api/#tag/Dialogs
 * @see https://teletype.app/help/api/#tag/Categories
 */
require __DIR__ . '/../vendor/autoload.php';

/** Токен Public API вашего проекта: https://panel.teletype.app/settings/public-api */
$token = '<Your Teletype App Public Api Token>';

$dialog_id = '<Dialog id>';
$operator_id = '<Operator id>';
$category_id = '<Category id>';

/** Настраиваем HTTPS и создаём фабрику сервисов SDK. */
$connection = (new ClientConnection())->setClientOptions([
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
]);
$teletype_app = TeletypeServices::create($token, null, $connection);

try {
    /** Назначаем ответственного оператора последней сессии диалога. */
    $assigned = $teletype_app->dialogService->setOperator($dialog_id, $operator_id);
    echo 'Оператор назначен:' . PHP_EOL;
    var_dump($assigned);

    $category_set = $teletype_app->dialogService->setCategory($dialog_id, $category_id);
    echo 'Категория установлена:' . PHP_EOL;
    var_dump($category_set);

    /** markSeen помечает сообщения прочитанными, markAnswered меняет признак unanswered. */
    $seen = $teletype_app->dialogService->markSeen($dialog_id);
    echo 'Результат отметки прочтения:' . PHP_EOL;
    var_dump($seen);
    $answered = $teletype_app->dialogService->markAnswered($dialog_id);
    echo 'Результат отметки ответа:' . PHP_EOL;
    var_dump($answered);

    $closed = $teletype_app->dialogService->closeDialog($dialog_id);
    echo 'Результат закрытия диалога:' . PHP_EOL;
    var_dump($closed);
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

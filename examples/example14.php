<?php

declare(strict_types=1);

use Metaseller\TeletypeApp\ClientConnection;
use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\TeletypeServices;

/**
 * Жизненный цикл тестового CRM-шаблона Joinposter
 *
 * Сценарий создаёт неактивный тестовый шаблон Joinposter, меняет его, выводит список и удаляет созданный шаблон.
 * Пропишите id целевого канала и параметры события/статуса вашей интеграции. CRM должна быть уже подключена к проекту.
 * Удаляется только шаблон с id из ответа createTemplate; выполнение изменяет данные сервера.
 *
 * Запуск из корня репозитория: php ./examples/example14.php
 *
 * @see https://teletype.app/help/api/#tag/Integrations
 */
require __DIR__ . '/../vendor/autoload.php';

/** Токен Public API вашего проекта: https://panel.teletype.app/settings/public-api */
$token = '<Your Teletype App Public Api Token>';

$channel_id = '<Channel id>';
$template_title = 'Тестовый шаблон PHP SDK';
$template_body = 'Первоначальный текст тестового шаблона.';
$updated_body = 'Обновлённый текст тестового шаблона.';

/** active=false создаёт неактивный шаблон; не включаем автоматическую отправку. */
$attributes = [
    'title' => $template_title,
    'body' => $template_body,
    'target_channel' => $channel_id,
    'active' => false,
    'object' => 'incoming_order',
    'event' => 'added',
];

/** Настраиваем HTTPS и создаём фабрику сервисов SDK. */
$connection = (new ClientConnection())->setClientOptions([
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
]);
$teletype_app = TeletypeServices::create($token, null, $connection);

try {
    $service = $teletype_app->joinposterService;

    /** Сохраняем именно id нового шаблона, чтобы следующие вызовы работали с ним. */
    $created = $service->createTemplate($attributes);
    echo 'Созданный шаблон:' . PHP_EOL;
    var_dump($created->asArray());

    $attributes['body'] = $updated_body;
    $updated = $service->updateTemplate($created->id, $attributes);
    echo 'Обновлённый шаблон:' . PHP_EOL;
    var_dump($updated->asArray());

    echo 'Текущие шаблоны интеграции:' . PHP_EOL;
    foreach ($service->getTemplates() as $template) {
        var_dump($template->asArray());
    }

    /** Серверный маршрут удаления CRM-шаблона использует GET, но изменяет данные. */
    $deleted = $service->deleteTemplate($created->id);
    echo 'Результат удаления созданного тестового шаблона:' . PHP_EOL;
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

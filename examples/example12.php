<?php

declare(strict_types=1);

use Metaseller\TeletypeApp\ClientConnection;
use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\TeletypeServices;

/**
 * Каталоги и шаблоны быстрых сообщений, теги и категории
 *
 * Сценарий только читает справочники проекта и показывает работу с вложенными моделями шаблонов.
 * Шаблоны без каталога выводятся отдельно из withoutDirectories.
 *
 * Запуск из корня репозитория: php ./examples/example12.php
 *
 * @see https://teletype.app/help/api/#tag/Templates
 * @see https://teletype.app/help/api/#tag/Tags
 * @see https://teletype.app/help/api/#tag/Categories
 */
require __DIR__ . '/../vendor/autoload.php';

/** Токен Public API вашего проекта: https://panel.teletype.app/settings/public-api */
$token = '<Your Teletype App Public Api Token>';


/** Настраиваем HTTPS и создаём фабрику сервисов SDK. */
$connection = (new ClientConnection())->setClientOptions([
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
]);
$teletype_app = TeletypeServices::create($token, null, $connection);

try {
    $collection = $teletype_app->templateMessageService->getTemplates();
    foreach ($collection->directories as $directory) {
        echo 'Каталог ' . $directory->name . ' (' . $directory->id . '):' . PHP_EOL;
        foreach ($directory->templates as $template) {
            var_dump($template->asArray());
        }
    }
    echo 'Шаблоны без каталога:' . PHP_EOL;
    var_dump($collection->withoutDirectories);

    /** id тегов и категорий затем используются в addTag и setCategory. */
    echo 'Теги проекта:' . PHP_EOL;
    foreach ($teletype_app->tagService->getTags() as $tag) {
        var_dump($tag->asArray());
    }
    echo 'Категории диалогов:' . PHP_EOL;
    foreach ($teletype_app->appealCategoryService->getCategories() as $category) {
        var_dump($category->asArray());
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

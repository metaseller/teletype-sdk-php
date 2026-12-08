<?php

declare(strict_types=1);

use Metaseller\TeletypeApp\ClientConnection;
use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\TeletypeServices;

/**
 * Поиск каналов и работа с пагинацией
 *
 * Сценарий читает страницу каналов, показывает метаданные пагинации и каждый канал.
 * После просмотра можно изменить $page_number или $channel_type и запустить файл снова.
 *
 * Запуск из корня репозитория: php ./examples/example3.php
 *
 * @see https://teletype.app/help/api/#tag/Channels
 */
require __DIR__ . '/../vendor/autoload.php';

/** Токен Public API вашего проекта: https://panel.teletype.app/settings/public-api */
$token = '<Your Teletype App Public Api Token>';

/** Номер страницы начинается с 1, сервер допускает не более 100 записей на странице. */
$page_number = 1;
$page_size = 20;

/** null означает все типы; например, phoneBased выбирает номерные WhatsApp/Telegram. */
$channel_type = null;
$only_active = true;

/** Настраиваем HTTPS и создаём фабрику сервисов SDK. */
$connection = (new ClientConnection())->setClientOptions([
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
]);
$teletype_app = TeletypeServices::create($token, null, $connection);

try {
    $filters = [
        'page' => $page_number,
        'pageSize' => $page_size,
        'onlyActive' => $only_active,
    ];
    if (isset($channel_type)) {
        $filters['channelType'] = $channel_type;
    }

    /** getChannels возвращает страницу, а не просто массив каналов. */
    $page = $teletype_app->channelService->getChannels($filters);
    echo 'Пагинация:' . PHP_EOL;
    var_dump([
        'currentPage' => $page->currentPage,
        'totalPages' => $page->totalPages,
        'totalItems' => $page->totalItems,
        'pageSize' => $page->pageSize,
    ]);

    /** items — массив моделей TeletypeChannel; source содержит данные конкретного источника. */
    foreach ($page->items as $channel) {
        echo 'Канал ' . $channel->id . ':' . PHP_EOL;
        var_dump($channel->asArray());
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

<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Сессия диалога или подробности последней сессии
 *
 * @property string|null $sessionId Идентификатор сессии
 * @property array<array-key, mixed>|null $operator Данные оператора
 * @property array<array-key, mixed>|null $client Данные клиента
 * @property bool|null $isOpen Признак открытой сессии
 * @property bool|null $isGroupChat Признак группового диалога
 * @property bool|null $isUnanswered Признак отсутствия ответа
 * @property bool|null $seen Признак прочтения
 * @property int|null $countNewMessages Количество новых сообщений
 * @property string|null $channelId Идентификатор канала
 * @property string|null $categoryId Идентификатор категории
 * @property array<array-key, mixed>|null $channelSpecificData Специфичные для канала данные
 * @property array<array-key, mixed>|null $openedAt Время открытия
 * @property array<array-key, mixed>|null $closedAt Время закрытия
 * @property mixed $rate Оценка сессии
 */
class TeletypeSession extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'sessionId' => 'sessionId',
        'operator' => 'operator',
        'client' => 'client',
        'isOpen' => 'isOpen',
        'isGroupChat' => 'isGroupChat',
        'isUnanswered' => 'isUnanswered',
        'seen' => 'seen',
        'countNewMessages' => 'countNewMessages',
        'channelId' => 'channelId',
        'categoryId' => 'categoryId',
        'channelSpecificData' => 'channelSpecificData',
        'openedAt' => 'openedAt',
        'closedAt' => 'closedAt',
        'rate' => 'rate',
    ];
}

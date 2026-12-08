<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Агрегированный диалог из списка
 *
 * @property string|null $id Внешний идентификатор
 * @property string|null $lastSessionId Последняя сессия
 * @property array<array-key, mixed>|null $operator Данные оператора
 * @property array<array-key, mixed>|null $client Данные клиента
 * @property int|null $status Статус
 * @property string|null $statusName Название статуса
 * @property array<array-key, mixed>|null $lastMessage Последнее сообщение
 * @property array<array-key, mixed>|null $channel Данные канала
 * @property array<array-key, mixed>|null $createdAt Время создания
 * @property bool|null $isUnanswered Признак отсутствия ответа
 * @property bool|null $seen Признак прочтения
 * @property int|null $countNewMessages Количество новых сообщений
 * @property array<array-key, mixed>|null $lastMessageAt Время последнего сообщения
 * @property bool|null $isGroupChat Признак группового диалога
 * @property string|null $lastCategoryId Последняя категория
 */
class TeletypeDialog extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'id' => 'id',
        'lastSessionId' => 'lastSessionId',
        'operator' => 'operator',
        'client' => 'client',
        'status' => 'status',
        'statusName' => 'statusName',
        'lastMessage' => 'lastMessage',
        'channel' => 'channel',
        'createdAt' => 'createdAt',
        'isUnanswered' => 'isUnanswered',
        'seen' => 'seen',
        'countNewMessages' => 'countNewMessages',
        'lastMessageAt' => 'lastMessageAt',
        'isGroupChat' => 'isGroupChat',
        'lastCategoryId' => 'lastCategoryId',
    ];
}

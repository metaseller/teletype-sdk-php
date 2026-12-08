<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Сообщение Public API
 *
 * @property string|null $id Внешний идентификатор
 * @property string|null $dialogId Идентификатор диалога
 * @property string|null $sessionId Идентификатор сессии
 * @property string|null $text Текст
 * @property array<array-key, mixed>|null $attachments Вложения с метаданными
 * @property array<array-key, mixed>|null $operator Данные оператора
 * @property array<array-key, mixed>|null $client Данные клиента
 * @property int|null $status Статус
 * @property bool|null $isItClient Признак сообщения клиента
 * @property bool|null $seen Признак прочтения
 * @property array<array-key, mixed>|null $createdAt Время создания
 * @property array<array-key, mixed>|null $sentAt Время отправки
 * @property bool|null $isGroupChat Признак группового диалога
 * @property bool|null $forwarded Признак пересылки
 * @property string|null $forwardedFrom Источник пересылки
 * @property int|null $type Тип
 * @property array<array-key, mixed>|null $channel Данные канала
 * @property int|null $provider Провайдер отправки
 * @property int|null $content Тип содержимого
 * @property array<array-key, mixed>|null $repliedMessage Цитируемое сообщение
 */
class TeletypeMessage extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'id' => 'id',
        'dialogId' => 'dialogId',
        'sessionId' => 'sessionId',
        'text' => 'text',
        'attachments' => 'attachments',
        'operator' => 'operator',
        'client' => 'client',
        'status' => 'status',
        'isItClient' => 'isItClient',
        'seen' => 'seen',
        'createdAt' => 'createdAt',
        'sentAt' => 'sentAt',
        'isGroupChat' => 'isGroupChat',
        'forwarded' => 'forwarded',
        'forwardedFrom' => 'forwardedFrom',
        'type' => 'type',
        'channel' => 'channel',
        'provider' => 'provider',
        'content' => 'content',
        'repliedMessage' => 'repliedMessage',
    ];
}

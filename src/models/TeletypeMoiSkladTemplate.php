<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Шаблон интеграции МойСклад
 *
 * @property string|null $id Внешний идентификатор
 * @property string|null $title Заголовок
 * @property string|null $body Текст шаблона
 * @property array<array-key, mixed>|null $channel Данные канала
 * @property bool|null $active Признак активности
 * @property string|null $status Статус
 * @property array<array-key, mixed>|null $createdAt Время создания
 * @property array<array-key, mixed>|null $updatedAt Время обновления
 */
class TeletypeMoiSkladTemplate extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'id' => 'id',
        'title' => 'title',
        'body' => 'body',
        'channel' => 'channel',
        'active' => 'active',
        'status' => 'status',
        'createdAt' => 'createdAt',
        'updatedAt' => 'updatedAt',
    ];
}

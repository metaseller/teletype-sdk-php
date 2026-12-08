<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Заметка клиента
 *
 * @property string|null $id Внешний идентификатор
 * @property array<array-key, mixed>|null $operator Данные оператора
 * @property string|null $personId Идентификатор клиента
 * @property string|null $text Текст
 * @property string|null $createdAt Время создания
 */
class TeletypeNote extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'id' => 'id',
        'operator' => 'operator',
        'personId' => 'person_id',
        'text' => 'text',
        'createdAt' => 'created_at',
    ];
}

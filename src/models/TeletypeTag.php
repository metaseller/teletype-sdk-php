<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Тег проекта
 *
 * @property string|null $id Внешний идентификатор
 * @property string|null $tag Название тега
 * @property string|null $color Цвет
 * @property int|null $sortOrder Позиция тега в списке
 * @property string|null $projectId Идентификатор проекта
 * @property string|null $description Описание
 */
class TeletypeTag extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'id' => 'id',
        'tag' => 'tag',
        'color' => 'color',
        'sortOrder' => 'sortOrder',
        'projectId' => 'project_id',
        'description' => 'description',
    ];
}

<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Категория диалога
 *
 * @property string|null $id Внешний идентификатор
 * @property string|null $category Название категории
 * @property string|null $projectId Идентификатор проекта
 * @property string|null $description Описание
 */
class TeletypeAppealCategory extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'id' => 'id',
        'category' => 'category',
        'projectId' => 'projectId',
        'description' => 'description',
    ];
}

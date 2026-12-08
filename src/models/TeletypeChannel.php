<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Канал проекта
 *
 * @property string|null $id Идентификатор канала
 * @property string|null $name Название канала
 * @property string|null $type Тип канала
 * @property bool|null $active Признак активности
 * @property string|null $state Состояние канала
 * @property bool|null $supportsComplexMessages Поддержка составных сообщений
 * @property bool|null $supportsSlideshowMessages Поддержка слайдшоу
 * @property int|string|null $dialogCount Количество открытых диалогов
 * @property int|null $creationStep Этап создания
 * @property array<string, mixed>|null $source Данные источника канала
 *
 * @package Metaseller\TeletypeApp\models
 */
class TeletypeChannel extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'id' => 'id',
        'name' => 'name',
        'type' => 'type',
        'active' => 'active',
        'state' => 'state',
        'supportsComplexMessages' => 'supportsComplexMessages',
        'supportsSlideshowMessages' => 'supportsSlideshowMessages',
        'dialogCount' => 'dialogCount',
        'creationStep' => 'creationStep',
        'source' => 'source',
    ];
}

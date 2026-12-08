<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Группа операторов проекта
 *
 * @property string|null $id Идентификатор группы
 * @property string|null $name Название
 * @property string|null $description Описание
 * @property string|null $color Цвет
 * @property list<string>|null $operatorIds Идентификаторы участников
 * @property list<string>|null $supervisorIds Идентификаторы супервизоров
 * @property list<array{channelId: string, canViewOtherDialogs: bool}>|null $channels Каналы и права видимости
 * @property list<string>|null $directoryIds Каталоги шаблонов
 * @property int|null $tagsAccessMode Режим доступа к тегам
 * @property string|null $tagsAccessModeName Название режима доступа к тегам
 * @property list<string>|null $tagIds Идентификаторы тегов
 * @property int|null $appealCategoriesAccessMode Режим доступа к категориям
 * @property string|null $appealCategoriesAccessModeName Название режима доступа к категориям
 * @property list<string>|null $appealCategoryIds Идентификаторы категорий
 *
 * @package Metaseller\TeletypeApp\models
 */
class TeletypeGroup extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'id' => 'id',
        'name' => 'name',
        'description' => 'description',
        'color' => 'color',
        'operatorIds' => 'operatorIds',
        'supervisorIds' => 'supervisorIds',
        'channels' => 'channels',
        'directoryIds' => 'directoryIds',
        'tagsAccessMode' => 'tagsAccessMode',
        'tagsAccessModeName' => 'tagsAccessModeName',
        'tagIds' => 'tagIds',
        'appealCategoriesAccessMode' => 'appealCategoriesAccessMode',
        'appealCategoriesAccessModeName' => 'appealCategoriesAccessModeName',
        'appealCategoryIds' => 'appealCategoryIds',
    ];
}

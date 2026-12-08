<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Каталог шаблонов быстрых сообщений
 *
 * @property string|null $id Внешний идентификатор
 * @property string|null $name Имя
 * @property string|null $projectId Идентификатор проекта
 * @property string|null $description Описание
 * @property list<TeletypeTemplateMessage> $templates Шаблоны каталога
 */
class TeletypeTemplateDirectory extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'id' => 'id',
        'name' => 'name',
        'projectId' => 'projectId',
        'description' => 'description',
        'templates' => 'templates',
    ];

    /**
     * Получение моделей коллекции templates
     *
     * @return list<TeletypeTemplateMessage> Элементы коллекции
     */
    public function getTemplates(): array
    {
        return TeletypeTemplateMessage::instantiateArrayOfModels($this->getTeletypeServicesFactory(), $this->apiResponseAttributes['templates'] ?? []);
    }
}

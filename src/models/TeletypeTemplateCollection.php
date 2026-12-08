<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Шаблоны, сгруппированные по каталогам
 *
 * @property list<TeletypeTemplateDirectory> $directories Каталоги шаблонов
 * @property array<array-key, mixed>|null $withoutDirectories Шаблоны вне каталогов
 */
class TeletypeTemplateCollection extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'directories' => 'directories',
        'withoutDirectories' => 'withoutDirectories',
    ];

    /**
     * Получение моделей коллекции directories
     *
     * @return list<TeletypeTemplateDirectory> Элементы коллекции
     */
    public function getDirectories(): array
    {
        return TeletypeTemplateDirectory::instantiateArrayOfModels($this->getTeletypeServicesFactory(), $this->apiResponseAttributes['directories'] ?? []);
    }
}

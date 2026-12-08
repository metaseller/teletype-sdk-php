<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Страница клиентов
 *
 * @property int|null $currentPage Текущая страница
 * @property int|null $totalItems Количество элементов
 * @property int|null $totalPages Количество страниц
 * @property int|null $pageSize Размер страницы
 * @property list<TeletypeClient> $items Элементы страницы
 */
class TeletypeClientPage extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'currentPage' => 'currentPage',
        'totalItems' => 'totalItems',
        'totalPages' => 'totalPages',
        'pageSize' => 'pageSize',
        'items' => 'items',
    ];

    /**
     * Получение моделей коллекции items
     *
     * @return list<TeletypeClient> Элементы коллекции
     */
    public function getItems(): array
    {
        return TeletypeClient::instantiateArrayOfModels($this->getTeletypeServicesFactory(), $this->apiResponseAttributes['items'] ?? []);
    }
}

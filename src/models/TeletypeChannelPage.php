<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Страница каналов с метаданными пагинации
 *
 * @property int|null $currentPage Текущая страница
 * @property int|null $totalItems Количество каналов
 * @property int|null $totalPages Количество страниц
 * @property int|null $pageSize Размер страницы
 * @property list<TeletypeChannel> $items Каналы текущей страницы
 *
 * @package Metaseller\TeletypeApp\models
 */
class TeletypeChannelPage extends TeletypeModel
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
     * Получение моделей каналов текущей страницы
     *
     * @return list<TeletypeChannel> Каналы страницы
     */
    public function getItems(): array
    {
        return TeletypeChannel::instantiateArrayOfModels($this->getTeletypeServicesFactory(), $this->apiResponseAttributes['items'] ?? []);
    }
}

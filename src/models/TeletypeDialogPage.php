<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Страница диалогов
 *
 * @property int|null $currentPage Текущая страница
 * @property int|null $totalItems Количество элементов
 * @property int|null $totalPages Количество страниц
 * @property int|null $pageSize Размер страницы
 * @property list<TeletypeDialog> $items Элементы страницы
 * @property int|null $totalUnanswered Количество неотвеченных диалогов на странице
 */
class TeletypeDialogPage extends TeletypeModel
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
        'totalUnanswered' => 'totalUnanswered',
    ];

    /**
     * Получение моделей коллекции items
     *
     * @return list<TeletypeDialog> Элементы коллекции
     */
    public function getItems(): array
    {
        return TeletypeDialog::instantiateArrayOfModels($this->getTeletypeServicesFactory(), $this->apiResponseAttributes['items'] ?? []);
    }
}

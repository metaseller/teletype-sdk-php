<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\services;

use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\exceptions\TeletypeForbiddenException;
use Metaseller\TeletypeApp\models\TeletypeAppealCategory;

/**
 * Сервис категорий диалогов Public API
 */
class TeletypeAppealCategoryService extends TeletypeBaseService
{
    /**
     * Получение категорий диалогов
     *
     * @return list<TeletypeAppealCategory> Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getCategories(): array
    {
        $data = $this->request('appeal-categories/list', [], 'GET');

        return TeletypeAppealCategory::instantiateArrayOfModels($this->getTeletypeServices(), $data);
    }
}

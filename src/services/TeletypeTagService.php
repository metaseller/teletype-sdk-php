<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\services;

use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\exceptions\TeletypeForbiddenException;
use Metaseller\TeletypeApp\models\TeletypeTag;

/**
 * Сервис тегов проекта Public API
 */
class TeletypeTagService extends TeletypeBaseService
{
    /**
     * Получение тегов проекта
     *
     * @return list<TeletypeTag> Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getTags(): array
    {
        $data = $this->request('tag/list', [], 'GET');

        return TeletypeTag::instantiateArrayOfModels($this->getTeletypeServices(), $data);
    }
}

<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\services;

use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\exceptions\TeletypeForbiddenException;
use Metaseller\TeletypeApp\models\TeletypeTemplateCollection;
use Metaseller\TeletypeApp\models\TeletypeTemplateDirectory;

/**
 * Сервис шаблонов быстрых сообщений Public API
 */
class TeletypeTemplateMessageService extends TeletypeBaseService
{
    /**
     * Получение шаблонов с группировкой по каталогам
     *
     * @return TeletypeTemplateCollection Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getTemplates(): TeletypeTemplateCollection
    {
        $data = $this->request('template-message/list', [], 'GET');

        return TeletypeTemplateCollection::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Получение каталогов шаблонов
     *
     * @return list<TeletypeTemplateDirectory> Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getDirectories(): array
    {
        $data = $this->request('template-message/directories', [], 'GET');

        return TeletypeTemplateDirectory::instantiateArrayOfModels($this->getTeletypeServices(), $data);
    }
}

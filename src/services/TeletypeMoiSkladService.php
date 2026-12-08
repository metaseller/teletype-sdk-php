<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\services;

use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\exceptions\TeletypeForbiddenException;
use Metaseller\TeletypeApp\models\TeletypeMoiSkladTemplate;

/**
 * Сервис шаблонов интеграции МойСклад Public API
 */
class TeletypeMoiSkladService extends TeletypeBaseService
{
    /**
     * Получение шаблонов интеграции
     *
     * @return list<TeletypeMoiSkladTemplate> Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getTemplates(): array
    {
        $data = $this->request('moi-sklad/view-templates', [], 'GET');

        return TeletypeMoiSkladTemplate::instantiateArrayOfModels($this->getTeletypeServices(), $data);
    }

    /**
     * Создание шаблона интеграции
     *
     * @param array<string, mixed> $attributes Поля title, body, target_channel, active, status
     *
     * @return TeletypeMoiSkladTemplate Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function createTemplate(array $attributes): TeletypeMoiSkladTemplate
    {
        $data = $this->request('moi-sklad/create-template', $attributes, 'POST');

        return TeletypeMoiSkladTemplate::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Обновление шаблона интеграции
     *
     * @param string $template_id Внешний идентификатор template_id
     * @param array<string, mixed> $attributes Поля title, body, target_channel, active, status
     *
     * @return TeletypeMoiSkladTemplate Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function updateTemplate(string $template_id, array $attributes): TeletypeMoiSkladTemplate
    {
        $data = $this->request('moi-sklad/update-template/' . rawurlencode($template_id), $attributes, 'POST');

        return TeletypeMoiSkladTemplate::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Удаление шаблона интеграции
     *
     * @param string $template_id Внешний идентификатор template_id
     *
     * @return bool Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function deleteTemplate(string $template_id): bool
    {
        return $this->request('moi-sklad/delete-template/' . rawurlencode($template_id), [], 'GET');
    }
}

<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\services;

use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\exceptions\TeletypeForbiddenException;
use Metaseller\TeletypeApp\models\TeletypeJoinposterTemplate;

/**
 * Сервис шаблонов интеграции Joinposter Public API
 */
class TeletypeJoinposterService extends TeletypeBaseService
{
    /**
     * Получение шаблонов интеграции
     *
     * @return list<TeletypeJoinposterTemplate> Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getTemplates(): array
    {
        $data = $this->request('joinposter/view-templates', [], 'GET');

        return TeletypeJoinposterTemplate::instantiateArrayOfModels($this->getTeletypeServices(), $data);
    }

    /**
     * Создание шаблона интеграции
     *
     * @param array<string, mixed> $attributes Поля title, body, target_channel, active, object, event
     *
     * @return TeletypeJoinposterTemplate Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function createTemplate(array $attributes): TeletypeJoinposterTemplate
    {
        $data = $this->request('joinposter/create-template', $attributes, 'POST');

        return TeletypeJoinposterTemplate::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Обновление шаблона интеграции
     *
     * @param string $template_id Внешний идентификатор template_id
     * @param array<string, mixed> $attributes Поля title, body, target_channel, active, object, event
     *
     * @return TeletypeJoinposterTemplate Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function updateTemplate(string $template_id, array $attributes): TeletypeJoinposterTemplate
    {
        $data = $this->request('joinposter/update-template/' . rawurlencode($template_id), $attributes, 'POST');

        return TeletypeJoinposterTemplate::instantiateModel($this->getTeletypeServices(), $data);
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
        return $this->request('joinposter/delete-template/' . rawurlencode($template_id), [], 'GET');
    }
}

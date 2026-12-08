<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Состояние Public API проекта
 *
 * @property string|null $projectId Идентификатор проекта
 * @property string|null $webhookUrl Адрес получателя вебхуков
 * @property list<string>|null $activeWebhooks Активные события
 * @property int|null $webhookErrorsCount Количество ошибок доставки
 *
 * @package Metaseller\TeletypeApp\models
 */
class TeletypeProjectApiStatus extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'projectId' => 'projectId',
        'webhookUrl' => 'webhookUrl',
        'activeWebhooks' => 'activeWebhooks',
        'webhookErrorsCount' => 'webhookErrorsCount',
    ];
}

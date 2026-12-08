<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Последний диалог клиента
 *
 * @property string|null $id Внешний идентификатор
 * @property string|false|null $sessionId Идентификатор сессии
 * @property string|false|null $url URL диалога
 */
class TeletypeLastDialog extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'id' => 'id',
        'sessionId' => 'sessionId',
        'url' => 'url',
    ];
}

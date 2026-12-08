<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Результат отправки сообщения
 *
 * @property list<string>|null $ids Идентификаторы созданных сообщений
 */
class TeletypeMessageSendResult extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'ids' => 'ids',
    ];
}

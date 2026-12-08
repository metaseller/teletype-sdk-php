<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Результат отправки шаблона WhatsApp Edna
 *
 * @property list<string>|null $ids Идентификаторы созданных сообщений
 */
class TeletypeTemplateSendResult extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'ids' => 'ids',
    ];
}

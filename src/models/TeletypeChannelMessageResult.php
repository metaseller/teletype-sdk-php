<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Результат отправки сообщения через канал
 *
 * @property TeletypeDialogReference $dialog Диалог отправки
 * @property list<string>|null $messages Идентификаторы созданных сообщений
 *
 * @package Metaseller\TeletypeApp\models
 */
class TeletypeChannelMessageResult extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'dialog' => 'dialog',
        'messages' => 'messages',
    ];

    /**
     * Получение ссылки на диалог отправки
     *
     * @return TeletypeDialogReference Диалог отправки
     */
    public function getDialog(): TeletypeDialogReference
    {
        return TeletypeDialogReference::instantiateModel($this->getTeletypeServicesFactory(), $this->apiResponseAttributes['dialog'] ?? []);
    }
}

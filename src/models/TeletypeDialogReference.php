<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Идентификатор и ссылка созданного диалога
 *
 * @property string|null $id Идентификатор диалога
 * @property string|null $url Ссылка на диалог
 *
 * @package Metaseller\TeletypeApp\models
 */
class TeletypeDialogReference extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'id' => 'id',
        'url' => 'url',
    ];
}

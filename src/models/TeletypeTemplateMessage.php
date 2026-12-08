<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Шаблон быстрого сообщения
 *
 * @property string|null $id Внешний идентификатор
 * @property string|null $key Ключ поиска шаблона
 * @property string|null $message Текст шаблона
 * @property string|null $directoryId Идентификатор каталога
 * @property int|null $type Тип
 * @property string|null $typeName Название типа
 * @property int|null $content Тип содержимого
 * @property string|null $contentName Название типа содержимого
 * @property string|null $forChannel Целевой канал
 * @property bool|null $isExtended Признак расширенного шаблона
 * @property array<array-key, mixed>|null $templateSource Источник шаблона
 * @property array<array-key, mixed>|null $complex Части составного сообщения
 */
class TeletypeTemplateMessage extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'id' => 'id',
        'key' => 'key',
        'message' => 'message',
        'directoryId' => 'directoryId',
        'type' => 'type',
        'typeName' => 'typeName',
        'content' => 'content',
        'contentName' => 'contentName',
        'forChannel' => 'forChannel',
        'isExtended' => 'isExtended',
        'templateSource' => 'templateSource',
        'complex' => 'complex',
    ];
}

<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Клиент Public API
 *
 * @property string|null $id Внешний идентификатор
 * @property bool|null $isOnline Признак присутствия онлайн
 * @property array<array-key, mixed>|null $lastOnlineAt Время последнего присутствия
 * @property bool|null $phoneIsLocked Запрет изменения телефона
 * @property bool|null $emailIsLocked Запрет изменения email
 * @property bool|null $banned Признак блокировки
 * @property mixed $averageRate Средняя оценка
 * @property array<array-key, mixed>|null $firstMessageAt Время первого сообщения
 * @property array<array-key, mixed>|null $lastMessageAt Время последнего сообщения
 * @property string|null $name Имя
 * @property string|null $avatar URL аватара
 * @property string|null $avatarOriginal URL исходного аватара
 * @property string|null $color Цвет
 * @property string|null $animal Значок клиента
 * @property string|null $phone Телефон
 * @property string|null $email Email
 * @property string|null $location Местоположение
 * @property string|null $language Язык
 * @property string|null $timezone Часовой пояс
 * @property string|null $userAgent Браузер
 * @property string|null $userAgentVersion Версия браузера
 * @property string|null $devicePlatform Операционная система
 * @property string|null $devicePlatformVersion Версия операционной системы
 * @property string|null $date Поле date профиля
 * @property int|null $gender Пол
 * @property string|null $device Устройство
 * @property string|null $ip IP-адрес
 * @property string|null $responsibleClient Идентификатор ответственного оператора
 * @property array<array-key, mixed>|null $vk Профиль VK
 * @property array<array-key, mixed>|null $tags Идентификаторы тегов
 * @property array<array-key, mixed>|null $instagram Профиль Instagram
 * @property array<array-key, mixed>|null $telegram Профиль Telegram
 * @property array<array-key, mixed>|null $telegramBot Профиль Telegram Bot
 * @property array<array-key, mixed>|null $amo Ссылка AmoCRM
 * @property array<array-key, mixed>|null $notes Заметки
 * @property array<array-key, mixed>|null $pagesHistory История страниц
 * @property array<array-key, mixed>|null $appealsHistory История диалогов
 * @property array<array-key, mixed>|null $info Дополнительные сведения
 * @property array<array-key, mixed>|null $crmLinks Ссылки CRM
 * @property array<array-key, mixed>|null $customFields Значения кастомных полей
 */
class TeletypeClient extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'id' => 'id',
        'isOnline' => 'isOnline',
        'lastOnlineAt' => 'lastOnlineAt',
        'phoneIsLocked' => 'phoneIsLocked',
        'emailIsLocked' => 'emailIsLocked',
        'banned' => 'banned',
        'averageRate' => 'averageRate',
        'firstMessageAt' => 'firstMessageAt',
        'lastMessageAt' => 'lastMessageAt',
        'name' => 'name',
        'avatar' => 'avatar',
        'avatarOriginal' => 'avatarOriginal',
        'color' => 'color',
        'animal' => 'animal',
        'phone' => 'phone',
        'email' => 'email',
        'location' => 'location',
        'language' => 'language',
        'timezone' => 'timezone',
        'userAgent' => 'userAgent',
        'userAgentVersion' => 'userAgentVersion',
        'devicePlatform' => 'devicePlatform',
        'devicePlatformVersion' => 'devicePlatformVersion',
        'date' => 'date',
        'gender' => 'gender',
        'device' => 'device',
        'ip' => 'ip',
        'responsibleClient' => 'responsibleClient',
        'vk' => 'vk',
        'tags' => 'tags',
        'instagram' => 'instagram',
        'telegram' => 'telegram',
        'telegramBot' => 'telegram_bot',
        'amo' => 'amo',
        'notes' => 'notes',
        'pagesHistory' => 'pagesHistory',
        'appealsHistory' => 'appealsHistory',
        'info' => 'info',
        'crmLinks' => 'crmLinks',
        'customFields' => 'customFields',
    ];
}

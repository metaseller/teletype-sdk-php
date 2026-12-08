<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Модель данных оператора Teletype App
 *
 * @property string|null $id Идентификатор оператора
 * @property string|null $email Email оператора
 * @property int|null $status Статус оператора
 * @property string|null $name Имя оператора
 * @property string|null $lastName Фамилия оператора
 * @property string|null $timezone Временная зона оператора
 * @property string|null $language Язык оператора
 * @property list<string>|null $roles Массив ролей оператора
 *
 * @package Metaseller\TeletypeApp
 */
class TeletypeOperator extends TeletypeModel
{
    /**
     * @var string Имя роли "Владелец проекта"
     */
    public const string ROLE_OWNER = 'owner';

    /**
     * @var string Имя роли "Оператор"
     */
    public const string ROLE_OPERATOR = 'operator';

    /**
     * @var string Имя роли "Администратор системы / Заместитель владельца проекта"
     */
    public const string ROLE_ADMIN = 'admin';

    /**
     * @var string Имя роли "Помощник владельца проекта"
     */
    public const string ROLE_HELPER = 'helper';

    /**
     * @var int Статус оператора "Ожидает подтверждения"
     */
    public const int STATUS_WAIT_TO_CONFIRM = 10;

    /**
     * @var int Статус оператора "В процессе заполнения профиля"
     */
    public const int STATUS_SETUP = 15;

    /**
     * @var int Статус оператора "Доступен"
     */
    public const int STATUS_AVAILABLE = 20;

    /**
     * @var int Статус оператора "Занят"
     */
    public const int STATUS_BUSY = 30;

    /**
     * @var int Статус оператора "Скрыт"
     */
    public const int STATUS_HIDDEN = 40;

    /**
     * @var int Статус оператора "Удален из проекта"
     */
    public const int STATUS_LOCKED = 50;

    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'id' => 'id',
        'email' => 'email',
        'status' => 'status',
        'name' => 'name',
        'lastName' => 'last_name',
        'timezone' => 'timezone',
        'language' => 'language',
        'roles' => 'roles',
    ];
}

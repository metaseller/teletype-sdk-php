<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Тариф и оплаченные опции проекта
 *
 * @property array<string, mixed>|null $project Данные проекта
 * @property bool|null $active Признак активности
 * @property bool|null $paid Признак оплаченности
 * @property int|null $dailyPayment Суточный платёж
 * @property int|null $dailyPaymentByPrice Суточный платёж по прайсу
 * @property array<string, mixed>|null $balance Структура доступных средств
 * @property int|null $promoDaysGranted Дни пробного периода
 * @property int|null $promoDaysRemain Остаток пробного периода
 * @property array<string, mixed>|null $promoEndDate Дата окончания пробного периода
 * @property array|null $packagePrice Доступные пакеты
 * @property array|null $options Тарифные опции
 * @property array|null $packages Оплаченные пакеты
 * @property bool|null $autopayEnabled Признак автоплатежа
 * @property int|null $autopayBalance Порог автоплатежа
 * @property int|null $autopayAmount Сумма автоплатежа
 * @property string|null $cardNumber Маскированный номер карты
 * @property string|null $cardType Тип карты
 * @property array|null $paidEntities Оплаченные сущности
 * @property int|float|null $promisedPayment Обещанный платёж
 *
 * @package Metaseller\TeletypeApp\models
 */
class TeletypeProjectTariff extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'project' => 'project',
        'active' => 'active',
        'paid' => 'paid',
        'dailyPayment' => 'dailyPayment',
        'dailyPaymentByPrice' => 'dailyPaymentByPrice',
        'balance' => 'balance',
        'promoDaysGranted' => 'promoDaysGranted',
        'promoDaysRemain' => 'promoDaysRemain',
        'promoEndDate' => 'promoEndDate',
        'packagePrice' => 'packagePrice',
        'options' => 'options',
        'packages' => 'packages',
        'autopayEnabled' => 'autopayEnabled',
        'autopayBalance' => 'autopayBalance',
        'autopayAmount' => 'autopayAmount',
        'cardNumber' => 'cardNumber',
        'cardType' => 'cardType',
        'paidEntities' => 'paidEntities',
        'promisedPayment' => 'promisedPayment',
    ];
}

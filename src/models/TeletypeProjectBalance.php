<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

/**
 * Баланс проекта
 *
 * @property int|float|null $balance Баланс в копейках
 * @property int|null $promoDaysRemain Остаток пробного периода
 * @property string|null $promoEndDate Дата окончания пробного периода
 * @property string|null $paidUntilDate Дата оплаченности
 * @property int|float|null $promisedPayment Обещанный платёж
 *
 * @package Metaseller\TeletypeApp\models
 */
class TeletypeProjectBalance extends TeletypeModel
{
    /**
     * @inheritDoc
     */
    protected const array API_ATTRIBUTES_MAPPING = [
        'balance' => 'balance',
        'promoDaysRemain' => 'promoDaysRemain',
        'promoEndDate' => 'promoEndDate',
        'paidUntilDate' => 'paidUntilDate',
        'promisedPayment' => 'promisedPayment',
    ];
}

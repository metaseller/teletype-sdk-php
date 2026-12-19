<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\services;

use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestBaseException;
use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\exceptions\TeletypeForbiddenException;
use Metaseller\TeletypeApp\exceptions\TeletypeLibraryException;
use Metaseller\TeletypeApp\models\TeletypeOperator;
use Metaseller\TeletypeApp\models\TeletypeProject;
use Metaseller\TeletypeApp\models\TeletypeProjectApiStatus;
use Metaseller\TeletypeApp\models\TeletypeProjectBalance;
use Metaseller\TeletypeApp\models\TeletypeProjectTariff;

/**
 * Модель сервиса работы с проектами Teletype App API
 *
 * @package Metaseller\TeletypeApp
 */
class TeletypeProjectService extends TeletypeBaseService
{
    /**
     * @var list<TeletypeOperator> Закешированное значение массива операторов проекта
     */
    protected array $operators = [];

    /**
     * @var string|null Ключ кэша операторов для текущего адреса API и параметров авторизации
     */
    protected ?string $operatorsCacheKey = null;

    /**
     * Метод получения экземпляра проекта
     *
     * @return TeletypeProject Экземпляр проекта
     *
     * @throws TeletypeBadRequestBaseException
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     * @throws TeletypeLibraryException
     */
    public function getProject(): TeletypeProject
    {
        $project_data = $this->request('project/details', [], 'GET');

        return TeletypeProject::instantiateModel($this->getTeletypeServices(), $project_data);
    }

    /**
     * Метод получения операторов проекта
     *
     * @param bool $refresh Признак принудительного обновления кэша
     *
     * @return list<TeletypeOperator> Массив экземпляров операторов
     *
     * @throws TeletypeBadRequestBaseException
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     * @throws TeletypeLibraryException
     */
    public function getOperators(bool $refresh = false): array
    {
        $connection = $this->getTeletypeServices()->getClientConnection();
        $cache_key = hash('sha256', serialize([
            $connection->getApiBaseUrl(),
            $connection->getApiToken(),
            $connection->getClientOptions()[CURLOPT_HTTPHEADER] ?? [],
        ]));

        if (!$refresh && $this->operators && $this->operatorsCacheKey === $cache_key) {
            return $this->operators;
        }

        $operators_data = $this->request('project/operators', [], 'GET');

        $this->operators = TeletypeOperator::instantiateArrayOfModels($this->getTeletypeServices(), $operators_data);
        $this->operatorsCacheKey = $cache_key;

        return $this->operators;
    }

    /**
     * Получение баланса проекта
     *
     * @return TeletypeProjectBalance Баланс, дата оплаченности, остаток пробного периода и обещанный платёж
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getBalance(): TeletypeProjectBalance
    {
        $data = $this->request('project/balance', [], 'GET');

        return TeletypeProjectBalance::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Получение состояния Public API
     *
     * @return TeletypeProjectApiStatus URL вебхуков, активные подписки и количество ошибок доставки
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getApiStatus(): TeletypeProjectApiStatus
    {
        $data = $this->request('project/api-status', [], 'GET');

        return TeletypeProjectApiStatus::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Получение тарифа и оплаченных опций
     *
     * @return TeletypeProjectTariff Тариф, тарифные опции, пакеты и параметры автоплатежа
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getTariff(): TeletypeProjectTariff
    {
        $data = $this->request('project/tariff', [], 'GET');

        return TeletypeProjectTariff::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Обновление URL и подписок вебхуков; пустые значения отключают доставку
     *
     * @param string $api_webhook URL получателя или пустая строка для отключения
     * @param list<string> $active_webhooks Имена событий; пустой список снимает все подписки
     *
     * @return bool Признак сохранения
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function updatePublicApi(string $api_webhook, array $active_webhooks = []): bool
    {
        return $this->request('project/update-public-api', [
            'api_webhook' => $api_webhook,
            'active_webhooks' => $active_webhooks ?: '',
        ]);
    }
}

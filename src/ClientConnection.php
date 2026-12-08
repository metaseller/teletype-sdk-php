<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp;

/**
 * Модель получения настроек соединения с API сервиса Teletype App
 *
 * @package Metaseller\TeletypeApp
 */
class ClientConnection
{
    /**
     * @var string X-App-Name запросов по умолчанию
     *
     * Передается в header запросов необязательным параметром
     */
    public const string DEFAULT_APP_NAME = 'metaseller.teletype-api-php';

    /**
     * @var string Базовый URL для построения адреса эндпоинтов Teletype App Public API
     *
     * @see https://teletype.app/help/api/#section/Obshaya-informaciya
     */
    public const string TELETYPE_APP_API_ENDPOINT = 'https://api.teletype.app/public/api/v1';

    /**
     * @var int Таймаут установки соединения по умолчанию в секундах
     *
     * CURLOPT_CONNECTTIMEOUT
     */
    public const int TELETYPE_APP_API_DEFAULT_CONNECT_TIMEOUT = 5;

    /**
     * @var int Общий таймаут выполнения запроса по умолчанию в секундах
     *
     * CURLOPT_TIMEOUT
     */
    public const int TELETYPE_APP_API_DEFAULT_TIMEOUT = 10;

    /**
     * @var string Базовый URL для построения адреса эндпоинтов Teletype App Public API
     *
     * По умолчанию равен {@link ClientConnection::TELETYPE_APP_API_ENDPOINT}
     */
    protected string $apiBaseUrl = self::TELETYPE_APP_API_ENDPOINT;

    /**
     * @var string|null Токен доступа к API Teletype App
     */
    protected ?string $apiToken = null;

    /**
     * @var string|null Передаваемое AppName запросов
     */
    protected ?string $appName = self::DEFAULT_APP_NAME;

    /**
     * @var array<int, mixed> Массив опций для Curl Transfer
     *
     * @see https://www.php.net/manual/en/function.curl-setopt.php
     */
    protected array $curlOptions = [];

    /**
     * Конструктор класса
     */
    public function __construct()
    {
        $this->correctionDefaultClientOptions();
    }

    /**
     * Метод-сеттер параметра {@link ClientConnection::$apiBaseUrl}
     *
     * @param string $base_url Базовый URL для построения адреса эндпоинтов Teletype App Public API
     *
     * @return $this Текущий экземпляр
     */
    public function setApiBaseUrl(string $base_url): static
    {
        $this->apiBaseUrl = $base_url;

        return $this;
    }

    /**
     * Метод-геттер параметра {@link ClientConnection::$apiBaseUrl}
     *
     * @return string Базовый URL для построения адреса эндпоинтов Teletype App Public API
     */
    public function getApiBaseUrl(): string
    {
        return (string) $this->apiBaseUrl;
    }

    /**
     * Метод-сеттер параметра {@link ClientConnection::$apiToken}
     *
     * Токен доступа к API Teletype App вы можете получить в настройках своего личного кабинета {@link https://panel.teletype.app}
     *
     * @param string $api_token Токен доступа к API Teletype App
     *
     * @return $this Текущий экземпляр
     */
    public function setApiToken(string $api_token): static
    {
        $this->apiToken = $api_token;

        return $this;
    }

    /**
     * Метод-геттер параметра {@link ClientConnection::$apiToken}
     *
     * @return string Токен доступа к API Teletype App
     */
    public function getApiToken(): string
    {
        return (string) $this->apiToken;
    }

    /**
     * Установка значений опций соединения с сервисом Teletype App API по умолчанию
     *
     * @return $this Текущий экземпляр
     */
    public function correctionDefaultClientOptions(): static
    {
        $this->curlOptions[CURLOPT_CONNECTTIMEOUT] = $this->curlOptions[CURLOPT_CONNECTTIMEOUT] ?? static::TELETYPE_APP_API_DEFAULT_CONNECT_TIMEOUT;
        $this->curlOptions[CURLOPT_TIMEOUT] = $this->curlOptions[CURLOPT_TIMEOUT] ?? static::TELETYPE_APP_API_DEFAULT_TIMEOUT;
        $this->curlOptions[CURLOPT_SSL_VERIFYPEER] = $this->curlOptions[CURLOPT_SSL_VERIFYPEER] ?? true;
        $this->curlOptions[CURLOPT_SSL_VERIFYHOST] = $this->curlOptions[CURLOPT_SSL_VERIFYHOST] ?? 2;
        $this->curlOptions[CURLOPT_VERBOSE] = $this->curlOptions[CURLOPT_VERBOSE] ?? 0;

        $this->curlOptions[CURLOPT_RETURNTRANSFER] = 1;

        unset($this->curlOptions[CURLOPT_URL]);
        unset($this->curlOptions[CURLOPT_CUSTOMREQUEST]);

        return $this;
    }

    /**
     * Метод установки пользовательских опций соединения с сервисом Teletype App API
     *
     * @param array<int, mixed> $user_options Массив пользовательских настроек для Curl Transfer
     *
     * @return $this Текущий экземпляр
     */
    public function setClientOptions(array $user_options = []): static
    {
        $this->curlOptions = $user_options;
        $this->correctionDefaultClientOptions();

        return $this;
    }

    /**
     * Метод частичного обновления опций соединения с сервисом Teletype App API
     *
     * @param array<int, mixed> $user_options Массив пользовательских настроек для Curl Transfer
     *
     * @return $this Текущий экземпляр
     */
    public function updateClientOptions(array $user_options = []): static
    {
        $this->setClientOptions(array_replace($this->curlOptions, $user_options));

        return $this;
    }

    /**
     * Метод получения опций соединения с сервисом Teletype App API
     *
     * @return array<int, mixed> Массив опций соединения с сервисом Teletype App API
     */
    public function getClientOptions(): array
    {
        return $this->curlOptions;
    }

    /**
     * Метод-сеттер значения {@link ClientConnection::$appName}
     *
     * @param string $app_name X-App-Name для запросов к Teletype App API
     *
     * @return $this Текущий экземпляр модели
     */
    public function setAppName(string $app_name): static
    {
        $this->appName = $app_name;

        return $this;
    }

    /**
     * Метод-геттер значения {@link ClientConnection::$appName}
     *
     * @return string X-App-Name для запросов к Teletype App API
     */
    public function getAppName(): string
    {
        return (string) $this->appName;
    }
}

<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\services;

use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestBaseException;
use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\exceptions\TeletypeForbiddenException;
use Metaseller\TeletypeApp\exceptions\TeletypeLibraryException;
use Metaseller\TeletypeApp\TeletypeServices;
use Throwable;

/**
 * Абстрактный класс сервиса Teletype App API
 *
 * @package Metaseller\TeletypeApp
 */
abstract class TeletypeBaseService
{
    /**
     * @var list<string> Массив допустимых типов API запросов
     */
    protected const array ALLOWED_REQUEST_TYPES = [
        'POST',
        'GET',
    ];

    /**
     * @var int Максимальная длина ответа, фиксируемая в логе
     */
    protected const int MAX_CONTENT_LENGTH_IN_EXCEPTION = 2048;

    /**
     * @var TeletypeServices|null Фабрика доступа к сервисам Teletype App API
     */
    protected ?TeletypeServices $teletypeServicesFactory = null;

    /**
     * Конструктор класса
     *
     * @param TeletypeServices $teletype_services_factory Фабрика доступа к сервисам Teletype App API
     */
    public function __construct(TeletypeServices $teletype_services_factory)
    {
        $this->teletypeServicesFactory = $teletype_services_factory;
    }

    /**
     * Метод для осуществления запросов к API Teletype App
     *
     * @param string $method Вызываемый метод API
     * @param array<string, mixed> $data Данные запроса. По умолчанию равно <code>[]</code>
     * @param string $type Метод запроса. По умолчанию равно <code>POST</code>
     * @param bool $response_decode Признак необходимости декодировать ответ функцией json_decode. По умолчанию равно <code>true</code>
     * @param bool $raise Признак необходимости генерации исключения в случае возникновения ошибки. По умолчанию равно <code>true</code>
     *
     * @return mixed Данные из ответа API, сырой ответ или null при подавленной ошибке
     *
     * @throws TeletypeBadRequestBaseException
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function request(string $method, array $data = [], string $type = 'POST', bool $response_decode = true, bool $raise = true): mixed
    {
        $type = mb_strtoupper(trim($type));

        if (!in_array($type, static::ALLOWED_REQUEST_TYPES, true)) {
            throw new TeletypeBadRequestBaseException('Unsupported request type ' . $type);
        }

        $client_connection = $this->teletypeServicesFactory->getClientConnection();

        if (!$api_token = $client_connection->getApiToken()) {
            throw new TeletypeForbiddenException('Please setup API token properly');
        }

        if (!$base_url = $client_connection->getApiBaseUrl()) {
            throw new TeletypeForbiddenException('Please setup API base url properly');
        }

        $request_url_params = ($type === 'GET') ? $data : [];
        $request_url_params['token'] = $api_token;

        $request_url = $base_url . '/' . $method . '?' . http_build_query($request_url_params);

        $request_header = [];

        if ($app_name = $client_connection->getAppName()) {
            $request_header[] = 'X-App-Name: ' . $app_name;
        }

        $request_post_fields = [];

        if ($type === 'POST') {
            $request_post_fields = $this->preparePostFields($data);
            $request_header[] = $request_post_fields
                ? 'Content-Type: multipart/form-data'
                : 'Content-Type: application/x-www-form-urlencoded';
        }

        $request_exception_base_error_message = 'Error on calling function "' . $method . '"';
        $request_exception = new TeletypeBadRequestExceptionWithContext($request_exception_base_error_message);
        // Авторизационный token передаётся серверу, но не сохраняется в диагностике.
        $request_payload = $data;
        unset($request_payload['token']);
        $request_exception->setRequestPayload($request_payload);

        try {
            $request_time = microtime(true);

            $ch = curl_init();

            curl_setopt_array($ch, $client_connection->getClientOptions());
            curl_setopt($ch, CURLOPT_URL, $request_url);

            if ($type === 'POST') {
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $request_post_fields ?: '');
            }

            if ($request_header) {
                curl_setopt($ch, CURLOPT_HTTPHEADER, $request_header);
            }

            $response = curl_exec($ch);

            $request_time = microtime(true) - $request_time;
            $request_exception->setResponseTime($request_time);

            $response_http_code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $request_exception->setResponseHttpStatusCode($response_http_code);

            $response_content = (string) $response;
            $response_content_to_log = mb_strlen($response_content) <= static::MAX_CONTENT_LENGTH_IN_EXCEPTION ? $response_content : mb_substr($response_content, 0, static::MAX_CONTENT_LENGTH_IN_EXCEPTION) . '...';
            $request_exception->setResponseContent($response_content_to_log);

            $decoded_response = $response_decode ? json_decode($response_content, true) : null;

            if (is_array($decoded_response) && array_key_exists('success', $decoded_response) && !(bool) $decoded_response['success']) {
                $errors = $decoded_response['errors'] ?? [];
                $errors = is_array($errors) ? array_values(array_filter($errors, 'is_array')) : [];
                $legacy_error = $decoded_response['error'] ?? [];
                $error = $errors ? $errors[array_key_last($errors)] : (is_array($legacy_error) ? $legacy_error : []);
                $error_code = $error['code'] ?? null;
                $error_message = $error['message'] ?? null;
                $error_type = $decoded_response['errorsType'] ?? null;

                $request_exception->setErrors($errors);
                $request_exception->setErrorCode(is_scalar($error_code) ? (string) $error_code : null);
                $request_exception->setErrorMessage(is_string($error_message) ? $error_message : null);
                $request_exception->setErrorText($request_exception->getErrorMessage() ?? 'Teletype api call error');
                $request_exception->setErrorType(is_string($error_type) ? $error_type : null);

                throw $request_exception;
            }

            if ($response_http_code !== 200) {
                $request_exception->setErrorText('Bad instance http response status');

                throw $request_exception;
            }

            if ($response_decode) {
                if (!is_array($decoded_response) || !array_key_exists('success', $decoded_response)) {
                    $request_exception->setErrorText('Bad instance response body. Invalid API response');

                    throw $request_exception;
                }

                $response_content = $decoded_response['data'] ?? [];
            }

            return $response_content;
        } catch (Throwable $e) {
            if ($raise) {
                if ($e !== $request_exception) {
                    $request_exception->setErrorText('Error connecting with Teletype App API');
                }

                throw $request_exception;
            }

            return null;
        }
    }

    /**
     * Метод получения текущей фабрики доступа к сервисам Teletype App API
     *
     * @return TeletypeServices Фабрика доступа к сервисам Teletype App API
     *
     * @throws TeletypeLibraryException
     */
    public function getTeletypeServices(): TeletypeServices
    {
        if (!$this->teletypeServicesFactory) {
            throw new TeletypeLibraryException('Teletype service is not configured');
        }

        return $this->teletypeServicesFactory;
    }

    /**
     * Метод создания экземпляра сервиса
     *
     * @param TeletypeServices $teletype_services_factory Фабрика доступа к сервисам Teletype App API
     *
     * @return static Текущий экземпляр Фабрики клиентов
     */
    public static function create(TeletypeServices $teletype_services_factory): static
    {
        return new static($teletype_services_factory);
    }

    /**
     * Подготовка вложенных полей multipart с сохранением файлов и логических значений
     *
     * @param array<string, mixed> $data Поля запроса
     * @param string $prefix Префикс вложенного поля
     *
     * @return array<string, mixed> Плоские поля с PHP-совместимыми именами
     */
    protected function preparePostFields(array $data, string $prefix = ''): array
    {
        $fields = [];

        foreach ($data as $key => $value) {
            $name = $prefix === '' ? (string) $key : $prefix . '[' . $key . ']';

            if (is_array($value)) {
                $fields = array_replace($fields, $this->preparePostFields($value, $name));
            } else {
                $fields[$name] = is_bool($value) ? (int) $value : $value;
            }
        }

        return $fields;
    }
}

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
     * @var list<string> Пути методов с телом application/x-www-form-urlencoded без параметров пути
     */
    protected const array URLENCODED_METHODS = [
        'project/update-public-api',
        'client/add-tag',
        'client/remove-tag',
        'client/update',
        'client/set-custom-fields',
        'client/create-note',
        'dialog/set-operator',
        'whatsapp-edna/send-template',
        'joinposter/create-template',
        'joinposter/update-template',
        'moi-sklad/create-template',
        'moi-sklad/update-template',
    ];

    /**
     * @var int Максимальная длина тела ответа (в символах), сохраняемая в контексте исключения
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
            $route = implode('/', array_slice(explode('/', $method, 3), 0, 2));

            if (!$request_post_fields || in_array($route, static::URLENCODED_METHODS, true)) {
                $request_post_fields = http_build_query($request_post_fields, '', '&');
                $request_header[] = 'Content-Type: application/x-www-form-urlencoded';
            } else {
                $request_header[] = 'Content-Type: multipart/form-data';
            }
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
                curl_setopt($ch, CURLOPT_POSTFIELDS, $request_post_fields);
            }

            $client_options = $client_connection->getClientOptions();
            $request_header = $this->mergeRequestHeaders($client_options[CURLOPT_HTTPHEADER] ?? [], $request_header);

            if ($request_header) {
                curl_setopt($ch, CURLOPT_HTTPHEADER, $request_header);
            }

            $response_headers = [];
            $user_header_function = $client_options[CURLOPT_HEADERFUNCTION] ?? null;

            curl_setopt($ch, CURLOPT_HEADERFUNCTION, static function ($curl_handle, string $header_line) use (&$response_headers, $user_header_function): int {
                if (is_callable($user_header_function)) {
                    $user_header_function($curl_handle, $header_line);
                }

                // Новая строка статуса (редирект, 100 Continue) начинает новый набор заголовков
                if (str_starts_with($header_line, 'HTTP/')) {
                    $response_headers = [];
                } elseif (str_contains($header_line, ':')) {
                    [$header_name, $header_value] = explode(':', $header_line, 2);
                    $response_headers[mb_strtolower(trim($header_name))] = trim($header_value);
                }

                return strlen($header_line);
            });

            $response = curl_exec($ch);

            $request_exception->setRateLimitLimit($this->parseIntHeader($response_headers, 'x-rate-limit-limit'));
            $request_exception->setRateLimitRemaining($this->parseIntHeader($response_headers, 'x-rate-limit-remaining'));
            $request_exception->setRateLimitReset($this->parseIntHeader($response_headers, 'x-rate-limit-reset'));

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
     * @return static Новый экземпляр сервиса
     */
    public static function create(TeletypeServices $teletype_services_factory): static
    {
        return new static($teletype_services_factory);
    }

    /**
     * Объединение пользовательских заголовков из CURLOPT_HTTPHEADER с заголовками SDK
     *
     * Заголовки SDK (X-App-Name, Content-Type) имеют приоритет: одноимённые пользовательские заголовки
     * отбрасываются без учёта регистра имени, остальные сохраняются в исходном порядке.
     *
     * @param mixed $user_headers Значение CURLOPT_HTTPHEADER из настроек соединения
     * @param list<string> $sdk_headers Заголовки, формируемые SDK для текущего запроса
     *
     * @return list<string> Итоговый список заголовков запроса
     */
    protected function mergeRequestHeaders(mixed $user_headers, array $sdk_headers): array
    {
        $sdk_header_names = [];

        foreach ($sdk_headers as $sdk_header) {
            $sdk_header_names[] = mb_strtolower(trim(explode(':', $sdk_header, 2)[0]));
        }

        $headers = [];

        foreach (is_array($user_headers) ? $user_headers : [] as $user_header) {
            if (!is_string($user_header) || trim($user_header) === '') {
                continue;
            }

            if (!in_array(mb_strtolower(trim(explode(':', $user_header, 2)[0])), $sdk_header_names, true)) {
                $headers[] = $user_header;
            }
        }

        return array_merge($headers, $sdk_headers);
    }

    /**
     * Получение целочисленного значения заголовка ответа
     *
     * @param array<string, string> $headers Заголовки ответа с именами в нижнем регистре
     * @param string $name Имя заголовка в нижнем регистре
     *
     * @return int|null Значение заголовка или null, если заголовок отсутствует или не является целым числом
     */
    protected function parseIntHeader(array $headers, string $name): ?int
    {
        if (!isset($headers[$name])) {
            return null;
        }

        $value = filter_var($headers[$name], FILTER_VALIDATE_INT);

        return $value === false ? null : $value;
    }

    /**
     * Подготовка вложенных полей POST с сохранением файлов и логических значений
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
                $fields[$name] = is_bool($value) ? (int) $value : ($value ?? '');
            }
        }

        return $fields;
    }
}

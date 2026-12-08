<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\exceptions;

use Throwable;

/**
 * Класс API-исключения (возникшего как правило вследствие ошибки выполнения запроса или передачи некорректных параметров на вход),
 * содержащего дополнительную информацию о контексте исполнения
 *
 * @package Metaseller\TeletypeApp
 */
class TeletypeBadRequestExceptionWithContext extends TeletypeBadRequestBaseException
{
    /**
     * @var string|null Полный URL HTTP запроса
     */
    protected ?string $requestUrl = null;

    /**
     * @var mixed Массив полезной нагрузки HTTP запроса. Параметр должен допускать сериализацию в JSON
     */
    protected mixed $requestPayload = null;

    /**
     * @var string|null Текст ошибки запроса к API
     */
    protected ?string $errorText = null;

    /**
     * @var string|null Код ошибки запроса к API
     */
    protected ?string $errorCode = null;

    /**
     * @var string|null Системное сообщение об ошибки запроса к API
     */
    protected ?string $errorMessage = null;

    /**
     * @var list<array<string, mixed>> Полная цепочка ошибок, возвращённая Public API
     */
    protected array $errors = [];

    /**
     * @var string|null Тип ошибки запроса к API
     */
    protected ?string $errorType = null;

    /**
     * @var float|null Время выполнения запроса в секундах
     */
    protected ?float $responseTime = null;

    /**
     * @var int|null Код ответа HTTP запроса к API
     */
    protected ?int $responseHttpStatusCode = null;

    /**
     * @var string|array|null Контент ответа HTTP запроса к API
     */
    protected string|array|null $responseContent = null;

    /**
     * @var string|null Идентификатор API запроса
     */
    protected ?string $requestId = null;

    /**
     * @var string|null Версия API
     */
    protected ?string $apiVersion = null;

    /**
     * @var int|null Лимит запросов за интервал из заголовка X-Rate-Limit-Limit
     */
    protected ?int $rateLimitLimit = null;

    /**
     * @var int|null Оставшееся количество запросов из заголовка X-Rate-Limit-Remaining
     */
    protected ?int $rateLimitRemaining = null;

    /**
     * @var int|null Примерное количество секунд до полного восстановления лимита из заголовка X-Rate-Limit-Reset
     */
    protected ?int $rateLimitReset = null;

    /**
     * Конструктор класса
     *
     * @param string|null $message Текст, описывающий ошибку/событие. По умолчанию равно <code>null</code>
     * @param int $code Код статуса ответа HTTP запроса. По умолчанию равно <code>400</code>
     * @param Throwable|null $previous Предыдущее исключение в цепочке исключений. По умолчанию равно <code>null</code>
     * @param array<string, mixed> $exception_context Дополнительная информация об исключении.
     * Формат {@link TeletypeBadRequestExceptionWithContext::additionExceptionContext()}
     */
    public function __construct(?string $message = null, int $code = 400, ?Throwable $previous = null, array $exception_context = [])
    {
        parent::__construct($message ?? '', $code, $previous);

        static::additionExceptionContext($this, $exception_context);
    }

    /**
     * Метод-геттер полного URL HTTP запроса
     *
     * @return string|null Полный URL HTTP запроса, если указан
     */
    public function getRequestUrl(): ?string
    {
        return $this->requestUrl;
    }

    /**
     * Метод-сеттер эндпоинта HTTP запроса
     *
     * @param string|null $request_url Полный URL HTTP запроса. По умолчанию равно <code>null</code>
     *
     * @return $this Текущий экземпляр исключения
     */
    public function setRequestUrl(?string $request_url): static
    {
        $this->requestUrl = $request_url;

        return $this;
    }

    /**
     * Метод-геттер массива полезной нагрузки HTTP запроса
     *
     * @return mixed Массив полезной нагрузки HTTP запроса, если указан
     */
    public function getRequestPayload(): mixed
    {
        return $this->requestPayload;
    }

    /**
     * Метод-сеттер массива полезной нагрузки HTTP запроса
     *
     * @param mixed $request_payload Массив полезной нагрузки HTTP запроса. Параметр должен допускать сериализацию в JSON. По умолчанию равно <code>null</code>
     *
     * @return $this Текущий экземпляр исключения
     */
    public function setRequestPayload(mixed $request_payload): static
    {
        $this->requestPayload = $request_payload;

        return $this;
    }

    /**
     * Метод-геттер кода ошибки запроса к API
     *
     * @return string|null Код ошибки запроса к API, если указан
     */
    public function getErrorCode(): ?string
    {
        return $this->errorCode;
    }

    /**
     * Метод-сеттер кода ошибки запроса к API
     *
     * @param string|null $error_code Код ошибки запроса к API. По умолчанию равно <code>null</code>
     *
     * @return $this Текущий экземпляр исключения
     */
    public function setErrorCode(?string $error_code): static
    {
        $this->errorCode = $error_code;

        return $this;
    }

    /**
     * Метод-геттер текста ошибки запроса к API
     *
     * @return string|null Текст ошибки запроса к API, если указан
     */
    public function getErrorText(): ?string
    {
        return $this->errorText;
    }

    /**
     * Метод-сеттер текста ошибки запроса к API
     *
     * @param string|null $error_text Текст ошибки запроса к API. По умолчанию равно <code>null</code>
     *
     * @return $this Текущий экземпляр исключения
     */
    public function setErrorText(?string $error_text): static
    {
        $this->errorText = $error_text;

        return $this;
    }

    /**
     * Метод-геттер внутреннего сообщения об ошибке запроса к API
     *
     * @return string|null Текст внутреннего сообщения об ошибке запроса к API, если указан
     */
    public function getErrorMessage(): ?string
    {
        return $this->errorMessage;
    }

    /**
     * Метод-сеттер внутреннего сообщения об ошибке запроса к API
     *
     * @param string|null $error_message Текст внутреннего сообщения об ошибке запроса к API. По умолчанию равно <code>null</code>
     *
     * @return $this Текущий экземпляр исключения
     */
    public function setErrorMessage(?string $error_message): static
    {
        $this->errorMessage = $error_message;

        return $this;
    }

    /**
     * Получение полной цепочки ошибок Public API в исходном порядке
     *
     * @return list<array<string, mixed>> Ошибки сервера
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Установка полной цепочки ошибок Public API
     *
     * @param list<array<string, mixed>> $errors Ошибки сервера в исходном порядке
     *
     * @return $this Текущий экземпляр исключения
     */
    public function setErrors(array $errors): static
    {
        $this->errors = $errors;

        return $this;
    }

    /**
     * Метод-геттер типа ошибки запроса к API
     *
     * @return string|null Тип ошибки запроса к API, если указан
     */
    public function getErrorType(): ?string
    {
        return $this->errorType;
    }

    /**
     * Метод-сеттер версии API
     *
     * @param string|null $api_version Версия API запроса. По умолчанию равно <code>null</code>
     *
     * @return $this Текущий экземпляр исключения
     */
    public function setApiVersion(?string $api_version): static
    {
        $this->apiVersion = $api_version;

        return $this;
    }

    /**
     * Метод-геттер версии API
     *
     * @return string|null Версия API, если указана
     */
    public function getApiVersion(): ?string
    {
        return $this->apiVersion;
    }

    /**
     * Метод-геттер лимита запросов за интервал
     *
     * @return int|null Значение заголовка X-Rate-Limit-Limit, если сервер его вернул
     */
    public function getRateLimitLimit(): ?int
    {
        return $this->rateLimitLimit;
    }

    /**
     * Метод-сеттер лимита запросов за интервал
     *
     * @param int|null $rate_limit_limit Значение заголовка X-Rate-Limit-Limit
     *
     * @return $this Текущий экземпляр исключения
     */
    public function setRateLimitLimit(?int $rate_limit_limit): static
    {
        $this->rateLimitLimit = $rate_limit_limit;

        return $this;
    }

    /**
     * Метод-геттер оставшегося количества запросов
     *
     * @return int|null Значение заголовка X-Rate-Limit-Remaining, если сервер его вернул
     */
    public function getRateLimitRemaining(): ?int
    {
        return $this->rateLimitRemaining;
    }

    /**
     * Метод-сеттер оставшегося количества запросов
     *
     * @param int|null $rate_limit_remaining Значение заголовка X-Rate-Limit-Remaining
     *
     * @return $this Текущий экземпляр исключения
     */
    public function setRateLimitRemaining(?int $rate_limit_remaining): static
    {
        $this->rateLimitRemaining = $rate_limit_remaining;

        return $this;
    }

    /**
     * Метод-геттер времени до восстановления лимита
     *
     * @return int|null Значение заголовка X-Rate-Limit-Reset в секундах, если сервер его вернул
     */
    public function getRateLimitReset(): ?int
    {
        return $this->rateLimitReset;
    }

    /**
     * Метод-сеттер времени до восстановления лимита
     *
     * @param int|null $rate_limit_reset Значение заголовка X-Rate-Limit-Reset в секундах
     *
     * @return $this Текущий экземпляр исключения
     */
    public function setRateLimitReset(?int $rate_limit_reset): static
    {
        $this->rateLimitReset = $rate_limit_reset;

        return $this;
    }

    /**
     * Признак того, что запрос отклонён из-за превышения лимита запросов
     *
     * Public API сообщает о превышении лимита ответом HTTP 200 с <code>errorsType: TooManyRequestsException</code>
     * и кодом <code>429</code> в последней ошибке цепочки.
     *
     * @return bool Признак превышения лимита
     */
    public function isRateLimitExceeded(): bool
    {
        return $this->errorType === 'TooManyRequestsException'
            || $this->errorCode === '429'
            || $this->responseHttpStatusCode === 429;
    }

    /**
     * Метод-сеттер типа ошибки запроса к API
     *
     * @param string|null $error_type Тип ошибки запроса к API. По умолчанию равно <code>null</code>
     *
     * @return $this Текущий экземпляр исключения
     */
    public function setErrorType(?string $error_type): static
    {
        $this->errorType = $error_type;

        return $this;
    }

    /**
     * Метод-геттер времени выполнения запроса к API
     *
     * @return float|null Время выполнения запроса в секундах, если указан
     */
    public function getResponseTime(): ?float
    {
        return $this->responseTime;
    }

    /**
     * Метод-сеттер времени выполнения запроса к API
     *
     * @param float|null $request_time Время выполнения запроса в секундах. По умолчанию равно <code>null</code>
     *
     * @return $this Текущий экземпляр исключения
     */
    public function setResponseTime(?float $request_time): static
    {
        $this->responseTime = $request_time;

        return $this;
    }

    /**
     * Метод-геттер контента ответа HTTP запроса к API
     *
     * @return string|array|null Контент ответа HTTP запроса к API, если указан
     */
    public function getResponseContent(): string|array|null
    {
        return $this->responseContent;
    }

    /**
     * Метод-сеттер контента ответа HTTP запроса к API
     *
     * @param string|array|null $response_content Контент ответа HTTP запроса к API. По умолчанию равно <code>null</code>
     *
     * @return $this Текущий экземпляр исключения
     */
    public function setResponseContent(string|array|null $response_content): static
    {
        $this->responseContent = $response_content;

        return $this;
    }

    /**
     * Метод-геттер кода статуса HTTP запроса к API
     *
     * @return int|null Код статуса HTTP запроса к API, если указан
     */
    public function getResponseHttpStatusCode(): ?int
    {
        return $this->responseHttpStatusCode;
    }

    /**
     * Метод-сеттер кода статуса HTTP запроса к API
     *
     * @param int|null $response_http_status_code Код статуса HTTP запроса к API. По умолчанию равно <code>null</code>
     *
     * @return $this Текущий экземпляр исключения
     */
    public function setResponseHttpStatusCode(?int $response_http_status_code): static
    {
        $this->responseHttpStatusCode = $response_http_status_code;

        return $this;
    }

    /**
     * Метод-геттер символьного идентификатора API запроса
     *
     * @return string|null Строковый идентификатор запроса.
     */
    public function getRequestId(): ?string
    {
        return $this->requestId;
    }

    /**
     * Метод-сеттер символьного идентификатора API запроса
     *
     * @param string|null $request_id Строковый идентификатор запроса. По умолчанию равно <code>null</code>
     *
     * @return $this Текущий экземпляр исключения
     */
    public function setRequestId(?string $request_id): static
    {
        $this->requestId = $request_id;

        return $this;
    }

    /**
     * Метод возвращает полный контекст ошибки в виде массива
     *
     * @return array<string, mixed> Контекст ошибки в виде массива. Формат ответа см {@link TeletypeBadRequestExceptionWithContext::additionExceptionContext()}
     */
    public function getExceptionContext(): array
    {
        return array_filter([
            'api_version' => $this->getApiVersion(),

            'request_id' => $this->getRequestId(),
            'request_url' => $this->getRequestUrl(),
            'request_payload' => $this->getRequestPayload(),

            'response_time' => $this->getResponseTime(),
            'response_content' => $this->getResponseContent(),

            'response_http_status' => $this->getResponseHttpStatusCode(),

            'error_text' => $this->getErrorText(),
            'error_message' => $this->getErrorMessage(),
            'error_code' => $this->getErrorCode(),
            'error_type' => $this->getErrorType(),
            'errors' => $this->getErrors(),
            'rate_limit' => array_filter([
                'limit' => $this->getRateLimitLimit(),
                'remaining' => $this->getRateLimitRemaining(),
                'reset' => $this->getRateLimitReset(),
            ], static fn (?int $value): bool => $value !== null),
        ]);
    }

    /**
     * Метод дополняет информацию об исключении данными переданного контекста
     *
     * Если метод получает на вход <code>null</code>, то он пропускает обработку
     *
     * @param Throwable|null $exception Исключение к обработке или <code>null</code>
     * @param array<string, mixed> $exception_context Массив данных для исключения, допустимые параметры:
     * <pre>
     *  [
     *      'api_version'   => (string),
     *
     *      'request_id'        => (string),
     *      'request_url'       => (string),
     *      'request_payload'   => (array|string)
     *
     *      'response_time'         => (float),
     *      'response_content'      => (array|string),
     *
     *      'response_http_status'  => (int),
     *
     *      'error_text'    => (string),
     *      'error_message' => (string),
     *      'error_code'    => (string),
     *      'error_type'    => (string),
     *      'errors'        => (array),
     *
     *      'rate_limit'    => ['limit' => (int), 'remaining' => (int), 'reset' => (int)],
     *  ]
     * </pre>
     *
     * @return Throwable|null Исходное исключение с дополненным контекстом
     */
    public static function additionExceptionContext(?Throwable $exception = null, array $exception_context = []): ?Throwable
    {
        if (!$exception_context) {
            return $exception;
        }

        if ($exception instanceof TeletypeBadRequestExceptionWithContext) {
            if ($api_version = ($exception_context['api_version'] ?? null)) {
                $exception->setApiVersion($api_version);
            }

            if ($request_id = ($exception_context['request_id'] ?? null)) {
                $exception->setRequestId($request_id);
            }

            if ($request_url = ($exception_context['request_url'] ?? null)) {
                $exception->setRequestUrl($request_url);
            }

            if ($request_payload = ($exception_context['request_payload'] ?? null)) {
                $exception->setRequestPayload($request_payload);
            }

            if ($response_time = ($exception_context['response_time'] ?? null)) {
                $exception->setResponseTime($response_time);
            }

            if ($response_content = ($exception_context['response_content'] ?? null)) {
                $exception->setResponseContent($response_content);
            }

            if ($response_http_status = ($exception_context['response_http_status'] ?? null)) {
                $exception->setResponseHttpStatusCode($response_http_status);
            }

            if ($error_code = ($exception_context['error_code'] ?? null)) {
                $exception->setErrorCode($error_code);
            }

            if ($error_text = ($exception_context['error_text'] ?? null)) {
                $exception->setErrorText($error_text);
            }

            if ($error_message = ($exception_context['error_message'] ?? null)) {
                $exception->setErrorMessage($error_message);
            }

            if ($errors = ($exception_context['errors'] ?? null)) {
                $exception->setErrors($errors);
            }

            if ($error_type = ($exception_context['error_type'] ?? null)) {
                $exception->setErrorType($error_type);
            }

            if (is_array($rate_limit = ($exception_context['rate_limit'] ?? null))) {
                if (isset($rate_limit['limit'])) {
                    $exception->setRateLimitLimit((int) $rate_limit['limit']);
                }

                if (isset($rate_limit['remaining'])) {
                    $exception->setRateLimitRemaining((int) $rate_limit['remaining']);
                }

                if (isset($rate_limit['reset'])) {
                    $exception->setRateLimitReset((int) $rate_limit['reset']);
                }
            }
        }

        return $exception;
    }
}

<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\models;

use Metaseller\TeletypeApp\exceptions\TeletypeLibraryException;
use Metaseller\TeletypeApp\TeletypeServices;

/**
 * Абстрактный класс модели данных Teletype App API
 *
 * @property-read TeletypeServices $teletypeServicesFactory Фабрика доступа к сервисам Teletype App API
 *
 * @package Metaseller\TeletypeApp
 */
abstract class TeletypeModel
{
    /**
     * @var array<string, string> Массив маппинга имен атрибутов класса и полей ответа API запроса к Teletype App
     */
    protected const array API_ATTRIBUTES_MAPPING = [];

    /**
     * @var TeletypeServices|null Родительская фабрика сервисов Teletype App
     */
    protected ?TeletypeServices $teletypeServicesFactory = null;

    /**
     * @var array<string, mixed> Массив атрибутов, которые сохранены из ответа API запроса к Teletype App
     */
    protected array $apiResponseAttributes = [];

    /**
     * Конструктор класса
     *
     * @param TeletypeServices $teletype_services_factory Фабрика сервисов Teletype App
     */
    public function __construct(TeletypeServices $teletype_services_factory)
    {
        $this->teletypeServicesFactory = $teletype_services_factory;
    }

    /**
     * Чтение свойства через геттер или маппинг атрибутов
     *
     * @param string $name Имя свойства
     *
     * @return mixed Значение свойства
     *
     * @throws TeletypeLibraryException
     */
    public function __get(string $name): mixed
    {
        $method_getter = 'get' . ucfirst($name);

        if (method_exists($this, $method_getter)) {
            return $this->$method_getter();
        }

        if (array_key_exists($name, static::API_ATTRIBUTES_MAPPING)) {
            if ($api_attribute_name = static::API_ATTRIBUTES_MAPPING[$name]) {
                return $this->apiResponseAttributes[$api_attribute_name] ?? null;
            }
        }

        throw new TeletypeLibraryException('Undefined property ' . __CLASS__ . '::$' . $name);
    }

    /**
     * Проверка наличия значения свойства через маппинг атрибутов или геттер
     *
     * @param string $name Имя свойства
     *
     * @return bool Признак наличия значения, отличного от null
     */
    public function __isset(string $name): bool
    {
        if (isset(static::API_ATTRIBUTES_MAPPING[$name])) {
            return isset($this->apiResponseAttributes[static::API_ATTRIBUTES_MAPPING[$name]]);
        }

        $method_getter = 'get' . ucfirst($name);

        return method_exists($this, $method_getter) && $this->$method_getter() !== null;
    }

    /**
     * Запись свойства через сеттер или маппинг атрибутов
     *
     * @param string $name Имя свойства
     * @param mixed $value Новое значение свойства
     *
     * @throws TeletypeLibraryException
     */
    public function __set(string $name, mixed $value): void
    {
        $method_setter = 'set' . ucfirst($name);

        if (method_exists($this, $method_setter)) {
            $this->$method_setter($value);

            return;
        }

        if (array_key_exists($name, static::API_ATTRIBUTES_MAPPING)) {
            if ($api_attribute_name = static::API_ATTRIBUTES_MAPPING[$name]) {
                $this->apiResponseAttributes[$api_attribute_name] = $value;

                return;
            }
        }

        throw new TeletypeLibraryException('Undefined property ' . __CLASS__ . '::$' . $name);
    }

    /**
     * Представление текущей модели данных в виде массива
     *
     * @return array<string, mixed> Ассоциативный массив с атрибутами текущей модели
     */
    public function asArray(): array
    {
        $data = [];

        foreach (static::API_ATTRIBUTES_MAPPING as $class_property_name => $api_attribute) {
            $data[$class_property_name] = $this->apiResponseAttributes[$api_attribute] ?? null;
        }

        return $data;
    }

    /**
     * Представление текущей модели данных в виде строки json
     *
     * @return string JSON атрибутов модели или пустая строка при ошибке кодирования
     */
    public function asJson(): string
    {
        return (string) json_encode($this->asArray());
    }

    /**
     * Метод получения текущей фабрики доступа к сервисам Teletype App API
     *
     * @return TeletypeServices Фабрика доступа к сервисам Teletype App API
     *
     * @throws TeletypeLibraryException
     */
    public function getTeletypeServicesFactory(): TeletypeServices
    {
        if (!$this->teletypeServicesFactory) {
            throw new TeletypeLibraryException('Teletype service is not configured');
        }

        return $this->teletypeServicesFactory;
    }

    /**
     * Метод обрабатывает ответ API запроса в виде массива и конвертирует его в объект текущего класса
     *
     * Метод использует настроенный маппинг параметров {@link static::API_ATTRIBUTES_MAPPING}
     *
     * @param TeletypeServices $teletype_services_factory Фабрика доступа к сервисам Teletype App API
     * @param array<string, mixed> $data Ассоциативный массив данных
     *
     * @return static Созданный объект модели данных
     */
    public static function instantiateModel(TeletypeServices $teletype_services_factory, array $data): static
    {
        $model = new static($teletype_services_factory);

        foreach (static::API_ATTRIBUTES_MAPPING as $class_property_name => $api_attribute) {
            $model->{$class_property_name} = $data[$api_attribute] ?? null;
        }

        return $model;
    }

    /**
     * Метод обрабатывает ответ API запроса в виде списка массивов и конвертирует его в массив объект текущего класса
     *
     * Метод использует настроенный маппинг параметров {@link static::API_ATTRIBUTES_MAPPING}
     *
     * @param TeletypeServices $teletype_services_factory Фабрика доступа к сервисам Teletype App API
     * @param list<array<string, mixed>> $data Список строк данных
     *
     * @return list<static> Массив созданных объектов текущей модели данных
     */
    public static function instantiateArrayOfModels(TeletypeServices $teletype_services_factory, array $data): array
    {
        $models = [];

        foreach ($data as $row) {
            $models[] = static::instantiateModel($teletype_services_factory, $row);
        }

        return $models;
    }

}

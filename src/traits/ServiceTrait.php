<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\traits;

use Metaseller\TeletypeApp\exceptions\TeletypeLibraryException;

/**
 * Трейт вспомогательного функционала работы с сервисами
 *
 * @package Metaseller\TeletypeApp
 */
trait ServiceTrait
{
    /**
     * Чтение свойства через геттер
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

        throw new TeletypeLibraryException('Undefined property $' . $name);
    }

    /**
     * Запись свойства через сеттер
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

        throw new TeletypeLibraryException('Undefined property $' . $name);
    }
}

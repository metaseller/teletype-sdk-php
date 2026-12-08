<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\exceptions;

use Throwable;

/**
 * Класс API-исключения, возникшего вследствие ошибки в использовании библиотеки SDK
 *
 * @package Metaseller\TeletypeApp
 */
class TeletypeValidateException extends TeletypeBaseException
{
    /**
     * @inheritDoc
     */
    public function __construct(?string $message = null, int $code = 500, ?Throwable $previous = null)
    {
        parent::__construct($message ?? '', $code, $previous);
    }
}

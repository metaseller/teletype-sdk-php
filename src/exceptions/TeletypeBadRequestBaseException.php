<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\exceptions;

use Throwable;

/**
 * Класс API-исключения, возникшего вследствие ошибки подготовки или выполнения запроса
 *
 * @package Metaseller\TeletypeApp
 */
class TeletypeBadRequestBaseException extends TeletypeBaseException
{
    /**
     * @inheritDoc
     */
    public function __construct(?string $message = null, int $code = 400, ?Throwable $previous = null)
    {
        parent::__construct($message ?? '', $code, $previous);
    }
}

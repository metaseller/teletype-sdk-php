<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\exceptions;

use Throwable;

/**
 * Класс API-исключения, возникшего вследствие ошибки доступа
 *
 * @package Metaseller\TeletypeApp
 */
class TeletypeForbiddenException extends TeletypeBaseException
{
    /**
     * @inheritDoc
     */
    public function __construct(?string $message = null, int $code = 403, ?Throwable $previous = null)
    {
        parent::__construct($message ?? '', $code, $previous);
    }
}

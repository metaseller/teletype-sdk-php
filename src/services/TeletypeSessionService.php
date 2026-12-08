<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\services;

use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\exceptions\TeletypeForbiddenException;
use Metaseller\TeletypeApp\models\TeletypeSession;

/**
 * Сервис сессий диалогов Public API
 */
class TeletypeSessionService extends TeletypeBaseService
{
    /**
     * Получение подробностей сессии
     *
     * @param string $session_id Внешний идентификатор session_id
     *
     * @return TeletypeSession Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getSession(string $session_id): TeletypeSession
    {
        $data = $this->request('session/view/' . rawurlencode($session_id), [], 'GET');

        return TeletypeSession::instantiateModel($this->getTeletypeServices(), $data);
    }
}

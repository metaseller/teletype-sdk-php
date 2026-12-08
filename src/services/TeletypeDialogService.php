<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\services;

use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestBaseException;
use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\exceptions\TeletypeForbiddenException;
use Metaseller\TeletypeApp\models\TeletypeClient;
use Metaseller\TeletypeApp\models\TeletypeDialogPage;
use Metaseller\TeletypeApp\models\TeletypeSession;
use Metaseller\TeletypeApp\models\TeletypeSessionPage;

/**
 * Сервис диалогов и назначения ответственных Public API
 */
class TeletypeDialogService extends TeletypeBaseService
{
    /**
     * Получение страницы диалогов
     *
     * Фильтры: page, pageSize, status, channelId, channelType, tagIds
     *
     * @param array<string, mixed> $params Параметры фильтрации и пагинации
     *
     * @return TeletypeDialogPage Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getDialogs(array $params = []): TeletypeDialogPage
    {
        $data = $this->request('dialogs', $params, 'GET');

        return TeletypeDialogPage::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Получение последней сессии агрегированного диалога
     *
     * Несмотря на имя, метод возвращает не агрегированный диалог, а его последнюю сессию (поле sessionId).
     * Агрегированные диалоги с полем id возвращает {@link TeletypeDialogService::getDialogs()}.
     *
     * @param string $dialog_id Внешний идентификатор dialog_id
     *
     * @return TeletypeSession Последняя сессия диалога
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getDialog(string $dialog_id): TeletypeSession
    {
        $data = $this->request('dialog/details/' . rawurlencode($dialog_id), [], 'GET');

        return TeletypeSession::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Получение страницы сессий диалога
     *
     * @param string $dialog_id Внешний идентификатор dialog_id
     * @param array<string, mixed> $params Параметры фильтрации и пагинации
     *
     * @return TeletypeSessionPage Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getSessions(string $dialog_id, array $params = []): TeletypeSessionPage
    {
        $data = $this->request('dialog/sessions/' . rawurlencode($dialog_id), $params, 'GET');

        return TeletypeSessionPage::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Получение участников группового диалога
     *
     * @param string $dialog_id Внешний идентификатор dialog_id
     *
     * @return list<TeletypeClient> Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getGroupClients(string $dialog_id): array
    {
        $data = $this->request('dialog/group-clients/' . rawurlencode($dialog_id), [], 'GET');

        return TeletypeClient::instantiateArrayOfModels($this->getTeletypeServices(), $data);
    }

    /**
     * Закрытие диалога
     *
     * @param string $dialog_id Внешний идентификатор dialog_id
     *
     * @return bool Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function closeDialog(string $dialog_id): bool
    {
        return $this->request('dialog/close/' . rawurlencode($dialog_id), [], 'POST');
    }

    /**
     * Отметка сообщений прочитанными
     *
     * Сообщения помечаются прочитанными в сессиях, у которых назначен оператор или которые уже закрыты.
     *
     * @param string $dialog_id Внешний идентификатор dialog_id
     *
     * @return bool <code>false</code>, если у последней сессии нет оператора (её сообщения не отмечены);
     * <code>true</code>, если оператор назначен или сессий нет. Это не признак ошибки запроса
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function markSeen(string $dialog_id): bool
    {
        return $this->request('dialog/seen/' . rawurlencode($dialog_id), [], 'GET');
    }

    /**
     * Отметка диалога отвеченным
     *
     * @param string $dialog_id Внешний идентификатор dialog_id
     *
     * @return bool Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function markAnswered(string $dialog_id): bool
    {
        return $this->request('dialog/answered/' . rawurlencode($dialog_id), [], 'POST');
    }

    /**
     * Отметка диалога неотвеченным
     *
     * @param string $dialog_id Внешний идентификатор dialog_id
     *
     * @return bool Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function markUnanswered(string $dialog_id): bool
    {
        return $this->request('dialog/unanswered/' . rawurlencode($dialog_id), [], 'POST');
    }

    /**
     * Назначение оператора диалога
     *
     * @param string $dialog_id Внешний идентификатор dialog_id
     * @param string $operator_id Идентификатор оператора; пустая строка снимает назначение
     *
     * @return bool Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function setOperator(string $dialog_id, string $operator_id): bool
    {
        return $this->request('dialog/set-operator/' . rawurlencode($dialog_id), ['operator_id' => $operator_id], 'POST');
    }

    /**
     * Назначение категории диалога
     *
     * @param string $dialog_id Внешний идентификатор dialog_id
     * @param string $category_id Идентификатор категории; пустая строка снимает категорию
     *
     * @return bool Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function setCategory(string $dialog_id, string $category_id): bool
    {
        return $this->request('dialog/set-category/' . rawurlencode($dialog_id), ['category_appointed_id' => $category_id], 'POST');
    }

    /**
     * Автоматическое назначение оператора
     *
     * Ставит в очередь фоновый подбор оператора для последней сессии и останавливает её ботов.
     * Официальная документация описывает только POST; GET поддерживается сервером, но не документирован.
     *
     * @param string $dialog_id Внешний идентификатор dialog_id
     * @param string $request_type HTTP-метод: POST (документирован) или GET
     *
     * @return bool <code>true</code> — задача поставлена в очередь, но назначение не гарантировано;
     * <code>false</code> — сессии нет, оператор уже назначен или задачу не удалось поставить в очередь
     *
     * @throws TeletypeBadRequestBaseException Если передан недопустимый HTTP-метод
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function autoAssignOperator(string $dialog_id, string $request_type = 'POST'): bool
    {
        return $this->request('dialog/auto-assign-operator/' . rawurlencode($dialog_id), [], $request_type);
    }
}

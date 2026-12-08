<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\services;

use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestBaseException;
use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\exceptions\TeletypeForbiddenException;
use Metaseller\TeletypeApp\models\TeletypeMessagePage;
use Metaseller\TeletypeApp\models\TeletypeMessageSendResult;

/**
 * Сервис сообщений Public API
 */
class TeletypeMessageService extends TeletypeBaseService
{
    /**
     * Получение страницы сообщений
     *
     * Фильтры: page, pageSize, dialogId, channelId, clientId, onlyActive
     *
     * @param array<string, mixed> $params Параметры фильтрации и пагинации
     *
     * @return TeletypeMessagePage Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getMessages(array $params = []): TeletypeMessagePage
    {
        $data = $this->request('messages', $params, 'GET');

        return TeletypeMessagePage::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Отправка сообщения в диалог
     *
     * Сервер может ответить успехом с пустым списком ids, если сообщение не удалось отправить:
     * пустой список следует считать неудачной отправкой.
     *
     * @param string $dialog_id Внешний идентификатор dialog_id
     * @param array<string, mixed> $params Поля text, replied_message_id, url либо file (CURLFile)
     *
     * @return TeletypeMessageSendResult Идентификаторы созданных сообщений
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function sendMessage(string $dialog_id, array $params): TeletypeMessageSendResult
    {
        $data = $this->request('message/send', ['dialogId' => $dialog_id] + $params, 'POST');

        return TeletypeMessageSendResult::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Удаление сообщения
     *
     * Официальная документация описывает только POST; GET поддерживается сервером, но не документирован.
     *
     * @param string $message_id Внешний идентификатор message_id
     * @param string $request_type HTTP-метод: POST (документирован) или GET
     *
     * @return bool Признак успешного удаления
     *
     * @throws TeletypeBadRequestBaseException Если передан недопустимый HTTP-метод
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function deleteMessage(string $message_id, string $request_type = 'POST'): bool
    {
        return $this->request('message/delete/' . rawurlencode($message_id), [], $request_type);
    }

    /**
     * Редактирование текста сообщения
     *
     * @param string $message_id Внешний идентификатор message_id
     * @param string $text Новый текст
     *
     * @return bool Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function updateMessage(string $message_id, string $text): bool
    {
        return $this->request('message/update/' . rawurlencode($message_id), ['text' => $text], 'POST');
    }
}

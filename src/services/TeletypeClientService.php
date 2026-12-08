<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\services;

use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\exceptions\TeletypeForbiddenException;
use Metaseller\TeletypeApp\models\TeletypeClient;
use Metaseller\TeletypeApp\models\TeletypeClientPage;
use Metaseller\TeletypeApp\models\TeletypeLastDialog;
use Metaseller\TeletypeApp\models\TeletypeNote;

/**
 * Сервис клиентов, тегов клиента, кастомных полей и заметок Public API
 */
class TeletypeClientService extends TeletypeBaseService
{
    /**
     * Получение страницы клиентов или одного клиента при фильтре clientId
     *
     * Фильтры: page, pageSize, clientId, clientPhone, tagIds (массив или скаляр)
     *
     * @param array<string, mixed> $params Параметры фильтрации и пагинации
     *
     * @return TeletypeClientPage|TeletypeClient Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getClients(array $params = []): TeletypeClientPage|TeletypeClient
    {
        $data = $this->request('clients', $params, 'GET');

        return array_key_exists('items', $data)
            ? TeletypeClientPage::instantiateModel($this->getTeletypeServices(), $data)
            : TeletypeClient::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Получение подробного профиля клиента
     *
     * @param string $client_id Внешний идентификатор client_id
     *
     * @return TeletypeClient Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getClient(string $client_id): TeletypeClient
    {
        $data = $this->request('client/details/' . rawurlencode($client_id), [], 'GET');

        return TeletypeClient::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Обновление данных клиента
     *
     * Изменяются только переданные поля. Телефон нельзя менять для номерных каналов и при защите номера,
     * email — для почтовых каналов. Значение <code>null</code> передаётся как пустая строка и очищает поле.
     *
     * <code>additional_payload</code> передаётся JSON-строкой и по умолчанию объединяется с текущими данными.
     * <code>force_additional_payload</code> заменяет данные целиком, но сервер учитывает его только вместе
     * с хотя бы одним из полей name, phone или email.
     *
     * @param string $client_id Внешний идентификатор client_id
     * @param array<string, mixed> $attributes Поля name, phone, email, additional_payload (JSON-строка), force_additional_payload
     *
     * @return TeletypeClient Полный профиль клиента после изменения
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function updateClient(string $client_id, array $attributes): TeletypeClient
    {
        $data = $this->request('client/update/' . rawurlencode($client_id), $attributes, 'POST');

        return TeletypeClient::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Поиск последнего диалога клиента
     *
     * @param string $client_id Внешний идентификатор client_id
     * @param array<string, mixed> $params Фильтры channelId, channelType, onlyActive
     *
     * @return TeletypeLastDialog Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getLastDialog(string $client_id, array $params = []): TeletypeLastDialog
    {
        $data = $this->request('client/dialog', ['clientId' => $client_id] + $params, 'GET');

        return TeletypeLastDialog::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Добавление тега клиенту
     *
     * @param string $client_id Внешний идентификатор client_id
     * @param string $tag_id Внешний идентификатор tag_id
     *
     * @return bool Признак успешного добавления тега
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function addTag(string $client_id, string $tag_id): bool
    {
        return $this->request('client/add-tag/' . rawurlencode($client_id), ['tag_id' => $tag_id], 'POST');
    }

    /**
     * Удаление тега у клиента
     *
     * @param string $client_id Внешний идентификатор client_id
     * @param string $tag_id Внешний идентификатор tag_id
     *
     * @return bool Признак успешного удаления тега
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function removeTag(string $client_id, string $tag_id): bool
    {
        return $this->request('client/remove-tag/' . rawurlencode($client_id), ['tag_id' => $tag_id], 'POST');
    }

    /**
     * Получение значений кастомных полей
     *
     * @param string $client_id Внешний идентификатор client_id
     *
     * @return array<string, mixed> Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getCustomFields(string $client_id): array
    {
        return $this->request('client/get-custom-fields/' . rawurlencode($client_id), [], 'GET');
    }

    /**
     * Изменение значений кастомных полей
     *
     * @param string $client_id Внешний идентификатор client_id
     * @param array<string, mixed> $values Значения по внешним именам полей
     *
     * @return array<string, mixed> Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function setCustomFields(string $client_id, array $values): array
    {
        return $this->request('client/set-custom-fields/' . rawurlencode($client_id), ['values' => $values], 'POST');
    }

    /**
     * Получение заметок клиента
     *
     * @param string $client_id Внешний идентификатор client_id
     *
     * @return list<TeletypeNote> Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getNotes(string $client_id): array
    {
        $data = $this->request('client/notes-list/' . rawurlencode($client_id), [], 'GET');

        return TeletypeNote::instantiateArrayOfModels($this->getTeletypeServices(), $data);
    }

    /**
     * Создание заметки клиента
     *
     * Сервер возвращает только идентификатор созданной заметки: в модели заполнено лишь поле <code>id</code>,
     * остальные поля равны <code>null</code>. Полные данные доступны через {@link TeletypeClientService::getNotes()}.
     *
     * @param string $client_id Внешний идентификатор client_id
     * @param string $text Текст заметки, обязательный и непустой
     *
     * @return TeletypeNote Модель заметки с заполненным id
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function createNote(string $client_id, string $text): TeletypeNote
    {
        $data = $this->request('client/create-note/' . rawurlencode($client_id), ['text' => $text], 'POST');

        return TeletypeNote::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Удаление заметки по её идентификатору
     *
     * @param string $note_id Внешний идентификатор note_id
     *
     * @return bool Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function deleteNote(string $note_id): bool
    {
        return $this->request('client/delete-note/' . rawurlencode($note_id), [], 'GET');
    }
}

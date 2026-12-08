<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\services;

use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\exceptions\TeletypeForbiddenException;
use Metaseller\TeletypeApp\models\TeletypeGroup;

/**
 * Сервис групп операторов проекта
 */
class TeletypeGroupService extends TeletypeBaseService
{
    /**
     * Получение групп проекта
     *
     * @return list<TeletypeGroup> Группы проекта
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getGroups(): array
    {
        $data = $this->request('groups', [], 'GET');

        return TeletypeGroup::instantiateArrayOfModels($this->getTeletypeServices(), $data);
    }

    /**
     * Получение группы проекта
     *
     * @param string $group_id Внешний идентификатор группы
     *
     * @return TeletypeGroup Группа проекта
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getGroup(string $group_id): TeletypeGroup
    {
        $data = $this->request('group/view/' . rawurlencode($group_id), [], 'GET');

        return TeletypeGroup::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Добавление оператора в группу
     *
     * @param string $group_id Внешний идентификатор группы
     * @param string $operator_id Внешний идентификатор оператора
     *
     * @return bool Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function addMember(string $group_id, string $operator_id): bool
    {
        return $this->request('group/add-member/' . rawurlencode($group_id), ['operatorId' => $operator_id]);
    }

    /**
     * Удаление оператора из группы
     *
     * @param string $group_id Внешний идентификатор группы
     * @param string $operator_id Внешний идентификатор оператора
     *
     * @return bool Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function removeMember(string $group_id, string $operator_id): bool
    {
        return $this->request('group/remove-member/' . rawurlencode($group_id), ['operatorId' => $operator_id]);
    }

    /**
     * Добавление канала в группу
     *
     * @param string $group_id Внешний идентификатор группы
     * @param string $channel_id Внешний идентификатор канала
     *
     * @return bool Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function addChannel(string $group_id, string $channel_id): bool
    {
        return $this->request('group/add-channel/' . rawurlencode($group_id), ['channelId' => $channel_id]);
    }

    /**
     * Удаление канала из группы
     *
     * @param string $group_id Внешний идентификатор группы
     * @param string $channel_id Внешний идентификатор канала
     *
     * @return bool Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function removeChannel(string $group_id, string $channel_id): bool
    {
        return $this->request('group/remove-channel/' . rawurlencode($group_id), ['channelId' => $channel_id]);
    }

    /**
     * Изменение прав супервизора
     *
     * @param string $group_id Внешний идентификатор группы
     * @param string $operator_id Внешний идентификатор оператора
     * @param bool $is_supervisor Новое значение права
     *
     * @return bool Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function setSupervisor(string $group_id, string $operator_id, bool $is_supervisor): bool
    {
        return $this->request('group/set-supervisor/' . rawurlencode($group_id), ['operatorId' => $operator_id, 'isSupervisor' => (int) $is_supervisor]);
    }

    /**
     * Изменение видимости чужих диалогов
     *
     * @param string $group_id Внешний идентификатор группы
     * @param string $channel_id Внешний идентификатор канала
     * @param bool $can_view_other_dialogs Новое значение права
     *
     * @return bool Результат операции
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function setChannelVisibility(string $group_id, string $channel_id, bool $can_view_other_dialogs): bool
    {
        return $this->request('group/set-channel-visibility/' . rawurlencode($group_id), ['channelId' => $channel_id, 'canViewOtherDialogs' => (int) $can_view_other_dialogs]);
    }
}

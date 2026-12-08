<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp\services;

use CURLFile;
use Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext;
use Metaseller\TeletypeApp\exceptions\TeletypeForbiddenException;
use Metaseller\TeletypeApp\models\TeletypeChannelMessageResult;
use Metaseller\TeletypeApp\models\TeletypeChannelPage;
use Metaseller\TeletypeApp\models\TeletypeDialogReference;
use Metaseller\TeletypeApp\models\TeletypeTemplateSendResult;

/**
 * Сервис каналов проекта
 */
class TeletypeChannelService extends TeletypeBaseService
{
    /**
     * Получение страницы каналов проекта
     *
     * По умолчанию сервер возвращает только активные каналы (onlyActive = 1). Кроме типов каналов,
     * channelType принимает значение <code>phoneBased</code>: каналы WhatsApp и Telegram по номеру телефона.
     *
     * @param array{page?: int, pageSize?: int, channelType?: string, onlyActive?: bool} $params Фильтры и пагинация; сервер ограничивает pageSize до 100
     *
     * @return TeletypeChannelPage Страница каналов
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function getChannels(array $params = []): TeletypeChannelPage
    {
        $data = $this->request('channels', $params, 'GET');

        return TeletypeChannelPage::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Создание или поиск диалога по ключам клиента
     *
     * @param string $channel_id Внешний идентификатор канала
     * @param array{clientPhone?: string, clientEmail?: string, clientUsername?: string} $client Ключи клиента, поддерживаемые источником канала
     *
     * @return TeletypeDialogReference Идентификатор и ссылка диалога
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function createDialog(string $channel_id, array $client = []): TeletypeDialogReference
    {
        $data = $this->request('dialog/create', ['channelId' => $channel_id] + $client);

        return TeletypeDialogReference::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Создание или поиск диалога и отправка сообщения
     *
     * Сервер может ответить успехом с пустым списком messages, если сообщение не удалось отправить:
     * пустой список следует считать неудачной отправкой.
     *
     * @param string $channel_id Внешний идентификатор канала
     * @param array{clientPhone?: string, clientEmail?: string, clientUsername?: string, text?: string, autoClose?: bool, replied_message_id?: string, url?: string, file?: CURLFile} $params Ключи клиента, текст или вложение и настройки отправки
     *
     * @return TeletypeChannelMessageResult Диалог и идентификаторы сообщений
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function sendMessage(string $channel_id, array $params): TeletypeChannelMessageResult
    {
        $data = $this->request('channel/send-message', ['channelId' => $channel_id] + $params);

        return TeletypeChannelMessageResult::instantiateModel($this->getTeletypeServices(), $data);
    }

    /**
     * Отправка шаблона WhatsApp Edna в существующий диалог канала
     *
     * @param string $channel_id Внешний идентификатор канала WhatsApp Edna
     * @param string $dialog_id Внешний идентификатор диалога этого канала
     * @param string $template_id Внешний идентификатор шаблона этого канала
     * @param array<string, mixed> $template_params Переменные шаблона: text_variables — позиционный list<string> для {{1}}, {{2}}; также button_variables, header_variables и attachment
     * @param array<string, mixed> $template_options Опции comment, sendDelay и priority
     *
     * @return TeletypeTemplateSendResult Идентификаторы созданных сообщений
     *
     * @throws TeletypeBadRequestExceptionWithContext
     * @throws TeletypeForbiddenException
     */
    public function sendWhatsappEdnaTemplate(string $channel_id, string $dialog_id, string $template_id, array $template_params = [], array $template_options = []): TeletypeTemplateSendResult
    {
        $data = $this->request('whatsapp-edna/send-template/' . rawurlencode($channel_id), [
            'dialogId' => $dialog_id,
            'templateId' => $template_id,
            'template_params' => $template_params,
            'template_options' => $template_options,
        ]);

        return TeletypeTemplateSendResult::instantiateModel($this->getTeletypeServices(), $data);
    }
}

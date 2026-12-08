<?php

declare(strict_types=1);

namespace Metaseller\TeletypeApp;

use Metaseller\TeletypeApp\services\TeletypeAppealCategoryService;
use Metaseller\TeletypeApp\services\TeletypeChannelService;
use Metaseller\TeletypeApp\services\TeletypeClientService;
use Metaseller\TeletypeApp\services\TeletypeDialogService;
use Metaseller\TeletypeApp\services\TeletypeGroupService;
use Metaseller\TeletypeApp\services\TeletypeJoinposterService;
use Metaseller\TeletypeApp\services\TeletypeMessageService;
use Metaseller\TeletypeApp\services\TeletypeMoiSkladService;
use Metaseller\TeletypeApp\services\TeletypeProjectService;
use Metaseller\TeletypeApp\services\TeletypeSessionService;
use Metaseller\TeletypeApp\services\TeletypeTagService;
use Metaseller\TeletypeApp\services\TeletypeTemplateMessageService;
use Metaseller\TeletypeApp\traits\ServiceTrait;

/**
 * Фабрика доступа к сервисам Teletype App API
 *
 * @property-read TeletypeChannelService $channelService Сервис каналов
 * @property-read TeletypeGroupService $groupService Сервис групп
 * @property-read TeletypeClientService $clientService Сервис Client
 * @property-read TeletypeDialogService $dialogService Сервис Dialog
 * @property-read TeletypeSessionService $sessionService Сервис Session
 * @property-read TeletypeMessageService $messageService Сервис Message
 * @property-read TeletypeTemplateMessageService $templateMessageService Сервис TemplateMessage
 * @property-read TeletypeTagService $tagService Сервис Tag
 * @property-read TeletypeAppealCategoryService $appealCategoryService Сервис AppealCategory
 * @property-read TeletypeJoinposterService $joinposterService Сервис Joinposter
 * @property-read TeletypeMoiSkladService $moiSkladService Сервис MoiSklad
 * @property-read TeletypeProjectService $projectService Сервис для работы с проектами
 *
 * @package Metaseller\TeletypeApp
 */
class TeletypeServices
{
    use ServiceTrait;

    /**
     * @var ClientConnection|null Экземпляр модели настроек соединения с API сервиса Teletype App
     */
    protected ?ClientConnection $clientConnection = null;

    /**
     * @var TeletypeProjectService|null Сервис для работы с проектами
     */
    protected ?TeletypeProjectService $projectService = null;

    /**
     * @var TeletypeChannelService|null Сервис каналов
     */
    protected ?TeletypeChannelService $channelService = null;

    /**
     * @var TeletypeGroupService|null Сервис групп
     */
    protected ?TeletypeGroupService $groupService = null;

    /**
     * @var TeletypeClientService|null Сервис Client
     */
    protected ?TeletypeClientService $clientService = null;

    /**
     * @var TeletypeDialogService|null Сервис Dialog
     */
    protected ?TeletypeDialogService $dialogService = null;

    /**
     * @var TeletypeSessionService|null Сервис Session
     */
    protected ?TeletypeSessionService $sessionService = null;

    /**
     * @var TeletypeMessageService|null Сервис Message
     */
    protected ?TeletypeMessageService $messageService = null;

    /**
     * @var TeletypeTemplateMessageService|null Сервис TemplateMessage
     */
    protected ?TeletypeTemplateMessageService $templateMessageService = null;

    /**
     * @var TeletypeTagService|null Сервис Tag
     */
    protected ?TeletypeTagService $tagService = null;

    /**
     * @var TeletypeAppealCategoryService|null Сервис AppealCategory
     */
    protected ?TeletypeAppealCategoryService $appealCategoryService = null;

    /**
     * @var TeletypeJoinposterService|null Сервис Joinposter
     */
    protected ?TeletypeJoinposterService $joinposterService = null;

    /**
     * @var TeletypeMoiSkladService|null Сервис MoiSklad
     */
    protected ?TeletypeMoiSkladService $moiSkladService = null;

    /**
     * Конструктор класса
     *
     * @param string|null $api_token Токен доступа к Teletype App API
     * @param string|null $app_name Значение AppName для запросов к Teletype App API. Если передано <code>null</code> или пустая строка,
     * сохраняется значение из соединения: для нового соединения это {@link ClientConnection::DEFAULT_APP_NAME}
     * @param ClientConnection|null $user_client_connection Экземпляр модели настроек соединения с API сервиса Teletype App
     */
    public function __construct(?string $api_token = null, ?string $app_name = null, ?ClientConnection $user_client_connection = null)
    {
        $this->setClientConnection($user_client_connection ?? new ClientConnection());

        if ($api_token) {
            $this->updateApiToken($api_token);
        }

        if ($app_name !== null && $app_name !== '') {
            $this->updateAppName($app_name);
        }
    }

    /**
     * Метод обновляет токен доступа к Teletype App API
     *
     * @param string $api_token Токен доступа к Teletype App API
     *
     * @return $this Текущий экземпляр модели
     */
    public function updateApiToken(string $api_token): static
    {
        $this->getClientConnection()->setApiToken($api_token);
        $this->resetServices();

        return $this;
    }

    /**
     * Метод обновляет передаваемое в заголовке значение X-App-Name
     *
     * @param string $app_name Новое значение X-App-Name
     *
     * @return $this Текущий экземпляр модели
     */
    public function updateAppName(string $app_name): static
    {
        $this->getClientConnection()->setAppName($app_name);
        $this->resetServices();

        return $this;
    }

    /**
     * Метод установки пользовательского экземпляра модели настроек соединения с API сервиса Teletype App
     *
     * @param ClientConnection $user_client_connection Экземпляр модели настроек соединения с API сервиса Teletype App
     *
     * @return $this Текущий экземпляр
     */
    public function setClientConnection(ClientConnection $user_client_connection): static
    {
        $this->clientConnection = $user_client_connection;
        $this->resetServices();

        return $this;
    }

    /**
     * Получение сервиса проекта, повторно используемого в пределах фабрики
     *
     * @return TeletypeProjectService Сервис работы с проектами
     */
    public function getProjectService(): TeletypeProjectService
    {
        if (!$this->projectService) {
            $this->projectService = TeletypeProjectService::create($this);
        }

        return $this->projectService;
    }

    /**
     * Метод получения текущей модели настроек соединения с API Teletype App
     *
     * @return ClientConnection Модель настроек соединения с API Teletype App
     */
    public function getClientConnection(): ClientConnection
    {
        if (!$this->clientConnection) {
            $this->clientConnection = new ClientConnection();
        }

        return $this->clientConnection;
    }

    /**
     * Получение сервиса каналов проекта
     *
     * @return TeletypeChannelService Сервис текущей фабрики
     */
    public function getChannelService(): TeletypeChannelService
    {
        return $this->channelService ??= TeletypeChannelService::create($this);
    }

    /**
     * Получение сервиса групп проекта
     *
     * @return TeletypeGroupService Сервис текущей фабрики
     */
    public function getGroupService(): TeletypeGroupService
    {
        return $this->groupService ??= TeletypeGroupService::create($this);
    }

    /**
     * Получение сервиса Client
     *
     * @return TeletypeClientService Сервис текущей фабрики
     */
    public function getClientService(): TeletypeClientService
    {
        return $this->clientService ??= TeletypeClientService::create($this);
    }

    /**
     * Получение сервиса Dialog
     *
     * @return TeletypeDialogService Сервис текущей фабрики
     */
    public function getDialogService(): TeletypeDialogService
    {
        return $this->dialogService ??= TeletypeDialogService::create($this);
    }

    /**
     * Получение сервиса Session
     *
     * @return TeletypeSessionService Сервис текущей фабрики
     */
    public function getSessionService(): TeletypeSessionService
    {
        return $this->sessionService ??= TeletypeSessionService::create($this);
    }

    /**
     * Получение сервиса Message
     *
     * @return TeletypeMessageService Сервис текущей фабрики
     */
    public function getMessageService(): TeletypeMessageService
    {
        return $this->messageService ??= TeletypeMessageService::create($this);
    }

    /**
     * Получение сервиса TemplateMessage
     *
     * @return TeletypeTemplateMessageService Сервис текущей фабрики
     */
    public function getTemplateMessageService(): TeletypeTemplateMessageService
    {
        return $this->templateMessageService ??= TeletypeTemplateMessageService::create($this);
    }

    /**
     * Получение сервиса Tag
     *
     * @return TeletypeTagService Сервис текущей фабрики
     */
    public function getTagService(): TeletypeTagService
    {
        return $this->tagService ??= TeletypeTagService::create($this);
    }

    /**
     * Получение сервиса AppealCategory
     *
     * @return TeletypeAppealCategoryService Сервис текущей фабрики
     */
    public function getAppealCategoryService(): TeletypeAppealCategoryService
    {
        return $this->appealCategoryService ??= TeletypeAppealCategoryService::create($this);
    }

    /**
     * Получение сервиса Joinposter
     *
     * @return TeletypeJoinposterService Сервис текущей фабрики
     */
    public function getJoinposterService(): TeletypeJoinposterService
    {
        return $this->joinposterService ??= TeletypeJoinposterService::create($this);
    }

    /**
     * Получение сервиса MoiSklad
     *
     * @return TeletypeMoiSkladService Сервис текущей фабрики
     */
    public function getMoiSkladService(): TeletypeMoiSkladService
    {
        return $this->moiSkladService ??= TeletypeMoiSkladService::create($this);
    }

    /**
     * Метод создания экземпляра Фабрики сервисов
     *
     * @param string $api_token Токен доступа к Teletype App API
     * @param string|null $app_name Значение AppName для запросов к Teletype App API. Если передано <code>null</code> или пустая строка,
     * сохраняется значение из соединения: для нового соединения это {@link ClientConnection::DEFAULT_APP_NAME}
     * @param ClientConnection|null $user_client_connection Экземпляр модели настроек соединения с API сервиса Teletype App
     *
     * @return static Текущий экземпляр Фабрики клиентов
     */
    public static function create(string $api_token, ?string $app_name = null, ?ClientConnection $user_client_connection = null): static
    {
        return new static($api_token, $app_name, $user_client_connection);
    }

    /**
     * Метод сброса созданных моделей клиентов в рамках экземпляра фабрики
     */
    protected function resetServices(): void
    {
        $this->projectService = null;
        $this->moiSkladService = null;
        $this->joinposterService = null;
        $this->appealCategoryService = null;
        $this->tagService = null;
        $this->templateMessageService = null;
        $this->messageService = null;
        $this->sessionService = null;
        $this->dialogService = null;
        $this->clientService = null;
        $this->groupService = null;
        $this->channelService = null;
    }
}

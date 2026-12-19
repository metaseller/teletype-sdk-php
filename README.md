# teletype-sdk-php
PHP SDK for Teletype App API

https://teletype.app/ является популярным удобным агрегатором чатов и сообщений из мессенджеров и социальных сетей для бизнеса.

ВАЖНО: Библиотека находится в ранней стадии разработки, вы можете использовать ее для работы с Teletype App API через PHP на свой страх и риск.
В ней реализованы все 57 операций GET/POST модуля Public API: проекты, каналы, группы, клиенты, диалоги, сообщения, шаблоны и интеграции.

Документация по API Teletype App в формате Swagger 3.0 для разработчиков доступна по ссылке: https://teletype.app/help/api/

По всем вопросам работы с API обращайтесь к нам по email: [p@teletype.app](mailto:p@teletype.app)

# Структура текущего репозитория:

```
examples - Директория с примерами подключения к сервису и выполнением простейших запросов
src - Основная кодовая база SDK
src/exceptions - Модели исключений, используемые в SDK
src/models - Модели данных, в которые маппятся ответы API методов
src/services - API сервис Teletype App семантически разделен на набор сервисов, обслуживающих те или иные разделы API
src/traits - Вспомогательные трейты 
```

# Требования для установки

Для начала работы нам потребуется:
* PHP ^8.3 (8.3 и последующие версии 8.x)
* Расширения curl и mbstring
* Composer

# Устанавливаем через composer

Вы можете скачать данный SDK с GitHub по ссылке https://github.com/metaseller/teletype-sdk-php, либо просто выполнить в 
консоли команды

```
$ git clone git@github.com:metaseller/teletype-sdk-php .
$ composer install
```

Также вы можете установить SDK в свой проект через [composer](http://getcomposer.org/download/)

```
$ composer require metaseller/teletype-sdk-php 
```

Для работы с API вам понадобится token доступа. Для этого Вам нужно зарегистрироваться в сервисе https://teletype.app/, 
создать свой проект, перейти в настройки проекта (https://panel.teletype.app/settings/public-api), активировать доступ 
к Teletype App Public Api и скопировать токен. 

Прописывайте свой Teletype App API token и запускайте пример. 
```
$ vim examples/example1.php
```

```php
/**
 * Ваш токен доступа к API
 *
 * @see https://panel.teletype.app/settings/public-api
 */
$token = 'FQWF......................................e53gA';
```

и тестируем:
```
$ php examples/example1.php
```

# Тестовые примеры

Удобно использовать фабрику создания сервисов доступа к сервисам Teletype App API

```php
/**
 * Ваш токен доступа к API
 *
 * @see https://panel.teletype.app/settings/public-api
 */
$token = '<Your Teletype App Public Api Token>';

/** Инициализируем фабрику сервисов */

$teletype_app = TeletypeServices::create($token);

/**
 * Выполним запрос к API на получение информации о проекте
 *
 * Запрос не принимает никаких параметров на вход
 *
 * @see https://teletype.app/help/api/#tag/Project/paths/~1project~1details/get
 */
try {
    $project = $teletype_app->projectService->getProject();
} catch (Throwable $e) {
    echo 'Api error:' . PHP_EOL;

    if ($e instanceof TeletypeBadRequestExceptionWithContext) {
        // getExceptionContext() содержит данные запроса (телефоны, email, тексты сообщений):
        // не выводите и не логируйте его целиком
        var_dump([
            'httpStatus' => $e->getResponseHttpStatusCode(),
            'errorCode' => $e->getErrorCode(),
            'errorType' => $e->getErrorType(),
            'message' => $e->getErrorMessage() ?? $e->getErrorText() ?? $e->getMessage(),
        ]);
    } else {
        var_dump($e->getMessage());
    }

    die();
}

/** Выводим полученную информацию о проекте в виде массива */
echo ' - Project "' . $project->id . '" data:' . PHP_EOL . PHP_EOL;
echo 'Project as array:' . PHP_EOL;

var_dump($project->asArray());

echo PHP_EOL;

/** Выводим полученную информацию о проекте в сериализованном виде */
echo PHP_EOL . 'Project as json:' . PHP_EOL;

var_dump($project->asJson());

echo PHP_EOL;

```

Также есть возможность с автоматическим выполнением подзапросов получать расширенную информацию в рамках реализованных моделей данных

```php
/** Мы можем получить экземпляр владельца проекта как объект класса {@link TeletypeOperator} */

$owner = null;

try {
    $owner = $project->owner;
} catch (Throwable $e) {
    // Поскольку при получении экземпляра владельца делается подзапрос, то возможно возникновение исключений, которые нужно 
    // корректно обработать в рамках вашего кода
}

if ($owner) {
    /** Выводим полученную информацию о владельце проекта в виде массива */
    echo 'Project owner data:' . PHP_EOL;
    var_dump($owner->asArray());

    /** Выводим полученную информацию о владельце проекта в сериализованном виде */
    var_dump($owner->asJson());
} else {
    echo 'Owner model is empty';
}
```

# Проверка совместимости

Проверка транспорта и моделей использует локальный HTTP-сервер и не обращается к Teletype API. Требуется PHP CLI с расширениями curl и mbstring, разрешёнными `proc_open` и loopback-соединениями:

```sh
php -d zend.assertions=1 -d assert.exception=1 tests/compatibility/runtime.php
```

Чтобы сверить HTTP-методы и маршруты SDK с Public API, передайте путь к локальному файлу `public_api.yaml`. Его можно скачать из [документации Teletype App](https://teletype.app/help/api/). Для чтения YAML понадобится пакет `symfony/yaml` из `require-dev`.

```sh
composer install
php -d zend.assertions=1 -d assert.exception=1 tests/compatibility/runtime.php public_api.yaml
```

Проверка покажет, какие операции из документации пропущены в тестах и какие запросы SDK отсутствуют в документации. Вебхуки пропускаются. Для удаления сообщения и автоматического назначения оператора дополнительно проверяется GET, хотя в документации указан только POST.

В SDK используются типизированные константы PHP 8.3, типизированные свойства и явные nullable-параметры. Для наследников: защищённые свойства приведены к camelCase без `_`, fluent-методы и фабрики возвращают `static`, магический `__set` возвращает `void`. Переопределения в пользовательских подклассах нужно согласовать с новыми сигнатурами.

# Настройка проекта

Доступны все 6 операций проекта, 8 операций групп и 4 операции каналов (включая создание диалога и отправку шаблона WhatsApp Edna). Новые операции используют те же настройки соединения и исключения SDK.

```php
$balance = $teletype_app->projectService->getBalance();
$tariff = $teletype_app->projectService->getTariff();
$api_status = $teletype_app->projectService->getApiStatus();

$page = $teletype_app->channelService->getChannels([
    'page' => 1,
    'pageSize' => 20,
    'onlyActive' => true,
]);
foreach ($page->items as $channel) {
    // $channel->id, $channel->name, $channel->source
}

$groups = $teletype_app->groupService->getGroups();
$group = $teletype_app->groupService->getGroup($group_id);
$teletype_app->groupService->addMember($group_id, $operator_id);
$teletype_app->groupService->removeMember($group_id, $operator_id);
$teletype_app->groupService->addChannel($group_id, $channel_id);
$teletype_app->groupService->removeChannel($group_id, $channel_id);
$teletype_app->groupService->setSupervisor($group_id, $operator_id, true);
$teletype_app->groupService->setChannelVisibility($group_id, $channel_id, false);

$dialog = $teletype_app->channelService->createDialog($channel_id, ['clientPhone' => $client_phone]);
$result = $teletype_app->channelService->sendMessage($channel_id, [
    'clientPhone' => $client_phone,
    'text' => 'Здравствуйте!',
    'autoClose' => false,
]);
// $result->dialog->id, $result->messages
$template_result = $teletype_app->channelService->sendWhatsappEdnaTemplate(
    $channel_id, $dialog_id, $template_id, $template_params, $template_options
);
// $template_result->ids

// Заменяет URL и весь список подписок; пустой список снимает все подписки.
$teletype_app->projectService->updatePublicApi($webhook_url, ['new message', 'close dialog']);
```

Параметры клиента зависят от источника канала: `clientPhone`, `clientEmail`, `clientUsername`. В `sendMessage()` поддерживаются вложения `url` или `file` (`CURLFile`), `replied_message_id` и `autoClose`. Переменные и опции Edna передаются вложенными массивами. Списки групп не кэшируются; `getChannels()` возвращает одну страницу с метаданными. Изменения состава и прав групп зависят от тарифных ограничений сервера.

# Остальные методы Public API

Все вызовы ниже используют существующую фабрику `TeletypeServices`. Вебхуки — отдельная сущность и не входят в число 57 методов. При двух разрешённых глаголах доступны обе формы: deleteMessage/autoAssignOperator принимают request_type с POST по умолчанию или GET.

| Сервис фабрики | Доступные методы |
| --- | --- |
| `clientService` | `getClients()`, `getClient()`, `updateClient()`, `getLastDialog()`, `addTag()`, `removeTag()`, `getCustomFields()`, `setCustomFields()`, `getNotes()`, `createNote()`, `deleteNote()` |
| `dialogService` | `getDialogs()`, `getDialog()`, `getSessions()`, `getGroupClients()`, `closeDialog()`, `markSeen()`, `markAnswered()`, `markUnanswered()`, `setOperator()`, `setCategory()`, `autoAssignOperator()` |
| `sessionService` | `getSession()` |
| `messageService` | `getMessages()`, `sendMessage()`, `deleteMessage()`, `updateMessage()` |
| `templateMessageService` | `getTemplates()`, `getDirectories()` |
| `tagService` | `getTags()` |
| `appealCategoryService` | `getCategories()` |
| `joinposterService` | `getTemplates()`, `createTemplate()`, `updateTemplate()`, `deleteTemplate()` |
| `moiSkladService` | `getTemplates()`, `createTemplate()`, `updateTemplate()`, `deleteTemplate()` |

```php
$clients_page = $teletype_app->clientService->getClients(['page' => 1, 'pageSize' => 20]);
$client = $teletype_app->clientService->getClient($client_id);
$values = $teletype_app->clientService->setCustomFields($client_id, ['loyal' => false]);
$note = $teletype_app->clientService->createNote($client_id, 'Комментарий');

$dialogs_page = $teletype_app->dialogService->getDialogs(['status' => 'all']);
$last_session = $teletype_app->dialogService->getDialog($dialog_id);
$sessions_page = $teletype_app->dialogService->getSessions($dialog_id, ['page' => 1]);
$teletype_app->dialogService->setOperator($dialog_id, $operator_id);
$teletype_app->dialogService->setCategory($dialog_id, $category_id);

$messages_page = $teletype_app->messageService->getMessages(['dialogId' => $dialog_id]);
$sent = $teletype_app->messageService->sendMessage($dialog_id, ['text' => 'Здравствуйте!']);
// $sent->ids — идентификаторы созданных сообщений
$templates = $teletype_app->templateMessageService->getTemplates();
// $templates->directories[0]->templates — модели шаблонов; withoutDirectories — исходный массив
```

`getClients()` с фильтром clientId возвращает одного клиента вместо страницы. `getDialog()` возвращает последнюю сессию с sessionId; список getDialogs() содержит агрегаты с id. Страницы сохраняют currentPage/totalItems/totalPages/pageSize, а диалоги — также totalUnanswered. Вложенные payload, метаданные вложений и CRM-каналов сохраняются массивами. Новые сервисы не кэшируют изменяемые списки.

Входы сохраняют серверные имена: tag_id для тегов клиента, operator_id для оператора диалога, category_appointed_id для категории. `updateClient()` принимает additional_payload как JSON-строку. CRM createTemplate/updateTemplate принимают body, target_channel, title, active и object/event (Joinposter) либо status (МойСклад). Удаление заметки и CRM-шаблона использует GET согласно серверным маршрутам и изменяет данные.

# Ограничения запросов и заголовки

При превышении лимита Public API отвечает HTTP 200 с `errorsType: TooManyRequestsException` и кодом `429`. SDK бросает `TeletypeBadRequestExceptionWithContext`, в котором доступны значения заголовков `X-Rate-Limit-*` из ответа:

```php
try {
    $dialogs = $teletype_app->dialogService->getDialogs();
} catch (TeletypeBadRequestExceptionWithContext $e) {
    if ($e->isRateLimitExceeded()) {
        $limit = $e->getRateLimitLimit();         // X-Rate-Limit-Limit: лимит запросов за интервал
        $remaining = $e->getRateLimitRemaining(); // X-Rate-Limit-Remaining: оставшиеся запросы
        $reset = $e->getRateLimitReset();         // X-Rate-Limit-Reset: секунд до полного восстановления

        sleep(max(1, (int) $reset));
    }
}
```

Если сервер не вернул заголовок, соответствующий геттер возвращает `null`. Значения также попадают в `getExceptionContext()['rate_limit']`.

Заголовки из `CURLOPT_HTTPHEADER`, переданные через `setClientOptions()`/`updateClientOptions()`, добавляются к заголовкам SDK. При совпадении имени (без учёта регистра) приоритет у заголовков SDK: `X-App-Name` и `Content-Type`. Пользовательский `CURLOPT_HEADERFUNCTION` вызывается для каждой строки заголовков ответа; его возвращаемое значение не учитывается.

# Самостоятельные запускаемые примеры

В [examples/README.md](examples/README.md) перечислены 16 сценариев. Откройте нужный `exampleN.php`, замените токен и параметры в начале файла, затем запустите `php ./examples/exampleN.php`. Все вызовы и вывод результата находятся непосредственно в этом файле.

По умолчанию SDK проверяет TLS-сертификат и имя сервера. 

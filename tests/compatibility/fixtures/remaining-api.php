<?php

declare(strict_types=1);

// Самостоятельные HTTP-контракты по server actions и view-методам, без SDK-кода.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$expected_post = null;
$expected_get = [];
$allowed_methods = ['GET'];
$client = ['id' => 'client-one', 'name' => 'Первый', 'phone' => 'fixture-phone', 'telegram_bot' => ['id' => 'tg-client'], 'gender' => 2, 'customFields' => ['loyal' => false], 'info' => ['additionalPayload' => ['source' => 'fixture']]];
$session = ['sessionId' => 'session-one', 'operator' => null, 'isOpen' => false, 'channelId' => 'channel-one', 'categoryId' => 'category-one', 'openedAt' => ['timestamp' => 1], 'closedAt' => null, 'rate' => 0];
$dialog = ['id' => 'dialog-one', 'lastSessionId' => 'session-one', 'client' => ['id' => 'client-one'], 'lastMessage' => ['id' => 'message-one'], 'status' => 20, 'isUnanswered' => false, 'seen' => true];
$message = ['id' => 'message-one', 'dialogId' => 'dialog-one', 'sessionId' => 'session-one', 'text' => 'Первое', 'attachments' => [['id' => 'attachment-one', 'url' => 'https://example.invalid/file', 'filename' => 'fixture.txt']], 'repliedMessage' => ['id' => 'previous-message'], 'channel' => ['id' => 'channel-one'], 'seen' => false];
$note = ['id' => 'note-one', 'person_id' => 'client-one', 'text' => 'Первая заметка', 'operator' => ['id' => 'operator-one'], 'created_at' => '2026-12-08T00:00:00+00:00'];
$pagination = ['page' => '2', 'pageSize' => '2'];
$page = ['currentPage' => 2, 'totalItems' => 8, 'totalPages' => 4, 'pageSize' => 2];

switch ($path) {
    case '/clients':
        if (isset($_GET['clientId'])) {
            $expected_get = ['clientId' => 'client-one'];
            $data = $client;
        } else {
            $expected_get = $pagination + ['clientPhone' => 'fixture-phone', 'tagIds' => ['tag-one', 'tag-two']];
            $data = $page + ['items' => [$client, array_replace($client, ['id' => 'client-two', 'name' => 'Второй'])]];
        }
        break;
    case '/client/details/client-one':
        $data = $client;
        break;
    case '/client/details/missing':
        echo json_encode(['success' => false, 'errors' => [['code' => 404, 'message' => 'Client not found']], 'errorsType' => 'PersonNotFoundException'], JSON_THROW_ON_ERROR);
        return true;
    case '/client/update/client-one':
        $expected_post = ['name' => 'Новое имя', 'email' => 'fixture@example.invalid', 'force_additional_payload' => '0', 'additional_payload' => '{"source":"fixture"}'];
        $data = array_replace($client, ['name' => 'Новое имя']);
        break;
    case '/client/dialog':
        $expected_get = ['clientId' => 'client-one', 'channelType' => 'telegram', 'onlyActive' => '0'];
        $data = ['id' => 'dialog-one', 'sessionId' => false, 'url' => false];
        break;
    case '/client/add-tag/client-one':
    case '/client/remove-tag/client-one':
        $expected_post = ['tag_id' => 'tag-one'];
        $data = str_contains($path, '/add-tag/');
        break;
    case '/client/get-custom-fields/client-one':
        $data = ['loyal' => false, 'count' => 0, 'description' => null];
        break;
    case '/client/set-custom-fields/client-one':
        $expected_post = ['values' => ['loyal' => '0', 'count' => '0', 'description' => '']];
        $data = ['loyal' => false, 'count' => 0, 'description' => null];
        break;
    case '/client/notes-list/client-one':
        $data = [$note, array_replace($note, ['id' => 'note-two', 'text' => 'Вторая заметка'])];
        break;
    case '/client/create-note/client-one':
        $expected_post = ['text' => 'Новая заметка'];
        $data = ['id' => 'note-created'];
        break;
    case '/client/delete-note/note-one':
        $data = false;
        break;
    case '/dialogs':
        $expected_get = $pagination + ['status' => 'all', 'channelId' => 'channel-one', 'tagIds' => ['tag-one', 'tag-two']];
        $data = $page + ['totalUnanswered' => 1, 'items' => [$dialog, array_replace($dialog, ['id' => 'dialog-two', 'isUnanswered' => true])]];
        break;
    case '/dialog/details/dialog-one':
        $data = $session + ['client' => ['id' => 'client-one'], 'channelSpecificData' => ['fixture' => true], 'seen' => false];
        break;
    case '/dialog/sessions/dialog-one':
        $expected_get = $pagination;
        $data = $page + ['items' => [$session, array_replace($session, ['sessionId' => 'session-two', 'isOpen' => true])]];
        break;
    case '/dialog/group-clients/dialog-one':
        $data = [['id' => 'client-one', 'name' => 'Первый'], ['id' => 'client-two', 'name' => 'Второй']];
        break;
    case '/dialog/close/dialog-one':
    case '/dialog/answered/dialog-one':
    case '/dialog/unanswered/dialog-one':
        $expected_post = [];
        $data = !str_contains($path, '/unanswered/');
        break;
    case '/dialog/seen/dialog-one':
        $data = false;
        break;
    case '/dialog/set-operator/dialog-one':
        $expected_post = ['operator_id' => 'operator-one'];
        $data = true;
        break;
    case '/dialog/set-category/dialog-one':
        $expected_post = ['category_appointed_id' => 'category-one'];
        $data = true;
        break;
    case '/dialog/auto-assign-operator/dialog-one':
        $allowed_methods = ['POST', 'GET'];
        $data = false;
        break;
    case '/session/view/session-one':
        $data = $session + ['client' => ['id' => 'client-one'], 'channelSpecificData' => ['fixture' => true]];
        break;
    case '/messages':
        $expected_get = $pagination + ['dialogId' => 'dialog-one', 'onlyActive' => '0'];
        $data = $page + ['items' => [$message, array_replace($message, ['id' => 'message-two', 'text' => 'Второе'])]];
        break;
    case '/message/send':
        $expected_post = ['dialogId' => 'dialog-one', 'text' => 'Сообщение', 'replied_message_id' => 'previous-message'];
        if (isset($_FILES['file'])) {
            if (file_get_contents($_FILES['file']['tmp_name']) !== 'message attachment') {
                throw new RuntimeException('Повреждено вложение сообщения');
            }
        } else {
            $expected_post['url'] = 'https://example.invalid/file';
        }
        $data = ['ids' => ['sent-one', 'sent-two']];
        break;
    case '/message/delete/message-one':
        $allowed_methods = ['POST', 'GET'];
        $data = false;
        break;
    case '/message/update/message-one':
        $expected_post = ['text' => 'Изменённый текст'];
        $data = true;
        break;
    case '/template-message/list':
        $data = [
            'directories' => [
                ['id' => 'directory-one', 'name' => 'Первый', 'templates' => [['id' => 'template-one', 'message' => 'Первый текст', 'complex' => ['parts' => [['caption' => 'Подпись']]]]]],
                ['id' => 'directory-two', 'name' => 'Второй', 'templates' => [['id' => 'template-two', 'message' => 'Второй текст']]],
            ],
            'withoutDirectories' => ['templates' => [['id' => 'template-free', 'message' => 'Без каталога']]],
        ];
        break;
    case '/template-message/directories':
        $data = [['id' => 'directory-one', 'name' => 'Первый', 'projectId' => 'project-one'], ['id' => 'directory-two', 'name' => 'Второй', 'description' => 'Описание']];
        break;
    case '/tag/list':
        $data = [['id' => 'tag-one', 'tag' => 'Первый', 'project_id' => 'project-one'], ['id' => 'tag-two', 'tag' => 'Второй', 'color' => '#abcdef']];
        break;
    case '/appeal-categories/list':
        $data = [['id' => 'category-one', 'category' => 'Первая', 'projectId' => 'project-one'], ['id' => 'category-two', 'category' => 'Вторая', 'description' => 'Описание']];
        break;
    default:
        if (!preg_match('~^/(joinposter|moi-sklad)/(view-templates|create-template|update-template/template-one|delete-template/template-one)$~', $path, $parts)) {
            return false;
        }
        $integration = $parts[1];
        $action = $parts[2];
        $template = ['id' => 'template-one', 'title' => 'Шаблон', 'body' => 'Первый текст', 'active' => false, 'channel' => ['id' => 'channel-one', 'source' => ['phone' => 'fixture-phone']]];
        $template += $integration === 'joinposter' ? ['object' => 'incoming_order', 'event' => 'added'] : ['status' => 'fixture-status'];
        if ($action === 'view-templates') {
            $data = [$template, array_replace($template, ['id' => 'template-two', 'body' => 'Второй текст'])];
        } elseif ($action === 'delete-template/template-one') {
            $data = false;
        } else {
            $expected_post = ['title' => 'Шаблон', 'body' => 'Первый текст', 'target_channel' => 'channel-one', 'active' => '0'];
            $expected_post += $integration === 'joinposter' ? ['object' => 'incoming_order', 'event' => 'added'] : ['status' => 'fixture-status'];
            $data = $template;
        }
}

if (isset($expected_post)) {
    $allowed_methods = ['POST'];
}
if (!in_array($_SERVER['REQUEST_METHOD'], $allowed_methods, true) || (isset($expected_post) && $_POST !== $expected_post)) {
    throw new RuntimeException('Неверный HTTP-метод или POST-поля: ' . $path);
}
foreach ($expected_get as $key => $value) {
    if (($_GET[$key] ?? null) !== $value) {
        throw new RuntimeException('Неверный GET-параметр ' . $key . ': ' . $path);
    }
}
if (($_GET['token'] ?? null) !== 'fixture-token') {
    throw new RuntimeException('Отсутствует авторизация');
}
echo json_encode(['success' => true, 'data' => $data, 'errors' => [], 'errorsType' => null], JSON_THROW_ON_ERROR);
return true;

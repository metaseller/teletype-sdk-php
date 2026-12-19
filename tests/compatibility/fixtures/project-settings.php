<?php

declare(strict_types=1);

// Контракт fixture воспроизводит серверные actions и представления проекта, каналов и групп.
$group = [
    'id' => 'group-one', 'name' => 'Продажи', 'description' => 'Описание', 'color' => '#abcdef',
    'operatorIds' => ['operator-first', 'operator-owner'], 'supervisorIds' => ['operator-owner'],
    'channels' => [['channelId' => 'channel-one', 'canViewOtherDialogs' => false]],
    'directoryIds' => ['directory-one'], 'tagsAccessMode' => 10, 'tagsAccessModeName' => 'all',
    'tagIds' => ['tag-one'], 'appealCategoriesAccessMode' => 10, 'appealCategoriesAccessModeName' => 'all',
    'appealCategoryIds' => ['category-one'],
];
$channel = [
    'id' => 'channel-one', 'name' => 'Рабочий', 'type' => 'telegram', 'active' => true, 'state' => 'active',
    'supportsComplexMessages' => true, 'supportsSlideshowMessages' => false, 'dialogCount' => '3',
    'creationStep' => 30, 'source' => ['phone' => 'fixture-phone'],
];
$expected_post = null;
$expected_get = null;
$data = null;

switch ($path) {
    case '/project/details':
        $data = [
            'id' => 'project-fixture',
            'name' => 'Проект',
            'domain' => 'fixture',
            'owner_id' => 'operator-owner',
            'url' => 'https://example.invalid',
            'createdAt' => ['timestamp' => 1],
        ];
        break;
    case '/project/operators':
        if (($_SERVER['HTTP_X_AUTH_TOKEN'] ?? $_GET['token'] ?? null) === 'other-token') {
            echo json_encode(['success' => true, 'data' => [['id' => 'other-operator']]], JSON_THROW_ON_ERROR);
            return true;
        }
        $data = [
            ['id' => 'operator-first', 'name' => 'Первый', 'last_name' => 'Оператор', 'roles' => ['operator']],
            ['id' => 'operator-owner', 'name' => 'Второй', 'last_name' => 'Владелец', 'roles' => ['owner']],
        ];
        break;
    case '/project/balance':
        $data = ['balance' => 12345, 'promoDaysRemain' => 0, 'promoEndDate' => null, 'paidUntilDate' => '2026-12-31', 'promisedPayment' => 100];
        break;
    case '/project/api-status':
        $data = ['projectId' => 'project-fixture', 'webhookUrl' => null, 'activeWebhooks' => ['new message'], 'webhookErrorsCount' => 2];
        break;
    case '/project/tariff':
        $data = ['project' => ['id' => 'project-fixture'], 'active' => true, 'paid' => false, 'balance' => ['total' => 12345], 'options' => ['groups' => 1], 'paidEntities' => [['id' => 'entity-one']]];
        break;
    case '/project/update-public-api':
        $expected_post = $_POST['api_webhook'] === ''
            ? ['api_webhook' => '', 'active_webhooks' => '']
            : ['api_webhook' => 'https://example.invalid/webhook', 'active_webhooks' => ['new message', 'close dialog']];
        $data = true;
        break;
    case '/channels':
        $expected_get = ['page' => '2', 'pageSize' => '2', 'channelType' => 'phoneBased', 'onlyActive' => '0'];
        $data = ['currentPage' => 2, 'totalPages' => 3, 'totalItems' => 6, 'pageSize' => 2, 'items' => [$channel, array_replace($channel, ['id' => 'channel-two', 'active' => false, 'source' => ['username' => 'fixture-user']])]];
        break;
    case '/dialog/create':
        $expected_post = ['channelId' => 'channel-one', 'clientPhone' => 'fixture-phone', 'clientUsername' => 'fixture-user'];
        $data = ['id' => 'dialog-one', 'url' => 'https://example.invalid/dialog'];
        break;
    case '/channel/send-message':
        $expected_post = ['channelId' => 'channel-one', 'clientEmail' => 'client@example.invalid', 'text' => 'Привет', 'autoClose' => '0', 'replied_message_id' => 'message-reply'];
        if (isset($_FILES['file'])) {
            if (file_get_contents($_FILES['file']['tmp_name']) !== 'fixture attachment') {
                throw new RuntimeException('Содержимое вложения повреждено');
            }
        } else {
            $expected_post['url'] = 'https://example.invalid/file';
        }
        $data = ['dialog' => ['id' => 'dialog-one', 'url' => 'https://example.invalid/dialog'], 'messages' => ['message-one', 'message-two']];
        break;
    case '/whatsapp-edna/send-template/channel-one':
        $expected_post = ['dialogId' => 'dialog-one', 'templateId' => 'template-one'];
        if (isset($_POST['template_params'])) {
            $expected_post['template_params'] = ['text_variables' => ['Один', 'Два'], 'button_variables' => [['text' => 'Кнопка']]];
            $expected_post['template_options'] = ['comment' => 'Комментарий', 'sendDelay' => '0', 'priority' => 'NORMAL'];
        }
        $data = ['ids' => ['template-message-one', 'template-message-two']];
        break;
    case '/groups':
        $data = [$group, array_replace($group, ['id' => 'group-two', 'name' => 'Поддержка'])];
        break;
    case '/group/view/group-one':
        $data = $group;
        break;
    case '/group/view/missing':
        echo json_encode(['success' => false, 'errors' => [['code' => 404, 'message' => 'Group not found']], 'errorsType' => 'NotFoundException'], JSON_THROW_ON_ERROR);
        return true;
    case '/group/add-member/group-one':
    case '/group/remove-member/group-one':
        $expected_post = ['operatorId' => 'operator-first'];
        $data = !str_contains($path, 'remove-member');
        break;
    case '/group/add-channel/group-one':
    case '/group/remove-channel/group-one':
        $expected_post = ['channelId' => 'channel-one'];
        $data = !str_contains($path, 'remove-channel');
        break;
    case '/group/set-supervisor/group-one':
        $expected_post = ['operatorId' => 'operator-first', 'isSupervisor' => $_POST['isSupervisor'] ?? null];
        $data = $expected_post['isSupervisor'] === '1';
        break;
    case '/group/set-channel-visibility/group-one':
        $expected_post = ['channelId' => 'channel-one', 'canViewOtherDialogs' => $_POST['canViewOtherDialogs'] ?? null];
        $data = $expected_post['canViewOtherDialogs'] === '1';
        break;
    default:
        return false;
}

$expected_method = isset($expected_post) ? 'POST' : 'GET';
if ($_SERVER['REQUEST_METHOD'] !== $expected_method || (isset($expected_post) && $_POST !== $expected_post)) {
    throw new RuntimeException('Неверный HTTP-метод или состав POST-полей');
}
if (isset($expected_get) && array_diff_assoc($expected_get, $_GET)) {
    throw new RuntimeException('Неверные фильтры или пагинация');
}
if (($_GET['token'] ?? null) !== 'fixture-token') {
    throw new RuntimeException('Отсутствует авторизация');
}
echo json_encode(['success' => true, 'data' => $data, 'errors' => [], 'errorsType' => null], JSON_THROW_ON_ERROR);
return true;

<?php

declare(strict_types=1);

/**
 * Проверка клиентских контрактов настройки проекта через локальный HTTP fixture
 *
 * Подключается из runtime.php после создания клиента и запуска сервера
 *
 * @see Metaseller\TeletypeApp\services\TeletypeProjectService
 * @see Metaseller\TeletypeApp\services\TeletypeChannelService
 * @see Metaseller\TeletypeApp\services\TeletypeGroupService
 */
$balance = $sdk->projectService->getBalance();
assert($balance->balance === 12345 && $balance->promoEndDate === null && $balance->promisedPayment === 100);
assert($balance->asArray()['paidUntilDate'] === '2026-12-31');
$status = $sdk->projectService->getApiStatus();
assert($status->activeWebhooks === ['new message'] && $status->webhookErrorsCount === 2);
$tariff = $sdk->projectService->getTariff();
assert($tariff->balance === ['total' => 12345] && $tariff->options === ['groups' => 1]);
assert($tariff->paidEntities === [['id' => 'entity-one']]);
assert($sdk->projectService->updatePublicApi('https://example.invalid/webhook', ['new message', 'close dialog']));
assert($sdk->projectService->updatePublicApi(''));

$channels = $sdk->channelService;
$groups = $sdk->groupService;
assert($sdk->channelService === $channels && $sdk->groupService === $groups);
$page = $channels->getChannels(['page' => 2, 'pageSize' => 2, 'channelType' => 'phoneBased', 'onlyActive' => false]);
assert($page->currentPage === 2 && $page->totalPages === 3 && $page->totalItems === 6 && $page->pageSize === 2);
$items = $page->items;
assert(count($items) === 2 && $items[0]->id === 'channel-one' && $items[1]->id === 'channel-two');
assert($items[0]->source === ['phone' => 'fixture-phone'] && $items[1]->source === ['username' => 'fixture-user']);
assert($items[1]->active === false && $items[0]->supportsSlideshowMessages === false);
assert($page->asArray()['items'][1]['id'] === 'channel-two');
$dialog = $channels->createDialog('channel-one', ['clientPhone' => 'fixture-phone', 'clientUsername' => 'fixture-user']);
assert($dialog->id === 'dialog-one' && $dialog->url === 'https://example.invalid/dialog');
$params = ['clientEmail' => 'client@example.invalid', 'text' => 'Привет', 'autoClose' => false, 'replied_message_id' => 'message-reply'];
$result = $channels->sendMessage('channel-one', $params + ['url' => 'https://example.invalid/file']);
assert($result->dialog->id === 'dialog-one' && $result->messages === ['message-one', 'message-two']);
$file = tempnam(sys_get_temp_dir(), 'sdk-attachment-');
try {
    file_put_contents($file, 'fixture attachment');
    $result = $channels->sendMessage('channel-one', $params + ['file' => new CURLFile($file, 'text/plain', 'fixture.txt')]);
    assert($result->messages === ['message-one', 'message-two']);
} finally {
    unlink($file);
}

$template_result = $channels->sendWhatsappEdnaTemplate('channel-one', 'dialog-one', 'template-one', [
    'text_variables' => ['first' => 'Один', 'second' => 'Два'],
    'button_variables' => [['text' => 'Кнопка']],
], ['comment' => 'Комментарий', 'sendDelay' => 0, 'priority' => 'NORMAL']);
assert($template_result->ids === ['template-message-one', 'template-message-two']);
assert($channels->sendWhatsappEdnaTemplate('channel-one', 'dialog-one', 'template-one')->ids === ['template-message-one', 'template-message-two']);

$list = $groups->getGroups();
assert(count($list) === 2 && $list[0]->id === 'group-one' && $list[1]->id === 'group-two');
assert($list[1]->name === 'Поддержка' && $list[0]->supervisorIds === ['operator-owner']);
$group = $groups->getGroup('group-one');
assert($group->asArray() === $list[0]->asArray());
assert($group->channels === [['channelId' => 'channel-one', 'canViewOtherDialogs' => false]]);
assert($group->directoryIds === ['directory-one'] && $group->appealCategoryIds === ['category-one']);
assert($groups->addMember('group-one', 'operator-first'));
assert($groups->removeMember('group-one', 'operator-first') === false, 'Результат false не должен превращаться в true');
assert($groups->addChannel('group-one', 'channel-one'));
assert($groups->removeChannel('group-one', 'channel-one') === false);
foreach ([true, false] as $flag) {
    assert($groups->setSupervisor('group-one', 'operator-first', $flag) === $flag);
    assert($groups->setChannelVisibility('group-one', 'channel-one', $flag) === $flag);
}
try {
    $groups->getGroup('missing');
    throw new RuntimeException('Ожидалась ошибка отсутствующей группы');
} catch (Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext $exception) {
    assert($exception->getErrorCode() === '404' && $exception->getErrorType() === 'NotFoundException');
}
$sdk->updateApiToken('fixture-token');
assert($sdk->channelService !== $channels && $sdk->groupService !== $groups);
echo 'OK: Project, Channels, Groups contracts' . PHP_EOL;

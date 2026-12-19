<?php

declare(strict_types=1);

/**
 * HTTP-контракты клиентов, диалогов и сессий; подключается из runtime.php
 *
 * @see Metaseller\TeletypeApp\services\TeletypeClientService
 * @see Metaseller\TeletypeApp\services\TeletypeDialogService
 * @see Metaseller\TeletypeApp\services\TeletypeSessionService
 */
$clients = $sdk->clientService;
$dialogs = $sdk->dialogService;
$pagination = ['page' => 2, 'pageSize' => 2];
$page = $clients->getClients($pagination + ['clientPhone' => 'fixture-phone', 'tagIds' => ['tag-one', 'tag-two']]);
assert(isset($page->items) && !empty($page->items), 'Страница с клиентами не должна считаться пустой');
assert($page->currentPage === 2 && $page->totalItems === 8 && $page->totalPages === 4 && $page->pageSize === 2);
$items = $page->items;
assert(count($items) === 2 && $items[0]->id === 'client-one' && $items[1]->id === 'client-two');
assert($items[0]->name === 'Первый' && $items[1]->name === 'Второй');
assert(isset($items[0]->telegramBot) && !isset($items[0]->email) && !isset($items[0]->unknown));
$client = $clients->getClients(['clientId' => 'client-one']);
assert($client instanceof Metaseller\TeletypeApp\models\TeletypeClient && $client->id === 'client-one');
$client = $clients->getClient('client-one');
assert($client->telegramBot === ['id' => 'tg-client'] && $client->gender === 2);
assert($client->customFields === ['loyal' => false] && $client->info === ['additionalPayload' => ['source' => 'fixture']]);
$client = $clients->updateClient('client-one', ['name' => 'Новое имя', 'email' => 'fixture@example.invalid', 'force_additional_payload' => false, 'additional_payload' => '{"source":"fixture"}']);
assert($client->name === 'Новое имя');
$last = $clients->getLastDialog('client-one', ['channelType' => 'telegram', 'onlyActive' => false]);
assert($last->id === 'dialog-one' && $last->sessionId === false && $last->url === false);
assert($clients->addTag('client-one', 'tag-one'));
assert($clients->removeTag('client-one', 'tag-one') === false);
assert($clients->getCustomFields('client-one') === ['loyal' => false, 'count' => 0, 'description' => null]);
assert($clients->setCustomFields('client-one', ['loyal' => false, 'count' => 0, 'description' => '', 'rating' => null]) === ['loyal' => false, 'count' => 0, 'description' => null]);
$notes = $clients->getNotes('client-one');
assert(count($notes) === 2 && $notes[0]->id === 'note-one' && $notes[1]->id === 'note-two');
assert($notes[0]->personId === 'client-one' && $notes[0]->createdAt === '2026-12-08T00:00:00+00:00');
assert($notes[1]->text === 'Вторая заметка');
assert($clients->createNote('client-one', 'Новая заметка')->id === 'note-created');
assert($clients->deleteNote('note-one') === false);

$page = $dialogs->getDialogs($pagination + ['status' => 'all', 'channelId' => 'channel-one', 'tagIds' => ['tag-one', 'tag-two']]);
assert($page->currentPage === 2 && $page->pageSize === 2 && $page->totalUnanswered === 1);
$items = $page->items;
assert(count($items) === 2 && $items[0]->id === 'dialog-one' && $items[1]->id === 'dialog-two');
assert($items[1]->isUnanswered && $items[0]->lastMessage === ['id' => 'message-one']);
$details = $dialogs->getDialog('dialog-one');
assert($details->sessionId === 'session-one' && $details->channelSpecificData === ['fixture' => true] && $details->seen === false);
$sessions = $dialogs->getSessions('dialog-one', $pagination);
assert($sessions->totalPages === 4 && $sessions->currentPage === 2);
$items = $sessions->items;
assert(count($items) === 2 && $items[0]->sessionId === 'session-one' && $items[1]->sessionId === 'session-two');
assert($items[0]->isOpen === false && $items[1]->isOpen === true);
$members = $dialogs->getGroupClients('dialog-one');
assert(count($members) === 2 && $members[0]->id === 'client-one' && $members[1]->id === 'client-two');
assert($members[1]->name === 'Второй');
assert($dialogs->closeDialog('dialog-one'));
assert($dialogs->markSeen('dialog-one') === false);
assert($dialogs->markAnswered('dialog-one'));
assert($dialogs->markUnanswered('dialog-one') === false);
assert($dialogs->setOperator('dialog-one', 'operator-one'));
assert($dialogs->setCategory('dialog-one', 'category-one'));
assert($dialogs->autoAssignOperator('dialog-one') === false);
$session = $sdk->sessionService->getSession('session-one');
assert($session->sessionId === 'session-one' && $session->rate === 0 && $session->closedAt === null);
try {
    $clients->getClient('missing');
    throw new RuntimeException('Ожидалась ошибка отсутствующего клиента');
} catch (Metaseller\TeletypeApp\exceptions\TeletypeBadRequestExceptionWithContext $exception) {
    assert($exception->getErrorCode() === '404' && $exception->getErrorType() === 'PersonNotFoundException');
}
echo 'OK: Clients, Dialogs, Sessions contracts' . PHP_EOL;

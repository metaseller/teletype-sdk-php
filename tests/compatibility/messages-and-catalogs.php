<?php

declare(strict_types=1);

/**
 * HTTP-контракты сообщений и каталогов Public API; подключается из runtime.php
 *
 * @see Metaseller\TeletypeApp\services\TeletypeMessageService
 * @see Metaseller\TeletypeApp\services\TeletypeTemplateMessageService
 * @see Metaseller\TeletypeApp\services\TeletypeTagService
 * @see Metaseller\TeletypeApp\services\TeletypeAppealCategoryService
 */
$messages = $sdk->messageService;
$page = $messages->getMessages(['page' => 2, 'pageSize' => 2, 'dialogId' => 'dialog-one', 'onlyActive' => false]);
assert($page->totalItems === 8 && $page->totalPages === 4 && $page->pageSize === 2 && $page->currentPage === 2);
$items = $page->items;
assert(count($items) === 2 && $items[0]->id === 'message-one' && $items[1]->id === 'message-two');
assert($items[0]->text === 'Первое' && $items[1]->text === 'Второе');
assert($items[0]->attachments[0]['filename'] === 'fixture.txt' && $items[0]->repliedMessage === ['id' => 'previous-message']);
assert($items[1]->seen === false);
assert(isset($items[1]->seen) && empty($items[1]->seen));
$params = ['text' => 'Сообщение', 'replied_message_id' => 'previous-message'];
assert($messages->sendMessage('dialog-one', $params + ['url' => 'https://example.invalid/file'])->ids === ['sent-one', 'sent-two']);
$file = tempnam(sys_get_temp_dir(), 'message-file-');
try {
    file_put_contents($file, 'message attachment');
    assert($messages->sendMessage('dialog-one', $params + ['file' => new CURLFile($file, 'text/plain', 'fixture.txt')])->ids === ['sent-one', 'sent-two']);
} finally {
    unlink($file);
}
assert($messages->deleteMessage('message-one') === false);
assert($messages->updateMessage('message-one', 'Изменённый текст'));
$collection = $sdk->templateMessageService->getTemplates();
$directories = $collection->directories;
assert(count($directories) === 2 && $directories[0]->id === 'directory-one' && $directories[1]->id === 'directory-two');
assert($directories[0]->templates[0]->id === 'template-one' && $directories[1]->templates[0]->id === 'template-two');
assert($directories[0]->templates[0]->complex === ['parts' => [['caption' => 'Подпись']]]);
assert($collection->withoutDirectories === ['templates' => [['id' => 'template-free', 'message' => 'Без каталога']]]);
$directories = $sdk->templateMessageService->getDirectories();
assert(count($directories) === 2 && $directories[0]->id === 'directory-one' && $directories[1]->id === 'directory-two');
assert($directories[1]->description === 'Описание');
$tags = $sdk->tagService->getTags();
assert(count($tags) === 2 && $tags[0]->id === 'tag-one' && $tags[1]->id === 'tag-two');
assert($tags[0]->projectId === 'project-one' && $tags[1]->color === '#abcdef');
assert($tags[0]->sortOrder === 3 && $tags[1]->sortOrder === null);
assert($tags[0]->asArray()['sortOrder'] === 3);
$categories = $sdk->appealCategoryService->getCategories();
assert(count($categories) === 2 && $categories[0]->id === 'category-one' && $categories[1]->id === 'category-two');
assert($categories[1]->category === 'Вторая' && $categories[0]->projectId === 'project-one');
assert($page->asArray()['items'][1]['text'] === 'Второе');
echo 'OK: Messages, Templates, Tags, Categories contracts' . PHP_EOL;

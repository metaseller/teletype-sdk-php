<?php

declare(strict_types=1);

/**
 * HTTP-контракты CRM-шаблонов и жизненного цикла новых сервисов
 *
 * @see Metaseller\TeletypeApp\services\TeletypeJoinposterService
 * @see Metaseller\TeletypeApp\services\TeletypeMoiSkladService
 * @see Metaseller\TeletypeApp\TeletypeServices
 */
foreach (['joinposterService', 'moiSkladService'] as $service_name) {
    $integration = $sdk->{$service_name};
    $templates = $integration->getTemplates();
    assert(count($templates) === 2 && $templates[0]->id === 'template-one' && $templates[1]->id === 'template-two');
    assert($templates[0]->body === 'Первый текст' && $templates[1]->body === 'Второй текст');
    assert($templates[0]->channel['source'] === ['phone' => 'fixture-phone']);
    $attributes = ['title' => 'Шаблон', 'body' => 'Первый текст', 'target_channel' => 'channel-one', 'active' => false];
    $attributes += $service_name === 'joinposterService' ? ['object' => 'incoming_order', 'event' => 'added'] : ['status' => 'fixture-status'];
    $created = $integration->createTemplate($attributes);
    assert($created->id === 'template-one' && $created->active === false && $created->body === 'Первый текст');
    $updated = $integration->updateTemplate('template-one', $attributes);
    assert($updated->title === 'Шаблон' && $updated->channel['id'] === 'channel-one');
    assert($integration->deleteTemplate('template-one') === false);
}

$service_names = ['clientService', 'dialogService', 'sessionService', 'messageService', 'templateMessageService', 'tagService', 'appealCategoryService', 'joinposterService', 'moiSkladService'];
$instances = [];
foreach ($service_names as $service_name) {
    $instances[$service_name] = $sdk->{$service_name};
    assert($sdk->{$service_name} === $instances[$service_name], 'Сервис должен повторно использоваться фабрикой');
}
$sdk->updateAppName('remaining-api-fixture');
foreach ($service_names as $service_name) {
    assert($sdk->{$service_name} !== $instances[$service_name], 'Изменение конфигурации должно сбросить каждый сервис');
}
echo 'OK: CRM templates and service lifecycle contracts' . PHP_EOL;

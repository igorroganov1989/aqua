<?php

declare(strict_types=1);

use Bitrix\Main\Localization\Loc;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

Loc::loadMessages(__FILE__);

$arComponentDescription = [
    'NAME' => Loc::getMessage('AQUATERRA_PUMP_SELECTOR_NAME'),
    'DESCRIPTION' => Loc::getMessage('AQUATERRA_PUMP_SELECTOR_DESCRIPTION'),
    'PATH' => [
        'ID' => 'content',
        'CHILD' => [
            'ID' => 'aquaterra',
            'NAME' => Loc::getMessage('AQUATERRA_COMPONENTS_GROUP'),
        ],
    ],
    'CACHE_PATH' => 'Y',
    'COMPLEX' => 'N',
];

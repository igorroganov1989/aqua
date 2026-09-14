<?php

declare(strict_types=1);

use Aquaterra\Pumpselector\Service\CatalogService;
use Aquaterra\Pumpselector\Service\SelectionService;
use Bitrix\Main\DI\ServiceLocator;

return [
    'services' => [
        'value' => [
            CatalogService::class => [
                'className' => CatalogService::class,
            ],
            SelectionService::class => [
                'constructor' => static function (): SelectionService {
                    /** @var CatalogService $catalogService */
                    $catalogService = ServiceLocator::getInstance()->get(CatalogService::class);

                    return new SelectionService($catalogService);
                },
            ],
        ],
        'readonly' => true,
    ],
];


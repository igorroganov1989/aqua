<?php

declare(strict_types=1);

use Aquaterra\Pumpselector\Service\CatalogService;
use Aquaterra\Pumpselector\Service\SelectionService;
use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Error;
use Bitrix\Main\ErrorCollection;
use Bitrix\Main\Errorable;
use Bitrix\Main\Loader;
use Bitrix\Main\DI\ServiceLocator;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

final class AquaterraPumpSelectorComponent extends CBitrixComponent implements Controllerable, Errorable
{
    private ErrorCollection $errorCollection;

    public function onPrepareComponentParams($arParams): array
    {
        $this->errorCollection  = new ErrorCollection();
        $arParams['CACHE_TIME'] = max(0, (int)($arParams['CACHE_TIME'] ?? 3600));

        return $arParams;
    }

    public function configureActions(): array
    {
        return [
            'select' => [
                'prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_POST]),
                    new ActionFilter\Csrf(),
                ],
            ],
        ];
    }

    public function executeComponent(): void
    {
        try {
            Loader::requireModule('aquaterra.pumpselector');

            if ($this->startResultCache()) {
                $catalog                   = $this->getCatalogService();
                $this->arResult['FILTERS'] = $catalog->getFilters();
                $this->includeComponentTemplate();
            }
        } catch (Throwable $error) {
            $this->abortResultCache();
            ShowError($error->getMessage());
        }
    }

    /** @return array<string, mixed>|null */
    public function selectAction(
        float  $q,
        float  $h,
        ?int   $rpm = null,
        ?float $powerMax = null,
        ?int   $dn = null,
        array  $brands = [],
        string $inStockOnly = 'N'
    ): ?array
    {
        if ($q <= 0 || $h <= 0) {
            $this->errorCollection->setError(new Error('Расход и напор должны быть больше нуля.'));
            return null;
        }

        $safeBrands = array_values(array_filter(
            array_map(static fn(mixed $brand): string => trim((string)$brand), $brands),
            static fn(string $brand): bool => $brand !== ''
        ));

        try {
            Loader::requireModule('aquaterra.pumpselector');

            return $this->getSelectionService()->select([
                'q' => $q,
                'h' => $h,
                'rpm' => $rpm,
                'powerMax' => $powerMax,
                'dn' => $dn,
                'brands' => $safeBrands,
                // По умолчанию показываем все подходящие модели, включая «под заказ».
                'inStockOnly' => in_array(strtoupper($inStockOnly), ['Y', '1', 'TRUE'], true),
            ]);
        } catch (Throwable $error) {
            $this->errorCollection->setError(new Error($error->getMessage()));
            return null;
        }
    }

    public function getErrors(): array
    {
        return $this->errorCollection->toArray();
    }

    public function getErrorByCode($code): ?Error
    {
        return $this->errorCollection->getErrorByCode((string)$code);
    }

    protected function listKeysSignedParameters(): array
    {
        return ['CACHE_TIME'];
    }

    private function getCatalogService(): CatalogService
    {
        return ServiceLocator::getInstance()->get(CatalogService::class);
    }

    private function getSelectionService(): SelectionService
    {
        return ServiceLocator::getInstance()->get(SelectionService::class);
    }
}

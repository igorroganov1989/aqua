<?php
/**
 * Одноразовый CLI-скрипт: создать регион «Самара» в инфоблоке Aspro по образцу Саратова.
 *
 * Каталог: https://aquaterra.pro/samara/
 *
 * Запуск на сервере:
 * php -f local/php_interface/tools/setup_samara_region.php
 */

$_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../../..');
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

if (PHP_SAPI !== 'cli') {
    die('CLI only');
}

use Bitrix\Main\Loader;

const SOURCE_DOMAIN = 'saratov.aquaterra.pro';
const TARGET_PATH = 'samara';
const TARGET_NAME = 'Самара';

const TEXT_REPLACEMENTS = [
    'saratov.aquaterra.pro' => 'aquaterra.pro/samara',
    'https://saratov.aquaterra.pro' => 'https://aquaterra.pro/samara',
    'Saratov' => 'Samara',
    'SARATOV' => 'SAMARA',
    'Саратов' => 'Самара',
    'саратов' => 'самара',
    'Саратове' => 'Самаре',
    'саратове' => 'самаре',
    'Саратова' => 'Самары',
    'саратова' => 'самары',
    'Саратову' => 'Самару',
    'саратову' => 'самару',
    'Саратовом' => 'Самарой',
    'саратовом' => 'самарой',
];

if (!Loader::includeModule('iblock') || !Loader::includeModule('aspro.max')) {
    fwrite(STDERR, "Required modules iblock/aspro.max are not available.\n");
    exit(1);
}

$regionsIblockId = (int)\CMaxCache::$arIBlocks[SITE_ID]['aspro_max_regions']['aspro_max_regions'][0];
if ($regionsIblockId <= 0) {
    $regionsIblockId = (int)\CMaxCache::$arIBlocks['s1']['aspro_max_regions']['aspro_max_regions'][0];
}

if ($regionsIblockId <= 0) {
    fwrite(STDERR, "Regions iblock ID not found.\n");
    exit(1);
}

$sourceElement = findRegionByDomain($regionsIblockId, SOURCE_DOMAIN);
if (!$sourceElement) {
    fwrite(STDERR, 'Source region with MAIN_DOMAIN=' . SOURCE_DOMAIN . " not found.\n");
    exit(1);
}

$existing = findRegionByPath($regionsIblockId, TARGET_PATH);
if ($existing) {
    echo 'Region already exists: ID=' . $existing['ID'] . ', NAME=' . $existing['NAME'] . PHP_EOL;
    echo 'Set APP_REGION_SAMARA_ID=' . $existing['ID'] . ' in local/php_interface/constants.php' . PHP_EOL;
    exit(0);
}

$sourceId = (int)$sourceElement['ID'];
$properties = loadElementProperties($regionsIblockId, $sourceId);
$properties = replaceProperties($properties);

$fields = [
    'IBLOCK_ID' => $regionsIblockId,
    'ACTIVE' => 'Y',
    'NAME' => TARGET_NAME,
    'CODE' => TARGET_PATH,
    'SORT' => (int)$sourceElement['SORT'] + 10,
    'PREVIEW_TEXT' => replaceText((string)$sourceElement['PREVIEW_TEXT']),
    'PREVIEW_TEXT_TYPE' => $sourceElement['PREVIEW_TEXT_TYPE'] ?: 'text',
    'DETAIL_TEXT' => replaceText((string)$sourceElement['DETAIL_TEXT']),
    'DETAIL_TEXT_TYPE' => $sourceElement['DETAIL_TEXT_TYPE'] ?: 'text',
    'PROPERTY_VALUES' => $properties,
];

$element = new CIBlockElement();
$newId = (int)$element->Add($fields);

if ($newId <= 0) {
    fwrite(STDERR, 'Failed to create region: ' . $element->LAST_ERROR . PHP_EOL);
    exit(1);
}

echo 'Created Samara region ID=' . $newId . ' (copied from ID=' . $sourceId . ')' . PHP_EOL;
echo 'Catalog path: /samara/' . PHP_EOL;
echo 'Set APP_REGION_SAMARA_ID=' . $newId . ' in local/php_interface/constants.php' . PHP_EOL;
echo 'Clear Aspro cache and regenerate sitemap in admin if needed.' . PHP_EOL;

function findRegionByDomain(int $iblockId, string $domain): ?array
{
    $res = CIBlockElement::GetList(
        ['ID' => 'ASC'],
        [
            'IBLOCK_ID' => $iblockId,
            'ACTIVE' => 'Y',
            'PROPERTY_MAIN_DOMAIN' => $domain,
        ],
        false,
        ['nTopCount' => 1],
        ['ID', 'IBLOCK_ID', 'NAME', 'CODE', 'SORT', 'PREVIEW_TEXT', 'PREVIEW_TEXT_TYPE', 'DETAIL_TEXT', 'DETAIL_TEXT_TYPE']
    );

    return $res->Fetch() ?: null;
}

function findRegionByPath(int $iblockId, string $path): ?array
{
    $res = CIBlockElement::GetList(
        ['ID' => 'ASC'],
        [
            'IBLOCK_ID' => $iblockId,
            'ACTIVE' => 'Y',
            [
                'LOGIC' => 'OR',
                ['=CODE' => $path],
                ['=PROPERTY_MAIN_DOMAIN' => $path],
                ['=PROPERTY_MAIN_DOMAIN' => '/' . $path . '/'],
            ],
        ],
        false,
        ['nTopCount' => 1],
        ['ID', 'IBLOCK_ID', 'NAME', 'CODE']
    );

    return $res->Fetch() ?: null;
}

function loadElementProperties(int $iblockId, int $elementId): array
{
    $properties = [];
    $res = CIBlockElement::GetProperty($iblockId, $elementId, ['sort' => 'asc'], ['ACTIVE' => 'Y']);
    while ($prop = $res->Fetch()) {
        $code = (string)$prop['CODE'];
        if ($code === '') {
            continue;
        }

        if ($prop['MULTIPLE'] === 'Y') {
            if (!isset($properties[$code])) {
                $properties[$code] = [];
            }
            if ($prop['VALUE'] !== '' && $prop['VALUE'] !== null) {
                $properties[$code][] = replacePropertyValue($code, $prop['VALUE']);
            }
            continue;
        }

        if ($code === 'MAIN_DOMAIN') {
            $properties[$code] = TARGET_PATH;
            continue;
        }

        $properties[$code] = replacePropertyValue($code, $prop['VALUE']);
    }

    return $properties;
}

function replacePropertyValue(string $code, mixed $value): mixed
{
    if (is_array($value)) {
        if (isset($value['TEXT'])) {
            $value['TEXT'] = replaceText((string)$value['TEXT']);
            return $value;
        }

        foreach ($value as $key => $item) {
            $value[$key] = replacePropertyValue($code, $item);
        }

        return $value;
    }

    if (!is_string($value) || $value === '') {
        return $value;
    }

    return replaceText($value);
}

function replaceProperties(array $properties): array
{
    foreach ($properties as $code => $value) {
        if ($code === 'MAIN_DOMAIN') {
            $properties[$code] = TARGET_PATH;
            continue;
        }

        $properties[$code] = replacePropertyValue((string)$code, $value);
    }

    return $properties;
}

function replaceText(string $text): string
{
    return strtr($text, TEXT_REPLACEMENTS);
}

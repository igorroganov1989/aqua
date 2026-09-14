<?php

namespace lib\seo;

use Bitrix\Main\Web\Json;
use CFile;
use CMain;

/**
 * Builds JSON-LD Product (+ Offer/AggregateOffer + AggregateRating) for catalog.element/main template.
 */
class ProductJsonLd
{
    public static function render(array $arResult, array $arParams = [], array $templateData = []): string
    {
        if (empty($arResult['ID']) || empty($arResult['NAME'])) {
            return '';
        }

        $origin = self::origin();

        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => self::text($arResult['NAME']),
            'sku' => (string)$arResult['ID'],
            'url' => $origin . ($arResult['DETAIL_PAGE_URL'] ?? ''),
        ];

        $description = self::pickDescription($arResult);
        if ($description !== '') {
            $data['description'] = $description;
        }

        $images = self::collectImages($arResult, $origin);
        if ($images) {
            $data['image'] = count($images) === 1 ? $images[0] : $images;
        }

        $article = self::pickArticle($arResult);
        if ($article !== '') {
            $data['mpn'] = $article;
        }

        if (!empty($arResult['BRAND_ITEM']['NAME'])) {
            $data['brand'] = [
                '@type' => 'Brand',
                'name' => self::text($arResult['BRAND_ITEM']['NAME']),
            ];
        }

        if (!empty($arResult['CATEGORY_PATH'])) {
            $data['category'] = self::text($arResult['CATEGORY_PATH']);
        }

        $rating = self::buildAggregateRating($arResult);
        if ($rating) {
            $data['aggregateRating'] = $rating;
        }

        $offers = self::buildOffers($arResult, $origin, $templateData);
        if ($offers) {
            $data['offers'] = $offers;
        }

        try {
            $json = Json::encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        } catch (\Throwable $e) {
            return '';
        }

        return '<script type="application/ld+json">' . $json . '</script>';
    }

    private static function origin(): string
    {
        $scheme = CMain::IsHTTPS() ? 'https' : 'http';
        $host   = (string)($_SERVER['HTTP_HOST'] ?? '');
        return $host !== '' ? $scheme . '://' . $host : '';
    }

    private static function text($value): string
    {
        $value = is_array($value) ? '' : (string)$value;
        $value = strip_tags($value);
        $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $value = preg_replace('/\s+/u', ' ', $value);
        return trim((string)$value);
    }

    private static function pickDescription(array $arResult): string
    {
        $candidates = [
            $arResult['IPROPERTY_VALUES']['ELEMENT_META_DESCRIPTION'] ?? null,
            $arResult['PREVIEW_TEXT'] ?? null,
            $arResult['DETAIL_TEXT'] ?? null,
        ];
        foreach ($candidates as $value) {
            $text = self::text($value);
            if ($text !== '') {
                return mb_substr($text, 0, 500);
            }
        }
        return '';
    }

    private static function pickArticle(array $arResult): string
    {
        $paths = [
            ['PROPERTIES', 'ARTICLE', 'VALUE'],
            ['PROPERTIES', 'ARTNUMBER', 'VALUE'],
            ['PROPERTIES', 'CML2_ARTICLE', 'VALUE'],
        ];
        foreach ($paths as $path) {
            $value = $arResult;
            foreach ($path as $key) {
                if (!is_array($value) || !array_key_exists($key, $value)) {
                    $value = null;
                    break;
                }
                $value = $value[$key];
            }
            $text = self::text($value);
            if ($text !== '') {
                return $text;
            }
        }
        return '';
    }

    private static function collectImages(array $arResult, string $origin): array
    {
        $urls = [];

        $pictures = [];
        if (!empty($arResult['DETAIL_PICTURE'])) {
            $pictures[] = $arResult['DETAIL_PICTURE'];
        }
        if (!empty($arResult['PREVIEW_PICTURE'])) {
            $pictures[] = $arResult['PREVIEW_PICTURE'];
        }
        if (!empty($arResult['MORE_PHOTO']) && is_array($arResult['MORE_PHOTO'])) {
            foreach ($arResult['MORE_PHOTO'] as $picture) {
                $pictures[] = $picture;
            }
        }

        foreach ($pictures as $picture) {
            $src = null;
            if (is_array($picture)) {
                $src = $picture['SRC'] ?? ($picture['src'] ?? null);
                if (!$src && !empty($picture['ID'])) {
                    $src = CFile::GetPath($picture['ID']);
                }
            } elseif (is_numeric($picture)) {
                $src = CFile::GetPath($picture);
            } elseif (is_string($picture)) {
                $src = $picture;
            }
            if (!$src) {
                continue;
            }
            $absolute = self::absolutize($src, $origin);
            if ($absolute !== '' && !in_array($absolute, $urls, true)) {
                $urls[] = $absolute;
            }
        }

        return $urls;
    }

    private static function absolutize(string $url, string $origin): string
    {
        $url = trim($url);
        if ($url === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $url)) {
            return $url;
        }
        if (strpos($url, '//') === 0) {
            $scheme = CMain::IsHTTPS() ? 'https' : 'http';
            return $scheme . ':' . $url;
        }
        if (strpos($url, '/') !== 0) {
            $url = '/' . $url;
        }
        return $origin . $url;
    }

    private static function buildAggregateRating(array $arResult): ?array
    {
        $rating = $arResult['PROPERTIES']['EXTENDED_REVIEWS_RAITING']['VALUE'] ?? null;
        $count  = $arResult['PROPERTIES']['EXTENDED_REVIEWS_COUNT']['VALUE'] ?? null;

        $rating = is_array($rating) ? reset($rating) : $rating;
        $count  = is_array($count) ? reset($count) : $count;

        $rating = (float)$rating;
        $count  = (int)$count;
        if ($rating <= 0 || $count <= 0) {
            return null;
        }

        return [
            '@type' => 'AggregateRating',
            'ratingValue' => round($rating, 1),
            'reviewCount' => $count,
            'bestRating' => 5,
            'worstRating' => 1,
        ];
    }

    private static function buildOffers(array $arResult, string $origin, array $templateData): ?array
    {
        $currency = self::pickCurrency($arResult);

        if (!empty($arResult['OFFERS']) && is_array($arResult['OFFERS'])) {
            $offerList = [];
            $prices    = [];

            foreach ($arResult['OFFERS'] as $arOffer) {
                $price = self::offerPrice($arOffer['MIN_PRICE'] ?? null);
                if ($price === null) {
                    continue;
                }
                $prices[]    = $price;
                $offerList[] = array_filter([
                    '@type' => 'Offer',
                    'sku' => isset($arOffer['ID']) ? (string)$arOffer['ID'] : null,
                    'price' => $price,
                    'priceCurrency' => $currency,
                    'availability' => !empty($arOffer['CAN_BUY']) ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                    'url' => isset($arOffer['DETAIL_PAGE_URL']) ? $origin . $arOffer['DETAIL_PAGE_URL'] : null,
                ], static fn($v) => $v !== null && $v !== '');
            }

            if ($offerList && $currency) {
                return [
                    '@type' => 'AggregateOffer',
                    'offerCount' => count($offerList),
                    'lowPrice' => min($prices),
                    'highPrice' => max($prices),
                    'priceCurrency' => $currency,
                    'offers' => $offerList,
                ];
            }
        }

        $minPrice = self::normalizePrice($arResult['MIN_PRICE'] ?? null);
        $price    = self::offerPrice($minPrice);
        if ($price === null || !$currency) {
            return null;
        }

        $inStock = !empty($templateData['TOTAL_COUNT'])
            || !empty($arResult['CAN_BUY'])
            || (isset($arResult['CATALOG_AVAILABLE']) && $arResult['CATALOG_AVAILABLE'] === 'Y');

        $offer = [
            '@type' => 'Offer',
            'price' => $price,
            'priceCurrency' => $currency,
            'availability' => $inStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'url' => $origin . ($arResult['DETAIL_PAGE_URL'] ?? ''),
        ];

        if (!empty($minPrice['DISCOUNT_DATE_TO']) && is_string($minPrice['DISCOUNT_DATE_TO'])) {
            $ts = MakeTimeStamp($minPrice['DISCOUNT_DATE_TO']);
            if ($ts) {
                $offer['priceValidUntil'] = date('Y-m-d', $ts);
            }
        }

        return $offer;
    }

    private static function normalizePrice(mixed $price): array
    {
        return is_array($price) ? $price : [];
    }

    private static function offerPrice(mixed $price): ?float
    {
        $price = self::normalizePrice($price);
        foreach (['DISCOUNT_VALUE', 'VALUE', 'PRICE'] as $key) {
            if (isset($price[$key]) && $price[$key] !== '' && $price[$key] !== null) {
                $num = (float)$price[$key];
                if ($num > 0) {
                    return round($num, 2);
                }
            }
        }
        return null;
    }

    private static function pickCurrency(array $arResult): string
    {
        $candidates = [
            self::normalizePrice($arResult['MIN_PRICE'] ?? null)['CURRENCY'] ?? null,
            self::normalizePrice($arResult['MAX_PRICE'] ?? null)['CURRENCY'] ?? null,
        ];
        if (!empty($arResult['OFFERS'][0])) {
            $candidates[] = self::normalizePrice($arResult['OFFERS'][0]['MIN_PRICE'] ?? null)['CURRENCY'] ?? null;
        }
        foreach ($candidates as $value) {
            if (is_string($value) && $value !== '') {
                return self::normalizeCurrency($value);
            }
        }
        return '';
    }

    private static function normalizeCurrency(string $code): string
    {
        $map  = [
            'RUR' => 'RUB',
        ];
        $code = strtoupper(trim($code));
        return $map[$code] ?? $code;
    }
}
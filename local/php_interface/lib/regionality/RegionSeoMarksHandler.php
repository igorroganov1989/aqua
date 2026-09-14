<?php

namespace lib\regionality;

/**
 * Регистрирует SEO-макросы текущего региона (#REGION_NAME#, REGION_TAG_*)
 * для подстановки топонима в title/description Aspro.
 */
class RegionSeoMarksHandler
{
    public static function registerForCurrentRegion(): void
    {
        if (PHP_SAPI === 'cli' || (defined('ADMIN_SECTION') && ADMIN_SECTION === true)) {
            return;
        }

        if (!class_exists('\CMaxRegionality')) {
            return;
        }

        $arRegion = \CMaxRegionality::getCurrentRegion();
        if (empty($arRegion) || !is_array($arRegion)) {
            return;
        }

        $arTagSeoMarks = [];
        foreach ($arRegion as $key => $value) {
            if (
                strpos($key, 'PROPERTY_REGION_TAG') === false
                || strpos($key, '_VALUE_ID') !== false
            ) {
                continue;
            }

            $tagName = str_replace(['PROPERTY_', '_VALUE'], '', $key);
            $arTagSeoMarks['#' . $tagName . '#'] = $key;
        }

        if (!isset($arTagSeoMarks['#REGION_NAME#']) && !empty($arRegion['NAME'])) {
            $arTagSeoMarks['#REGION_NAME#'] = 'NAME';
        }

        if (!$arTagSeoMarks) {
            return;
        }

        \CMaxRegionality::addSeoMarks($arTagSeoMarks);
    }
}

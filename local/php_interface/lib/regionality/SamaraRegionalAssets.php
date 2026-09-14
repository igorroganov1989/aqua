<?php

namespace lib\regionality;

/**
 * Региональные ассеты для зеркала /samara/ на aquaterra.pro:
 * robots, sitemap, счётчик Метрики.
 */
class SamaraRegionalAssets
{
	public const DEFAULT_METRIKA_ID = 73261846;

	public static function isActive(): bool
	{
		return SamaraMirror::isActive();
	}

	public static function getMetrikaId(): int
	{
		if (defined('APP_REGION_SAMARA_METRIKA_ID') && (int)APP_REGION_SAMARA_METRIKA_ID > 0) {
			return (int)APP_REGION_SAMARA_METRIKA_ID;
		}

		global $arRegion;
		if (!empty($arRegion['PROPERTY_YANDEX_METRIKA_VALUE'])) {
			return (int)$arRegion['PROPERTY_YANDEX_METRIKA_VALUE'];
		}

		return self::DEFAULT_METRIKA_ID;
	}

	public static function getSitemapUrl(): string
	{
		$host = RegionalityHostHandler::getPublicHost();
		if ($host === '') {
			$host = 'aquaterra.pro';
		}

		return 'https://' . $host . '/sitemap-samara.xml';
	}

	public static function getRobotsFilePath(): string
	{
		$documentRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
		$candidates = [
			$documentRoot . '/aspro_regions/robots/robots_samara.txt',
			$documentRoot . '/aspro_regions/robots/robots_samara_aquaterra.pro.txt',
		];

		foreach ($candidates as $path) {
			if (is_readable($path)) {
				return $path;
			}
		}

		return '';
	}
}

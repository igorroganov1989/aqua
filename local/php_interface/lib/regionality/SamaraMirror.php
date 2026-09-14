<?php

namespace lib\regionality;

/**
 * Зеркало основного сайта в /samara/ (SITE_DIR для шаблона и include).
 */
class SamaraMirror
{
	public const PREFIX = '/samara/';

	public static function bootstrap(): void
	{
		if (PHP_SAPI === 'cli' || defined('APP_REGION_MIRROR_SITE_DIR')) {
			return;
		}

		$path = RegionalityHostHandler::getRequestPath();
		if (strpos($path, self::PREFIX) === 0) {
			define('APP_REGION_MIRROR_SITE_DIR', self::PREFIX);
		}
	}

	public static function getSiteDir(): string
	{
		if (defined('APP_REGION_MIRROR_SITE_DIR') && APP_REGION_MIRROR_SITE_DIR !== '') {
			return (string)APP_REGION_MIRROR_SITE_DIR;
		}

		return defined('SITE_DIR') ? (string)SITE_DIR : '/';
	}

	public static function isActive(): bool
	{
		return defined('APP_REGION_MIRROR_SITE_DIR') && APP_REGION_MIRROR_SITE_DIR !== '';
	}
}

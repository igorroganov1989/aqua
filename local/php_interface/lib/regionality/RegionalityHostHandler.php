<?php

namespace lib\regionality;

use Bitrix\Main\Loader;

/**
 * Fixes Aspro region detection for aquaterra.kz behind reverse proxy and Bitrix multisite.
 */
class RegionalityHostHandler
{
	private const KZ_HOST_ALIASES = [
		'aquaterra.kz' => ['aquaterra.kz', 'www.aquaterra.kz', 'kz.aquaterra.pro'],
	];

	private const KZ_REGION_NAME_MARKERS = [
		'казахстан',
		'kazakhstan',
	];

	public static function bootstrapEarly(): void
	{
		if (PHP_SAPI === 'cli') {
			return;
		}

		if (!isset($_SERVER['ORIGINAL_HTTP_HOST'])) {
			$_SERVER['ORIGINAL_HTTP_HOST'] = (string)($_SERVER['HTTP_HOST'] ?? '');
		}

		self::normalizePublicHost();
	}

	public static function onBeforeProlog(): void
	{
		if (PHP_SAPI === 'cli' || (defined('ADMIN_SECTION') && ADMIN_SECTION === true)) {
			return;
		}

		if (!self::isKzHost()) {
			return;
		}

		if (!Loader::includeModule('aspro.max') || !class_exists('\CMaxRegionality')) {
			return;
		}

		$mainSiteId = self::getMainSiteId();
		if ($mainSiteId !== '' && defined('SITE_ID') && SITE_ID !== $mainSiteId) {
			\CMaxRegionality::setSiteId($mainSiteId);
		}
	}

	public static function onGetCurrentRegion($arTheme, $arRegions, &$arRegion): void
	{
		if (empty($arRegions) || !is_array($arRegions)) {
			return;
		}

		if (self::isKzHost()) {
			self::applyKzRegion($arRegions, $arRegion);
			return;
		}

		self::applyPathRegion($arRegions, $arRegion);
	}

	private static function applyKzRegion(array $arRegions, ?array &$arRegion): void
	{
		$kzRegionId = self::getKzRegionId();
		if ($kzRegionId > 0 && isset($arRegions[$kzRegionId])) {
			$arRegion = $arRegions[$kzRegionId];
			self::setCurrentRegionCookie($kzRegionId, self::getKzCookieDomain());
			return;
		}

		if (!empty($arRegion)) {
			if (self::isKzRegion($arRegion)) {
				self::setCurrentRegionCookie((int)$arRegion['ID'], self::getKzCookieDomain());
			}
			return;
		}

		$matchedRegion = self::findKzRegion($arRegions);
		if (!$matchedRegion) {
			return;
		}

		$arRegion = $matchedRegion;
		self::setCurrentRegionCookie((int)$arRegion['ID'], self::getKzCookieDomain());
	}

	private static function applyPathRegion(array $arRegions, ?array &$arRegion): void
	{
		$regionPath = self::getMatchedRegionPath();
		if ($regionPath === '') {
			return;
		}

		$matchedRegion = self::findRegionByPath($arRegions, $regionPath);
		if (!$matchedRegion) {
			return;
		}

		$arRegion = $matchedRegion;
		self::setCurrentRegionCookie((int)$arRegion['ID'], self::getMainCookieDomain());
	}

	public static function getPublicHost(): string
	{
		return self::normalizeHost((string)($_SERVER['HTTP_HOST'] ?? ''));
	}

	public static function isKzHost(?string $host = null): bool
	{
		$host = self::normalizeHost($host ?? self::getPublicHost());
		if ($host === '') {
			return false;
		}

		foreach (self::KZ_HOST_ALIASES as $canonical => $aliases) {
			$variants = array_merge([$canonical], $aliases);
			foreach ($variants as $variant) {
				if ($host === self::normalizeHost($variant)) {
					return true;
				}
			}
		}

		return false;
	}

	private static function normalizePublicHost(): void
	{
		$host = self::detectIncomingHost();
		if ($host === '') {
			return;
		}

		$host = self::mapHostAlias($host);

		$_SERVER['HTTP_HOST'] = $host;
		$_SERVER['SERVER_NAME'] = $host;

		if (!empty($_SERVER['REQUEST_SCHEME']) || !empty($_SERVER['HTTPS'])) {
			$_SERVER['REQUEST_SCHEME'] = 'https';
			$_SERVER['HTTPS'] = 'on';
			$_SERVER['HTTP_X_FORWARDED_PROTO'] = 'https';
		}
	}

	private static function detectIncomingHost(): string
	{
		$candidates = [
			$_SERVER['HTTP_X_FORWARDED_HOST'] ?? null,
			$_SERVER['HTTP_X_ORIGINAL_HOST'] ?? null,
			$_SERVER['HTTP_X_HOST'] ?? null,
			$_SERVER['ORIGINAL_HTTP_HOST'] ?? null,
			$_SERVER['HTTP_HOST'] ?? null,
			$_SERVER['SERVER_NAME'] ?? null,
		];

		foreach ($candidates as $candidate) {
			if (!is_string($candidate) || $candidate === '') {
				continue;
			}

			$candidate = trim(explode(',', $candidate)[0]);
			$host = self::normalizeHost($candidate);
			if ($host !== '') {
				return $host;
			}
		}

		return '';
	}

	private static function mapHostAlias(string $host): string
	{
		$host = self::normalizeHost($host);

		foreach (self::KZ_HOST_ALIASES as $canonical => $aliases) {
			$variants = array_merge([$canonical], $aliases);
			foreach ($variants as $variant) {
				if ($host === self::normalizeHost($variant)) {
					return $canonical;
				}
			}
		}

		return $host;
	}

	private static function findKzRegion(array $arRegions): array
	{
		$kzRegionId = self::getKzRegionId();
		if ($kzRegionId > 0 && isset($arRegions[$kzRegionId])) {
			return $arRegions[$kzRegionId];
		}

		$hostVariants = self::getKzHostVariants();

		foreach ($arRegions as $arItem) {
			if (!is_array($arItem)) {
				continue;
			}

			$domains = [];
			if (!empty($arItem['LIST_DOMAINS']) && is_array($arItem['LIST_DOMAINS'])) {
				$domains = $arItem['LIST_DOMAINS'];
			} else {
				if (!empty($arItem['PROPERTY_MAIN_DOMAIN_VALUE'])) {
					$domains[] = $arItem['PROPERTY_MAIN_DOMAIN_VALUE'];
				}
				if (!empty($arItem['PROPERTY_DOMAINS_VALUE'])) {
					$domains = array_merge($domains, (array)$arItem['PROPERTY_DOMAINS_VALUE']);
				}
			}

			$normalizedDomains = array_map([self::class, 'normalizeHost'], array_filter($domains));
			if (array_intersect($hostVariants, $normalizedDomains)) {
				return $arItem;
			}
		}

		foreach ($arRegions as $arItem) {
			if (!is_array($arItem) || empty($arItem['NAME'])) {
				continue;
			}

			$name = mb_strtolower((string)$arItem['NAME']);
			foreach (self::KZ_REGION_NAME_MARKERS as $marker) {
				if (mb_strpos($name, $marker) !== false) {
					return $arItem;
				}
			}
		}

		return [];
	}

	private static function getKzHostVariants(): array
	{
		$hosts = [];
		foreach (self::KZ_HOST_ALIASES as $canonical => $aliases) {
			$hosts[] = self::normalizeHost($canonical);
			foreach ($aliases as $alias) {
				$hosts[] = self::normalizeHost($alias);
			}
		}

		return array_values(array_unique(array_filter($hosts)));
	}

	private static function normalizeHost(string $host): string
	{
		$host = trim(mb_strtolower($host));
		if ($host === '') {
			return '';
		}

		if (strpos($host, ':') !== false) {
			$host = (string)parse_url('http://' . $host, PHP_URL_HOST);
		}

		$host = preg_replace('/^www\./', '', $host);

		return $host ?: '';
	}

	private static function getMainSiteId(): string
	{
		if (defined('APP_REGION_MAIN_SITE_ID') && APP_REGION_MAIN_SITE_ID !== '') {
			return (string)APP_REGION_MAIN_SITE_ID;
		}

		return 's1';
	}

	private static function getKzRegionId(): int
	{
		return defined('APP_REGION_KZ_ID') ? (int)APP_REGION_KZ_ID : 0;
	}

	private static function getKzCookieDomain(): string
	{
		if (defined('APP_REGION_KZ_COOKIE_DOMAIN') && APP_REGION_KZ_COOKIE_DOMAIN !== '') {
			return (string)APP_REGION_KZ_COOKIE_DOMAIN;
		}

		return '.aquaterra.kz';
	}

	private static function isKzRegion(array $arRegion): bool
	{
		$kzRegionId = self::getKzRegionId();
		if ($kzRegionId > 0 && (int)($arRegion['ID'] ?? 0) === $kzRegionId) {
			return true;
		}

		if (empty($arRegion['NAME'])) {
			return false;
		}

		$name = mb_strtolower((string)$arRegion['NAME']);
		foreach (self::KZ_REGION_NAME_MARKERS as $marker) {
			if (mb_strpos($name, $marker) !== false) {
				return true;
			}
		}

		return false;
	}

	public static function getRequestPath(): string
	{
		$path = (string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
		if ($path !== '/' && substr($path, -1) !== '/') {
			$path .= '/';
		}

		return $path;
	}

	private static function getMatchedRegionPath(): string
	{
		$samaraPath = self::getSamaraCatalogPath();
		if ($samaraPath === '') {
			return '';
		}

		$requestPath = self::getRequestPath();
		if (strpos($requestPath, $samaraPath) === 0) {
			return $samaraPath;
		}

		return '';
	}

	private static function getSamaraCatalogPath(): string
	{
		if (!defined('APP_REGION_SAMARA_PATH') || APP_REGION_SAMARA_PATH === '') {
			return '/samara/';
		}

		$path = (string)APP_REGION_SAMARA_PATH;
		if ($path[0] !== '/') {
			$path = '/' . $path;
		}
		if (substr($path, -1) !== '/') {
			$path .= '/';
		}

		return $path;
	}

	private static function findRegionByPath(array $arRegions, string $regionPath): array
	{
		$samaraRegionId = self::getSamaraRegionId();
		if ($samaraRegionId > 0 && isset($arRegions[$samaraRegionId])) {
			return $arRegions[$samaraRegionId];
		}

		$pathVariants = self::getPathVariants($regionPath);

		foreach ($arRegions as $arItem) {
			if (!is_array($arItem)) {
				continue;
			}

			if (!empty($arItem['CODE']) && mb_strtolower((string)$arItem['CODE']) === 'samara') {
				return $arItem;
			}

			$domains = [];
			if (!empty($arItem['LIST_DOMAINS']) && is_array($arItem['LIST_DOMAINS'])) {
				$domains = $arItem['LIST_DOMAINS'];
			} else {
				if (!empty($arItem['PROPERTY_MAIN_DOMAIN_VALUE'])) {
					$domains[] = $arItem['PROPERTY_MAIN_DOMAIN_VALUE'];
				}
				if (!empty($arItem['PROPERTY_DOMAINS_VALUE'])) {
					$domains = array_merge($domains, (array)$arItem['PROPERTY_DOMAINS_VALUE']);
				}
			}

			foreach ($domains as $domain) {
				if (!is_string($domain) || $domain === '') {
					continue;
				}

				$normalizedDomain = trim(mb_strtolower($domain), '/');
				if (in_array($normalizedDomain, $pathVariants, true)) {
					return $arItem;
				}
			}
		}

		foreach ($arRegions as $arItem) {
			if (!is_array($arItem) || empty($arItem['NAME'])) {
				continue;
			}

			if (mb_stripos((string)$arItem['NAME'], 'самара') !== false) {
				return $arItem;
			}
		}

		return [];
	}

	private static function getPathVariants(string $regionPath): array
	{
		$path = trim($regionPath, '/');
		$host = self::getPublicHost();

		return array_values(array_unique(array_filter([
			$path,
			'/' . $path,
			'/' . $path . '/',
			$host . '/' . $path,
			$host . '/' . $path . '/',
		])));
	}

	private static function getSamaraRegionId(): int
	{
		return defined('APP_REGION_SAMARA_ID') ? (int)APP_REGION_SAMARA_ID : 0;
	}

	private static function getMainCookieDomain(): string
	{
		if (defined('APP_REGION_MAIN_COOKIE_DOMAIN') && APP_REGION_MAIN_COOKIE_DOMAIN !== '') {
			return (string)APP_REGION_MAIN_COOKIE_DOMAIN;
		}

		return '.aquaterra.pro';
	}

	private static function setCurrentRegionCookie(int $regionId, ?string $cookieDomain = null): void
	{
		if ($regionId <= 0 || headers_sent()) {
			return;
		}

		$regionId = (string)$regionId;
		$cookieDomain = $cookieDomain ?: self::getKzCookieDomain();
		$expires = time() + 60 * 60 * 24 * 30;
		$secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

		if (PHP_VERSION_ID >= 70300) {
			setcookie('current_region', $regionId, [
				'expires' => $expires,
				'path' => '/',
				'domain' => $cookieDomain,
				'secure' => $secure,
				'httponly' => false,
				'samesite' => 'Lax',
			]);
		} else {
			setcookie('current_region', $regionId, $expires, '/', $cookieDomain, $secure, false);
		}

		$_COOKIE['current_region'] = $regionId;
	}
}

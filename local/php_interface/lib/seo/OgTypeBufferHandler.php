<?php

namespace lib\seo;

use Bitrix\Main\Context;

/**
 * Fixes og:type after composite / component cache when CMax::AddMeta() did not run before SetMeta().
 */
class OgTypeBufferHandler
{
	public static function onEndBufferContent(&$content): void
	{
		if (defined('ADMIN_SECTION') && ADMIN_SECTION === true) {
			return;
		}

		if (stripos($content, 'property="og:type"') === false && stripos($content, "property='og:type'") === false) {
			return;
		}

		$ogType = self::detectOgType($content);
		if (!$ogType) {
			return;
		}

		$content = preg_replace(
			'/<meta\s+property=(["\'])og:type\1\s+content=(["\'])[^"\']*\2\s*\/?>/i',
			'<meta property="og:type" content="' . htmlspecialcharsbx($ogType) . '" />',
			$content,
			1
		);
	}

	private static function detectOgType(string $content): ?string
	{
		if (preg_match('/itemtype=["\']https?:\/\/schema\.org\/Product["\']/i', $content)) {
			return 'product';
		}

		if (preg_match('/itemtype=["\']https?:\/\/schema\.org\/Article["\']/i', $content)) {
			return 'article';
		}

		if (preg_match('/"@type"\s*:\s*"(?:NewsArticle|Article|BlogPosting)"/i', $content)) {
			return 'article';
		}

		$request = Context::getCurrent()->getRequest();
		$path = (string)parse_url($request->getRequestUri(), PHP_URL_PATH);
		if ($path === '') {
			return null;
		}

		$path = '/' . trim($path, '/') . '/';

		$articleDetailPatterns = [
			'#^/blog/[^/]+/$#',
			'#^/sale/[^/]+/$#',
			'#^/projects/[^/]+/$#',
			'#^/company/reviews/[^/]+/$#',
			'#^/company/vacancy/[^/]+/$#',
			'#^/company/news/[^/]+/$#',
			'#^/servis-nasosnykh-stantsiy/blog/[^/]+/$#',
			'#^/servis-nasosnykh-stantsiy/projects/[^/]+/$#',
			'#^/servis-nasosnykh-stantsiycompany/reviews/[^/]+/$#',
			'#^/servis-nasosnykh-stantsiycompany/vacancy/[^/]+/$#',
			'#^/servis-nasosnykh-stantsiycompany/news/[^/]+/$#',
		];

		foreach ($articleDetailPatterns as $pattern) {
			if (preg_match($pattern, $path)) {
				return 'article';
			}
		}

		return null;
	}
}

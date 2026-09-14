<?php
/**
 * Создаёт/обновляет зеркало сайта в /samara/ (копия разделов + include + ajax).
 *
 * php -f local/php_interface/tools/build_samara_mirror.php
 */

$documentRoot = realpath(__DIR__ . '/../../..');
$targetRoot = $documentRoot . '/samara';

const SAMARA_PREFIX = '/samara';

const MIRROR_DIRS = [
	'catalog',
	'include',
	'ajax',
	'auth',
	'basket',
	'become-a-partner',
	'blog',
	'brands',
	'company',
	'contacts',
	'help',
	'info',
	'karta-sayta',
	'landings',
	'lookbooks',
	'lp',
	'order',
	'partner',
	'personal',
	'projects',
	'sale',
	'search',
	'services',
	'sharebasket',
	'video',
	'serviceAkv',
];

const PATH_SECTIONS = [
	'catalog',
	'include',
	'ajax',
	'auth',
	'basket',
	'become-a-partner',
	'blog',
	'blognew',
	'brands',
	'company',
	'contacts',
	'help',
	'info',
	'karta-sayta',
	'landings',
	'lookbooks',
	'lp',
	'order',
	'partner',
	'personal',
	'projects',
	'sale',
	'search',
	'services',
	'sharebasket',
	'video',
	'serviceAkv',
];

const TEXT_EXTENSIONS = [
	'php', 'html', 'htm', 'js', 'css', 'menu', 'menu_ext', 'access', 'section',
];

if (PHP_SAPI !== 'cli' && !defined('SAMARA_MIRROR_ALLOW_WEB')) {
	die('CLI only');
}

echo "Building Samara mirror in {$targetRoot}\n";

foreach (MIRROR_DIRS as $dir) {
	$source = $documentRoot . '/' . $dir;
	$dest = $targetRoot . '/' . $dir;
	if (!is_dir($source)) {
		echo "Skip missing: /{$dir}\n";
		continue;
	}

	copyDirectory($source, $dest);
	echo "Copied /{$dir}\n";
}

syncHomeIndex($documentRoot, $targetRoot);
echo "Synced /samara/index.php from site root\n";

$transformedFiles = 0;
$iterator = new RecursiveIteratorIterator(
	new RecursiveDirectoryIterator($targetRoot, FilesystemIterator::SKIP_DOTS)
);

foreach ($iterator as $fileInfo) {
	if (!$fileInfo->isFile()) {
		continue;
	}

	$relativePath = substr($fileInfo->getPathname(), strlen($targetRoot) + 1);
	if ($relativePath === 'index.php' || $relativePath === 'robots.php') {
		continue;
	}

	if (!isTextFile($fileInfo->getPathname())) {
		continue;
	}

	$content = file_get_contents($fileInfo->getPathname());
	$newContent = transformPaths($content);
	if ($newContent !== $content) {
		file_put_contents($fileInfo->getPathname(), $newContent);
		$transformedFiles++;
	}
}

patchCatalogIndex($targetRoot . '/catalog/index.php');
syncRegionalFiles($documentRoot, $targetRoot);

$urlRules = generateUrlRewriteRules($targetRoot);
$rulesFile = $documentRoot . '/local/php_interface/urlrewrite_samara.generated.php';
file_put_contents($rulesFile, "<?php\nreturn " . var_export($urlRules, true) . ";\n");

echo "Transformed files: {$transformedFiles}\n";
echo "Urlrewrite rules: " . count($urlRules) . " -> {$rulesFile}\n";
echo "Done.\n";

function copyDirectory(string $source, string $dest): void
{
	if (is_dir($dest)) {
		removeDirectory($dest);
	}

	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS),
		RecursiveIteratorIterator::SELF_FIRST
	);

	foreach ($iterator as $item) {
		$targetPath = $dest . DIRECTORY_SEPARATOR . $iterator->getSubPathName();
		if ($item->isDir()) {
			if (!is_dir($targetPath)) {
				mkdir($targetPath, 0755, true);
			}
		} else {
			if (!is_dir(dirname($targetPath))) {
				mkdir(dirname($targetPath), 0755, true);
			}
			copy($item->getPathname(), $targetPath);
		}
	}
}

function removeDirectory(string $dir): void
{
	if (!is_dir($dir)) {
		return;
	}

	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
		RecursiveIteratorIterator::CHILD_FIRST
	);

	foreach ($iterator as $item) {
		if ($item->isDir()) {
			rmdir($item->getPathname());
		} else {
			unlink($item->getPathname());
		}
	}

	rmdir($dir);
}

function isTextFile(string $path): bool
{
	$extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
	if ($extension === '') {
		return false;
	}

	return in_array($extension, TEXT_EXTENSIONS, true);
}

function syncHomeIndex(string $documentRoot, string $targetRoot): void
{
	$source = $documentRoot . '/index.php';
	$dest = $targetRoot . '/index.php';

	if (!is_readable($source)) {
		echo "Warning: root index.php not found\n";
		return;
	}

	copy($source, $dest);
}

function patchCatalogIndex(string $catalogIndexPath): void
{
	if (!is_readable($catalogIndexPath)) {
		echo "Warning: catalog index not found at {$catalogIndexPath}\n";
		return;
	}

	$content = file_get_contents($catalogIndexPath);
	$content = str_replace(
		[
			'"SEF_FOLDER" => "/catalog/"',
			"'SEF_FOLDER' => '/catalog/'",
			'"BASKET_URL" => "/basket/"',
			"'BASKET_URL' => '/basket/'",
			'"STORE_PATH" => "/contacts/stores/#store_id#/"',
			"'STORE_PATH' => '/contacts/stores/#store_id#/'",
		],
		[
			'"SEF_FOLDER" => "/samara/catalog/"',
			"'SEF_FOLDER' => '/samara/catalog/'",
			'"BASKET_URL" => "/samara/basket/"',
			"'BASKET_URL' => '/samara/basket/'",
			'"STORE_PATH" => "/samara/contacts/stores/#store_id#/"',
			"'STORE_PATH' => '/samara/contacts/stores/#store_id#/'",
		],
		$content
	);

	file_put_contents($catalogIndexPath, $content);
	echo "Patched /samara/catalog/index.php\n";
}

function syncRegionalFiles(string $documentRoot, string $targetRoot): void
{
	$assetsDir = $documentRoot . '/local/php_interface/samara_assets';
	if (!is_dir($assetsDir)) {
		return;
	}

	$map = [
		'invis-counter.php' => '/include/invis-counter.php',
		'robots.php' => '/robots.php',
	];

	foreach ($map as $sourceName => $relativeTarget) {
		$source = $assetsDir . '/' . $sourceName;
		$dest = $targetRoot . $relativeTarget;
		if (is_readable($source)) {
			copy($source, $dest);
			echo "Synced regional asset: {$relativeTarget}\n";
		}
	}
}

function transformPaths(string $content): string
{
	$content = preg_replace('#(?<!/samara)/catalog/#', SAMARA_PREFIX . '/catalog/', $content);

	$sections = PATH_SECTIONS;
	usort($sections, static function (string $a, string $b): int {
		return strlen($b) <=> strlen($a);
	});

	foreach ($sections as $section) {
		if ($section === 'catalog') {
			continue;
		}

		$pattern = '#(?<!/samara)/' . preg_quote($section, '#') . '/#';
		$content = preg_replace($pattern, SAMARA_PREFIX . '/' . $section . '/', $content);
	}

	return $content;
}

function generateUrlRewriteRules(string $targetRoot): array
{
	$rules = [];
	$sort = 90;
	$key = 9000;

	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator($targetRoot, FilesystemIterator::SKIP_DOTS)
	);

	foreach ($iterator as $fileInfo) {
		if (!$fileInfo->isFile() || $fileInfo->getFilename() !== 'index.php') {
			continue;
		}

		$dir = str_replace('\\', '/', dirname($fileInfo->getPathname()));
		$relativeDir = trim(str_replace(str_replace('\\', '/', $targetRoot), '', $dir), '/');
		if ($relativeDir === '') {
			continue;
		}

		$urlPath = '/samara/' . $relativeDir . '/';
		$componentId = ($relativeDir === 'catalog') ? 'bitrix:catalog' : '';

		$rules[$key++] = [
			'CONDITION' => '#^' . preg_quote($urlPath, '#') . '#',
			'RULE' => '',
			'ID' => $componentId,
			'PATH' => $urlPath . 'index.php',
			'SORT' => $sort,
		];
	}

	$rules[9998] = [
		'CONDITION' => '#^/samara/catalog/#',
		'RULE' => '',
		'ID' => 'bitrix:catalog',
		'PATH' => '/samara/catalog/index.php',
		'SORT' => 95,
	];

	return $rules;
}

<?
$arHost = explode(':', $_SERVER['HTTP_HOST'] ?? '');
$hostname = $arHost[0];

function echoTextFile($file) {
	if (!file_exists($file) || !is_readable($file)) {
		return false;
	}

	$timestamp = filemtime($file);
	$tsstring = gmdate('D, d M Y H:i:s ', $timestamp) . 'GMT';
	$etag = md5($file . $timestamp);

	header('Content-Type: text/plain');
	header('Content-Length: ' . filesize($file));
	header('Last-Modified: ' . $tsstring);
	header('ETag: "' . $etag . '"');

	readfile($file);

	return true;
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

$robotsSamara = $_SERVER['DOCUMENT_ROOT'] . '/aspro_regions/robots/robots_samara.txt';
$robotsHost = $_SERVER['DOCUMENT_ROOT'] . '/aspro_regions/robots/robots_samara_' . $hostname . '.txt';

if (!echoTextFile($robotsHost) && !echoTextFile($robotsSamara)) {
	header('HTTP/1.0 404 Not Found');
}

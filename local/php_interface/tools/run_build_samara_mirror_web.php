<?php
/**
 * Одноразовый запуск build_samara_mirror.php через браузер (если нет SSH).
 *
 * 1. Замените TOKEN ниже на длинную случайную строку.
 * 2. Откройте: https://aquaterra.pro/local/php_interface/tools/run_build_samara_mirror_web.php?token=ВАШ_ТОКЕН
 * 3. После успешного выполнения УДАЛИТЕ этот файл с сервера.
 */

const TOKEN = '123';

if (($_GET['token'] ?? '') !== TOKEN || TOKEN === 'change-me-to-random-string') {
	http_response_code(403);
	header('Content-Type: text/plain; charset=utf-8');
	die("Forbidden. Set TOKEN in run_build_samara_mirror_web.php\n");
}

@set_time_limit(0);
@ini_set('memory_limit', '512M');

header('Content-Type: text/plain; charset=utf-8');

define('SAMARA_MIRROR_ALLOW_WEB', true);

ob_start();
require __DIR__ . '/build_samara_mirror.php';
$output = ob_get_clean();

echo $output;

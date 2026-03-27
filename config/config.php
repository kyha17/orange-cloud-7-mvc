<?php
require_once __DIR__ . '/env.php';

date_default_timezone_set('Asia/Ho_Chi_Minh');

const _INCODE = true;

// Base URL from current entry script (supports /project/public and vhost root)
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$basePath = rtrim(dirname($scriptName), '/\\');
$basePath = ($basePath === '.' || $basePath === '/') ? '' : $basePath;

define('_WEB_HOST_ROOT', 'http://' . $_SERVER['HTTP_HOST'] . $basePath);
define('_WEB_HOST_ASSET', _WEB_HOST_ROOT . '/assets');

define('_WEB_PATH_ROOT', dirname(__DIR__));
define('_WEB_PATH_VIEW', _WEB_PATH_ROOT . '/app/views');

<?php
$repo = dirname(__DIR__, 3);
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$static = $repo . ($path === '/' ? '' : $path);
if ($path && $path !== '/' && $path !== '/index.php' && is_file($static)) {
    return false;
}
$_SERVER['DOCUMENT_ROOT'] = $repo;
$_SERVER['HTTP_HOST'] = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '127.0.0.1';
$svc = $repo . '/pages/services/proverka-tovarnogo-znaka';
chdir($svc);
require $svc . '/index.php';
return true;

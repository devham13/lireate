<?php
putenv('LIREATE_COM_PREVIEW=1');
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . '/../everest' . $uri;
if ($uri !== '/' && is_file($file)) {
    return false;
}
chdir(__DIR__ . '/../everest');
require __DIR__ . '/../everest/index.php';
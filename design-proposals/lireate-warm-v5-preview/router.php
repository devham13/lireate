<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$repo = dirname(dirname(__DIR__));
if ($path === '/' || $path === '/index.php') {
    require __DIR__ . '/home/cms-shell.php';
    return true;
}
$static = $repo . $path;
if ($path !== '/' && strpos($path, '/design-proposals/lireate-warm-v5-preview/') === 0) {
    $local = __DIR__ . str_replace('/design-proposals/lireate-warm-v5-preview', '', $path);
    if (is_file($local)) {
        return false;
    }
}
if ($path !== '/' && is_file($static)) {
    return false;
}
http_response_code(404);
echo 'Not found';
return true;
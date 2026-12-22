<?php
/** Local preview only: images/cases load from production host via HTTP_HOST. */
$site = getenv('LIREATE_PUBLIC_SITE_URL');
if ($site !== false && $site !== '') {
  $host = parse_url($site, PHP_URL_HOST);
  if (is_string($host) && $host !== '') {
    $_SERVER['HTTP_HOST'] = $host;
  }
}
$uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
$path = parse_url($uri, PHP_URL_PATH);
$file = __DIR__ . $path;
if ($path !== '/' && is_file($file)) {
  return false;
}
require __DIR__ . '/index.php';
<?php
/**
 * Router for: php -S 127.0.0.1:PORT -t <repo> tests/fixtures/consent-screenshot/router.php
 * PHP 5.6+
 */
$root = dirname(dirname(dirname(__DIR__)));
$uri = parse_url(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/', PHP_URL_PATH);

if ($uri === '/__consent/registraciya' || $uri === '/__consent/registraciya/') {
    include __DIR__ . '/registraciya.php';
    return true;
}
if ($uri === '/__consent/patent' || $uri === '/__consent/patent/') {
    include __DIR__ . '/patent.php';
    return true;
}
if ($uri === '/__consent/modal-patent' || $uri === '/__consent/modal-patent/') {
    include __DIR__ . '/modal-patent.php';
    return true;
}
if ($uri === '/__consent/home-lead' || $uri === '/__consent/home-lead/') {
    include __DIR__ . '/home-lead.php';
    return true;
}

$path = $root . $uri;
if ($uri !== '/' && is_file($path)) {
    return false;
}

return false;
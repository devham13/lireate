<?php
/**
 * Превью главной = live HTML + SEO output-fixes + невидимые правки PR.
 */
$repo_base = dirname(__DIR__);
$origin = getenv('LIREATE_PUBLIC_SITE_URL');
if ($origin === false || $origin === '') {
    $host = getenv('LIREATE_PUBLIC_SITE_HOST');
    if ($host !== false && $host !== '') {
        $host = preg_replace('#^https?://#', '', (string) $host);
        $origin = 'https://' . $host;
    }
}
if ($origin === false || $origin === '') {
    http_response_code(500);
    echo 'Set LIREATE_PUBLIC_SITE_URL or LIREATE_PUBLIC_SITE_HOST';
    return true;
}
$origin = rtrim((string) $origin, '/');
$live_url = $origin . '/';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($path === '/favicon.ico') {
    return false;
}
if ($path !== '/' && $path !== '/index.php' && $path !== '/home-preview') {
    http_response_code(404);
    echo 'Not found';
    return true;
}

$ctx = stream_context_create(array(
    'http' => array(
        'header' => "User-Agent: LIREATE-SEO-Audit-Home-Preview/20261209\r\n",
        'timeout' => 90,
    ),
));
$html = @file_get_contents($live_url, false, $ctx);
if ($html === false) {
    http_response_code(502);
    echo 'Failed to fetch live home';
    return true;
}

require_once $repo_base . '/data/lireate-seo-output-fixes.inc.php';
require_once $repo_base . '/data/lireate-seo-home-pr-preview.inc.php';
if (function_exists('lireate_seo_apply_output_fixes')) {
    $html = lireate_seo_apply_output_fixes($html);
}
if (function_exists('lireate_seo_home_pr_preview_apply')) {
    $html = lireate_seo_home_pr_preview_apply($html);
}

$base_tag = '<base href="' . htmlspecialchars($origin . '/', ENT_QUOTES, 'UTF-8') . '">';
if (stripos($html, '<head') !== false) {
    $html = preg_replace('/<head([^>]*)>/i', '<head$1>' . $base_tag, $html, 1);
} else {
    $html = $base_tag . $html;
}

header('Content-Type: text/html; charset=utf-8');
echo $html;
return true;
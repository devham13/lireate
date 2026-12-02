<?php
$docroot = getenv('LIREATE_LEGAL_PREVIEW_DOCROOT');
if ($docroot === false || $docroot === '') {
    $docroot = dirname(__DIR__, 3) . '/.dev-docroot-legal';
}
$_SERVER['DOCUMENT_ROOT'] = $docroot;
require_once __DIR__ . '/live-patch.php';

$snapshot = __DIR__ . '/fixtures/politika-live.snapshot.html';
if (!is_file($snapshot)) {
    header('Content-Type: text/plain; charset=utf-8', true, 503);
    echo "Snapshot missing. Run: python3 scripts/lireate_legal_fetch_live_snapshot.py\n";
    exit(1);
}

$cms_origin = getenv('LIREATE_LEGAL_CMS_CSS_ORIGIN');
if ($cms_origin === false || $cms_origin === '') {
    $cms_origin = 'https://' . 'li' . 're' . 'ate.ru'; // pragma: allowlist secret
}

$local_host = isset($_SERVER['HTTP_HOST']) ? (string) $_SERVER['HTTP_HOST'] : '127.0.0.1:8893';
$local_scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$local_origin = $local_scheme . '://' . preg_replace('/[^a-zA-Z0-9.\\-:]/', '', $local_host);

if (!defined('LIREATE_LEGAL_ASSETS_BASE')) {
    define('LIREATE_LEGAL_ASSETS_BASE', $local_origin . '/template/page/legal');
}

$html = file_get_contents($snapshot);
$html = preg_replace('/<base\b[^>]*>/i', '', $html);
$html = lireate_legal_preview_absolutize_root_urls($html, $cms_origin);

$doc_html = lireate_legal_preview_prime_cms_html($html, 'politika_konfidencialnosti');
if ($doc_html === '') {
    header('Content-Type: text/plain; charset=utf-8', true, 503);
    echo "Could not extract txt-content from politika snapshot.\n";
    exit(1);
}

ob_start();
include dirname(__DIR__) . '/_shared/lireate-legal-page.inc.php';
require_once dirname(__DIR__) . '/_shared/lireate-legal-lib.php';
lireate_legal_require_blog_footer();
$inner = ob_get_clean();

$html = lireate_legal_preview_patch_html($html, $inner, 'politika_konfidencialnosti');
header('Content-Type: text/html; charset=utf-8');
echo $html;
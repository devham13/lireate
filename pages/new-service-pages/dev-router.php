<?php
/** Local preview: php -S 127.0.0.1:8780 pages/new-service-pages/dev-router.php */ // pragma: allowlist secret
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$builtEnv = getenv('LIREATE_NSP_BUILT_DIR');
$built = ($builtEnv !== false && $builtEnv !== '') ? $builtEnv : (__DIR__ . '/built');
$shared_web = '/_lireate_nsp_shared';

$serve_file = function ($file) {
    if (!is_file($file)) {
        return false;
    }
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $types = array(
        'css' => 'text/css; charset=utf-8',
        'js' => 'application/javascript; charset=utf-8',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'svg' => 'image/svg+xml',
        'webp' => 'image/webp',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ico' => 'image/x-icon',
    );
    if (isset($types[$ext])) {
        header('Content-Type: ' . $types[$ext]);
    }
    readfile($file);
    return true;
};

if (strpos($uri, $shared_web . '/') === 0) {
    $rel = substr($uri, strlen($shared_web) + 1);
    $rel = str_replace(array('..', '\\'), '', $rel);
    if ($rel !== '' && $serve_file($built . '/_lireate_nsp_shared/' . $rel)) {
        exit;
    }
    header('HTTP/1.0 404 Not Found');
    echo 'Not found';
    exit;
}

$slug = trim($uri, '/');
if ($slug === '') {
    $slug = 'zapatentovat_nazvanie';
}
if (strpos($slug, '/') !== false) {
    $slug = explode('/', $slug, 2)[0];
}

$base = $built . '/' . $slug;
if (!is_dir($base)) {
    header('HTTP/1.0 404 Not Found');
    echo 'Unknown slug: ' . htmlspecialchars($slug, ENT_QUOTES, 'UTF-8');
    exit;
}

$rel = preg_replace('#^/' . preg_quote($slug, '#') . '/?#', '', $uri);
$rel = ltrim((string) $rel, '/');
if ($rel !== '' && preg_match('#\.(css|js|jpg|jpeg|png|svg|woff2?|ico|webp|php|json)$#i', $rel)) {
    $deny = preg_match('#^(content|catalog)\\.json$#', $rel) || preg_match('#\\.inc\\.php$#', $rel);
    if (!$deny && $serve_file($base . '/' . $rel)) {
        exit;
    }
    if ($deny) {
        header('HTTP/1.0 403 Forbidden');
        exit;
    }
}

chdir($base);
require $base . '/index.php';
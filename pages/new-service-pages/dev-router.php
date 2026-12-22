<?php
/** Local preview router: php -S 127.0.0.1:8780 pages/new-service-pages/dev-router.php */
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$slug = trim($uri, '/');
if ($slug === '' || strpos($slug, '/') !== false) {
    $parts = explode('/', trim($uri, '/'), 2);
    $slug = $parts[0];
}
if ($slug === '') {
    $slug = 'zapatentovat_nazvanie';
}
$base = __DIR__ . '/built/' . $slug;
if (!is_dir($base)) {
    header('HTTP/1.0 404 Not Found');
    echo 'Unknown slug: ' . htmlspecialchars($slug, ENT_QUOTES, 'UTF-8');
    exit;
}

$rel = preg_replace('#^/' . preg_quote($slug, '#') . '/?#', '', $uri);
$rel = ltrim((string) $rel, '/');
if ($rel !== '' && preg_match('#\.(css|js|jpg|jpeg|png|svg|woff2?|ico|webp|php)$#i', $rel)) {
    $file = $base . '/' . $rel;
    if (is_file($file)) {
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
        exit;
    }
}

}
chdir($base);
require $base . '/index.php';
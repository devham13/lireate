<?php
putenv('LIREATE_COM_PREVIEW=1');
/* Optional: set LIREATE_EN_PREVIEW_PORTFOLIO_FIXTURE=1 when screenshotting /en/ portfolio with JSON. */
$docRoot = realpath(__DIR__ . '/../../lireate-com-live');
if (!$docRoot) {
    $docRoot = realpath(__DIR__ . '/../everest');
}
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($uri === false || $uri === '') {
    $uri = '/';
}
if (preg_match('#^/en/(pages|inc|template)(/.*)?$#', $uri, $enAsset)) {
    $uri = '/' . $enAsset[1] . (isset($enAsset[2]) ? $enAsset[2] : '');
} elseif (preg_match('#^/en/favicon\.(ico|svg)$#', $uri, $enFav)) {
    $uri = '/favicon.' . $enFav[1];
}
if ($uri === '/en' || $uri === '/en/') {
    $lcomLiveHome = $docRoot; // pragma: allowlist secret
    chdir($lcomLiveHome);
    require $lcomLiveHome . '/en/index.php';
    return true;
}
$local = $docRoot . $uri;
$mimes = array(
    'css' => 'text/css; charset=UTF-8',
    'js' => 'application/javascript; charset=UTF-8',
    'svg' => 'image/svg+xml',
    'png' => 'image/png',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'gif' => 'image/gif',
    'webp' => 'image/webp',
    'ico' => 'image/x-icon',
    'woff' => 'font/woff',
    'woff2' => 'font/woff2',
    'ttf' => 'font/ttf',
);
if ($uri !== '/' && is_file($local) && is_readable($local)) {
    $ext = strtolower(pathinfo($local, PATHINFO_EXTENSION));
    if (isset($mimes[$ext])) {
        header('Content-Type: ' . $mimes[$ext]);
    }
    readfile($local);
    return true;
}
if ($uri !== '/' && !is_file($local) && (preg_match('/\.(css|js|svg|jpe?g|png|gif|webp|ico|woff2?|ttf|mp3)$/i', $uri) || strpos($uri, '/template/') === 0 || strpos($uri, '/pages/main/img/portfolio/') === 0)) {
    $remote = 'https://lireate.com' . $uri;
    $ctx = stream_context_create(array('http' => array('timeout' => 15, 'user_agent' => 'LIREATE-com-preview/1.0')));
    $body = @file_get_contents($remote, false, $ctx);
    if ($body !== false && $body !== '') {
        $ext = strtolower(pathinfo($uri, PATHINFO_EXTENSION));
        if (isset($mimes[$ext])) {
            header('Content-Type: ' . $mimes[$ext]);
        }
        echo $body;
        return true;
    }
}
chdir($docRoot);
require $docRoot . '/index.php';

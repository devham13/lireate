<?php
/**
 * Центрирование lx-nav-pill (правило 24.12.2026). Подключается из lireate-service-warm-v1-head.inc.php.
 * Не для /dogovory/ — там отдельная вёрстка (PR #307).
 */
if (!empty($GLOBALS['_lireate_topnav_center_styles_printed'])) {
    return;
}
if (!isset($lx_service_asset_dir) || !function_exists('lireate_service_asset_href')) {
    return;
}
if (isset($_SERVER['REQUEST_URI'])) {
    $uri = (string) $_SERVER['REQUEST_URI'];
    if (strpos($uri, '/dogovory') === 0 || strpos($uri, '/dogovory/') !== false) {
        return;
    }
}
$GLOBALS['_lireate_topnav_center_styles_printed'] = true;
$lx_topnav_center_v = '20261224-topnav2';
$lx_topnav_center_href = lireate_service_asset_href(
    'assets/lireate-shared/lireate-svc-topnav-center.css',
    $lx_service_asset_dir
);
echo '<link rel="stylesheet" href="'
    . htmlspecialchars($lx_topnav_center_href, ENT_QUOTES, 'UTF-8')
    . '?v='
    . htmlspecialchars($lx_topnav_center_v, ENT_QUOTES, 'UTF-8')
    . '">' . "\n";
echo '<meta name="lireate-topnav-center" content="'
    . htmlspecialchars($lx_topnav_center_v, ENT_QUOTES, 'UTF-8')
    . '">' . "\n";
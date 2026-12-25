<?php
/**
 * Центрирование lx-nav-pill (правило 24.12.2026). Подключается через lireate-svc-topnav-center-boot.inc.php.
 */
if (!empty($GLOBALS['_lireate_topnav_center_styles_printed'])) {
    return;
}
if (!isset($lx_service_asset_dir) || !function_exists('lireate_service_asset_href')) {
    return;
}
$GLOBALS['_lireate_topnav_center_styles_printed'] = true;
$lx_topnav_center_v = '20261225-topnav1';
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
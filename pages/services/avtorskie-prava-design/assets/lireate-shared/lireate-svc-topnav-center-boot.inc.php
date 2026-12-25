<?php
/**
 * Подключение topnav-center из assets/lireate-shared/ (без правки warm-v1-head на хостинге).
 * В index.php после warm-head: require_once dirname(__DIR__) . '/_shared/lireate-svc-topnav-center-boot.inc.php';
 */
if (!isset($lx_service_asset_dir) || $lx_service_asset_dir === '') {
    return;
}
$_lx_topnav_head = rtrim((string) $lx_service_asset_dir, '/\\')
    . '/assets/lireate-shared/lireate-svc-topnav-center-head.inc.php';
if (is_file($_lx_topnav_head)) {
    require_once $_lx_topnav_head;
}
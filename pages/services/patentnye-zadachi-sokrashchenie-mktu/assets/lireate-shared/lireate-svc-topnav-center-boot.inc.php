<?php
/**
 * Подключение topnav-center (без правки живого warm-v1-head на хостинге).
 * index.php: _shared/boot с fallback на assets/lireate-shared/boot.
 */
if (!isset($lx_service_asset_dir) || $lx_service_asset_dir === '') {
    return;
}
$_lx_topnav_head = rtrim((string) $lx_service_asset_dir, '/\\')
    . '/assets/lireate-shared/lireate-svc-topnav-center-head.inc.php';
if (is_file($_lx_topnav_head)) {
    require_once $_lx_topnav_head;
}
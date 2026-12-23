<?php
/**
 * Last head styles for legacy self-hosted service pages (warm overlay).
 */
$_lireate_warm_lib = dirname(__DIR__) . '/../_shared/lireate-site-warm-v1-lib.php';
if (is_file($_lireate_warm_lib)) {
    require_once $_lireate_warm_lib;
    if (function_exists('lireate_site_warm_v1_print_styles')) {
        lireate_site_warm_v1_print_styles();
    }
}
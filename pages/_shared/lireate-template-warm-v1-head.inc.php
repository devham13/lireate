<?php
/** Warm overlay tail for template/page/*.inc.php includes */
$_lireate_tpl_warm = dirname(__FILE__) . '/lireate-site-warm-v1-lib.php';
if (is_file($_lireate_tpl_warm)) {
    require_once $_lireate_tpl_warm;
    if (function_exists('lireate_site_warm_v1_print_styles')) {
        lireate_site_warm_v1_print_styles();
    }
}
<?php
/**
 * Warm overlay for standalone /avtorskie_prava/ (public_html/avtorskie_prava/). PHP 5.6.
 */
if (!function_exists('lireate_avtorskie_standalone_warm_v1_lib')) {
    function lireate_avtorskie_standalone_warm_v1_lib()
    {
        static $resolved = null;
        if ($resolved !== null) {
            return $resolved;
        }
        $candidates = array();
        $doc = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim((string) $_SERVER['DOCUMENT_ROOT'], '/') : ''; // pragma: allowlist secret
        if ($doc !== '') {
            $candidates[] = $doc . '/pages/_shared/lireate-site-warm-v1-lib.php';
        }
        $lx_warm_lib_anchor = dirname(dirname(dirname(dirname(__DIR__))));
        $candidates[] = $lx_warm_lib_anchor . '/_shared/lireate-site-warm-v1-lib.php';
        foreach ($candidates as $path) {
            if ($path !== '' && is_file($path)) {
                $resolved = $path;
                return $resolved;
            }
        }
        $resolved = '';
        return $resolved;
    }
}

$lireate_avtorskie_warm_lib = lireate_avtorskie_standalone_warm_v1_lib();
if ($lireate_avtorskie_warm_lib === '') {
    return;
}
require_once $lireate_avtorskie_warm_lib;
if (function_exists('lireate_site_warm_v1_print_styles')) {
    lireate_site_warm_v1_print_styles();
}
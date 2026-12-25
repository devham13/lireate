<?php
/**
 * Milk background only for standalone /avtorskie_prava/ — без lireate-site-warm-v1.css.
 * pragma: allowlist secret
 */
if (!function_exists('lireate_avtorskie_milk_v1_version')) {
    function lireate_avtorskie_milk_v1_version()
    {
        static $v = null;
        if ($v !== null) {
            return $v;
        }
        $candidates = array();
        $doc = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim((string) $_SERVER['DOCUMENT_ROOT'], '/') : ''; // pragma: allowlist secret
        if ($doc !== '') {
            $candidates[] = $doc . '/pages/_shared/lireate-site-warm-v1-lib.php';
        }
        $lx_warm_lib_anchor = dirname(dirname(dirname(dirname(__DIR__))));
        $candidates[] = $lx_warm_lib_anchor . '/_shared/lireate-site-warm-v1-lib.php';
        $v = '20261224-warmv7';
        foreach ($candidates as $path) {
            if ($path !== '' && is_file($path)) {
                require_once $path;
                if (defined('LIREATE_SITE_WARM_V1_VERSION')) {
                    $v = LIREATE_SITE_WARM_V1_VERSION;
                }
                break;
            }
        }
        return $v;
    }
}

if (!function_exists('lireate_avtorskie_milk_v1_print')) {
    function lireate_avtorskie_milk_v1_print()
    {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;
        $v = htmlspecialchars(lireate_avtorskie_milk_v1_version(), ENT_QUOTES, 'UTF-8');
        echo '<link rel="stylesheet" href="/template/css/lireate-home-font-v1.css?v='
            . $v . '">' . "\n";
        echo '<link rel="stylesheet" href="/template/css/lireate-site-warm-v1-milk-avtorskie.css?v='
            . $v . '"><!-- lireate-avtorskie-milk-install:v2 -->' . "\n";
        echo "<script>if(document.body){document.body.classList.add('lireate-avtorskie-milk-v1');}"
            . "else{document.addEventListener('DOMContentLoaded',function(){"
            . "document.body&&document.body.classList.add('lireate-avtorskie-milk-v1');});}</script>\n";
    }
}

lireate_avtorskie_milk_v1_print();
<?php
/**
 * Site-wide warm overlay (palette/fonts) — PHP 5.6.
 * lireate-site-warm-v1-install:v1
 */

if (!defined('LIREATE_SITE_WARM_V1_VERSION')) {
    define('LIREATE_SITE_WARM_V1_VERSION', '20261224-warmv6');
}

if (!function_exists('lireate_site_warm_v1_h')) {
    function lireate_site_warm_v1_h($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('lireate_site_warm_v1_request_path')) {
    function lireate_site_warm_v1_request_path()
    {
        if (function_exists('lireate_seo_request_path')) {
            return lireate_seo_request_path();
        }
        $uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '/';
        $path = parse_url($uri, PHP_URL_PATH);
        if (!is_string($path) || $path === '') {
            return '/';
        }
        return $path;
    }
}

if (!function_exists('lireate_site_warm_v1_load_exclusions')) {
    function lireate_site_warm_v1_load_exclusions()
    {
        static $loaded = false;
        if ($loaded) {
            return;
        }
        $loaded = true;
        $file = dirname(dirname(__DIR__)) . '/data/lireate-warm-exclusions.generated.php';
        if (is_file($file)) {
            require_once $file;
        }
    }
}

if (!function_exists('lireate_site_warm_v1_static_path_excludes')) {
    function lireate_site_warm_v1_static_path_excludes()
    {
        return array(
            '/',
            '/index.php',
            '/uslugi_po_tovarnym_znakam',
            '/uslugi_po_tovarnym_znakam/',
            '/avtorskie_prava',
            '/avtorskie_prava/',
        );
    }
}

if (!function_exists('lireate_site_warm_v1_path_is_excluded')) {
    /**
     * @param string $path e.g. /team/ or /zapatentovat_nazvanie/
     */
    function lireate_site_warm_v1_path_is_excluded($path)
    {
        $path = (string) $path;
        if ($path === '' || $path === '/') {
            return true;
        }
        $trim = trim($path, '/');
        foreach (lireate_site_warm_v1_static_path_excludes() as $ex) {
            $exTrim = trim((string) $ex, '/');
            if ($exTrim === '' && $trim === '') {
                return true;
            }
            if ($exTrim !== '' && ($trim === $exTrim || strpos($trim, $exTrim . '/') === 0)) {
                return true;
            }
        }
        lireate_site_warm_v1_load_exclusions();
        if (function_exists('lireate_warm_excluded_new_service_slugs')) {
            $first = strpos($trim, '/') !== false ? substr($trim, 0, strpos($trim, '/')) : $trim;
            foreach (lireate_warm_excluded_new_service_slugs() as $slug) {
                if ($first === $slug || $trim === $slug) {
                    return true;
                }
            }
        }
        return false;
    }
}

if (!function_exists('lireate_site_warm_v1_should_apply')) {
    function lireate_site_warm_v1_should_apply()
    {
        static $cache = null;
        if ($cache !== null) {
            return $cache;
        }
        $path = lireate_site_warm_v1_request_path();
        $cache = !lireate_site_warm_v1_path_is_excluded($path);
        return $cache;
    }
}

if (!function_exists('lireate_site_warm_v1_print_styles')) {
    function lireate_site_warm_v1_print_styles()
    {
        static $done = false;
        if ($done || !lireate_site_warm_v1_should_apply()) {
            return;
        }
        $done = true;
        $v = LIREATE_SITE_WARM_V1_VERSION;
        echo '<link rel="stylesheet" href="/template/css/lireate-home-font-v1.css?v='
            . lireate_site_warm_v1_h($v) . '">' . "\n";
        echo '<link rel="stylesheet" href="/template/css/lireate-site-warm-v1.css?v='
            . lireate_site_warm_v1_h($v) . '"><!-- lireate-site-warm-v1-install:v1 -->' . "\n";
        echo '<link rel="stylesheet" href="/template/css/lireate-site-warm-v1-bg-unify.css?v='
            . lireate_site_warm_v1_h($v) . '"><!-- lireate-site-warm-v1-bg-unify-install:v1 -->' . "\n";
        echo "<script>if(document.body){document.body.classList.add('lireate-site-warm-v1');}"
            . "else{document.addEventListener('DOMContentLoaded',function(){"
            . "document.body&&document.body.classList.add('lireate-site-warm-v1');});}</script>\n";
    }
}
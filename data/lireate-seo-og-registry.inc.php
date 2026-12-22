<?php
/**
 * Per-page Open Graph image paths (lireate-seo-og-registry.json).
 * PHP 5.6 compatible.
 */

if (!function_exists('lireate_seo_og_registry_path')) {
    function lireate_seo_og_registry_path()
    {
        return dirname(__FILE__) . '/lireate-seo-og-registry.json';
    }
}

if (!function_exists('lireate_seo_og_slug_key_from_path')) {
    function lireate_seo_og_slug_key_from_path($request_path)
    {
        $path = trim((string) $request_path, '/');
        if ($path === '') {
            return 'home';
        }
        $segments = explode('/', $path);
        if (count($segments) === 1) {
            return $path;
        }
        return implode('__', $segments);
    }
}

if (!function_exists('lireate_seo_og_registry_data')) {
    function lireate_seo_og_registry_data()
    {
        static $cache = null;
        if ($cache !== null) {
            return $cache;
        }
        $cache = array();
        $file = lireate_seo_og_registry_path();
        if (!is_file($file)) {
            return $cache;
        }
        $raw = file_get_contents($file);
        if ($raw === false || $raw === '') {
            return $cache;
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded) || empty($decoded['pages']) || !is_array($decoded['pages'])) {
            return $cache;
        }
        $cache = $decoded['pages'];
        return $cache;
    }
}

if (!function_exists('lireate_seo_og_registry_lookup')) {
    /**
     * @param string $slug_key home|contacts|portfolio__svoya-kultura|article-slug
     * @return array|null image, image_alt, title, description
     */
    function lireate_seo_og_registry_lookup($slug_key)
    {
        $slug_key = trim((string) $slug_key, '/');
        if ($slug_key === '') {
            $slug_key = 'home';
        }
        $pages = lireate_seo_og_registry_data();
        if (isset($pages[$slug_key]) && is_array($pages[$slug_key])) {
            return $pages[$slug_key];
        }
        $alt = str_replace('/', '__', $slug_key);
        if (isset($pages[$alt]) && is_array($pages[$alt])) {
            return $pages[$alt];
        }
        return null;
    }
}

if (!function_exists('lireate_seo_og_image_for_request_path')) {
    function lireate_seo_og_image_for_request_path($request_path, $public_base)
    {
        $key = lireate_seo_og_slug_key_from_path($request_path);
        $row = lireate_seo_og_registry_lookup($key);
        if (!is_array($row) || empty($row['image'])) {
            return '';
        }
        $rel = ltrim((string) $row['image'], '/');
        $url = rtrim((string) $public_base, '/') . '/' . $rel;
        return function_exists('lireate_seo_https_url') ? lireate_seo_https_url($url) : $url;
    }
}
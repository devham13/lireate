<?php
/**
 * Resolve OG image URL for self-hosted service longreads (registry or path convention).
 */
if (!function_exists('lireate_service_og_slug_from_path')) {
    function lireate_service_og_slug_from_path($path)
    {
        $path = trim((string) $path, '/');
        if ($path === '') {
            return 'home';
        }
        $segments = explode('/', $path);
        return $segments[0];
    }
}

if (!function_exists('lireate_service_resolve_og_urls')) {
    /**
     * @param string $canonical_path e.g. /avtorskie_prava/
     * @param string $site_base https://host
     * @param string $seo_title for image_alt fallback
     * @return array image (abs), image_alt
     */
    function lireate_service_resolve_og_urls($canonical_path, $site_base, $seo_title)
    {
        $slug = lireate_service_og_slug_from_path($canonical_path);
        $alt = (string) $seo_title;
        $rel = '';

        $registry_inc = '';
        if (!empty($_SERVER['DOCUMENT_ROOT'])) { // pragma: allowlist secret
            $registry_inc = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/data/lireate-seo-og-registry.inc.php'; // pragma: allowlist secret
        }
        if ($registry_inc === '' || !is_file($registry_inc)) {
            $repo_data = dirname(dirname(dirname(__DIR__))) . '/data/lireate-seo-og-registry.inc.php';
            if (is_file($repo_data)) {
                $registry_inc = $repo_data;
            }
        }
        if ($registry_inc !== '' && is_file($registry_inc)) {
            require_once $registry_inc;
            $row = function_exists('lireate_seo_og_registry_lookup')
                ? lireate_seo_og_registry_lookup($slug)
                : null;
            if (is_array($row) && !empty($row['image'])) {
                $rel = (string) $row['image'];
                if (!empty($row['image_alt'])) {
                    $alt = (string) $row['image_alt'];
                }
            }
        }
        if ($rel === '') {
            $safe = preg_replace('/[^a-zA-Z0-9_\-\.]/', '-', $slug);
            $rel = '/template/images/og/' . $safe . '-light-v4-v2.jpg';
        }
        $image = rtrim((string) $site_base, '/') . '/' . ltrim($rel, '/');
        if (function_exists('lireate_seo_https_url')) {
            $image = lireate_seo_https_url($image);
        }
        return array('image' => $image, 'image_alt' => $alt);
    }
}
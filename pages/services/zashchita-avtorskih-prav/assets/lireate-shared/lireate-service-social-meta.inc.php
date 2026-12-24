<?php
/**
 * Open Graph / Twitter meta for self-hosted service pages (PHP 5.6).
 * Expects: $seo_title, $og_description, $canonical, $og_image, $og_image_alt, optional $og_type.
 */
if (!function_exists('lireate_service_echo_social_meta')) {
    function lireate_service_echo_social_meta($title, $description, $canonical, $image_url, $image_alt, $og_type)
    {
        $title = (string) $title;
        $description = (string) $description;
        $canonical = (string) $canonical;
        $image_url = (string) $image_url;
        $image_alt = (string) $image_alt;
        $og_type = (string) $og_type;
        if ($og_type === '') {
            $og_type = 'website';
        }
        echo '  <meta property="og:title" content="' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . "\">\n";
        echo '  <meta property="og:description" content="' . htmlspecialchars($description, ENT_QUOTES, 'UTF-8') . "\">\n";
        echo '  <meta property="og:url" content="' . htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') . "\">\n";
        echo '  <meta property="og:type" content="' . htmlspecialchars($og_type, ENT_QUOTES, 'UTF-8') . "\">\n";
        if ($image_url !== '') {
            echo '  <meta property="og:image" content="' . htmlspecialchars($image_url, ENT_QUOTES, 'UTF-8') . "\">\n";
            echo '  <meta property="og:image:width" content="1200">' . "\n";
            echo '  <meta property="og:image:height" content="630">' . "\n";
            echo '  <meta property="og:image:alt" content="' . htmlspecialchars($image_alt, ENT_QUOTES, 'UTF-8') . "\">\n";
        }
        echo '  <meta name="twitter:card" content="summary_large_image">' . "\n";
        echo '  <meta name="twitter:title" content="' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . "\">\n";
        echo '  <meta name="twitter:description" content="' . htmlspecialchars($description, ENT_QUOTES, 'UTF-8') . "\">\n";
        if ($image_url !== '') {
            echo '  <meta name="twitter:image" content="' . htmlspecialchars($image_url, ENT_QUOTES, 'UTF-8') . "\">\n";
        }
    }
}

if (!function_exists('lireate_service_og_slug_from_path')) {
    function lireate_service_og_slug_from_path($path)
    {
        $path = trim((string) $path, '/');
        if ($path === '') {
            return 'home';
        }
        return str_replace('/', '__', $path);
    }
}

if (!function_exists('lireate_service_resolve_og_urls')) {
    function lireate_service_resolve_og_urls($canonical_path, $site_base, $seo_title)
    {
        $slug = lireate_service_og_slug_from_path($canonical_path);
        $alt = (string) $seo_title;
        $rel = '';

        $registry_inc = '';
        $registry_name = 'lireate-seo-og-registry.inc.php';
        if (!empty($_SERVER['DOCUMENT_ROOT'])) { // pragma: allowlist secret
            $try = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/data/' . $registry_name; // pragma: allowlist secret
            if (is_file($try)) {
                $registry_inc = $try;
            }
        }
        if ($registry_inc === '') {
            $try = dirname(__DIR__) . '/data/' . $registry_name;
            if (is_file($try)) {
                $registry_inc = $try;
            }
        }
        if ($registry_inc === '') {
            $repo_data = dirname(dirname(dirname(__DIR__))) . '/data/' . $registry_name;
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
            $rel = '/template/images/og/' . $safe . '-light-v4-v4.jpg';
        }
        $image = rtrim((string) $site_base, '/') . '/' . ltrim($rel, '/');
        if (function_exists('lireate_seo_https_url')) {
            $image = lireate_seo_https_url($image);
        }
        return array('image' => $image, 'image_alt' => $alt);
    }
}

if (!function_exists('lireate_service_apply_cms_meta_override')) {
    function lireate_service_apply_cms_meta_override($canonical_path, &$seo_title, &$seo_description)
    {
        $slug = trim((string) $canonical_path, '/');
        if ($slug === '') {
            return false;
        }
        $json_path = '';
        $fname = 'lireate-seo-cms-overrides.json';
        if (!empty($_SERVER['DOCUMENT_ROOT'])) { // pragma: allowlist secret
            $try = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/data/' . $fname; // pragma: allowlist secret
            if (is_file($try)) {
                $json_path = $try;
            }
        }
        if ($json_path === '') {
            $try_rel = dirname(dirname(dirname(__DIR__))) . '/data/' . $fname;
            if (is_file($try_rel)) {
                $json_path = $try_rel;
            }
        }
        if ($json_path === '') {
            return false;
        }
        $raw = @file_get_contents($json_path);
        if (!is_string($raw) || $raw === '') {
            return false;
        }
        $map = json_decode($raw, true);
        if (!is_array($map) || !isset($map[$slug]) || !is_array($map[$slug])) {
            return false;
        }
        $ov = $map[$slug];
        if (!empty($ov['title'])) {
            $seo_title = (string) $ov['title'];
        }
        if (!empty($ov['description'])) {
            $seo_description = (string) $ov['description'];
        }
        return true;
    }
}

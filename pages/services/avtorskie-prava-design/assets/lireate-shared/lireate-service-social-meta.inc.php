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
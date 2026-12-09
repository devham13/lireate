<?php
/**
 * Невидимые правки PR на HTML главной (preview = live + SEO). PHP 5.6.
 */

if (!function_exists('lireate_seo_home_pr_preview_apply')) {
    function lireate_seo_home_pr_preview_apply($html)
    {
        if (!is_string($html) || $html === '') {
            return $html;
        }
        $html = preg_replace(
            '#<script(\s+[^>]*)?\ssrc="(/registraciya_tovarnogo_znaka/assets/lireate-shared/lireate-lead-mail\.js)"(?![^>]*\sdefer)#i',
            '<script defer$1 src="$2"',
            $html,
            1
        );
        $html = preg_replace(
            '#(<div class="team-track"[^>]*>[\s\S]*?<img\s)(?![^>]*loading=)#i',
            '$1loading="lazy" decoding="async" ',
            $html
        );
        $schema_path = dirname(dirname(__FILE__)) . '/pages/home/_shared/lireate-home-faq-howto-schema.inc.php';
        $alt_schema = dirname(dirname(__FILE__)) . '/template/page/home/lireate-home-faq-howto-schema.inc.php';
        if (strpos($html, 'FAQPage') === false) {
            if (is_file($alt_schema)) {
                ob_start();
                include $alt_schema;
                $chunk = ob_get_clean();
                if ($chunk !== '' && stripos($html, '</body>') !== false) {
                    $html = preg_replace('/<\/body>/i', $chunk . "\n</body>", $html, 1);
                }
            } elseif (is_file($schema_path)) {
                ob_start();
                include $schema_path;
                $chunk = ob_get_clean();
                if ($chunk !== '' && stripos($html, '</body>') !== false) {
                    $html = preg_replace('/<\/body>/i', $chunk . "\n</body>", $html, 1);
                }
            }
        }
        return $html;
    }
}
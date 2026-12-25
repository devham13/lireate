<?php
/**
 * Подключение Light V4 CSS для CMS-вставок (portfolio, reviews, …). PHP 5.6.
 */
if (!function_exists('lireate_cms_light_v4_print_css')) {
function lireate_cms_light_v4_print_css($extra_hrefs)
{
    static $printed = array();
    $v = '20261208-homefooter2';
    $base = array(
        '/template/css/lireate-cms-pages-light-v4.css',
        '/template/css/lireate-site-footer-fullbleed-v1.css',
    );
    if (is_array($extra_hrefs)) {
        $base = array_merge($base, $extra_hrefs);
    }
    foreach ($base as $href) {
        if (isset($printed[$href])) {
            continue;
        }
        $printed[$href] = true;
        echo '<link rel="stylesheet" href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8')
            . '?v=' . htmlspecialchars($v, ENT_QUOTES, 'UTF-8') . '">' . "\n";
    }
    echo "<script>if(document.body){document.body.classList.add('lireate-theme-light-v4');}</script>\n";
    $_lireate_site_warm_lib = dirname(__FILE__) . '/lireate-site-warm-v1-lib.php';
    if (is_file($_lireate_site_warm_lib)) {
        require_once $_lireate_site_warm_lib;
        if (function_exists('lireate_site_warm_v1_print_styles')) {
            lireate_site_warm_v1_print_styles();
        }
    }
}
}
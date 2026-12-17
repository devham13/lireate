<?php
/**
 * Единый подвал lx-site-footer для CMS-страниц (uslugi, portfolio, reviews) — как /team.
 * PHP 5.6. Данные — только из lireate-blog-site-footer.inc.php / blog lib (без выдумывания).
 */

if (!function_exists('lireate_cms_sitewide_footer_version')) {
    function lireate_cms_sitewide_footer_version()
    {
        if (defined('LIREATE_LIGHT_V4_ASSET_VERSION')) {
            return (string) LIREATE_LIGHT_V4_ASSET_VERSION;
        }
        $head = dirname(__FILE__) . '/lireate-cms-light-v4-head.inc.php';
        if (is_file($head)) {
            require_once $head;
        }
        return '20261208-homefooter2';
    }
}

if (!function_exists('lireate_cms_sitewide_footer_post_render_link')) {
    /** CSS после разметки footer: перебивает legacy p/a из хвоста main.php на главной. */
    function lireate_cms_sitewide_footer_post_render_link()
    {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;
        $v = lireate_cms_sitewide_footer_version();
        echo '<link rel="stylesheet" href="/template/css/lireate-home-footer-parity-v1.css?v='
            . lireate_cms_sitewide_footer_h($v) . '">' . "\n";
    }
}

if (!function_exists('lireate_cms_sitewide_footer_h')) {
    function lireate_cms_sitewide_footer_h($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('lireate_cms_sitewide_footer_enqueue')) {
    function lireate_cms_sitewide_footer_enqueue($extra_css_hrefs)
    {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;
        $v = lireate_cms_sitewide_footer_version();
        $head = dirname(__FILE__) . '/lireate-cms-light-v4-head.inc.php';
        if (is_file($head)) {
            require_once $head;
        }
        if (function_exists('lireate_cms_light_v4_print_css')) {
            $extra = is_array($extra_css_hrefs) ? $extra_css_hrefs : array();
            lireate_cms_light_v4_print_css($extra);
        } else {
            echo '<link rel="stylesheet" href="/template/css/lireate-cms-pages-light-v4.css?v='
                . lireate_cms_sitewide_footer_h($v) . '">' . "\n";
        }
        echo '<link rel="stylesheet" href="/template/page/news/lireate-blog-footer.css?v='
            . lireate_cms_sitewide_footer_h($v) . '">' . "\n";
        echo '<link rel="stylesheet" href="/template/page/news/lireate-blog-footer-light-v4.css?v='
            . lireate_cms_sitewide_footer_h($v) . '">' . "\n";
        echo '<link rel="stylesheet" href="/template/css/lireate-site-footer-fullbleed-v1.css?v='
            . lireate_cms_sitewide_footer_h($v) . '">' . "\n";
        echo "<script>if(document.body){document.body.classList.add('lireate-theme-light-v4','lsv7-managed','lireate-footer-unify-v1');}</script>\n";
    }
}

if (!function_exists('lireate_cms_sitewide_footer_render')) {
    function lireate_cms_sitewide_footer_render()
    {
        if (function_exists('lireate_cms_sitewide_footer_enqueue')) {
            lireate_cms_sitewide_footer_enqueue(array());
        }
        $doc = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim((string) $_SERVER['DOCUMENT_ROOT'], '/') : '';
        $candidates = array(
            dirname(__FILE__) . '/../blog/_shared/lireate-blog-load.php',
        );
        if ($doc !== '') {
            $candidates[] = $doc . '/pages/blog/_shared/lireate-blog-load.php';
            $candidates[] = $doc . '/template/page/news/lireate-blog-load.php';
        }
        foreach ($candidates as $path) {
            if ($path === '' || !is_file($path)) {
                continue;
            }
            require_once $path;
            if (function_exists('lireate_blog_require_lib')) {
                lireate_blog_require_lib();
            }
            if (function_exists('lireate_blog_render_service_footer')) {
                lireate_blog_render_service_footer();
                if (function_exists('lireate_cms_sitewide_footer_post_render_link')) {
                    lireate_cms_sitewide_footer_post_render_link();
                }
                return true;
            }
        }
        $footer = dirname(__FILE__) . '/../services/_shared/lireate-service-footer.inc.php';
        if ($doc !== '' && is_file($doc . '/pages/services/_shared/lireate-service-footer.inc.php')) {
            $footer = $doc . '/pages/services/_shared/lireate-service-footer.inc.php';
        }
        if (is_file($footer)) {
            include $footer;
            if (function_exists('lireate_cms_sitewide_footer_post_render_link')) {
                lireate_cms_sitewide_footer_post_render_link();
            }
            return true;
        }
        return false;
    }
}
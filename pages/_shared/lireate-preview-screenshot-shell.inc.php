<?php
/**
 * Общая оболочка локальных скриншотов: меню как на проде (#leftSideBar + lsv7-managed).
 * PHP 5.6.
 */

if (!defined('LIREATE_LIGHT_V4_ASSET_VERSION')) {
    define('LIREATE_LIGHT_V4_ASSET_VERSION', '20261208-homefindtz1');
}
if (!defined('LIREATE_NAV_V3_ASSET_QS')) {
    define('LIREATE_NAV_V3_ASSET_QS', '20261208-homefindtz1');
}

if (!function_exists('lireate_preview_screenshot_h')) {
    function lireate_preview_screenshot_h($s)
    {
        return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('lireate_preview_screenshot_print_head')) {
    function lireate_preview_screenshot_print_head($page_title, $extra_css_hrefs)
    {
        $v = lireate_preview_screenshot_h(LIREATE_LIGHT_V4_ASSET_VERSION);
        $extra = is_array($extra_css_hrefs) ? $extra_css_hrefs : array();
        echo '<meta charset="utf-8">' . "\n";
        echo '<meta name="viewport" content="width=device-width, initial-scale=1">' . "\n";
        echo '<title>' . lireate_preview_screenshot_h($page_title) . '</title>' . "\n";
        echo '<meta name="robots" content="noindex,nofollow">' . "\n";
        echo '<link rel="stylesheet" href="/template/css/lireate-sitewide-sidebar-v7.css?v=' . $v . '">' . "\n";
        $footer_lib = dirname(__FILE__) . '/lireate-cms-sitewide-footer-lib.php';
        if (is_file($footer_lib)) {
            require_once $footer_lib;
            if (function_exists('lireate_cms_sitewide_footer_enqueue')) {
                lireate_cms_sitewide_footer_enqueue($extra);
            }
        }
    }
}

if (!function_exists('lireate_preview_screenshot_body_open')) {
    function lireate_preview_screenshot_body_open($body_classes, $opts = null)
    {
        $prod_parity = false;
        if (is_array($opts) && !empty($opts['prod_parity'])) {
            $prod_parity = true;
        }
        if (!$prod_parity && is_file(dirname(__FILE__) . '/lireate-preview-prod-legacy-footer.inc.php')) {
            require_once dirname(__FILE__) . '/lireate-preview-prod-legacy-footer.inc.php';
            if (function_exists('lireate_preview_is_prod_parity') && lireate_preview_is_prod_parity()) {
                $prod_parity = true;
            }
        }
        $classes = trim((string) $body_classes);
        if ($classes === '') {
            $classes = 'cms-default';
        }
        if ($prod_parity) {
            if (strpos($classes, 'lireate-cms-page-dark') === false) {
                $classes .= ' lireate-cms-page-dark';
            }
            $classes .= ' lireate-screenshot-capture lireate-preview-prod-parity';
        } else {
            $classes .= ' lireate-theme-light-v4 lsv7-managed lsv7-sidebar-present lireate-footer-unify-v1 lireate-screenshot-capture';
        }
        echo '<body class="' . lireate_preview_screenshot_h($classes) . '">' . "\n";
        $nav = dirname(__FILE__) . '/lireate-navigation-v3-bundle-lib.php';
        $chrome = dirname(__FILE__) . '/lireate-public-cms-chrome-lib.php';
        if (is_file($nav)) {
            require_once $nav;
            if (function_exists('lireate_navigation_v3_enqueue_assets')) {
                lireate_navigation_v3_enqueue_assets();
            }
        }
        if (is_file($chrome)) {
            require_once $chrome;
            if (function_exists('lireate_public_cms_include_chrome')) {
                lireate_public_cms_include_chrome();
            }
            if (!$prod_parity && function_exists('lireate_public_cms_content_open')) {
                lireate_public_cms_content_open();
            }
            if (!$prod_parity && function_exists('lireate_public_cms_include_subnav')) {
                lireate_public_cms_include_subnav();
            }
        }
    }
}

if (!function_exists('lireate_preview_screenshot_body_close')) {
    function lireate_preview_screenshot_body_close()
    {
        $prod_parity = false;
        if (is_file(dirname(__FILE__) . '/lireate-preview-prod-legacy-footer.inc.php')) {
            require_once dirname(__FILE__) . '/lireate-preview-prod-legacy-footer.inc.php';
            if (function_exists('lireate_preview_is_prod_parity') && lireate_preview_is_prod_parity()) {
                $prod_parity = true;
            }
        }
        if (!$prod_parity && function_exists('lireate_public_cms_content_close')) {
            lireate_public_cms_content_close();
        }
        if ($prod_parity) {
            $v = defined('LIREATE_LIGHT_V4_ASSET_VERSION') ? LIREATE_LIGHT_V4_ASSET_VERSION : '20261208-homefindtz1';
            echo '<script defer src="/template/js/lireate-sitewide-sidebar-v7.js?v=' . lireate_preview_screenshot_h($v) . '"></script>' . "\n";
        }
        echo '</body>' . "\n";
    }
}
<?php
/**
 * Sitewide left menu V7 for standalone pages (/findtz/, patent CMS include, etc.).
 * One #leftSideBar in markup; JS skips duplicate injection when present.
 */
if (!function_exists('lireate_sitewide_sidebar_v7_head')) {
    function lireate_sitewide_sidebar_v7_head()
    {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;
        require_once dirname(__FILE__) . '/lireate-sidebar-v7-asset-lib.php';
        if (!defined('LIREATE_SIDEBAR_MENU_MODAL_QS')) {
            define('LIREATE_SIDEBAR_MENU_MODAL_QS', '20261224m02');
        }
        $v = LIREATE_SIDEBAR_V7_VERSION;
        $qs = LIREATE_SIDEBAR_V7_ASSET_QS;
        $modalQs = LIREATE_SIDEBAR_MENU_MODAL_QS;
        echo '<!-- ' . $v . " -->\n";
        echo '<link rel="stylesheet" href="/template/css/lireate-sitewide-sidebar-v7.css?v=' . $qs . '">' . "\n";
        echo '<link rel="stylesheet" href="/template/css/lireate-sidebar-font-v1.css?v=' . $qs . '">' . "\n";
        echo '<link rel="stylesheet" href="/template/css/lireate-sidebar-menu-size-v1.css?v=' . $qs . '">' . "\n";
        echo '<link rel="stylesheet" href="/template/css/lireate-sidebar-menu-01.css?v=' . $qs . '">' . "\n";
        echo '<script defer src="/template/js/lireate-sitewide-sidebar-v7.js?v=' . $qs . '"></script>' . "\n";
        echo '<script defer src="/template/js/lireate-sidebar-menu-modal.js?v=' . $modalQs . '"></script>' . "\n";
    }
}

if (!function_exists('lireate_sitewide_sidebar_v7_render')) {
    function lireate_sitewide_sidebar_v7_render()
    {
        static $rendered = false;
        if ($rendered) {
            return;
        }
        $rendered = true;
        $local = dirname(__FILE__) . '/lireate-sidebar-v7-content.inc.php';
        if (is_file($local)) {
            include $local;
            return;
        }
        $doc = '';
        if (isset($_SERVER['DOCUMENT_ROOT']) && $_SERVER['DOCUMENT_ROOT'] !== '') {
            $doc = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\');
        }
        $path = $doc . '/template/lireate/lireate-sidebar-v7-content.inc.php';
        if ($doc !== '' && is_file($path)) {
            include $path;
        }
    }
}
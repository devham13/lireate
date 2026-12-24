<?php
/**
 * Локальное превью главной Light V4 (CMS page_container + полный шаблон).
 * php -S 127.0.0.1:19080 pages/home/_preview/router.php
 */
$repo_root = dirname(dirname(dirname(__DIR__)));
$seo_audit_live_assets = getenv('LIREATE_SEO_AUDIT_LIVE_ASSETS') === '1';
if (!$seo_audit_live_assets) {
    unset($_ENV['LIREATE_PUBLIC_SITE_URL'], $_ENV['LIREATE_PUBLIC_SITE_HOST']);
    putenv('LIREATE_PUBLIC_SITE_URL');
    putenv('LIREATE_PUBLIC_SITE_HOST');
} else {
    $pub = getenv('LIREATE_PUBLIC_SITE_URL');
    if ($pub === false || $pub === '') {
        $host = getenv('LIREATE_PUBLIC_SITE_HOST');
        if ($host !== false && $host !== '') {
            $host = preg_replace('#^https?://#', '', (string) $host);
            $pub = 'https://' . $host;
            putenv('LIREATE_PUBLIC_SITE_URL=' . $pub);
            $_ENV['LIREATE_PUBLIC_SITE_URL'] = $pub;
        }
    }
}
require_once $repo_root . '/pages/_shared/lireate-preview-bootstrap.php';
require_once $repo_root . '/pages/home/_shared/lireate-home-config.php';
$lh_preview_v = defined('LIREATE_HOME_CSS_VERSION') ? LIREATE_HOME_CSS_VERSION : '20261126r27';
if (!defined('LIREATE_NAV_V3_ASSET_QS')) {
    define('LIREATE_NAV_V3_ASSET_QS', '20261224-subnav-menu01');
}
if (!defined('LIREATE_HOME_PREVIEW')) {
    define('LIREATE_HOME_PREVIEW', true);
}
$_SERVER['DOCUMENT_ROOT'] = $repo_root;
$temp = array('page' => 'home');
$seo_title = 'Юридическая защита интеллектуальной собственности в России';
$seo_description = 'Регистрация товарных знаков, патентов, программ ЭВМ и договоры. Помогаем выбрать способ защиты, говорим о реальных возможностях и сроках и сопровождаем до результата.';
$metrika_id = '52622734'; // pragma: allowlist secret
?><!DOCTYPE html>
<html lang="ru" data-lireate-metrika-id="<?php echo htmlspecialchars($metrika_id, ENT_QUOTES, 'UTF-8'); ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($seo_title, ENT_QUOTES, 'UTF-8'); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($seo_description, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="canonical" href="/">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;650;700&display=swap" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;650;700&display=swap"></noscript>
  <link rel="stylesheet" href="/template/css/lireate-cms-pages-light-v4.css?v=<?php echo htmlspecialchars($lh_preview_v, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="stylesheet" href="/template/css/lireate-sidebar-menu-01.css?v=<?php echo htmlspecialchars($lh_preview_v, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="stylesheet" href="/template/css/lireate-sitewide-sidebar-v7.css?v=20261129s1">
  <link rel="stylesheet" href="/template/css/lireate-home-light-v4.css?v=<?php echo htmlspecialchars($lh_preview_v, ENT_QUOTES, 'UTF-8'); ?>">
<?php
$footer_lib = $repo_root . '/pages/_shared/lireate-cms-sitewide-footer-lib.php';
if (is_file($footer_lib)) {
    require_once $footer_lib;
    if (function_exists('lireate_cms_sitewide_footer_enqueue')) {
        lireate_cms_sitewide_footer_enqueue(array());
    }
}
?>
  <?php require $repo_root . '/template/page/home/lireate-home-schema-live.inc.php'; ?>
  <script type="text/javascript">
   (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
   m[i].l=1*new Date();k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
   (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");
   ym(<?php echo (int) $metrika_id; ?>, "init", {
        clickmap:true,
        trackLinks:true,
        accurateTrackBounce:true
   });
  </script>
  <script src="/template/js/lireate-utm.js?v=20261117b1"></script>
</head>
<body class="cms-default lireate-home-light-v4 lireate-theme-light-v4 lireate-home-preview lireate-public-cms-chrome lsv7-managed lsv7-sidebar-present">
<?php
require_once $repo_root . '/pages/_shared/lireate-public-cms-chrome-lib.php';
lireate_public_cms_include_chrome();
lireate_public_cms_content_open();
?>
<div class="wrapper">
  <div class="container text-center content">
    <div class="page_container">
<?php
require $repo_root . '/template/page/home/lireate-home-cms.inc.php';
?>
    </div>
  </div>
</div>
<?php
lireate_public_cms_content_close();
if (function_exists('lireate_cms_sitewide_footer_render')) {
    lireate_cms_sitewide_footer_render();
} else {
    $footer = $repo_root . '/pages/services/_shared/lireate-service-footer.inc.php';
    if (is_file($footer)) {
        include $footer;
    }
}
?>
</body>
</html>
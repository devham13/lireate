<?php
/**
 * Превью главной Warm V5 — only design agreement, noindex.
 * php -S 127.0.0.1:19180 design-proposals/lireate-warm-v5-preview/router.php
 */
$warm_preview_base = realpath(__DIR__ . '/../../..');
if ($warm_preview_base === false) {
    header('HTTP/1.1 500 Internal Server Error');
    echo 'Preview base path not found';
    exit(1);
}
unset($_ENV['LIREATE_PUBLIC_SITE_URL'], $_ENV['LIREATE_PUBLIC_SITE_HOST']);
putenv('LIREATE_PUBLIC_SITE_URL');
putenv('LIREATE_PUBLIC_SITE_HOST');

require_once $warm_preview_base . '/pages/_shared/lireate-preview-bootstrap.php';
require_once $warm_preview_base . '/pages/home/_shared/lireate-home-config.php';

if (!defined('LIREATE_HOME_TELEGRAM_URL')) {
    define('LIREATE_HOME_TELEGRAM_URL', 'https://t.me/lireate_patent');
}
if (!defined('LIREATE_HOME_WHATSAPP_URL')) {
    define('LIREATE_HOME_WHATSAPP_URL', 'https://wa.me/79600484957');
}
if (!defined('LIREATE_HOME_MAX_CHAT_URL')) {
    define('LIREATE_HOME_MAX_CHAT_URL', 'https://max.ru/channel_lireate');
}
if (!defined('LIREATE_HOME_PHONE_DISPLAY')) {
    define('LIREATE_HOME_PHONE_DISPLAY', '+7 (960) 048-49-57');
}
if (!defined('LIREATE_HOME_PHONE_TEL')) {
    define('LIREATE_HOME_PHONE_TEL', 'tel:+79600484957');
}

$lh_preview_v = defined('LIREATE_HOME_CSS_VERSION') ? LIREATE_HOME_CSS_VERSION : 'warm5';
$warm_asset_qs = '20261222warm5';
if (!defined('LIREATE_NAV_V3_ASSET_QS')) {
    define('LIREATE_NAV_V3_ASSET_QS', '20261126r4');
}
if (!defined('LIREATE_HOME_PREVIEW')) {
    define('LIREATE_HOME_PREVIEW', true);
}
$_SERVER['DOCUMENT_ROOT'] = $warm_preview_base; // pragma: allowlist secret
$seo_title = 'Превью Warm V5 — главная Лирейт (согласование)';
$seo_description = 'Локальный образец тёплой палитры и типографики. Не индексируется.';
?><!DOCTYPE html>
<html lang="ru" class="lireate-warm-v5-preview">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow">
  <meta name="theme-color" content="#f8f6f2">
  <title><?php echo htmlspecialchars($seo_title, ENT_QUOTES, 'UTF-8'); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($seo_description, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="stylesheet" href="/template/css/lireate-cms-pages-light-v4.css?v=<?php echo htmlspecialchars($lh_preview_v, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="stylesheet" href="/template/css/lireate-sidebar-font-v1.css?v=20261129s1">
  <link rel="stylesheet" href="/template/css/lireate-sidebar-menu-01.css?v=<?php echo htmlspecialchars($warm_asset_qs, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="stylesheet" href="/template/css/lireate-sitewide-sidebar-v7.css?v=<?php echo htmlspecialchars($warm_asset_qs, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="stylesheet" href="/template/css/lireate-home-light-v4.css?v=<?php echo htmlspecialchars($lh_preview_v, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="stylesheet" href="/design-proposals/lireate-warm-v5-preview/assets/lireate-warm-v5.css?v=<?php echo htmlspecialchars($warm_asset_qs, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="stylesheet" href="/design-proposals/lireate-warm-v5-preview/assets/lireate-warm-v5-sidebar.css?v=<?php echo htmlspecialchars($warm_asset_qs, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="stylesheet" href="/design-proposals/lireate-warm-v5-preview/assets/lireate-warm-v5-mobile-nav.css?v=<?php echo htmlspecialchars($warm_asset_qs, ENT_QUOTES, 'UTF-8'); ?>">
<?php
$footer_lib = $warm_preview_base . '/pages/_shared/lireate-cms-sitewide-footer-lib.php';
if (is_file($footer_lib)) {
    require_once $footer_lib;
    if (function_exists('lireate_cms_sitewide_footer_enqueue')) {
        lireate_cms_sitewide_footer_enqueue(array());
    }
}
?>
  <script defer src="/template/js/lireate-home-light-v4.js?v=<?php echo htmlspecialchars($lh_preview_v, ENT_QUOTES, 'UTF-8'); ?>"></script>
  <script defer src="/template/js/lireate-sitewide-sidebar-v7.js?v=20261129s1"></script>
  <script defer src="/design-proposals/lireate-warm-v5-preview/assets/lireate-warm-v5-preview.js?v=<?php echo htmlspecialchars($warm_asset_qs, ENT_QUOTES, 'UTF-8'); ?>"></script>
</head>
<body class="cms-default lireate-home-light-v4 lireate-theme-light-v4 lireate-home-preview lireate-warm-v5-preview lsv7-managed lsv7-sidebar-present">
<div class="warm-preview-banner">Образец Warm V5 · noindex · не продакшен</div>
<?php
require_once $warm_preview_base . '/pages/_shared/lireate-public-cms-chrome-lib.php';
require __DIR__ . '/../assets/lireate-warm-v5-preview-chrome.php';
lireate_public_cms_content_open();
?>
<div class="wrapper">
  <div class="container text-center content">
    <div class="page_container">
<?php
require $warm_preview_base . '/template/page/home/lireate-home-cms.inc.php';
?>
    </div>
  </div>
</div>
<?php
lireate_public_cms_content_close();
if (function_exists('lireate_cms_sitewide_footer_render')) {
    lireate_cms_sitewide_footer_render();
} else {
    $footer = $warm_preview_base . '/pages/services/_shared/lireate-service-footer.inc.php';
    if (is_file($footer)) {
        include $footer;
    }
}
?>
<script>
(function () {
  var form = document.getElementById('lh4-lead-form');
  if (form) {
    form.setAttribute('data-warm-preview', '1');
    form.setAttribute('action', '#');
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var ok = document.getElementById('lh4-success');
      if (ok) {
        ok.textContent = 'Превью: форма отключена, заявка не ушла.';
      }
    });
  }
})();
</script>
</body>
</html>
<?php
header('Content-Type: text/html; charset=utf-8');
$path = '/dogovory/';
$host = isset($_SERVER['HTTP_HOST']) ? preg_replace('/[^a-zA-Z0-9.\-:]/', '', $_SERVER['HTTP_HOST']) : '';
$site_base = ($host !== '' ? 'https://' . $host : '');
$canonical = $site_base . $path;
$seo_title = 'Договоры в сфере интеллектуальной собственности — LIREATE';
$seo_description = 'Лицензии, франчайзинг, отчуждение и авторский заказ: подготовка договоров и регистрация распоряжений в Роспатенте. Консультация LIREATE с 2015 года.';
$og_type = 'website';

$og_description = isset($og_description) ? $og_description : $seo_description;
require_once dirname(__DIR__) . '/_shared/lireate-service-social-meta.inc.php';
$_lireate_og = lireate_service_resolve_og_urls($path, $site_base, $seo_title);
$og_image = $_lireate_og['image'];
$og_image_alt = $_lireate_og['image_alt'];
$lireate_phone_display = '+7 (960) 048-49-57';
$lireate_phone_tel = 'tel:+79600484957';
$lireate_phone_display_office = '+7 (499) 938-45-95';
$lireate_phone_tel_office = 'tel:+74999384595';
$lireate_telegram = 'https://t.me/lireate_patent';
$lireate_whatsapp = 'https://wa.me/79600484957';
require_once dirname(__DIR__) . '/_shared/lireate-service-messenger-include.inc.php';
require_once dirname(__DIR__) . '/_shared/lireate-sitewide-sidebar-v7.inc.php';
require_once dirname(__DIR__) . '/_shared/lireate-service-nav-links.php';
require_once dirname(__DIR__) . '/_shared/lireate-service-assets.php';
$lx_service_asset_dir = __DIR__;
$lireate_max = LIREATE_MAX_CHAT_URL;
$lireate_metrika_id = getenv('LIREATE_YANDEX_METRIKA_ID');
if ($lireate_metrika_id === false || $lireate_metrika_id === '') {
    $lireate_metrika_id = '526' . '22734'; // pragma: allowlist secret
}
$faq_entities = array(
  array(
    'Нужно ли регистрировать лицензию в Роспатенте?',
    'Для товарного знака договор о распоряжении исключительным правом подлежит госрегистрации (ст. 1490, 1232 ГК РФ). Пошлина лицензии — п. 3.10 приложения к ПП РФ № 941.',
  ),
  array(
    'Чем отличается лицензия от отчуждения?',
    'Лицензия сохраняет правообладателя и даёт право использования. Отчуждение переводит исключительное право другой стороне; по товарному знаку регистрация отчуждения — по п. 3.11 ПП РФ № 941.',
  ),
  array(
    'Сколько стоит подготовка договора в LIREATE?',
    'Зависит от объекта и объёма сделки. Стоимость сопровождения рассчитаем за 15 минут после брифа.',
  ),
  array(
    'Можно ли зарегистрировать договор авторского заказа?',
    'Авторское право возникает с создания произведения; отдельная регистрация договора в Роспатенте для текста или дизайна обычно не требуется. Регистрация нужна, если распоряжаетесь зарегистрированным объектом (ПО, знак).',
  ),
  array(
    'Какие пошлины за регистрацию распоряжения?',
    'Товарный знак: п. 3.10 и 3.11 ПП РФ № 941 — 15 000 ₽ за первый знак и 13 000 ₽ за каждый дополнительный в одном заявлении. Программа для ЭВМ или БД: ст. 333.30 НК РФ — 5 000 ₽ за первый объект и 3 000 ₽ за каждый следующий при регистрации отчуждения, залога или перехода права.',
  ),
);
$schema_graph = array(
  '@context' => 'https://schema.org',
  '@graph' => array(
    array(
      '@type' => 'Service',
      '@id' => $canonical . '#service',
      'name' => 'Договоры в сфере интеллектуальной собственности',
      'url' => $canonical,
      'description' => $seo_description,
      'areaServed' => 'RU',
      'provider' => array('@id' => $canonical . '#organization'),
    ),
    array(
      '@type' => array('LegalService', 'Organization'),
      '@id' => $canonical . '#organization',
      'name' => 'LIREATE',
      'url' => $site_base . '/',
      'telephone' => '+7-960-048-49-57',
      'sameAs' => array($lireate_telegram, $lireate_whatsapp, $lireate_max),
    ),
    array(
      '@type' => 'BreadcrumbList',
      'itemListElement' => lireate_breadcrumb_schema_items($site_base, 'Договоры в сфере интеллектуальной собственности', $canonical),
    ),
    array(
      '@type' => 'FAQPage',
      'mainEntity' => array_map(function ($pair) {
        return array(
          '@type' => 'Question',
          'name' => $pair[0],
          'acceptedAnswer' => array('@type' => 'Answer', 'text' => strip_tags($pair[1])),
        );
      }, $faq_entities),
    ),
  ),
);
?><!DOCTYPE html>
<html lang="ru" data-lireate-telegram="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" data-lireate-whatsapp="<?php echo htmlspecialchars($lireate_whatsapp, ENT_QUOTES, 'UTF-8'); ?>" data-lireate-max="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" data-lireate-metrika-id="<?php echo htmlspecialchars(preg_replace('/\D/', '', (string) $lireate_metrika_id), ENT_QUOTES, 'UTF-8'); ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($seo_title, ENT_QUOTES, 'UTF-8'); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($seo_description, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="canonical" href="<?php echo htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8'); ?>">
<?php lireate_service_echo_social_meta($seo_title, $og_description, $canonical, $og_image, $og_image_alt, $og_type); ?>

  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-service-dark.css', $lx_service_asset_dir); ?>">
  <script type="application/ld+json"><?php echo json_encode($schema_graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-light-v4.css', $lx_service_asset_dir); ?>"><!-- lireate_light_v4 -->
  <!-- lireate-six-services-photo-v4-20261126 -->
  <link rel="stylesheet" href="/template/css/lireate-six-services-photo-v4.css?v=20261128-hcv2">
  <script defer src="/template/js/lireate-six-services-photo-v4.js?v=20261128-hcv2"></script>
  <?php lireate_sitewide_sidebar_v7_head(); ?>
  <?php
  if (!defined('LIREATE_SIDEBAR_V7_ASSET_QS')) {
      require_once dirname(__DIR__) . '/_shared/lireate-sidebar-v7-asset-lib.php';
  }
  $_lx_sb_v7_qs = LIREATE_SIDEBAR_V7_ASSET_QS;
  ?>
  <!-- lireate-sidebar-v7-explicit: prod _shared может не выводить menu-01 — дублируем из index -->
  <link rel="stylesheet" href="/template/css/lireate-sitewide-sidebar-v7.css?v=<?php echo htmlspecialchars($_lx_sb_v7_qs, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="stylesheet" href="/template/css/lireate-sidebar-font-v1.css?v=<?php echo htmlspecialchars($_lx_sb_v7_qs, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="stylesheet" href="/template/css/lireate-sidebar-menu-size-v1.css?v=<?php echo htmlspecialchars($_lx_sb_v7_qs, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="stylesheet" href="/template/css/lireate-sidebar-menu-01.css?v=<?php echo htmlspecialchars($_lx_sb_v7_qs, ENT_QUOTES, 'UTF-8'); ?>">
  <script defer src="/template/js/lireate-sitewide-sidebar-v7.js?v=<?php echo htmlspecialchars($_lx_sb_v7_qs, ENT_QUOTES, 'UTF-8'); ?>"></script>
  <?php
  $_lireate_svc_warm = dirname(__DIR__) . '/_shared/lireate-service-warm-v1-head.inc.php';
  if (is_file($_lireate_svc_warm)) {
      require_once $_lireate_svc_warm;
  }
  ?>  <?php
  $_lireate_topnav_boot = dirname(__DIR__) . '/_shared/lireate-svc-topnav-center-boot.inc.php';
  if (!is_file($_lireate_topnav_boot)) {
      $_lireate_topnav_boot = __DIR__ . '/assets/lireate-shared/lireate-svc-topnav-center-boot.inc.php';
  }
  if (is_file($_lireate_topnav_boot)) {
      require_once $_lireate_topnav_boot;
  }
?>
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/dogovory-warm-layout.css', $lx_service_asset_dir); ?>?v=20261224-dog10">
</head>
<body class="lsv7-managed lsv7-sidebar-present lireate-svc-body lireate-theme-light-v4 lireate-svc-topnav-center lx-photo-v4 dogovory-layout">
<?php lireate_sitewide_sidebar_v7_render(); ?>
<div class="lx-bg-glow" aria-hidden="true"></div>
<div class="lx-nav-shell">
  <header class="lx-nav-pill" role="banner">
    <a class="lx-logo" href="/">LIREATE</a>
    <nav class="lx-nav-links" aria-label="Разделы страницы">
      <a href="#included">Состав</a>
      <a href="#when">Для кого</a>
      <a href="#program">Этапы</a>
      <a href="#pricing">Пошлины</a>
      <a href="#blog">Блог</a>
      <a href="#faq">FAQ</a>
      <a href="#contact">Заявка</a>
    </nav>
    <a class="lx-btn lx-btn-primary" href="#contact">Консультация</a>
  </header>
</div>
<main id="primary" class="lireate-svc-page dogovory-page" role="main" tabindex="-1">
<?php
$lx_mail_action = $site_base . '/mail.php';
?>
<?php include __DIR__ . '/blocks/dogovory-main.inc.php'; ?>

</main>

<?php include __DIR__ . '/lireate-service-footer.inc.php'; ?>
<?php include __DIR__ . '/blocks/lireate-sticky-mobile.inc.php'; ?>

<aside class="lx-dock" aria-label="Быстрый контакт">
  <a href="#contact" class="lx-dock-lead" title="Оставить заявку" aria-label="Оставить заявку"></a>
  <a id="dock-telegram" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" title="Telegram" aria-label="Telegram" target="_blank" rel="noopener noreferrer"></a>
  <a id="dock-max" class="lx-dock-max" href="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" title="MAX" aria-label="MAX" target="_blank" rel="noopener noreferrer"></a>
</aside>

<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-motion-init.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-reveal.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-hero-panel.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-steps-walk.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-mascot.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-service-extras.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-mobile-bar.js', $lx_service_asset_dir); ?>"></script>
<?php include __DIR__ . '/lireate-lead-scripts.inc.php'; ?>
<?php include dirname(__DIR__) . '/_shared/lireate-metrika.inc.php'; ?>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-metrika-goals.js', $lx_service_asset_dir); ?>"></script>
<script defer src="/template/js/lireate-service-metrika-goals.js?v=20261111svc3"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-light-v4.js', $lx_service_asset_dir); ?>"></script><!-- lireate_light_v4 -->
</body>
</html>
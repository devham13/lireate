<?php
/**
 * Шаблон страницы услуги LIREATE.
 * Скопируйте каталог _template → pages/services/<slug>/ и замените TODO.
 * Эталон: pages/services/registraciya-tovarnogo-znaka-v-kitae/
 */
header('Content-Type: text/html; charset=utf-8');
$path = '/uslugi/SLUG-ЗАМЕНИТЬ/'; // TODO: совпадает с publish.manifest.json url_path
$host = isset($_SERVER['HTTP_HOST']) ? preg_replace('/[^a-zA-Z0-9.\-:]/', '', $_SERVER['HTTP_HOST']) : '';
$site_root = ($host !== '' ? 'https://' . $host : '');
$canonical = $site_root . $path;
$seo_title = 'TODO: заголовок до 60 символов — LIREATE';
$seo_description = 'TODO: описание ровно 140–160 символов: суть услуги, география, польза, бренд LIREATE. Без гарантий исхода процедуры или суда.';
$og_type = 'website';

$og_description = isset($og_description) ? $og_description : $seo_description;
// OG-картинка: реестр data/lireate-og-pages.json + hero-фото этой услуги (не template/images/og/*). См. .cursor/rules/lireate-light-v4.mdc
require_once dirname(__DIR__) . '/_shared/lireate-service-social-meta.inc.php';
$_lireate_og = lireate_service_resolve_og_urls($path, $site_root, $seo_title);
$og_image = $_lireate_og['image'];
$og_image_alt = $_lireate_og['image_alt'];
$lireate_phone_display = '+7 (960) 048-49-57';
$lireate_phone_tel = 'tel:+79600484957';
$lireate_telegram = 'https://t.me/lireate_patent';
$lireate_whatsapp = 'https://wa.me/79600484957';
require_once dirname(__DIR__) . '/_shared/lireate-service-messenger-include.inc.php';
require_once dirname(__DIR__) . '/_shared/lireate-service-nav-links.php';
require_once dirname(__DIR__) . '/_shared/lireate-service-assets.php';
$lx_service_asset_dir = __DIR__;
$lireate_max = LIREATE_MAX_CHAT_URL;
$faq_entities = [
  ['TODO вопрос FAQ 1?', 'TODO краткий ответ.'],
  ['TODO вопрос FAQ 2?', 'TODO краткий ответ.'],
];
$schema_graph = [
  '@context' => 'https://schema.org',
  '@graph' => [
    [
      '@type' => 'Service',
      '@id' => $canonical . '#service',
      'name' => 'TODO название услуги',
      'url' => $canonical,
      'description' => $seo_description,
      'provider' => ['@id' => $canonical . '#organization'],
    ],
    [
      '@type' => ['LegalService', 'Organization'],
      '@id' => $canonical . '#organization',
      'name' => 'LIREATE',
      'url' => $site_root . '/',
    ],
    [
      '@type' => 'BreadcrumbList',
      'itemListElement' => lireate_breadcrumb_schema_items($site_root, 'TODO', $canonical),
    ],
    [
      '@type' => 'FAQPage',
      'mainEntity' => array_map(static function ($pair) {
        return [
          '@type' => 'Question',
          'name' => $pair[0],
          'acceptedAnswer' => ['@type' => 'Answer', 'text' => $pair[1]],
        ];
      }, $faq_entities),
    ],
  ],
];
?><!DOCTYPE html>
<html lang="ru" data-lireate-telegram="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" data-lireate-whatsapp="<?php echo htmlspecialchars($lireate_whatsapp, ENT_QUOTES, 'UTF-8'); ?>" data-lireate-max="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($seo_title, ENT_QUOTES, 'UTF-8'); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($seo_description, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="canonical" href="<?php echo htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8'); ?>">
<?php lireate_service_echo_social_meta($seo_title, $og_description, $canonical, $og_image, $og_image_alt, $og_type); ?>

  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-service-dark.css', $lx_service_asset_dir); ?>">
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-light-v4.css', $lx_service_asset_dir); ?>"><!-- lireate_light_v4 -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'"><noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap"></noscript>
  <script type="application/ld+json"><?php echo json_encode($schema_graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
  <?php
  $_lireate_svc_warm = dirname(__DIR__) . '/_shared/lireate-service-warm-v1-head.inc.php';
  if (is_file($_lireate_svc_warm)) {
      require_once $_lireate_svc_warm;
  }
  ?>
  <?php
  $_lireate_topnav_boot = dirname(__DIR__) . '/_shared/lireate-svc-topnav-center-boot.inc.php';
  if (!is_file($_lireate_topnav_boot)) {
      $_lireate_topnav_boot = __DIR__ . '/assets/lireate-shared/lireate-svc-topnav-center-boot.inc.php';
  }
  if (is_file($_lireate_topnav_boot)) {
      require_once $_lireate_topnav_boot;
  }
?>

</head>
<body class="lsv7-managed lireate-svc-body lireate-theme-light-v4">
<div class="lx-bg-glow" aria-hidden="true"></div>
<!-- legacy anchor nav: скрыто на warm-страницах (lireate-site-warm-v1-bg-unify.css) -->
<div class="lx-nav-shell">
  <header class="lx-nav-pill" role="banner">
    <a class="lx-logo" href="/">LIREATE</a>
    <nav class="lx-nav-links" aria-label="Разделы страницы">
      <a href="#program">Маршрут</a>
      <a href="#faq">FAQ</a>
      <a href="#contact">Заявка</a>
    </nav>
    <a class="lx-btn lx-btn-primary" href="#contact">Консультация</a>
  </header>
</div>

<main id="primary" class="lireate-svc-page SLUG-page" role="main" tabindex="-1">

<section class="lx-hero" id="top">
  <div>
    <p class="lx-eyebrow">LIREATE · TODO · направление</p>
    <h1>TODO: один H1 — название услуги</h1>
    <p class="lx-hero-lead">TODO: лид 2–3 предложения, без гарантий исхода.</p>
    <div class="lx-tags" aria-label="Темы услуги">
      <span>Тег 1</span><span>Тег 2</span><span>Тег 3</span>
    </div>
    <div class="lx-hero-cta">
      <a class="lx-btn lx-btn-primary" href="#contact">Оставить заявку</a>
      <a class="lx-btn lx-btn-ghost lx-btn--with-icon" id="hero-telegram" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="telegram"><span>Написать в Telegram</span></a>
      <a class="lx-btn lx-btn-ghost lx-btn--with-icon" id="hero-max" href="<?php echo htmlspecialchars(defined('LIREATE_MAX_CHANNEL_URL') ? LIREATE_MAX_CHANNEL_URL : 'https://max.ru/channel_lireate', ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max"><span>Написать в Max</span></a>
    </div>
    <div class="lx-hero-mini">
      <div class="lx-mini-stat"><strong class="lx-stat-value">TODO</strong><span>подпись</span></div>
    </div>
  </div>
  <div class="lx-glass" aria-label="Ориентиры по услуге">
    <div class="lx-panel-head">
      <span>Маршрут · ориентиры</span>
      <span class="lx-live">Сопровождение</span>
    </div>
    <div class="lx-kpi-row">
      <div class="lx-kpi"><b class="lx-stat-value">TODO</b><small>метрика</small></div>
    </div>
    <ul class="lx-feed">
      <li>Этап 1 — кратко</li>
      <li>Этап 2 — кратко</li>
    </ul>
    <div class="lx-route" role="img" aria-label="Схема этапов">
      <ol class="lx-route-steps">
        <li><span class="lx-route-node">01</span><span class="lx-route-label">Этап</span></li>
        <li><span class="lx-route-node">02</span><span class="lx-route-label">Этап</span></li>
      </ol>
    </div>
  </div>
</section>

<section class="lx-section lx-reveal" id="program">
  <span class="lx-section-label">Маршрут</span>
  <h2>TODO: программа работ</h2>
  <div class="lx-card-grid">
    <article class="lx-card lx-reveal">
      <span class="lx-card-num">01</span>
      <h3>Этап</h3>
      <p>Описание этапа.</p>
    </article>
  </div>
</section>

<section class="lx-section lx-reveal" id="faq">
  <span class="lx-section-label">FAQ</span>
  <h2>FAQ</h2>
  <details class="lx-faq"><summary>Вопрос</summary><p>Ответ.</p></details>
</section>

<?php
$lx_reviews_demo_only = true;
$lx_reviews_intro = 'Превью ленты отзывов: на боевых страницах подключается blocks/lireate-reviews.inc.php и reviews.json.';
include __DIR__ . '/../_shared/blocks/lireate-reviews.inc.php';
?>

<section class="lx-section lx-reveal" id="related">
  <span class="lx-section-label">LIREATE</span>
  <h2>Смежные услуги и материалы</h2>
  <ul class="lx-related-links">
    <li><a href="/uslugi/">Каталог услуг</a></li>
    <li><a href="/news/">Новости</a></li>
    <li><a href="/contacts/">Контакты и телефон</a></li>
  </ul>
</section>

<?php
$lx_lead_topic = 'TODO: тема заявки';
$lx_lead_tomail = 'Заявка с сайта услуги LIREATE';
$lx_lead_consent_form = 'lx-template';
include __DIR__ . '/blocks/lireate-contact-section.inc.php';
?>

</main>

<aside class="lx-dock" aria-label="Быстрый контакт">
  <a href="#contact" class="lx-dock-lead" title="Оставить заявку" aria-label="Оставить заявку"></a>
  <a id="dock-telegram" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" title="Telegram" aria-label="Telegram" target="_blank" rel="noopener noreferrer"></a>
  <a id="dock-max" class="lx-dock-max" href="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" title="MAX" aria-label="MAX" target="_blank" rel="noopener noreferrer"></a>
</aside>

<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-motion-init.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-reveal.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-reviews.js', $lx_service_asset_dir); ?>"></script>
<?php include __DIR__ . '/lireate-lead-scripts.inc.php'; ?>

<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-light-v4.js', $lx_service_asset_dir); ?>"></script><!-- lireate_light_v4 -->
</body>
</html>

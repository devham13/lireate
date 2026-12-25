<?php
header('Content-Type: text/html; charset=utf-8');

if (!empty($lireate_landing_catalog_file)) {
    require __DIR__ . '/render-catalog.php';
    return;
}

$bundle_dir = isset($lireate_landing_bundle_dir) ? $lireate_landing_bundle_dir : null;
$engine_dir = isset($lireate_landing_engine_dir) ? $lireate_landing_engine_dir : __DIR__;
if ($bundle_dir === null) {
    $bundle_dir = $engine_dir;
}
$content_path = isset($lireate_landing_content_file) ? $lireate_landing_content_file : ($engine_dir . '/../content.json');
require_once $bundle_dir . '/lireate-landing-lib.php';
$page_dir = dirname($content_path);
$lx_service_asset_dir = $bundle_dir;
$lireate_nsp_bundle_web = isset($lireate_nsp_bundle_web) ? (string) $lireate_nsp_bundle_web : '';

$content = lireate_landing_load_json($content_path);
if (!$content) {
    header('HTTP/1.0 503 Service Unavailable');
    echo 'Content unavailable';
    exit;
}

$slug_key = isset($content['slug']) ? trim((string) $content['slug']) : '';
if ($slug_key !== '') {
    $path = '/' . trim($slug_key, '/') . '/';
} else {
    $path = isset($content['url']) ? $content['url'] : '/';
    if (strpos($path, '/') !== 0) {
        $path = '/' . $path;
    }
}
$site_base = lireate_nsp_site_origin();
$canonical = $site_base . $path;
$seo_title = isset($content['title']) ? $content['title'] : 'LIREATE';
$seo_description = isset($content['description']) ? $content['description'] : '';
$og_type = 'website';
$path_trim = trim($path, '/');
$og_image = rtrim($site_base, '/') . '/' . $path_trim . '/assets/og-preview.jpg';
$og_image_alt = isset($content['h1']) ? $content['h1'] : $seo_title;

$sk_css_ver_path = $bundle_dir . '/lireate-landing-slopek.css.version';
$sk_css_ver = is_file($sk_css_ver_path) ? trim(file_get_contents($sk_css_ver_path)) : '20261222slopek1';

$lnw_shared = $lx_service_asset_dir . '/assets/lireate-shared/';
require_once $lnw_shared . 'lireate-service-social-meta.inc.php';

$lireate_phone_display = '+7 (960) 048-49-57';
$lireate_phone_tel = 'tel:+79600484957';
$lireate_telegram = 'https://t.me/lireate_patent';
$lireate_whatsapp = 'https://wa.me/79600484957';

$messenger_inc = $bundle_dir . '/lireate-service-messenger-include.inc.php';
if (is_file($messenger_inc)) {
    require_once $messenger_inc;
}
if (is_file($lnw_shared . 'lireate-service-assets.php')) {
    require_once $lnw_shared . 'lireate-service-assets.php';
} elseif (is_file($bundle_dir . '/lireate-service-assets.php')) {
    require_once $bundle_dir . '/lireate-service-assets.php';
}

$lireate_max = defined('LIREATE_MAX_CHAT_URL') ? LIREATE_MAX_CHAT_URL : 'https://max.ru/lireate';

$faq = isset($content['faq']) ? $content['faq'] : array();
$cta = isset($content['cta']) ? $content['cta'] : array();
$answer = isset($content['answer']) ? $content['answer'] : array();
$sections = isset($content['sections']) ? $content['sections'] : array();
$hero_points = lireate_landing_filter_hero_points(
    isset($content['hero_points']) ? $content['hero_points'] : array(),
    isset($content['lead']) ? $content['lead'] : ''
);
$hero_meta = isset($content['hero_meta']) && is_array($content['hero_meta']) ? $content['hero_meta'] : array();
$intro_lead = isset($content['lead']) ? trim((string) $content['lead']) : '';

$breadcrumb_label = isset($content['breadcrumb']) ? $content['breadcrumb'] : $content['h1'];
$hero_label = isset($content['hero_label']) ? $content['hero_label'] : 'Товарные знаки';
$hero_expert_key = isset($content['hero_expert']) ? strtolower((string) $content['hero_expert']) : 'elvira';
$intro_h2_line = isset($content['intro_h2_line']) ? $content['intro_h2_line'] : 'Коротко о главном';
$intro_h2_accent = isset($content['intro_h2_accent']) ? $content['intro_h2_accent'] : '';
$services_h2_line = isset($content['services_h2_line']) ? $content['services_h2_line'] : 'Что на этой странице';
$services_h2_accent = isset($content['services_h2_accent']) ? $content['services_h2_accent'] : '';
$faq_h2_line = isset($content['faq_h2_line']) ? $content['faq_h2_line'] : 'Частые вопросы';
$faq_h2_accent = isset($content['faq_h2_accent']) ? $content['faq_h2_accent'] : '';
$lx_contact_h2 = isset($content['contact_h2']) ? $content['contact_h2'] : 'вашу задачу';
$lx_contact_lead = isset($content['contact_lead']) ? $content['contact_lead'] : (isset($cta['text']) ? $cta['text'] : '');
$lireate_landing_seo_layout_v1 = !empty($content['seo_layout_v1']);
$sk_detail_seo_class = $lireate_landing_seo_layout_v1 ? ' sk-detail--seo-layout' : '';

require $bundle_dir . '/lireate-landing-hero-experts.php';
if (!isset($lireate_landing_hero_experts[$hero_expert_key])) {
    $hero_expert_key = 'elvira';
}
$sk_hero = $lireate_landing_hero_experts[$hero_expert_key];
$sk_hero_photo = lireate_landing_asset_href($sk_hero['photo'], $bundle_dir, $lireate_nsp_bundle_web, $page_dir);
$sk_hero_name = $sk_hero['name'];
$sk_hero_role = $sk_hero['role'];

$h1_parts = lireate_landing_resolve_h1($content);
$h1_line = $h1_parts['line'];
$h1_accent = $h1_parts['accent'];

$section_count = count($sections);
$detail_nav_id = $section_count > 0 ? $sections[0]['id'] : 'intro';

require $bundle_dir . '/lireate-landing-team-data.php';
require $bundle_dir . '/lireate-landing-video-reviews-data.php';

$service_node = array(
    '@type' => 'Service',
    '@id' => $canonical . '#service',
    'name' => isset($content['h1']) ? $content['h1'] : $seo_title,
    'url' => $canonical,
    'description' => $seo_description,
    'image' => $og_image,
    'areaServed' => 'RU',
    'provider' => array('@id' => $canonical . '#organization'),
);
$offer_nodes = lireate_landing_offer_schema_nodes($content);
if (count($offer_nodes) === 1) {
    $service_node['offers'] = $offer_nodes[0];
} elseif (count($offer_nodes) > 1) {
    $service_node['offers'] = $offer_nodes;
}

$schema_graph = array(
    '@context' => 'https://schema.org',
    '@graph' => array(
        $service_node,
        array(
            '@type' => array('LegalService', 'Organization'),
            '@id' => $canonical . '#organization',
            'name' => 'Лирейт',
            'url' => $site_base . '/',
            'telephone' => '+7-960-048-49-57',
            'sameAs' => array($lireate_telegram, $lireate_whatsapp, $lireate_max),
        ),
        array(
            '@type' => 'BreadcrumbList',
            'itemListElement' => array(
                array('@type' => 'ListItem', 'position' => 1, 'name' => 'Главная', 'item' => $site_base . '/'),
                array(
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => 'Услуги по товарным знакам',
                    'item' => $site_base . '/uslugi_po_tovarnym_znakam/',
                ),
                array(
                    '@type' => 'ListItem',
                    'position' => 3,
                    'name' => $breadcrumb_label,
                    'item' => $canonical,
                ),
            ),
        ),
        array(
            '@type' => 'FAQPage',
            'mainEntity' => lireate_landing_faq_schema($faq),
        ),
    ),
);

$schema_offers = lireate_landing_schema_offers($content, $canonical);
if ($schema_offers !== null) {
    $schema_graph['@graph'][0]['offers'] = $schema_offers;
}

$lx_lead_topic = isset($cta['lead_topic']) ? $cta['lead_topic'] : 'Заявка с сайта';
$lx_lead_tomail = $lx_lead_topic;
$lx_lead_consent_form = isset($cta['consent_form']) ? $cta['consent_form'] : ('lnw-' . preg_replace('/[^a-z0-9_\\-]/', '', isset($content['slug']) ? $content['slug'] : 'lead'));
$lx_lead_submit_label = isset($cta['button']) ? $cta['button'] : 'Оставить заявку';
$lx_lead_success_text = 'Заявка принята. Мы свяжемся с вами по указанному телефону.';

$blocks_dir = $bundle_dir . '/blocks';
$GLOBALS['lireate_landing_href_bundle'] = $bundle_dir;
$GLOBALS['lireate_landing_href_web'] = $lireate_nsp_bundle_web;
$GLOBALS['lireate_landing_href_page'] = $page_dir;

?><!DOCTYPE html>
<html lang="ru" class="sk-html" data-lireate-telegram="<?php echo lireate_landing_h($lireate_telegram); ?>" data-lireate-whatsapp="<?php echo lireate_landing_h($lireate_whatsapp); ?>" data-lireate-max="<?php echo lireate_landing_h($lireate_max); ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo lireate_landing_h($seo_title); ?></title>
  <meta name="description" content="<?php echo lireate_landing_h($seo_description); ?>">
  <link rel="canonical" href="<?php echo lireate_landing_h($canonical); ?>">
<?php lireate_service_echo_social_meta($seo_title, $seo_description, $canonical, $og_image, $og_image_alt, $og_type); ?>
  <meta property="og:image:secure_url" content="<?php echo lireate_landing_h($og_image); ?>">
  <link rel="stylesheet" href="<?php echo lireate_landing_href('assets/lireate-shared/lireate-service-dark.css'); ?>">
  <link rel="stylesheet" href="<?php echo lireate_landing_href('assets/lireate-shared/lireate-light-v4.css'); ?>">
  <link rel="stylesheet" href="<?php echo lireate_landing_href('assets/ap-design-slopek.css'); ?>?v=<?php echo lireate_landing_h($sk_css_ver); ?>">
  <link rel="stylesheet" href="<?php echo lireate_landing_href('engine/lireate-landing-prose.css'); ?>?v=<?php echo lireate_landing_h($sk_css_ver); ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,400;0,14..32,500;0,14..32,600;0,14..32,700;1,14..32,400&display=swap" rel="stylesheet">
  <script type="application/ld+json"><?php echo json_encode($schema_graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
  <!-- lireate-sitewide-sidebar-v7-opt-out -->
</head>
<body class="sk-page lireate-svc-body js-sk-page" data-lsv7-opt-out="1">

<main id="primary" class="lireate-svc-page sk-main" role="main" tabindex="-1">

<section class="sk-hero sk-hero--slopek" id="top">
  <div class="sk-hero-media" aria-hidden="true">
    <div class="sk-hero-scrim"></div>
  </div>
  <div class="sk-wrap sk-hero-nav-wrap">
    <div class="sk-potter-shell">
      <header class="lx-nav-pill sk-potter-pill" role="banner">
        <a class="sk-potter-logo" href="/">LIREATE</a>
        <nav class="sk-potter-nav" data-sk-nav-panel aria-label="Навигация по странице">
          <a href="#intro">Кратко</a>
          <a href="#services">Содержание</a>
          <a href="#otzyvy">Отзывы</a>
          <a href="#komanda">Команда</a>
          <a href="#<?php echo lireate_landing_h($detail_nav_id); ?>">Подробнее</a>
          <a href="#faq">Вопросы</a>
          <a href="#contact">Заявка</a>
        </nav>
        <a class="sk-potter-cta" href="#contact"><?php echo lireate_landing_h($lx_lead_submit_label); ?></a>
        <button type="button" class="sk-potter-toggle" data-sk-nav-toggle aria-expanded="false" aria-controls="sk-nav-panel">
          Меню <span class="sk-potter-toggle-bars" aria-hidden="true"></span>
        </button>
      </header>
    </div>
  </div>
  <div class="sk-wrap sk-hero-content">
    <div class="sk-hero-inner">
      <div class="sk-hero-copy sk-hero-enter">
        <h1>
<?php if ($h1_accent !== '') : ?>
          <span class="sk-hero-h1-line"><?php echo lireate_landing_h($h1_line); ?></span>
          <span class="sk-hero-h1-accent"><?php echo lireate_landing_h($h1_accent); ?></span>
<?php else : ?>
          <span class="sk-hero-h1-line"><?php echo lireate_landing_h($h1_line); ?></span>
<?php endif; ?>
        </h1>
<?php if (!empty($hero_meta['price_line']) || !empty($hero_meta['term_line'])) : ?>
        <p class="sk-hero-meta">
<?php if (!empty($hero_meta['price_line'])) : ?>
          <span class="sk-hero-meta-price"><?php echo lireate_landing_h($hero_meta['price_line']); ?></span>
<?php endif; ?>
<?php if (!empty($hero_meta['term_line'])) : ?>
          <span class="sk-hero-meta-term"><?php echo lireate_landing_h($hero_meta['term_line']); ?></span>
<?php endif; ?>
        </p>
<?php endif; ?>
        <div class="sk-hero-mid">
          <div class="sk-hero-actions">
            <a class="sk-btn sk-btn-grad" href="#contact" data-sk-scroll-contact><?php echo lireate_landing_h($lx_lead_submit_label); ?><span class="sk-btn-arrow" aria-hidden="true">→</span></a>
            <a class="sk-btn sk-btn-ghost sk-btn-ghost--hero" href="#services">Смотреть разделы<span class="sk-btn-arrow" aria-hidden="true">→</span></a>
            <a class="sk-btn sk-btn-ghost sk-btn-ghost--hero lx-btn--with-icon" id="hero-max" href="<?php echo lireate_landing_h($lireate_max); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max"><span>Написать в Max</span></a>
          </div>
          <div class="sk-hero-situations" role="list" aria-label="Краткие тезисы">
<?php foreach ($hero_points as $point) : ?>
            <div class="sk-hero-situation" role="listitem">
              <p class="sk-hero-situation-title"><?php echo lireate_landing_h(lireate_landing_plain_text($point)); ?></p>
            </div>
<?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
    <div class="sk-hero-photo-stage">
      <div class="sk-hero-photo-panel">
        <img class="sk-hero-bg" alt="<?php echo lireate_landing_h($sk_hero_name); ?>" width="1200" height="1600" decoding="async" src="<?php echo lireate_landing_h($sk_hero_photo); ?>">
        <div class="sk-hero-photo-fade"></div>
        <div class="sk-hero-card-wrap sk-hero-enter sk-hero-enter--late">
          <span class="sk-hero-card-accent sk-hero-accent-enter" aria-hidden="true"></span>
          <aside class="sk-hero-card">
            <strong><?php echo lireate_landing_h($sk_hero_name); ?></strong>
            <p class="sk-hero-card-role"><?php echo lireate_landing_h($sk_hero_role); ?></p>
          </aside>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="sk-intro sk-reveal" id="intro">
  <div class="sk-wrap sk-intro-grid">
    <div>
      <p class="sk-label"><?php echo lireate_landing_h($hero_label); ?></p>
      <?php echo lireate_landing_section_heading_html($intro_h2_line, $intro_h2_accent); ?>
      <p><?php echo lireate_landing_parse_inline($intro_lead); ?></p>
    </div>
    <aside class="sk-alert-card">
      <h3><?php echo lireate_landing_h(lireate_landing_plain_text(isset($answer['question']) ? $answer['question'] : '')); ?></h3>
      <p><?php echo lireate_landing_parse_inline(isset($answer['text']) ? $answer['text'] : ''); ?></p>
      <a class="sk-btn sk-btn-grad" href="#contact" data-sk-scroll-contact><?php echo lireate_landing_h($lx_lead_submit_label); ?><span class="sk-btn-arrow" aria-hidden="true">→</span></a>
    </aside>
  </div>
</section>

<section class="sk-services sk-reveal" id="services">
  <div class="sk-wrap">
    <p class="sk-label">Содержание</p>
    <?php echo lireate_landing_section_heading_html($services_h2_line, $services_h2_accent); ?>
<?php
$svc_card_count = min(5, count($sections)) + 1;
?>
    <div class="sk-svc-grid sk-svc-grid--items-<?php echo (int) $svc_card_count; ?>">
<?php
$svc_idx = 0;
foreach ($sections as $sec) :
    if ($svc_idx >= 5) {
        break;
    }
    $svc_idx += 1;
    $num = str_pad((string) $svc_idx, 2, '0', STR_PAD_LEFT);
    $teaser = lireate_landing_section_teaser($sec);
    $sec_h2 = isset($sec['h2']) ? $sec['h2'] : '';
    $sec_h2 = preg_replace('/^\\d+(?:\\.\\d+)*\\.\\s*/', '', $sec_h2);
?>
      <a class="sk-svc-card" href="#<?php echo lireate_landing_h($sec['id']); ?>"><span class="sk-svc-num"><?php echo $num; ?></span><span class="sk-svc-arrow" aria-hidden="true">↓</span><h3><?php echo lireate_landing_h($sec_h2); ?></h3><?php if ($teaser !== '') : ?><p class="sk-svc-text"><?php echo lireate_landing_h($teaser); ?></p><?php endif; ?></a>
<?php endforeach; ?>
      <a class="sk-svc-card sk-svc-card--accent" href="#contact"><span class="sk-svc-num">+</span><span class="sk-svc-arrow" aria-hidden="true">↓</span><h3><?php echo lireate_landing_h(isset($cta['title']) ? $cta['title'] : 'Обсудить задачу'); ?></h3><p class="sk-svc-text"><?php echo lireate_landing_h(lireate_landing_excerpt(isset($cta['text']) ? $cta['text'] : '', 120)); ?></p></a>
    </div>
  </div>
</section>

<?php include $blocks_dir . '/lireate-landing-reviews.inc.php'; ?>

<section class="sk-quote sk-ap-team-section sk-reveal" id="komanda">
  <div class="sk-wrap">
<?php include $blocks_dir . '/lireate-landing-team.inc.php'; ?>
  </div>
</section>

<?php
$sec_num = 0;
foreach ($sections as $sec) :
    $sec_num += 1;
    $mod = ($sec_num % 2 === 0) ? ' sk-detail--light' : ' sk-detail--dark';
    $total = (string) $section_count;
    $num = str_pad((string) $sec_num, 2, '0', STR_PAD_LEFT);
    $sec_h2 = isset($sec['h2']) ? $sec['h2'] : '';
    $sec_h2_clean = preg_replace('/^\\d+(?:\\.\\d+)*\\.\\s*/', '', $sec_h2);
?>
<section class="sk-detail<?php echo $mod; ?><?php echo $sk_detail_seo_class; ?> sk-reveal" id="<?php echo lireate_landing_h($sec['id']); ?>">
  <span class="sk-detail-bg-num" aria-hidden="true"><?php echo $num; ?></span>
  <div class="sk-wrap sk-detail-grid">
    <div>
      <p class="sk-detail-index"><em>—</em> <?php echo $num; ?> / <?php echo lireate_landing_h($total); ?></p>
      <h2 class="sk-detail-title"><?php echo lireate_landing_h($sec_h2_clean); ?></h2>
    </div>
    <div>
<?php echo lireate_landing_render_blocks_detail($sec['blocks']); ?>
      <div class="sk-detail-actions">
        <a class="sk-btn sk-btn-grad" href="#contact" data-sk-scroll-contact><?php echo lireate_landing_h($lx_lead_submit_label); ?> →</a>
      </div>
    </div>
  </div>
</section>
<?php endforeach; ?>

<?php if (!empty($content['sources'])) : ?>
<section class="sk-detail sk-detail--light sk-reveal" id="sources">
  <span class="sk-detail-bg-num" aria-hidden="true">§</span>
  <div class="sk-wrap sk-detail-grid">
    <div>
      <p class="sk-detail-index"><em>—</em> Источники</p>
      <h3>Нормативные и официальные материалы</h3>
    </div>
    <div>
      <ul class="sk-detail-list">
<?php foreach ((array) $content['sources'] as $src) : ?>
        <li>
          <a href="<?php echo lireate_landing_h(isset($src['url']) ? $src['url'] : '#'); ?>" target="_blank" rel="noopener noreferrer"><?php echo lireate_landing_h(isset($src['title']) ? $src['title'] : ''); ?></a>
<?php if (!empty($src['checked'])) : ?>
          <span class="sk-detail-source-date"> (проверено: <?php echo lireate_landing_h(lireate_landing_format_checked_date(isset($src['checked']) ? $src['checked'] : '')); ?>)</span>
<?php endif; ?>
        </li>
<?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($content['related'])) : ?>
<section class="sk-detail sk-detail--dark sk-reveal" id="related">
  <span class="sk-detail-bg-num" aria-hidden="true">↗</span>
  <div class="sk-wrap sk-detail-grid">
    <div>
      <p class="sk-detail-index"><em>—</em> См. также</p>
      <h3>Похожие материалы</h3>
    </div>
    <div>
      <ul class="sk-detail-list">
<?php foreach ((array) $content['related'] as $rel) : ?>
        <li><a href="<?php
            $rel_href = lireate_landing_sanitize_url(isset($rel['url']) ? $rel['url'] : '');
            echo lireate_landing_h($rel_href !== '' ? $rel_href : '#');
        ?>"><?php echo lireate_landing_h(isset($rel['title']) ? $rel['title'] : ''); ?></a></li>
<?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($cta['text'])) : ?>
<section class="sk-other sk-reveal" id="cta-block">
  <span class="sk-detail-bg-num" aria-hidden="true">+</span>
  <div class="sk-wrap sk-detail-grid">
    <div>
      <p class="sk-detail-index"><em>—</em> Заявка</p>
      <h3><?php echo lireate_landing_h(isset($cta['title']) ? $cta['title'] : 'Связаться с нами'); ?></h3>
    </div>
    <div>
      <p><?php echo lireate_landing_parse_inline($cta['text']); ?></p>
      <div class="sk-detail-actions">
        <a class="sk-btn sk-btn-grad" href="#contact" data-sk-scroll-contact><?php echo lireate_landing_h($lx_lead_submit_label); ?> →</a>
        <a class="sk-btn sk-btn-ghost" href="<?php echo lireate_landing_h($lireate_phone_tel); ?>"><?php echo lireate_landing_h($lireate_phone_display); ?></a>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="sk-faq sk-reveal" id="faq">
  <div class="sk-wrap sk-faq-grid">
    <div>
      <p class="sk-label">FAQ</p>
      <h2><?php echo lireate_landing_h2_html($faq_h2_line, $faq_h2_accent); ?></h2>
      <p>Не нашли ответ — <a href="#contact" data-sk-scroll-contact>напишите нам</a>, ответим после уточнения ситуации.</p>
    </div>
    <div>
<?php foreach ($faq as $pair) : ?>
      <div class="sk-faq-item">
        <button type="button" class="sk-faq-q" aria-expanded="false"><?php echo lireate_landing_h(lireate_landing_plain_text(isset($pair['q']) ? $pair['q'] : '')); ?></button>
        <div class="sk-faq-a"><p><?php echo lireate_landing_parse_inline(isset($pair['a']) ? $pair['a'] : ''); ?></p></div>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>

<?php include $blocks_dir . '/lireate-landing-privacy.inc.php'; ?>
<?php include $blocks_dir . '/lireate-landing-sk-contact.inc.php'; ?>

</main>

<?php include $blocks_dir . '/sk-footer.inc.php'; ?>

<aside class="lx-dock" aria-label="Быстрый контакт">
  <a href="#contact" class="lx-dock-lead" title="Получить консультацию" aria-label="Получить консультацию"></a>
  <a id="dock-telegram" href="<?php echo lireate_landing_h($lireate_telegram); ?>" title="Telegram" aria-label="Telegram" target="_blank" rel="noopener noreferrer"></a>
  <a id="dock-max" class="lx-dock-max" href="<?php echo lireate_landing_h($lireate_max); ?>" title="MAX" aria-label="MAX" target="_blank" rel="noopener noreferrer"></a>
</aside>

<script src="<?php echo lireate_landing_href('assets/lireate-shared/lireate-motion-init.js'); ?>"></script>
<script src="<?php echo lireate_landing_href('assets/lireate-shared/lireate-hero-panel.js'); ?>"></script>
<script src="<?php echo lireate_landing_href('assets/lireate-shared/lireate-mascot.js'); ?>"></script>
<script src="<?php echo lireate_landing_href('assets/ap-design-page.js'); ?>"></script>
<script src="<?php echo lireate_landing_href('assets/ap-design-blocks.js'); ?>"></script>
<?php
$lead_scripts = $bundle_dir . '/lireate-lead-scripts.inc.php';
if (is_file($lead_scripts)) {
    include $lead_scripts;
}
?>
<?php
$metrika = $lnw_shared . 'lireate-metrika.inc.php';
if (is_file($metrika)) {
    include $metrika;
}
?>
<script src="<?php echo lireate_landing_href('assets/lireate-shared/lireate-metrika-goals.js'); ?>"></script>
</body>
</html>
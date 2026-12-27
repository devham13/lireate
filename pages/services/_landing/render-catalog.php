<?php
$bundle_dir = isset($lireate_landing_bundle_dir) ? $lireate_landing_bundle_dir : null;
$engine_dir = isset($lireate_landing_engine_dir) ? $lireate_landing_engine_dir : __DIR__;
if ($bundle_dir === null) {
    $bundle_dir = $engine_dir;
}
$catalog_path = isset($lireate_landing_catalog_file) ? $lireate_landing_catalog_file : ($engine_dir . '/../catalog.json');
require_once $bundle_dir . '/lireate-landing-lib.php';
$page_dir = dirname($catalog_path);
$lx_service_asset_dir = $bundle_dir;
$lireate_nsp_bundle_web = isset($lireate_nsp_bundle_web) ? (string) $lireate_nsp_bundle_web : '';
$GLOBALS['lireate_landing_href_bundle'] = $bundle_dir;
$GLOBALS['lireate_landing_href_web'] = $lireate_nsp_bundle_web;
$GLOBALS['lireate_landing_href_page'] = $page_dir;

$catalog = lireate_landing_load_json($catalog_path);
if (!$catalog) {
    header('HTTP/1.0 503 Service Unavailable');
    echo 'Catalog unavailable';
    exit;
}

$path = isset($catalog['url']) ? $catalog['url'] : '/uslugi_po_tovarnym_znakam/';
$site_base = lireate_nsp_site_origin();
$canonical = $site_base . $path;
$seo_title = isset($catalog['title']) ? $catalog['title'] : 'Услуги по товарным знакам | Лирейт';
$seo_description = isset($catalog['description']) ? $catalog['description'] : '';
$path_trim = trim($path, '/');
$og_image = rtrim($site_base, '/') . '/' . $path_trim . '/assets/og-preview.jpg';

$sk_css_ver_path = $bundle_dir . '/lireate-landing-slopek.css.version';
$sk_css_ver = is_file($sk_css_ver_path) ? trim(file_get_contents($sk_css_ver_path)) : '20261222slopek1';

$lnw_shared = $bundle_dir . '/assets/lireate-shared/';
require_once $lnw_shared . 'lireate-service-social-meta.inc.php';
if (is_file($lnw_shared . 'lireate-service-assets.php')) {
    require_once $lnw_shared . 'lireate-service-assets.php';
} elseif (is_file($bundle_dir . '/lireate-service-assets.php')) {
    require_once $bundle_dir . '/lireate-service-assets.php';
}

$lireate_phone_display = '+7 (960) 048-49-57';
$lireate_phone_tel = 'tel:+79600484957';
$lireate_telegram = 'https://t.me/lireate_patent';
$lireate_whatsapp = 'https://wa.me/79600484957';
$messenger_inc = $bundle_dir . '/lireate-service-messenger-include.inc.php';
if (is_file($messenger_inc)) {
    require_once $messenger_inc;
}
$lireate_max = defined('LIREATE_MAX_CHAT_URL') ? LIREATE_MAX_CHAT_URL : 'https://max.ru/lireate';

$catalog_list_items = array();
$catalog_pos = 1;
$catalog_seen = array();
foreach ((array) (isset($catalog['groups']) ? $catalog['groups'] : array()) as $catalog_group) {
    foreach ((array) (isset($catalog_group['items']) ? $catalog_group['items'] : array()) as $catalog_item) {
        if (!is_array($catalog_item)) {
            continue;
        }
        $item_name = isset($catalog_item['title']) ? trim((string) $catalog_item['title']) : '';
        $item_url = isset($catalog_item['url']) ? trim((string) $catalog_item['url']) : '';
        if ($item_name === '' || $item_url === '') {
            continue;
        }
        if (isset($catalog_seen[$item_url])) {
            continue;
        }
        $catalog_seen[$item_url] = true;
        $absolute_item = $item_url;
        if (strpos($item_url, 'http') !== 0) {
            $absolute_item = rtrim($site_base, '/') . '/' . ltrim($item_url, '/');
        }
        $catalog_list_items[] = array(
            '@type' => 'ListItem',
            'position' => $catalog_pos,
            'name' => $item_name,
            'item' => $absolute_item,
        );
        $catalog_pos++;
        if ($catalog_pos > 128) {
            break 2;
        }
    }
}
$schema_graph_nodes = array(
    array(
        '@type' => 'CollectionPage',
        '@id' => $canonical . '#webpage',
        'name' => $seo_title,
        'url' => $canonical,
        'description' => $seo_description,
    ),
    array(
        '@type' => 'BreadcrumbList',
        'itemListElement' => array(
            array('@type' => 'ListItem', 'position' => 1, 'name' => 'Главная', 'item' => $site_base . '/'),
            array('@type' => 'ListItem', 'position' => 2, 'name' => 'Услуги по товарным знакам', 'item' => $canonical),
        ),
    ),
);
if (count($catalog_list_items) > 0) {
    $schema_graph_nodes[0]['mainEntity'] = array('@id' => $canonical . '#itemlist');
    $schema_graph_nodes[] = array(
        '@type' => 'ItemList',
        '@id' => $canonical . '#itemlist',
        'name' => $seo_title,
        'itemListElement' => $catalog_list_items,
    );
}
$schema_graph = array(
    '@context' => 'https://schema.org',
    '@graph' => $schema_graph_nodes,
);

$lx_lead_topic = 'Каталог услуг по товарным знакам';
$lx_lead_tomail = $lx_lead_topic;
$lx_lead_consent_form = 'lnw-uslugi-catalog';
$lx_lead_submit_label = 'Оставить заявку';
$lx_contact_h2 = 'подбор услуги';
$lx_contact_lead = 'Расскажите о задаче — подскажем подходящую страницу или примем заявку на сопровождение.';

require $bundle_dir . '/lireate-landing-hero-experts.php';
$sk_hero = $lireate_landing_hero_experts['elvira'];
$sk_hero_photo = lireate_landing_href($sk_hero['photo']);
$sk_hero_name = $sk_hero['name'];
$sk_hero_role = $sk_hero['role'];

$blocks_dir = $bundle_dir . '/blocks';

?><!DOCTYPE html>
<html lang="ru" class="sk-html" data-lireate-telegram="<?php echo lireate_landing_h($lireate_telegram); ?>" data-lireate-whatsapp="<?php echo lireate_landing_h($lireate_whatsapp); ?>" data-lireate-max="<?php echo lireate_landing_h($lireate_max); ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo lireate_landing_h($seo_title); ?></title>
  <meta name="description" content="<?php echo lireate_landing_h($seo_description); ?>">
  <link rel="canonical" href="<?php echo lireate_landing_h($canonical); ?>">
<?php lireate_service_echo_social_meta($seo_title, $seo_description, $canonical, $og_image, 'Услуги по товарным знакам', 'website'); ?>
  <link rel="stylesheet" href="<?php echo lireate_landing_href('assets/lireate-shared/lireate-service-dark.css'); ?>">
  <link rel="stylesheet" href="<?php echo lireate_landing_href('assets/lireate-shared/lireate-light-v4.css'); ?>">
  <link rel="stylesheet" href="<?php echo lireate_landing_href('assets/ap-design-slopek.css'); ?>?v=<?php echo lireate_landing_h($sk_css_ver); ?>">
  <link rel="stylesheet" href="<?php echo lireate_landing_href('engine/lireate-landing-prose.css'); ?>?v=<?php echo lireate_landing_h($sk_css_ver); ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
  <script type="application/ld+json"><?php echo json_encode($schema_graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
</head>
<body class="sk-page lireate-svc-body js-sk-page" data-lsv7-opt-out="1">
<main id="primary" class="lireate-svc-page sk-main" role="main" tabindex="-1">

<section class="sk-hero sk-hero--slopek" id="top">
  <div class="sk-hero-media" aria-hidden="true"><div class="sk-hero-scrim"></div></div>
  <div class="sk-wrap sk-hero-nav-wrap">
    <div class="sk-potter-shell">
      <header class="lx-nav-pill sk-potter-pill" role="banner">
        <a class="sk-potter-logo" href="/">LIREATE</a>
        <nav class="sk-potter-nav" data-sk-nav-panel aria-label="Навигация по каталогу">
          <a href="#catalog-groups">Список услуг</a>
          <a href="#contact">Заявка</a>
        </nav>
        <a class="sk-potter-cta" href="#contact"><?php echo lireate_landing_h($lx_lead_submit_label); ?></a>
        <button type="button" class="sk-potter-toggle" data-sk-nav-toggle aria-expanded="false" aria-controls="sk-nav-panel">Меню <span class="sk-potter-toggle-bars" aria-hidden="true"></span></button>
      </header>
    </div>
  </div>
  <div class="sk-wrap sk-hero-content">
    <div class="sk-hero-inner">
      <div class="sk-hero-copy sk-hero-enter">
        <h1><span class="sk-hero-h1-line">Услуги по</span><span class="sk-hero-h1-accent">товарным знакам</span></h1>
        <p class="sk-hero-lead"><?php echo lireate_landing_parse_inline(isset($catalog['lead']) ? $catalog['lead'] : ''); ?></p>
        <div class="sk-hero-actions">
          <a class="sk-btn sk-btn-grad" href="#catalog-groups">Перейти к списку<span class="sk-btn-arrow" aria-hidden="true">→</span></a>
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

<section class="sk-services sk-reveal" id="catalog-groups">
  <div class="sk-wrap">
    <p class="sk-label">Каталог</p>
    <h2>Разделы <span class="sk-h2-accent">каталога</span></h2>
<?php foreach ((array) $catalog['groups'] as $group) : ?>
    <div class="sk-catalog-group" id="group-<?php echo lireate_landing_h(isset($group['id']) ? $group['id'] : ''); ?>">
      <h3 class="sk-catalog-group-title"><?php echo lireate_landing_h(isset($group['title']) ? $group['title'] : ''); ?></h3>
      <div class="sk-svc-grid sk-catalog-grid">
<?php $gi = 0; foreach ((array) $group['items'] as $item) :
    $gi += 1;
    $num = str_pad((string) $gi, 2, '0', STR_PAD_LEFT);
?>
        <a class="sk-svc-card" href="<?php echo lireate_landing_h(isset($item['url']) ? $item['url'] : '#'); ?>">
          <span class="sk-svc-num"><?php echo $num; ?></span>
          <span class="sk-svc-arrow" aria-hidden="true">→</span>
          <h3><?php echo lireate_landing_h(isset($item['title']) ? $item['title'] : ''); ?></h3>
        </a>
<?php endforeach; ?>
      </div>
    </div>
<?php endforeach; ?>
  </div>
</section>

<?php include $blocks_dir . '/lireate-landing-privacy.inc.php'; ?>
<?php include $blocks_dir . '/lireate-landing-sk-contact.inc.php'; ?>
</main>
<?php include $blocks_dir . '/sk-footer.inc.php'; ?>
<script src="<?php echo lireate_landing_href('assets/ap-design-page.js'); ?>"></script>
<script src="<?php echo lireate_landing_href('assets/ap-design-blocks.js'); ?>"></script>
<?php
$lead_scripts = $bundle_dir . '/lireate-lead-scripts.inc.php';
if (is_file($lead_scripts)) {
    include $lead_scripts;
}
$metrika = $lnw_shared . 'lireate-metrika.inc.php';
if (is_file($metrika)) {
    include $metrika;
}
?>
<script src="<?php echo lireate_landing_href('assets/lireate-shared/lireate-metrika-goals.js'); ?>"></script>
</body>
</html>
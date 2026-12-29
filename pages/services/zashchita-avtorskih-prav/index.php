<?php
header('Content-Type: text/html; charset=utf-8');
$path = '/zashchita_avtorskih_prav/';
$host = isset($_SERVER['HTTP_HOST']) ? preg_replace('/[^a-zA-Z0-9.\-:]/', '', $_SERVER['HTTP_HOST']) : '';
$site_root = ($host !== '' ? 'https://' . $host : '');
$canonical = $site_root . $path;
$seo_title = 'Консультация юриста по авторским правам — Лирейт';
$seo_description = 'Консультация юриста по авторским правам и защита в спорах: фото, тексты, дизайн, ПО, маркетплейсы. Претензия, суд, компенсация по ст. 1301 ГК РФ.';
$og_type = 'website';

$og_description = isset($og_description) ? $og_description : $seo_description;
require_once dirname(__DIR__) . '/_shared/lireate-service-social-meta.inc.php';
$_lireate_og = lireate_service_resolve_og_urls($path, $site_root, $seo_title);
$og_image = $_lireate_og['image'];
$og_image_alt = $_lireate_og['image_alt'];
$lireate_phone_display = '+7 (960) 048-49-57';
$lireate_phone_tel = 'tel:+79600484957';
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
    'Сколько стоит консультация юриста по авторским правам?',
    'Первичный контакт по заявке или в мессенджерах на сайте — без оплаты (как бесплатная консультация на главной LIREATE). Развёрнутый правовой разбор с письменным заключением и сопровождение спора — по смете после аудита документов.',
  ),
  array(
    'Когда нужен юрист по авторским правам, а не только претензия своими силами?',
    'Если спор затрагивает коммерческое использование на маркетплейсе, нужна фиксация доказательств, расчёт компенсации по <a href="https://www.consultant.ru/document/cons_doc_LAW_64629/ae1c53695bef4e24ed351aafe3cbca7edfc692f6/">ст. 1301 ГК РФ</a> или вы отвечаете на иск. Юрист помогает выбрать основание и процессуальный порядок.',
  ),
  array(
    'Какие документы передать для оценки спора?',
    'Исходные файлы и материалы, договоры с авторами и подрядчиками, переписка, скриншоты или иная фиксация использования. При наличии — сведения о регистрации программы (ст. 1262 ГК РФ). Список уточняется по конкретной ситуации.',
  ),
  array(
    'Что входит в сопровождение и как определяется стоимость?',
    'После анализа документов согласуем объём: аудит прав, подготовка претензии и ответа, переговоры и при необходимости судебное представительство. Услуги LIREATE — по смете; госпошлины по ст. 333.19, 333.21, 333.30 НК РФ оплачиваются отдельно.',
  ),
  array(
    'От чего зависит выбор судебной стратегии?',
    'От предмета спора, доказательств, позиции сторон и процессуального порядка. Возможны требования по ст. 1250, 1252, 1301 ГК РФ; для споров с юридическими лицами в общем порядке нужна досудебная претензия (ст. 4 АПК РФ). Исход суда не предсказываем.',
  ),
  array(
    'Какая ответственность за нарушение авторских прав?',
    'По ст. 1301 ГК РФ суд может определить компенсацию от 10&nbsp;000 до 5&nbsp;000&nbsp;000 руб. либо в двукратном размере стоимости использования. Конкретную сумму определяет суд.',
  ),
  array(
    'Можно ли получить консультацию онлайн?',
    'Да: созвон, переписка в Telegram или WhatsApp, письменный ответ по электронной почте. Для суда может понадобиться нотариальная фиксация страниц и файлов — подскажем, что заказать до подачи иска.',
  ),
  array('Гарантируете ли выигрыш в суде?', 'Нет. Решения принимают суды, платформы и ведомства. Мы готовим позицию и доказательства и сопровождаем дело на каждом этапе.'),
);
$faq_extra = array();
$schema_graph = array(
  '@context' => 'https://schema.org',
  '@graph' => array(
    array(
      '@type' => 'Service',
      '@id' => $canonical . '#service',
      'name' => 'Консультация юриста по авторским правам и защита в спорах',
      'url' => $canonical,
      'description' => $seo_description,
      'areaServed' => 'RU',
      'provider' => array('@id' => $canonical . '#organization'),
      'offers' => array(
        '@type' => 'Offer',
        'price' => '0',
        'priceCurrency' => 'RUB',
        'name' => 'Первичная консультация по заявке',
        'description' => 'Бесплатный первый контакт, как на главной странице LIREATE; сопровождение спора — по смете после аудита.',
        'url' => $canonical . '#contact',
      ),
    ),
    array(
      '@type' => array('LegalService', 'Organization'),
      '@id' => $canonical . '#organization',
      'name' => 'LIREATE',
      'url' => $site_root . '/',
      'telephone' => '+7-960-048-49-57',
      'sameAs' => array($lireate_telegram, $lireate_whatsapp, $lireate_max),
    ),
    array(
      '@type' => 'BreadcrumbList',
      'itemListElement' => lireate_breadcrumb_schema_items($site_root, 'Защита авторских прав', $canonical),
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
$lx_breadcrumb_current = 'Защита авторских прав';
$lx_lead_submit_label = 'Получить консультацию';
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
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'"><noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap"></noscript>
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
<body class="lsv7-managed lsv7-sidebar-present lireate-svc-body lireate-theme-light-v4 lireate-svc-topnav-center lx-photo-v4">
<?php lireate_sitewide_sidebar_v7_render(); ?>
<div class="lx-bg-glow" aria-hidden="true"></div>
<div class="lx-nav-shell">
  <header class="lx-nav-pill" role="banner">
    <a class="lx-logo" href="/">LIREATE</a>
    <nav class="lx-nav-links" aria-label="Разделы страницы">
      <a href="#konsultaciya">Консультация</a>
      <a href="#obekty">Объекты</a>
      <a href="#prava-dokaz">Доказательства</a>
      <a href="#pretenziya">Претензия</a>
      <a href="#sud">Суд</a>
      <a href="#stoimost">Стоимость</a>
      <a href="#prava-na-po">ПО</a>
      <a href="#faq">FAQ</a>
    </nav>
    <a class="lx-btn lx-btn-primary" href="#contact">Консультация</a>
  </header>
</div>

<main id="primary" class="lireate-svc-page zashchita-avtorskih-prav-page" role="main" tabindex="-1">

<?php include __DIR__ . '/blocks/lireate-breadcrumbs.inc.php'; ?>

<section class="lx-hero" id="top">
  <div class="lx-hero-mascot-slot" data-lx-mascot="copyright"></div>
  <div>
    <p class="lx-eyebrow">LIREATE · авторское право · претензии и суды</p>
    <h1>Консультация юриста по авторским правам и защита в спорах</h1>
    <p class="lx-hero-lead"><strong>Консультация юриста по авторским правам</strong> — с бесплатным первичным контактом по заявке; сопровождение спора — по смете. Помогаем при копировании фото, текстов, дизайна, видео и программ: права, доказательства, претензия, суд.</p>
    <div class="lx-tags" aria-label="Темы услуги">
      <span>ст. 1250 · 1252</span><span>ст. 1301</span><span>ст. 4 АПК</span>
    </div>
    <div class="lx-hero-cta">
      <a class="lx-btn lx-btn-primary" href="#contact">Обсудить документы и действия по спору</a>
      <a class="lx-btn lx-btn-ghost lx-btn--with-icon" id="hero-telegram" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="telegram"><span>Написать в Telegram</span></a>
      <a class="lx-btn lx-btn-ghost lx-btn--with-icon" id="hero-max" href="<?php echo htmlspecialchars(defined('LIREATE_MAX_CHANNEL_URL') ? LIREATE_MAX_CHANNEL_URL : 'https://max.ru/channel_lireate', ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max"><span>Написать в Max</span></a>
    </div>
    <div class="lx-hero-mini">
      <div class="lx-mini-stat"><strong class="lx-stat-value">0 ₽</strong><span>первичная консультация по заявке</span></div>
      <div class="lx-mini-stat"><strong class="lx-stat-value">по смете</strong><span>сопровождение после аудита</span></div>
      <div class="lx-mini-stat"><strong class="lx-stat-value">от 2 нед.</strong><span>типичный срок аудита и претензии</span></div>
    </div>
  </div>
  <div class="lx-glass lx-glass-anim" aria-label="Маршрут спора по авторским правам">
    <div class="lx-panel-head">
      <span>Спор · маршрут</span>
      <span class="lx-live">ГК РФ ч. 4</span>
    </div>
    <div class="lx-kpi-row">
      <div class="lx-kpi"><b class="lx-stat-value">объекты</b><small>фото, текст, дизайн, ПО</small></div>
      <div class="lx-kpi"><b class="lx-stat-value">доказательства</b><small>авторство и факт использования</small></div>
      <div class="lx-kpi"><b class="lx-stat-value">ст. 1301</b><small>компенсация по усмотрению суда</small></div>
    </div>
    <ul class="lx-feed">
      <li>Аудит: объекты, авторы, договоры, факт копирования</li>
      <li>Фиксация нарушения и пакет доказательств</li>
      <li>Досудебная претензия и переговоры (ст. 4 АПК РФ)</li>
      <li>Иск или защита в суде — ст. 1250, 1252, 1301 ГК РФ</li>
    </ul>
    <div class="lx-route" role="img" aria-label="Маршрут: аудит, факты, претензия, суд">
      <ol class="lx-route-steps">
        <li><span class="lx-route-node">Аудит</span><span class="lx-route-label">права</span></li>
        <li><span class="lx-route-node">Факты</span><span class="lx-route-label">доказательства</span></li>
        <li><span class="lx-route-node lx-route-node--wide">Претензия</span><span class="lx-route-label">до суда</span></li>
        <li><span class="lx-route-node">Суд</span><span class="lx-route-label">если нужно</span></li>
      </ol>
    </div>
  </div>
</section>

<section class="lx-section lx-reveal" id="konsultaciya">
  <span class="lx-section-label">Консультация</span>
  <h2>Консультация юриста по авторским правам</h2>
  <p class="lx-hero-lead" style="margin-bottom:12px;font-size:0.95rem;">На консультации юрист по авторским правам разбирает ваши файлы и переписку, отделяет охраняемую форму от идеи (п. 5 <a href="https://www.consultant.ru/document/cons_doc_LAW_64629/ae1c53695bef4e24ed351aafe3cbca7edfc692f6/">ст. 1259 ГК РФ</a>) и предлагает маршрут: досудебно, через площадку или в суде.</p>
  <ul class="lx-checklist">
    <li><strong>Что разбираем:</strong> кто автор, есть ли договор с подрядчиком, где и как использован материал, какие сроки по претензии и иску.</li>
    <li><strong>Формат:</strong> созвон, Telegram, WhatsApp, Max, письменный ответ по e-mail — как удобнее зафиксировать вводные.</li>
    <li><strong>Что подготовить:</strong> исходники, договоры, скриншоты карточек и публикаций, ссылки на чужие страницы, переписку с контрагентом.</li>
    <li><strong>Стоимость:</strong> первичный контакт по <a href="#contact">заявке</a> — 0&nbsp;₽ (как на <a href="/">главной LIREATE</a>); развёрнутый аудит, претензия и суд — по смете.</li>
  </ul>
  <div class="lx-hero-cta" style="margin-top:1rem">
    <a class="lx-btn lx-btn-primary" href="#contact">Записаться на консультацию</a>
    <a class="lx-btn lx-btn-ghost" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">Написать в Telegram</a>
  </div>
</section>

<section class="lx-section lx-reveal" id="korotko">
  <span class="lx-section-label">Результат</span>
  <h2>Юридическая помощь при нарушении авторских прав</h2>
  <p>Услуги по защите авторских прав LIREATE строятся вокруг доказуемых фактов, а не обещаний «гарантированной победы».</p>
  <ul class="lx-checklist">
    <li>Понятный вывод: есть ли признаки нарушения и какие инструменты уместны.</li>
    <li>Претензия или отзыв с расчётом требований по <a href="https://www.consultant.ru/document/cons_doc_LAW_64629/ae1c53695bef4e24ed351aafe3cbca7edfc692f6/">ст. 1301 ГК РФ</a>.</li>
    <li>Сопровождение переговоров и суда, если досудебный этап не сработал.</li>
    <li>Отдельный контур по программам и договорам с разработчиками — см. <a href="/registraciya_programm_evm/">регистрацию программ для ЭВМ</a>.</li>
  </ul>
</section>

<section class="lx-section lx-reveal" id="narusheniya">
  <span class="lx-section-label">Практика</span>
  <h2>Виды нарушений: фото, тексты, дизайн, видео, программы, маркетплейсы</h2>
  <p>Типичные ситуации, с которыми приходят на консультацию:</p>
  <div class="lx-card-grid">
    <article class="lx-card"><h3>Маркетплейсы</h3><p>Чужие фото и тексты в карточках Wildberries, Ozon и других площадок; жалоба площадке параллельно с претензией продавцу.</p></article>
    <article class="lx-card"><h3>Видео и реклама</h3><p>Копирование роликов, монтажа и креативов в рекламных кабинетах и на витринах без лицензии.</p></article>
    <article class="lx-card"><h3>Сайты и соцсети</h3><p>Перепубликация статей, сторис и визуала без ссылки на автора и без разрешения правообладателя.</p></article>
    <article class="lx-card"><h3>ПО и базы</h3><p>Споры о коде, интерфейсе и базе данных между заказчиком и разработчиком; см. также <a href="/zashchita_avtorskih_prav/#prava-na-po">права на ПО</a>.</p></article>
  </div>
  <p style="margin-top:1rem">Компенсация по выбору правообладателя — от <strong>10&nbsp;000 до 5&nbsp;000&nbsp;000&nbsp;₽</strong> за каждое нарушение либо в двукратном размере стоимости использования (<a href="https://www.consultant.ru/document/cons_doc_LAW_64629/ae1c53695bef4e24ed351aafe3cbca7edfc692f6/">ст. 1301 ГК РФ</a>). Суд оценивает обстоятельства сам; мы не обещаем конкретную сумму.</p>
</section>

<section class="lx-section lx-reveal" id="obekty">
  <span class="lx-section-label">Объекты</span>
  <h2>Какие объекты защищаем</h2>
  <p class="lx-hero-lead" style="margin-bottom:12px;font-size:0.95rem;">Работаем с результатами творческого труда по ст. 1259 ГК РФ: оцениваем конкретные файлы, а не идеи (п. 5 ст. 1259).</p>
  <div class="lx-carousel" data-lx-carousel tabindex="0" aria-label="Объекты авторского права">
    <button type="button" class="lx-carousel-prev" aria-label="Предыдущий слайд">‹</button>
    <div class="lx-carousel-viewport">
      <ol class="lx-carousel-track">
        <li class="lx-carousel-slide"><article class="lx-card"><h3>Фотографии и визуал</h3><p>Копирование фото и иллюстраций без разрешения (ст. 1270 ГК РФ).</p></article></li>
        <li class="lx-carousel-slide"><article class="lx-card"><h3>Тексты и контент</h3><p>Статьи, описания, скрипты — в том числе на сайтах и в соцсетях.</p></article></li>
        <li class="lx-carousel-slide"><article class="lx-card"><h3>Дизайн и вёрстка</h3><p>Макеты, интерфейсы, элементы оформления как произведения.</p></article></li>
        <li class="lx-carousel-slide"><article class="lx-card"><h3>Программы для ЭВМ</h3><p>Код и документация; при необходимости — регистрация по ст. 1262 (см. <a href="#prava-na-po">блок о ПО</a>).</p></article></li>
        <li class="lx-carousel-slide"><article class="lx-card"><h3>Претензия к вам</h3><p>Оценка оснований требования и ответа до суда.</p></article></li>
      </ol>
    </div>
    <button type="button" class="lx-carousel-next" aria-label="Следующий слайд">›</button>
    <div class="lx-carousel-dots"></div>
  </div>
</section>

<section class="lx-section lx-reveal" id="prava-dokaz">
  <span class="lx-section-label">Права и факты</span>
  <h2>Подтверждение прав и нарушения</h2>
  <p class="lx-hero-lead" style="margin-bottom:8px;font-size:0.95rem;">Сначала сверяем, кому принадлежит право и есть ли объективные признаки использования без согласия. Без этой базы даже сильная претензия может «развалиться» на формальной стадии: суду нужны связка «объект — автор или правообладатель — факт копирования».</p>
  <p>Для фото и графики помогают EXIF, исходники в нативном формате, договор с фотографом или дизайнером, переписка о заказе. Для текста — черновики в облаке с датами версий, редакционная история CMS, договор с копирайтером. Для программ — репозиторий, акты сдачи-приёмки, переписка с разработчиком (<a href="https://www.consultant.ru/document/cons_doc_LAW_64629/12e02733191adb8856b997ec97f216bf9be51e08/">ст. 1288, 1295 ГК РФ</a>).</p>
  <div class="lx-steps-walk" data-lx-steps-walk>
    <div class="lx-steps-walk-mascot-slot" aria-hidden="true"></div>
    <ol class="lx-steps-walk-list">
      <li class="lx-steps-walk-step"><span class="lx-card-num">01</span><h3>Аудит прав</h3><p><strong>1–3 дня.</strong> Объекты, авторы, договоры, сценарии использования (ст. 1257, 1259 ГК РФ).</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">02</span><h3>Фиксация нарушения</h3><p><strong>1–5 дней.</strong> Скриншоты, исходники, при необходимости нотариальная фиксация.</p></li>
    </ol>
  </div>
  <div class="lx-risk-grid" style="margin-top:1.25rem">
    <div class="lx-risk-item"><h3>Нет доказательств авторства</h3><p>Без исходников и договоров сложно подтвердить право.</p></div>
    <div class="lx-risk-item"><h3>Охраняется форма, не идея</h3><p>П. 5 ст. 1259 ГК РФ — сходный формат сам по себе не всегда нарушение.</p></div>
  </div>
</section>

<section class="lx-section lx-reveal" id="pretenziya">
  <span class="lx-section-label">Досудебный этап</span>
  <h2>Претензия и переговоры</h2>
  <p>Готовим претензию или ответ с расчётом требований, ведём переговоры. В претензии фиксируем: что именно скопировано, когда вы это обнаружили, какое право нарушено и какую сумму или действие вы требуете. Для ответчика тот же блок помогает снять необоснованные требования.</p>
  <p>Жалоба на платформу — по её правилам, параллельно с претензией нарушителю. У маркетплейсов свои сроки модерации; удаление карточки не всегда равно компенсации, поэтому переписку и скриншоты до и после сохраняем для суда.</p>
  <p><strong>Ст. 4 АПК РФ</strong> — в общем порядке для споров с юридическими лицами досудебная претензия обязательна, если иное не установлено законом или договором. Срок на ответ и содержание претензии зависят от процесса; пропуск — риск оставить иск без движения.</p>
  <div class="lx-timeline" data-lx-timeline>
    <ol class="lx-timeline-steps">
      <li class="lx-timeline-step"><strong>Претензия — 2–5 дней</strong><p>Платформа и контрагент, варианты урегулирования.</p></li>
      <li class="lx-timeline-step"><strong>Переговоры</strong><p>Соглашение или подготовка к суду.</p></li>
    </ol>
  </div>
</section>

<section class="lx-section lx-reveal" id="sud">
  <span class="lx-section-label">Суд</span>
  <h2>Судебные требования и защита</h2>
  <p>Готовим иск или отзыв: прекращение нарушения, сбор доказательств, требования по <strong>ст. 1250, 1252, 1301 ГК РФ</strong>. По ст. 1301 возможна компенсация <strong>от 10&nbsp;000 до 5&nbsp;000&nbsp;000 руб.</strong> либо в двукратном размере стоимости использования — конкретную сумму определяет суд.</p>
  <p>Госпошлина за иск — по <a href="https://www.consultant.ru/document/cons_doc_LAW_28165/2401c8f5ae279ddb026b3249beb2198a5b59a78f/">ст. 333.19 или 333.21 НК РФ</a> в зависимости от суда и суммы иска. Срок рассмотрения зависит от загрузки суда и объёма доказательств; исход не гарантируем.</p>
  <p>Если вы отвечаете на иск, важно не пропустить сроки на отзыв и ходатайства. На консультации юрист по авторским правам LIREATE подскажет, где уместны заявление о снижении компенсации, признание единого нарушения вместо «посчитать каждую картинку отдельно» и иные процессуальные шаги — только по фактам вашего дела.</p>
  <div class="lx-compare" data-lx-compare style="margin-top:1rem">
    <div class="lx-compare-panel lx-compare-before">
      <h3>Без сопровождения</h3>
      <ul><li>Нет структурированного пакета доказательств</li><li>Риск ошибок в претензии и иске</li><li>Сложнее выбрать основание по ГК РФ</li></ul>
    </div>
    <div class="lx-compare-panel lx-compare-after" aria-hidden="true">
      <h3>С сопровождением LIREATE</h3>
      <ul><li>Аудит прав и маршрут спора</li><li>Претензия и позиция в суде</li><li>Оценка процессуальных шагов</li></ul>
    </div>
    <input type="range" class="lx-compare-range" min="0" max="100" value="50" aria-label="Сдвиньте для сравнения вариантов">
  </div>
</section>

<section class="lx-section lx-reveal" id="stoimost">
  <span class="lx-section-label">Документы и оплата</span>
  <h2>Стоимость защиты авторских прав и документы</h2>
  <p>Для оценки спора полезны исходники, договоры, переписка и материалы о нарушении (см. <a href="#faq">FAQ</a>). Фиксированного прайса на весь спор нет: смету выставляем после аудита. Госпошлины и расходы на нотариальную фиксацию оплачиваются отдельно.</p>
  <div class="lx-table-wrap" role="region" aria-label="Стоимость работ по защите авторских прав" tabindex="0">
    <table class="lx-table" style="width:100%;border-collapse:collapse;margin:1rem 0">
      <thead>
        <tr><th scope="col">Вид работы</th><th scope="col">Что входит</th><th scope="col">Ориентир по сроку</th><th scope="col">Стоимость</th></tr>
      </thead>
      <tbody>
        <tr><td>Консультация юриста</td><td>Разбор вводных, маршрут, список документов</td><td>1–3 рабочих дня</td><td>0&nbsp;₽ за первичный контакт по заявке</td></tr>
        <tr><td>Аудит прав</td><td>Объекты, авторство, договоры, риски</td><td>3–7 дней</td><td>по смете</td></tr>
        <tr><td>Претензия / ответ</td><td>Текст, расчёт, переговоры</td><td>5–15 дней</td><td>по смете</td></tr>
        <tr><td>Суд</td><td>Иск или отзыв, представительство</td><td>зависит от суда</td><td>по смете + госпошлина</td></tr>
        <tr><td>Регистрация ПО (опционально)</td><td>Заявка в Роспатент по ст. 1262 ГК РФ</td><td>до 62 раб. дн. ведомства</td><td>5&nbsp;000&nbsp;₽ госпошлина + сопровождение по смете</td></tr>
      </tbody>
    </table>
  </div>
  <div class="lx-price-grid">
    <div class="lx-price-card"><strong>по смете</strong><span>сопровождение LIREATE: аудит, претензия, суд — после брифа</span></div>
    <div class="lx-price-card"><strong data-lx-count-end="5000" data-lx-count-sep="space" data-lx-count-suffix=" ₽">5&nbsp;000&nbsp;₽</strong><span>госпошлина Роспатента за регистрацию ПО (<a href="https://www.consultant.ru/document/cons_doc_LAW_28165/2401c8f5ae279ddb026b3249beb2198a5b59a78f/">ст. 333.30 НК РФ</a>)</span></div>
  </div>
  <div class="lx-calc" data-lx-calc="po-reg" id="calc">
    <p class="lx-calc-out">Госпошлина за регистрацию ПО: <strong data-lx-calc-out-gov>5&nbsp;000&nbsp;₽</strong></p>
    <p class="lx-calc-note">Калькулятор показывает только ориентир пошлины Роспатента (ст. 333.30 НК РФ). Услуги LIREATE — по смете. Не является офертой.</p>
  </div>
</section>

<section class="lx-section lx-reveal" id="prava-na-po">
  <span class="lx-section-label">Программы</span>
  <h2>Права на ПО и споры с разработчиками</h2>
  <p>Отдельный контур: кому принадлежит код при заказной разработке (<a href="https://www.consultant.ru/document/cons_doc_LAW_64629/12e02733191adb8856b997ec97f216bf9be51e08/">ст. 1288, 1295, 1296 ГК РФ</a>), допустимое использование и передача прав. Если в договоре не прописан переход исключительного права, по умолчанию заказчик может использовать результат только в объёме, который нужен для цели договора — это частый источник конфликтов между стартапом и студией разработки.</p>
  <p>Добровольная <strong>регистрация программы</strong> в Роспатенте по <a href="https://www.consultant.ru/document/cons_doc_LAW_64629/12e02733191adb8856b997ec97f216bf9be51e08/">ст. 1262 ГК РФ</a> фиксирует сведения в госреестре и выдаёт свидетельство; она не заменяет доказательства авторства в споре, но помогает при сделках и переговорах с инвестором. Госпошлина — 5&nbsp;000&nbsp;₽ по ст. 333.30 НК РФ.</p>
  <p>Если спор с подрядчиком или нужна регистрация ПО, оценим договоры и исходники. Подробнее об оформлении — услуга <a href="/registraciya_programm_evm/">регистрация программы для ЭВМ в Роспатенте</a> (не путать с судебным сопровождением на этой странице).</p>
  <p>Логотип и интерфейс могут охраняться как произведения, но для коммерческого обозначения на товарах и в рекламе чаще нужна <a href="/registraciya_tovarnogo_znaka/">регистрация товарного знака</a> (ст. 1477, 1481 ГК РФ). На консультации разделяем эти инструменты, чтобы не тратить бюджет не на тот реестр.</p>
</section>

<section class="lx-section lx-reveal" id="sroki">
  <span class="lx-section-label">Сроки</span>
  <h2>Сроки исковой давности и фиксации доказательств</h2>
  <p>Общий срок исковой давности по требованиям из нарушения авторских прав — три года (ст. 196 ГК РФ) с момента, когда правообладатель узнал о нарушении. На практике важно не затягивать с фиксацией: страницы маркетплейсов и посты в соцсетях могут быть изменены или удалены.</p>
  <p>Нотариальное осмотрение сайта или личного кабинета продавца — распространённый способ зафиксировать содержимое на дату проверки. Мы не оказываем нотариальные услуги, но подскажем, что именно включить в протокол и как связать его с претензией.</p>
  <p>Для программ и баз данных отдельно смотрим даты в репозитории, акты и переписку о сдаче релизов. Если право ещё не оформлено, параллельно обсуждаем <a href="/registraciya_programm_evm/#included">что входит в регистрацию ПО</a>.</p>
</section>

<section class="lx-section lx-reveal" id="ploshchadki">
  <span class="lx-section-label">Площадки</span>
  <h2>Защита авторских прав на маркетплейсах и в соцсетях</h2>
  <p>На Wildberries, Ozon и других площадках обычно есть форма жалобы правообладателя. Она может ускорить снятие чужих фото, но не заменяет взыскание компенсации с продавца, если вам нужна именно деньговая санкция. В типовом сценарии LIREATE сочетает жалобу площадке с претензией контрагенту — примеры в блоке <a href="#cases">кейсов</a> (суммы из решений и досудебных соглашений клиентов).</p>
  <p>В соцсетях и мессенджерах важно сохранить URL поста, дату и скрин с метаданными аккаунта. Перепубликация «репостом» тоже может быть нарушением, если нет лицензии — это разбираем на консультации по конкретным скриншотам.</p>
  <p>Если вы продавец и получили жалобу от правообладателя, не игнорируйте её: проверьте договор с фотографом, права на ретушь и шрифты в инфографике. Юрист по авторским правам поможет отличить обоснованное требование от давления конкурента.</p>
</section>

<section class="lx-section lx-reveal" id="etapy">
  <span class="lx-section-label">Порядок</span>
  <h2>Этапы защиты авторских прав</h2>
  <ol class="lx-checklist" style="list-style:decimal;padding-left:1.25rem">
    <li><strong>Консультация и сбор вводных</strong> — вы описываете ситуацию, передаёте ссылки и файлы; мы говорим, есть ли смысл в претензии или суде.</li>
    <li><strong>Аудит прав</strong> — сверяем авторство, договоры, сроки давности и риски встречных требований.</li>
    <li><strong>Фиксация нарушения</strong> — скриншоты, выгрузки, при необходимости нотариат; без этого сложно доказать объём использования.</li>
    <li><strong>Досудебные переговоры</strong> — претензия, переписка, жалоба площадке; часть споров заканчивается здесь.</li>
    <li><strong>Суд</strong> — иск или защита, расчёт компенсации, исполнение решения; сроки зависят от инстанции.</li>
  </ol>
  <p class="lx-calc-note">Типичный досудебный блок после консультации занимает от двух недель; суд — от нескольких месяцев. Это ориентиры по нашим делам, не гарантия сроков в вашей ситуации.</p>
</section>

<section class="lx-section lx-reveal" id="risk">
  <span class="lx-section-label">Риски</span>
  <h2>Почему отказывают и какие ошибки дорого обходятся</h2>
  <div class="lx-risk-grid">
    <div class="lx-risk-item"><h3>Нет договора с подрядчиком</h3><p>Заказчик может не оказаться правообладателем кода или дизайна; спор уходит в договорное поле.</p></div>
    <div class="lx-risk-item"><h3>Слабая фиксация копирования</h3><p>Без дат и полных скриншотов нарушитель может утверждать, что материал уже удалён или был «своим».</p></div>
    <div class="lx-risk-item"><h3>Перепутаны основания</h3><p>Товарный знак, патент и авторское право защищают разное; иногда нужны параллельные инструменты — см. <a href="/registraciya_tovarnogo_znaka/">регистрацию знака</a>.</p></div>
    <div class="lx-risk-item"><h3>Завышенный иск без расчёта</h3><p>Суд вправе снизить компенсацию; мы закладываем обоснование под ваш пакет доказательств.</p></div>
  </div>
</section>

<section class="lx-section lx-reveal" id="quiz">
  <span class="lx-section-label">Мини-тест</span>
  <h2>Нужна ли вам защита авторских прав?</h2>
  <div class="lx-quiz" data-lx-quiz data-lx-quiz-threshold="2" data-lx-quiz-yes="Похоже, нужен аудит и маршрут — обсудите документы по спору." data-lx-quiz-no="Пока достаточно самопроверки; при сомнениях — консультация.">
    <div class="lx-quiz-mascot" aria-hidden="true"><svg viewBox="0 0 72&nbsp;108" class="lx-mascot"><circle cx="36" cy="28" r="18" fill="#f8fafc"/><rect x="34" y="26" width="3" height="8" rx="1.5" fill="#0f172a"/><rect x="41" y="26" width="3" height="8" rx="1.5" fill="#0f172a"/></svg></div>
    <div class="lx-quiz-step"><h3>Чужой контент используют без разрешения?</h3><div class="lx-quiz-options"><button type="button" data-quiz-answer data-quiz-weight="2">Да</button><button type="button" data-quiz-answer data-quiz-weight="0">Нет</button></div></div>
    <div class="lx-quiz-step" hidden><h3>Есть исходники или договоры с авторами?</h3><div class="lx-quiz-options"><button type="button" data-quiz-answer data-quiz-weight="0">Да, всё оформлено</button><button type="button" data-quiz-answer data-quiz-weight="2">Не уверен</button></div></div>
    <div class="lx-quiz-step" hidden><h3>Вам направили претензию или иск?</h3><div class="lx-quiz-options"><button type="button" data-quiz-answer data-quiz-weight="2">Да</button><button type="button" data-quiz-answer data-quiz-weight="0">Нет</button></div></div>
    <div class="lx-quiz-verdict" hidden><p data-quiz-result></p><a class="lx-btn lx-btn-primary" href="#contact">Обсудить документы и действия по спору</a></div>
  </div>
</section>

<section class="lx-section lx-reveal" id="faq">
  <span class="lx-section-label">FAQ</span>
  <h2>Вопросы о защите авторских прав</h2>
<?php foreach ($faq_entities as $faq_pair) : ?>
  <details class="lx-faq"><summary><?php echo htmlspecialchars($faq_pair[0], ENT_QUOTES, 'UTF-8'); ?></summary><p><?php echo $faq_pair[1]; ?></p></details>
<?php endforeach; ?>
<?php foreach ($faq_extra as $faq_pair) : ?>
  <details class="lx-faq"><summary><?php echo htmlspecialchars($faq_pair[0], ENT_QUOTES, 'UTF-8'); ?></summary><p><?php echo $faq_pair[1]; ?></p></details>
<?php endforeach; ?>
</section>

<?php include __DIR__ . '/blocks/lireate-vk-cases.inc.php'; ?>

<?php
$lx_lead_topic = 'Заявка: защита авторских прав';
$lx_lead_tomail = 'Защита авторских прав — заявка с сайта';
$lx_lead_consent_form = 'lx-zashchita-av';
include __DIR__ . '/blocks/lireate-contact-section.inc.php';
?>

<section class="lx-section lx-reveal" id="related">
  <span class="lx-section-label">LIREATE</span>
  <h2>Смежные услуги и материалы</h2>
  <div class="lx-related-grid">
    <a class="lx-related-card" href="/registraciya_programm_evm/"><span class="lx-related-card-type">Услуга</span><strong>Регистрация программ для ЭВМ</strong></a>
    <a class="lx-related-card" href="/findtz/"><span class="lx-related-card-type">Услуга</span><strong>Проверка товарного знака</strong></a>
    <a class="lx-related-card" href="/registraciya_tovarnogo_znaka/"><span class="lx-related-card-type">Услуга</span><strong>Регистрация товарного знака</strong></a>
    <a class="lx-related-card" href="/avtorskie_prava/"><span class="lx-related-card-type">Услуга</span><strong>Авторские права: регистрация и оформление</strong></a>
    <a class="lx-related-card" href="/news/"><span class="lx-related-card-type">Блог</span><strong>Новости и разборы LIREATE</strong></a>
    <a class="lx-related-card" href="/contacts/"><span class="lx-related-card-type">Контакты</span><strong>Телефон и офис</strong></a>
  </div>
</section>

</main>

<?php include __DIR__ . '/lireate-service-footer.inc.php'; ?>
<?php include __DIR__ . '/blocks/lireate-sticky-mobile.inc.php'; ?>


<aside class="lx-dock" aria-label="Быстрый контакт">
  <a href="#contact" class="lx-dock-lead" title="Обсудить документы и действия по спору" aria-label="Обсудить документы и действия по спору"></a>
  <a id="dock-telegram" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" title="Telegram" aria-label="Telegram" target="_blank" rel="noopener noreferrer"></a>
  <a id="dock-max" class="lx-dock-max" href="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" title="MAX" aria-label="MAX" target="_blank" rel="noopener noreferrer"></a>
</aside>

<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-motion-init.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-reveal.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-hero-panel.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-carousel.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-steps-walk.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-mascot.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-service-extras.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-calculator.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-quiz.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-timeline.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-compare.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-mobile-bar.js', $lx_service_asset_dir); ?>"></script>
<?php include __DIR__ . '/lireate-lead-scripts.inc.php'; ?>
<?php include dirname(__DIR__) . '/_shared/lireate-metrika.inc.php'; ?>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-metrika-goals.js', $lx_service_asset_dir); ?>"></script>
  <script defer src="/template/js/lireate-service-metrika-goals.js?v=20261111svc3"></script><!-- lireate_design_service_mobile_bar_js_v1 -->
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-light-v4.js', $lx_service_asset_dir); ?>"></script><!-- lireate_light_v4 -->
</body>
</html>

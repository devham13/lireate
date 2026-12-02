<?php
header('Content-Type: text/html; charset=utf-8');
$path = '/registraciya_tovarnogo_znaka/';
$host = isset($_SERVER['HTTP_HOST']) ? preg_replace('/[^a-zA-Z0-9.\-:]/', '', $_SERVER['HTTP_HOST']) : '';
$site_root = ($host !== '' ? 'https://' . $host : '');
$canonical = $site_root . $path;
$seo_title = 'Регистрация товарного знака под ключ в Роспатенте — Лирейт';
$seo_description = 'Проверим название и логотип, подберём МКТУ, подадим заявку и сопроводим экспертизу в Роспатенте. Рассчитаем стоимость услуг и пошлины отдельно.';
$og_description = 'Проверим название и логотип, подберём МКТУ, подадим заявку и сопроводим экспертизу в Роспатенте. Патентное бюро Лирейт.';
$og_type = 'website';
$og_image = $site_root . '/template/images/og/registraciya-tovarnogo-znaka-v1.jpg';
$og_image_alt = 'Регистрация товарного знака под ключ — LIREATE';
require_once dirname(__DIR__) . '/_shared/lireate-service-social-meta.inc.php';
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
$lireate_metrika_id = getenv('LIREATE_YANDEX_METRIKA_ID') ?: '';
$faq_entities = [
  ['Сколько стоят госпошлины за регистрацию товарного знака?', 'По таблице Роспатента (публикация 03.10.2025): 4 000 ₽ за формальную экспертизу (п. 2.1), 13 000 ₽ за экспертизу по существу (п. 2.4) и 18 000 ₽ за регистрацию и электронное свидетельство (п. 2.11). Для одного класса МКТУ и до 10 позиций в перечне это 35 000 ₽. За каждый дополнительный класс и позиции сверх 10 пошлины растут. Сверяйте суммы на rospatent.gov.ru.'],
  ['Чем «под ключ» отличается от просто подачи заявки?', 'Подача заявки — один этап. «Под ключ» включает проверку обозначения, подбор классов МКТУ, подготовку и подачу, контроль платежей и переписку с экспертизой до решения Роспатента. Состав работ фиксируется в договоре, чтобы вы знали, за что отвечает исполнитель.'],
  ['Что если Роспатент откажет?', 'Отказ не означает, что регистрация невозможна: можно подать возражение заявителя по ст. 1500 ГК РФ, доработать обозначение или подать новую заявку, но пошлины, как правило, не возвращаются. Возражения против отказа и переподача — отдельные услуги LIREATE по договору.'],
  ['Можно ли заказать только проверку названия до подачи?', 'Да. Предварительный поиск по реестру — на странице /findtz/ или как отдельный этап сопровождения. Проверка не заменяет заявку в Роспатент, но помогает принять решение до уплаты пошлин.'],
  ['Гарантируете ли вы регистрацию?', 'Нет. Решение принимает Роспатент по результатам экспертизы: регистрация или отказ по основаниям ст. 1483 ГК РФ. Мы снижаем риск за счёт проверки до подачи и подготовки ответов, но обещать результат, который зависит от государственного органа, нельзя.'],
  ['Сколько длится регистрация товарного знака?', 'По регламенту — не более 18 месяцев и 2 недель с приёма заявки до выдачи свидетельства, включая до 12 месяцев на экспертизу по существу. На практике срок чаще короче, но запросы экспертизы и доплаты его увеличивают. Мы называем ориентир после проверки и не обещаем фиксированную дату.'],
  ['Регистрируете ли вы логотип?', 'Да, регистрируется словесное, изобразительное и комбинированное обозначение. Форму подачи выбираем на этапе проверки: иногда имеет смысл подавать отдельно название и отдельно логотип. Для проверки названия предварительно воспользуйтесь страницей /findtz/.'],
  ['Что такое обращение по ст. 1493 ГК РФ и при чём тут регистрация моего знака?', 'Ст. 1493 — это не «ответ на отказ по вашей заявке», а право любого лица подать обращение против чужой заявки после публикации сведений и до решения о регистрации. Если конкурент подал сходное обозначение, вы можете оспорить его заявку — подробнее на странице возражения против регистрации товарного знака.'],
  ['Нужен ли бренд на Wildberries или Ozon, если есть свидетельство?', 'Маркетплейсы часто просят подтвердить права на название и логотип. Свидетельство Роспатента — сильный аргумент, но площадка может запросить дополнительные документы. Регистрация в реестре не заменяет договор с площадкой: мы помогаем подготовить пакет под вашу ситуацию.'],
  ['Чем базовое сопровождение отличается от регистрации товарного знака с финансовой гарантией?', 'При базовой регистрации вознаграждение LIREATE и пошлины разделены по этапам договора. Регистрация товарного знака с финансовой гарантией — отдельная услуга LIREATE, её условия описаны на отдельной странице.'],
  ['Кто может подать заявку: ИП или ООО?', 'Заявку подаёт юридическое лицо или гражданин (ст. 1492 ГК РФ). Индивидуальные предприниматели и компании подают на общих основаниях; заявитель указывается в заявке и впоследствии фигурирует в свидетельстве как правообладатель. Выбор заявителя влияет на дальнейшие договоры и лицензии, поэтому лучше обсудить его до подачи.'],
  ['Что происходит после регистрации и нужно ли продлевать знак?', 'Охрана действует 10 лет с даты подачи заявки и может продлеваться на следующие 10 лет без ограничения числа продлений (ст. 1491 ГК РФ). Мы можем напомнить о дате и подготовить продление — подробнее на странице продления товарного знака.'],
];
$lx_trust_verified = [
  ['title' => 'Пошлины по таблице Роспатента', 'text' => '17 000 ₽ на этапе подачи и экспертизы и 18 000 ₽ после положительного решения — суммы из таблицы от 03.10.2025 (п. 2.1, 2.4, 2.11).'],
  ['title' => 'Решение принимает Роспатент', 'text' => 'мы сопровождаем заявку и готовим ответы экспертизе, но не гарантируем выдачу свидетельства.'],
  ['title' => 'Проверка до уплаты пошлин', 'text_html' => 'поиск по реестру и оценка рисков — в сопровождении или отдельно через <a href="/findtz/">проверку товарного знака</a>.'],
];
$lx_messenger_hint = 'Здравствуйте! Хочу зарегистрировать название ___. Мои товары или услуги — ___. Подскажите стоимость';
$lx_messenger_body = rawurlencode($lx_messenger_hint);
$lx_hero_tg_href = (strpos($lireate_telegram, '?') === false)
    ? ($lireate_telegram . '?text=' . $lx_messenger_body)
    : ($lireate_telegram . '&text=' . $lx_messenger_body);
$lx_hero_wa_href = (strpos($lireate_whatsapp, '?') === false)
    ? ($lireate_whatsapp . '?text=' . $lx_messenger_body)
    : ($lireate_whatsapp . '&text=' . $lx_messenger_body);
$lx_breadcrumb_current = 'Регистрация товарного знака';
$lx_review_filter_services = ['prodlenie-tovarnogo-znaka', 'registraciya-tovarnogo-znaka-s-oplatoy-za-rezultat'];
$schema_graph = [
  '@context' => 'https://schema.org',
  '@graph' => [
    ['@type' => 'Service', '@id' => $canonical . '#service', 'name' => 'Регистрация товарного знака', 'serviceType' => 'Регистрация товарного знака в Роспатенте', 'url' => $canonical, 'description' => $seo_description, 'areaServed' => 'RU', 'provider' => ['@id' => $canonical . '#organization']],
    ['@type' => ['LegalService', 'Organization'], '@id' => $canonical . '#organization', 'name' => 'LIREATE', 'url' => $site_root . '/', 'telephone' => '+7-960-048-49-57', 'sameAs' => [$lireate_telegram, $lireate_whatsapp, $lireate_max]],
    ['@type' => 'BreadcrumbList', 'itemListElement' => lireate_breadcrumb_schema_items($site_root, 'Регистрация товарного знака', $canonical)],
    ['@type' => 'FAQPage', 'mainEntity' => array_map(static function ($pair) {
      return ['@type' => 'Question', 'name' => $pair[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $pair[1]]];
    }, $faq_entities)],
  ],
];
?>
<!DOCTYPE html>
<html lang="ru" data-lireate-telegram="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" data-lireate-whatsapp="<?php echo htmlspecialchars($lireate_whatsapp, ENT_QUOTES, 'UTF-8'); ?>" data-lireate-max="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" data-lireate-metrika-id="<?php echo htmlspecialchars(preg_replace('/\D/', '', (string) $lireate_metrika_id), ENT_QUOTES, 'UTF-8'); ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($seo_title, ENT_QUOTES, 'UTF-8'); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($seo_description, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="canonical" href="<?php echo htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8'); ?>">
<?php lireate_service_echo_social_meta($seo_title, $og_description, $canonical, $og_image, $og_image_alt, $og_type); ?>
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-service-dark.css', $lx_service_asset_dir); ?>">
  <link rel="stylesheet" href="assets/registraciya-landing.css">
  <link rel="stylesheet" href="assets/registraciya-pilot-v2.css">
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/registraciya-white-v3.css', $lx_service_asset_dir); ?>"><!-- lireate_tm_white_v3 -->
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-light-v4.css', $lx_service_asset_dir); ?>"><!-- lireate_light_v4 -->
<link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/registraciya-light-v4.css', $lx_service_asset_dir); ?>">
  <link rel="stylesheet" href="/template/css/lireate-service-mobile-bar.css?v=20261111svc1" /><!-- lireate_design_service_mobile_bar_css_v1 -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'"><noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap"></noscript>
  <script type="application/ld+json"><?php echo json_encode($schema_graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
  <!-- lireate-six-services-photo-v4-20261126 -->
  <link rel="stylesheet" href="/template/css/lireate-six-services-photo-v4.css?v=20261128-hcv2">
  <script defer src="/template/js/lireate-six-services-photo-v4.js?v=20261128-hcv2"></script>
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-svc-topnav-center.css', $lx_service_asset_dir); ?>?v=20261128-hcv2">
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-service-request-modal.css', $lx_service_asset_dir); ?>?v=20261202-modal1">
  <?php lireate_sitewide_sidebar_v7_head(); ?>
</head>
<body class="lsv7-managed lsv7-sidebar-present lireate-svc-body registraciya-landing-body registraciya-pilot-v2 lx-tm-white lireate-theme-light-v4 lireate-svc-topnav-center">
<?php lireate_sitewide_sidebar_v7_render(); ?>
<div class="lx-bg-glow" aria-hidden="true"></div>
<div class="lx-nav-shell">
  <header class="lx-nav-pill" role="banner">
    <a class="lx-logo" href="/">LIREATE</a>
    <nav class="lx-nav-links lx-nav-links--pilot" aria-label="Разделы страницы">
      <a href="#journey">Путь</a>
      <a href="#included">Что входит</a>
      <a href="#program">Этапы</a>
      <a href="#terms">Сроки</a>
      <a href="#pricing">Стоимость</a>
      <a href="#cases">Кейсы</a>
      <a href="#refusal-1493">Отказ и возражения</a>
      <a href="#team">Команда</a>
      <a href="#faq">FAQ</a>
      <a href="#contact">Заявка</a>
    </nav>
    <a class="lx-btn lx-btn-primary" href="#contact">Консультация</a>
  </header>
</div>

<main id="primary" class="lireate-svc-page registraciya-tovarnogo-znaka-page" role="main" tabindex="-1">

<section class="lx-hero lx-hero--landing lx-hero--landing-v2" id="top">
  <div class="lx-hero-mascot-slot" data-lx-mascot="registration" aria-hidden="true"></div>
  <div>
    <p class="lx-eyebrow">LIREATE · товарные знаки · под ключ</p>
    <h1>Регистрация товарного знака <em>под ключ</em> в Роспатенте</h1>
    <p class="lx-hero-lead">Проверим название или логотип, подберём классы МКТУ и доведём заявку до решения Роспатента — с прозрачной сметой пошлин и сопровождения.</p>
    <p class="lx-hero-trust-line">Проверка по реестру до подачи · Смета: пошлины и сопровождение отдельно · Решение принимает Роспатент</p>
    <div class="lx-hero-cta-row">
      <a class="lx-btn lx-btn-primary" href="#contact" data-lx-tz-form-open="hero_primary">Получить расчёт стоимости</a>
    </div>
    <div class="lx-hero-secondary lx-hero-secondary--desk" aria-label="Связаться с LIREATE">
      <a class="lx-pilot-contact-chip" id="hero-telegram" href="<?php echo htmlspecialchars($lx_hero_tg_href, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="telegram" data-lx-tz-messenger="telegram" data-lx-tz-placement="hero" data-lx-ym-goal="perehod_v_telegramm"><span>Telegram</span></a>
      <a class="lx-pilot-contact-chip" id="hero-whatsapp" href="<?php echo htmlspecialchars($lx_hero_wa_href, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="whatsapp" data-lx-tz-messenger="whatsapp" data-lx-tz-placement="hero" data-lx-ym-goal="perehod_v_messendzher"><span>WhatsApp</span></a>
      <a class="lx-pilot-contact-chip lx-pilot-contact-chip--phone" href="<?php echo htmlspecialchars($lireate_phone_tel, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($lireate_phone_display, ENT_QUOTES, 'UTF-8'); ?></a>
      <a class="lx-pilot-contact-chip" id="hero-max" href="<?php echo htmlspecialchars(defined('LIREATE_MAX_CHANNEL_URL') ? LIREATE_MAX_CHANNEL_URL : 'https://max.ru/channel_lireate', ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max" data-lx-tz-messenger="max" data-lx-tz-placement="hero" data-lx-ym-goal="perehod_v_messendzher"><span>MAX</span></a>
    </div>
    <p class="lx-hero-caption">Пришлите название бренда и кратко опишите товары или услуги — в смете отдельно покажем пошлины и сопровождение.</p>
    <div class="lx-hero-mini">
      <div class="lx-mini-stat"><strong class="lx-stat-value" data-lx-count-end="35000" data-lx-count-sep="space" data-lx-count-suffix=" ₽">35 000 ₽</strong><span>пошлины за базовый цикл, 1 класс</span></div>
      <div class="lx-mini-stat"><strong class="lx-stat-value">18 мес. 2 нед.</strong><span>максимум по регламенту</span></div>
      <div class="lx-mini-stat"><strong class="lx-stat-value">10 лет</strong><span>срок охраны знака</span></div>
    </div>
  </div>
  <div class="lx-glass lx-glass-anim" aria-label="Маршрут регистрации">
    <div class="lx-panel-head"><span>Регистрация · маршрут</span><span class="lx-live">Роспатент</span></div>
    <ul class="lx-feed">
      <li>Проверка обозначения по реестру и подбор классов МКТУ</li>
      <li>Подготовка и подача заявки, контроль платежей</li>
      <li>Ответы на запросы экспертизы</li>
      <li>Запись в реестре и свидетельство на товарный знак</li>
    </ul>
    <div class="lx-route" role="img" aria-label="Маршрут регистрации товарного знака">
      <ol class="lx-route-steps">
        <li><span class="lx-route-node">Поиск</span><span class="lx-route-label">проверка</span></li>
        <li><span class="lx-route-node">МКТУ</span><span class="lx-route-label">классы</span></li>
        <li><span class="lx-route-node">Заявка</span><span class="lx-route-label">подача</span></li>
        <li><span class="lx-route-node lx-route-node--wide">Экспертиза</span><span class="lx-route-label">решение</span></li>
        <li><span class="lx-route-node">ТЗ</span><span class="lx-route-label">свидетельство</span></li>
      </ol>
    </div>
  </div>
</section>

<div class="lx-tw-strip" aria-hidden="true"><div class="lx-tw-strip-inner"><span>Проверка по реестру</span><i>•</i><span>Классы МКТУ</span><i>•</i><span>Подача заявки</span><i>•</i><span>Экспертиза</span><i>•</i><span>Свидетельство</span><i>•</i><span>Продление</span><i>•</i><span>Проверка по реестру</span><i>•</i><span>Классы МКТУ</span><i>•</i><span>Подача заявки</span><i>•</i><span>Экспертиза</span><i>•</i><span>Свидетельство</span><i>•</i><span>Продление</span><i>•</i></div></div>

<section class="lx-section lx-pilot-reveal lx-pilot-journey" id="journey">
  <span class="lx-section-label">Путь клиента</span>
  <h2>Как проходит регистрация товарного знака</h2>
  <p>Четыре шага от брифа до свидетельства — вы принимаете ключевые решения, мы ведём документы и переписку с Роспатентом.</p>
  <div class="lx-pilot-journey-track" role="list">
    <article class="lx-pilot-step" role="listitem">
      <span class="lx-pilot-step-num" aria-hidden="true">01</span>
      <h3>Бриф и проверка</h3>
      <p>Поиск по реестру, оценка рисков и подбор классов МКТУ до уплаты пошлин.</p>
    </article>
    <article class="lx-pilot-step" role="listitem">
      <span class="lx-pilot-step-num" aria-hidden="true">02</span>
      <h3>Подача заявки</h3>
      <p>Подготовка документов, подача в Роспатент и контроль платежей по п.&nbsp;2.1 и 2.4.</p>
    </article>
    <article class="lx-pilot-step" role="listitem">
      <span class="lx-pilot-step-num" aria-hidden="true">03</span>
      <h3>Экспертиза</h3>
      <p>Ответы на запросы экспертизы по существу — до решения о регистрации или отказе.</p>
    </article>
    <article class="lx-pilot-step" role="listitem">
      <span class="lx-pilot-step-num" aria-hidden="true">04</span>
      <h3>Свидетельство</h3>
      <p>Оплата п.&nbsp;2.11, запись в реестре и электронное свидетельство на знак.</p>
    </article>
  </div>
  <div class="lx-hero-cta" style="margin-top:22px;margin-bottom:0;">
    <a class="lx-btn lx-btn-primary" href="#contact" data-lx-tz-form-open="journey">Запросить расчёт по моему знаку</a>
    <a class="lx-btn lx-btn-ghost" href="#program">Подробнее об этапах</a>
  </div>
</section>

<section class="lx-section lx-pilot-reveal" id="included">
  <span class="lx-section-label">Что входит</span>
  <h2>Сопровождение «под ключ» в LIREATE</h2>
  <p>В договоре фиксируем состав работ; пошлины Роспатента и вознаграждение LIREATE — отдельными строками в смете.</p>
  <div class="lx-pilot-included-grid">
    <article class="lx-pilot-included-card">
      <h3>До подачи</h3>
      <ul>
        <li>проверка обозначения и заключение о рисках;</li>
        <li>подбор классов МКТУ и перечень товаров и услуг;</li>
        <li>подготовка изображения знака по правилам подачи.</li>
      </ul>
    </article>
    <article class="lx-pilot-included-card">
      <h3>В процедуре</h3>
      <ul>
        <li>подача заявки и сопровождение формальной экспертизы;</li>
        <li>контроль сроков и реквизитов пошлин;</li>
        <li>переписка с экспертизой и проекты ответов.</li>
      </ul>
    </article>
    <article class="lx-pilot-included-card">
      <h3>После решения</h3>
      <ul>
        <li>сопровождение оплаты п.&nbsp;2.11 и получения свидетельства;</li>
        <li>пояснение отказа и варианты, если Роспатент откажет;</li>
        <li>напоминание о продлении — по договорённости.</li>
      </ul>
    </article>
  </div>
</section>

<?php include __DIR__ . '/blocks/lireate-vk-cases.inc.php'; ?>
<?php include __DIR__ . '/blocks/lireate-contact-form.inc.php'; ?>
<?php include __DIR__ . '/blocks/lireate-pricing-brief.inc.php'; ?>
<?php
$lx_reviews_intro = 'Видео и переписки с клиентами LIREATE — реальные кейсы по регистрации товарных знаков.';
include __DIR__ . '/blocks/lireate-reviews.inc.php';
?>
<?php include __DIR__ . '/blocks/lireate-trust.inc.php'; ?>

<section class="lx-section lx-reveal" id="when">
  <span class="lx-section-label">Когда нужна</span>
  <h2>Регистрация товарного знака: когда нужна услуга под ключ</h2>
  <p>Товарный знак — это обозначение, которое отличает ваши товары или услуги от чужих. Исключительное право на него удостоверяется свидетельством и возникает после государственной регистрации в Роспатенте (ст. 1477 и 1480 ГК РФ). Пока знак не зарегистрирован, у вас есть название, логотип и репутация, но нет права, которое можно предъявить конкуренту, маркетплейсу или таможне.</p>
  <p>Базовое сопровождение LIREATE — это проверка, подача и ведение заявки до решения Роспатента с прозрачной сметой. Ниже — типичные ситуации, в которых регистрация «под ключ» уместна, и случаи, когда лучше сначала обсудить задачу отдельно.</p>

  <h3>Логотип и название бренда перед выходом на рынок</h3>
  <p>Чаще всего к нам приходят до запуска: готов логотип, выбрано название, есть сайт или макет упаковки. Регистрируют словесное обозначение, изображение или комбинированный знак — выбор зависит от того, как бренд будет встречаться покупателю. Если название и логотип используются порознь, иногда имеет смысл подавать две заявки. Это решение принимается на этапе проверки, до уплаты пошлин.</p>

  <h3>Маркетплейсы и договоры с партнёрами</h3>
  <p>Площадки, дистрибьюторы и крупные покупатели всё чаще просят подтвердить права на бренд. Сам по себе документ о подаче заявки и свидетельство — разные вещи: свидетельство выдаётся только после положительного решения. Мы не обещаем «справку за сутки» или срок, которого нет в регламенте. Если у вас горит запуск на площадке, расскажите об этом на старте — подскажем, какие документы реально получить до решения Роспатента, а какие нет.</p>

  <h3>Ребрендинг и расширение линейки</h3>
  <p>Компания растёт, появляются новые товары и услуги, а знак был зарегистрирован под старый перечень. Охрана ограничена классами МКТУ, указанными в заявке (ст. 1492 ГК РФ). Новая категория товаров — повод проверить, закрывает ли её действующий знак, или нужна дополнительная заявка либо отдельный класс. Для ребрендинга то же правило: новое обозначение — это новая заявка со своей проверкой.</p>

  <h3>Уже есть заявка или отказ</h3>
  <p>Если заявка подана самостоятельно и пришёл запрос экспертизы, уведомление или решение об отказе, действовать нужно в сроки, указанные в документе. Здесь нужен не новый «пакет под ключ», а разбор конкретных доводов Роспатента. Возражения против отказа и переподача — отдельные услуги LIREATE; на этой странице — регистрация «с чистого листа» и сопровождение уже поданной заявки в общих чертах.</p>

  <h3>Нужна только консультация по смете</h3>
  <p>Если вам важно просто понять, сколько стоит зарегистрировать знак, — это нормальный запрос. Часть сметы фиксирована официально (пошлины Роспатента, см. раздел <a href="#pricing">«Стоимость»</a>), часть зависит от числа классов, сложности обозначения и от того, что покажет проверка. Оставьте заявку: смету по вашему знаку даём после короткого брифа, без обязательств заказывать работу.</p>

  <div class="lx-card-grid">
    <article class="lx-card"><h3>Подходит</h3><p>Новый бренд, логотип, расширение линейки, подготовка к маркетплейсу, регистрация для ИП и ООО.</p></article>
    <article class="lx-card"><h3>Нужен отдельный разговор</h3><p>Уже получен отказ, пришла претензия правообладателя, нужен знак за рубежом — см. <a href="/registraciya_tovarnogo_znaka_v_kitae/">регистрацию в Китае</a>.</p></article>
    <article class="lx-card"><h3>Не подходит</h3><p>Если нужна гарантия регистрации любой ценой или «регистрация за 24 часа»: таких обязательств по закону дать нельзя.</p></article>
  </div>
</section>

<aside class="lx-mid-cta lx-glass lx-reveal" aria-label="Заявка: смета регистрации" style="margin-top:28px;padding:22px 24px;">
  <p class="lx-eyebrow" style="margin:0 0 8px;">Смета после брифа</p>
  <h3 style="margin:0 0 10px;font-size:clamp(1.05rem,2.5vw,1.25rem);font-weight:800;">Обсудим регистрацию под ключ</h3>
  <p style="margin:0 0 16px;font-size:15px;line-height:1.65;">Решение о регистрации принимает Роспатент — мы не обещаем свидетельство. После короткого брифа пришлём разбивку: госпошлины по этапам и вознаграждение LIREATE отдельными строками, без гарантий исхода экспертизы.</p>
  <div class="lx-hero-cta" style="margin-bottom:0;">
    <a class="lx-btn lx-btn-primary lx-cta-glow" href="#contact">Оставить заявку на смету</a>
    <a class="lx-btn lx-btn-ghost lx-btn--with-icon" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="telegram"><span>Telegram</span></a>
    <a class="lx-btn lx-btn-ghost lx-btn--with-icon" href="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max"><span>MAX</span></a>
  </div>
</aside>

<section class="lx-section lx-reveal" id="program">
  <span class="lx-section-label">Как работаем</span>
  <h2>Этапы регистрации товарного знака под ключ в Роспатенте</h2>
  <p>«Под ключ» означает, что вы не собираете документы по разным ведомствам и не отслеживаете сроки самостоятельно. Но юридически значимые решения — какой знак регистрировать, в каких классах, оплачивать ли пошлину и возражать ли на отказ — остаются за вами. Мы готовим вариант и объясняем риски.</p>
  <div class="lx-steps-walk" data-lx-steps-walk>
    <div class="lx-steps-walk-mascot-slot" aria-hidden="true"></div>
    <ol class="lx-steps-walk-list">
      <li class="lx-steps-walk-step"><span class="lx-card-num">01</span><h3>Проверка и классы</h3><p><strong>после брифа.</strong> Поиск сходных знаков, выбор классов МКТУ, перечень товаров и услуг.</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">02</span><h3>Подача и формальная экспертиза</h3><p><strong>до 1 месяца</strong> с подтверждения оплаты пошлин по регламенту.</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">03</span><h3>Экспертиза по существу</h3><p><strong>до 12 месяцев</strong> по регламенту; ответы на запросы.</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">04</span><h3>Пошлина и свидетельство</h3><p><strong>после решения.</strong> Оплата п. 2.11, запись в реестре, свидетельство.</p></li>
    </ol>
  </div>

  <h3>Проверка обозначения и подбор классов МКТУ</h3>
  <p>Это самый недооценённый этап. Пошлины за формальную экспертизу и экспертизу по существу платятся вперёд, а решение появится через месяцы. Поэтому до подачи мы проверяем, нет ли в реестре знаков, которые Роспатент сочтёт сходными с вашим, не описывает ли ваше название товар напрямую и не вводит ли оно в заблуждение. Предварительную самостоятельную проверку можно начать на странице <a href="/findtz/">/findtz/</a>: это быстрый ориентир, но он не заменяет профессиональный анализ сходства, который учитывает графику, фонетику, смысл и однородность товаров.</p>
  <p>Параллельно определяем классы МКТУ. Заявка содержит заявление, обозначение и перечень товаров и услуг, сгруппированных по классам (ст. 1492 ГК РФ). Лишние классы — дополнительные пошлины, нехватка классов — дыры в охране. Мы предлагаем минимальный набор, который закрывает вашу реальную деятельность и ближайшие планы, и объясняем, чем каждый класс оправдан.</p>
  <p>Если вы собираетесь регистрировать логотип, согласуем форму подачи: словесное обозначение, изобразительный или комбинированный знак. Для знаков с цветом и графикой подготавливаем изображение в соответствии с правилами подачи заявки (приказ № 482, см. <a href="https://www.consultant.ru/document/cons_doc_LAW_184868/2ff7a8c72de3994f30496a0ccbb1ddafdaddf518/" target="_blank" rel="noopener noreferrer">текст правил</a>).</p>

  <h3>Подача заявки и формальная экспертиза</h3>
  <p>После согласования мы готовим заявку, вы подписываете документы, и заявка подаётся в Роспатент. Дата подачи — день, когда в ведомство поступили документы, необходимые для её присвоения (п. 3 ст. 1492 ГК РФ). По регламенту регистрация заявки после приёма занимает 2 рабочих дня, проверка уплаты пошлин — 2 недели, <a href="/ekspertiza-tovarnyh-znakov-formalnaya-po-suschestvu/">формальная экспертиза и экспертиза по существу</a> — по регламенту. Кого указать заявителем — см. <a href="/registraciya-tovarnogo-znaka-na-fizicheskoe-lico/">регистрация товарного знака на физлицо, ИП или ООО</a>: с 29.06.2023 заявителем может быть любой гражданин, статус ИП не нужен (ФЗ 193-ФЗ, п. 1 ст. 1492 ГК).</p>
  <p>На этом этапе проверяют комплектность и оформление, а не само обозначение. Если есть замечания, Роспатент направляет запрос, и срок на ответ указан в нём. Пошлины по п. 2.1 (формальная экспертиза) и п. 2.4 (экспертиза по существу) по правилам госуслуги платятся одновременно. Мы напоминаем вам о платеже и сверяем реквизиты и код действия: ошибка в платёжке приостанавливает процедуру.</p>

  <h3>Экспертиза по существу и ответы на запросы</h3>
  <p>Это основная часть процедуры: эксперт проверяет, соответствует ли обозначение требованиям закона, не входит ли оно в число оснований для отказа (ст. 1483 ГК РФ), нет ли конфликтующих знаков. Срок по регламенту — до 12 месяцев с принятия заявки к рассмотрению после формальной экспертизы. В этом периоде может прийти запрос экспертизы или уведомление о результатах предварительной проверки.</p>
  <p>Мы читаем каждое обращение, оцениваем доводы и предлагаем стратегию: уточнить перечень товаров, дополнить заявку материалами, представить аргументы о различиях знаков или, если шансов нет, обсудить изменение обозначения. Вы получаете письменное объяснение, что именно требует Роспатент и что мы предлагаем сделать. Стратегию утверждаете вы.</p>

  <h3>Оплата финальных пошлин и получение свидетельства</h3>
  <p>Если решение положительное, остаётся оплатить пошлину по п. 2.11 (регистрация знака и выдача свидетельства в электронной форме) в установленный срок. После оплаты сведения вносятся в Государственный реестр, свидетельство выдаётся или направляется в срок не более месяца. Бумажная форма — по ходатайству и за отдельную пошлину (п. 2.14). Только в этот момент у вас появляется исключительное право на знак в объёме зарегистрированных классов МКТУ.</p>

  <h3>Сопровождение после регистрации</h3>
  <p>Охрана действует 10 лет с даты подачи заявки и может продлеваться на следующие 10 лет неограниченное число раз (ст. 1491 ГК РФ). Мы заносим дату окончания в календарь и можем напомнить о ней заранее. Процедура описана на отдельной странице: <a href="/prodlenie_tovarnogo_znaka/">продление товарного знака</a>. Если вы столкнулись с нарушением — подделкой или копированием — это уже защита права, а не регистрация; для смежных вопросов по авторским правам на контент, дизайн и ПО см. <a href="/zashchita_avtorskih_prav/">защиту авторских прав</a>.</p>
</section>

<section class="lx-section lx-reveal" id="pricing">
  <span class="lx-section-label">Стоимость</span>
  <h2>Стоимость регистрации: госпошлины и услуги LIREATE</h2>
  <p>Полная стоимость складывается из двух частей: пошлины Роспатента (они известны заранее) и вознаграждение за сопровождение (определяется после брифа). Пошлины ниже взяты из официальной таблицы Роспатента, опубликованной 03.10.2025: <a href="https://rospatent.gov.ru/ru/activities/dues/table" target="_blank" rel="noopener noreferrer">rospatent.gov.ru/ru/activities/dues/table</a>. Перед платежом сверяйте суммы с таблицей и с <a href="https://new.fips.ru/podacha-zayavki/kalkulyator-poshlin/" target="_blank" rel="noopener noreferrer">калькулятором пошлин ФИПС</a>: размеры могут меняться.</p>

  <h3>Ориентир госпошлин Роспатента (1 класс МКТУ, этапы)</h3>
  <div class="lx-price-grid">
    <div class="lx-price-card"><strong>4 000 ₽</strong><span>п. 2.1 — регистрация заявки и формальная экспертиза (+1 000 ₽ за каждый класс свыше 1)</span></div>
    <div class="lx-price-card"><strong>13 000 ₽</strong><span>п. 2.4 — экспертиза обозначения по существу (+2 500 ₽ за класс свыше 1; +500 ₽ за каждое наименование свыше 10 в одном классе)</span></div>
    <div class="lx-price-card"><strong>18 000 ₽</strong><span>п. 2.11 — регистрация знака и свидетельство в электронной форме (+2 000 ₽ за класс свыше 5)</span></div>
    <div class="lx-price-card"><strong>35 000 ₽</strong><span>минимум за базовый цикл: 4 000 + 13 000 + 18 000 — один класс, до 10 позиций, электронное свидетельство</span></div>
  </div>
  <p>Эти 35 000 ₽ — не стоимость услуг LIREATE, а то, что в любом случае уходит в бюджет за один класс при минимальном объёме. В эту сумму не входят платные поиски ФИПС, дополнительные классы и позиции, ответы на отказы и продление. Пошлины по п. 2.1 и 2.4 вносятся до экспертизы по существу, пошлина по п. 2.11 — после положительного решения. Разбор сумм — в материале о <a href="/kakie_gosposhlinyi_neobxodimo_oplatit_za_registraciyu_tovarnogo_znaka/">госпошлинах за регистрацию товарного знака</a>.</p>

  <h3>Из чего складывается смета сопровождения</h3>
  <p>Размер вознаграждения определяется договором, и мы не публикуем «фиксированный прайс на всё»: цена зависит от объёма. Обычно смета состоит из нескольких строк, которые мы показываем отдельно:</p>
  <ul class="lx-checklist">
    <li>проверка обозначения и заключение о рисках;</li>
    <li>подбор классов МКТУ и составление перечня товаров и услуг;</li>
    <li>подготовка и подача заявки;</li>
    <li>ведение переписки с экспертизой и подготовка ответов;</li>
    <li>сопровождение до решения Роспатента (объём фиксируется в договоре).</li>
  </ul>
  <p>Отдельной строкой, от нашего вознаграждения не зависящей, всегда идут пошлины Роспатента. Если в смете они «растворены» в общей цифре, вы не сможете проверить, сколько на самом деле стоит сопровождение, — просите разбивку.</p>

  <h3>Допклассы МКТУ и ускоренная экспертиза</h3>
  <p>Дополнительные классы увеличивают пошлины за подачу и экспертизу. Пошлина за регистрацию и электронное свидетельство увеличивается с шестого класса. Длинный перечень в одном классе повышает пошлину по п. 2.4. Для примера, по формулам таблицы Роспатента:</p>
  <div class="lx-card-grid">
    <article class="lx-card"><h3>1 класс, до 10 позиций</h3><p>4 000 + 13 000 + 18 000 = <strong>35 000 ₽</strong></p></article>
    <article class="lx-card"><h3>3 класса, до 10 позиций в каждом</h3><p>(4 000 + 2×1 000) + (13 000 + 2×2 500) + 18 000 = 6 000 + 18 000 + 18 000 = <strong>42 000 ₽</strong></p></article>
    <article class="lx-card"><h3>1 класс, 12 позиций</h3><p>4 000 + (13 000 + 2×500) + 18 000 = <strong>36 000 ₽</strong></p></article>
  </div>
  <p>Это арифметика по таблице, а не оферта: итоговую сумму мы считаем под ваш перечень. Что касается ускорения, отдельной пошлины «за ускорение» в блоке пошлин для товарных знаков нет. Реальный инструмент — платный поиск ФИПС по обозначению: в материалах ФИПС отмечено, что результаты поиска могут сократить срок первой корреспонденции экспертизы по существу. Тарифы публикует ФИПС в прейскуранте, а не Роспатент в таблице п. 2; пример документа — <a href="https://www.fips.ru/about/vptb-otdelenie-vserossiyskaya-patentno-tekhnicheskaya-biblioteka/tematicheskie-vstrechi/pamyatka032026-1.pdf" target="_blank" rel="noopener noreferrer">памятка ВПТБ ФИПС</a>. Мы не обещаем конкретного срока при использовании поиска.</p>

  <h3>Калькулятор / таблица-ориентир</h3>
  <p>Если вам нужна быстрая прикидка по пошлинам для своего количества классов, воспользуйтесь официальным <a href="https://new.fips.ru/podacha-zayavki/kalkulyator-poshlin/" target="_blank" rel="noopener noreferrer">калькулятором пошлин ФИПС</a>, а общие нормы смотрите в <a href="https://www.consultant.ru/document/cons_doc_LAW_82755/" target="_blank" rel="noopener noreferrer">ПП РФ № 941 с Положением о пошлинах</a>. Примечание: в тексте приказа № 483 в приложении могут встречаться устаревшие суммы — ориентируйтесь на таблицу на сайте Роспатента. Смета LIREATE по вашему знаку — после брифа, с отдельными строками для пошлин и вознаграждения.</p>
</section>

<aside class="lx-mid-cta lx-glass lx-reveal" aria-label="Заявка: смета пошлин и сопровождения" style="margin-top:28px;padding:22px 24px;">
  <p class="lx-eyebrow" style="margin:0 0 8px;">Пошлины и работа — отдельно</p>
  <h3 style="margin:0 0 10px;font-size:clamp(1.05rem,2.5vw,1.25rem);font-weight:800;">Нужна смета под ваши классы МКТУ?</h3>
  <p style="margin:0 0 16px;font-size:15px;line-height:1.65;">Цифры выше — ориентир по таблице Роспатента, не оферта. Сопровождение «под ключ» считаем после проверки обозначения: без обязательства заказывать работу и без гарантии исхода экспертизы.</p>
  <div class="lx-hero-cta" style="margin-bottom:0;">
    <a class="lx-btn lx-btn-primary" href="#contact">Запросить расчёт и условия</a>
    <a class="lx-btn lx-btn-ghost" href="#program">Как проходит регистрация</a>
    <a class="lx-btn lx-btn-ghost lx-btn--with-icon" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="telegram"><span>Написать в Telegram</span></a>
    <a class="lx-btn lx-btn-ghost lx-btn--with-icon" href="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max"><span>Написать в MAX</span></a>
  </div>
</aside>

<section class="lx-section lx-reveal" id="terms">
  <span class="lx-section-label">Сроки</span>
  <h2>Сколько длится регистрация товарного знака</h2>
  <p>Короткий ответ: по регламенту — не дольше 18 месяцев и 2 недель. Это максимум, а не обещание. Срок зависит от Роспатента, от очереди и от того, как быстро вы и мы отвечаем на запросы.</p>

  <h3>Сроки по регламенту Роспатента</h3>
  <p>Общий срок приёма, регистрации заявки, экспертизы и выдачи свидетельства — 18 месяцев и 2 недели (п. 13 административного регламента, приказ Минэкономразвития № 483; то же указано на <a href="https://rospatent.gov.ru/ru/stateservices/gosudarstvennaya-registraciya-tovarnogo-znaka-znaka-obsluzhivaniya-kollektivnogo-znaka-i-vydacha-svidetelstv-na-tovarnyy-znak-znak-obsluzhivaniya-kollektivnyy-znak-ih-dublikatov" target="_blank" rel="noopener noreferrer">странице госуслуги</a>). По этапам:</p>
  <div class="lx-timeline" data-lx-timeline>
    <div class="lx-timeline-mascot" aria-hidden="true"></div>
    <ol class="lx-timeline-steps">
      <li class="lx-timeline-step"><strong>Регистрация заявки — 2 рабочих дня</strong><p>После приёма документов.</p></li>
      <li class="lx-timeline-step"><strong>Проверка уплаты пошлин — 2 недели</strong><p>С поступления в подразделение формальной экспертизы (пошлины п. 2.1 и 2.4).</p></li>
      <li class="lx-timeline-step"><strong>Формальная экспертиза — 1 месяц</strong><p>С подтверждения уплаты пошлин.</p></li>
      <li class="lx-timeline-step"><strong>Экспертиза по существу — до 12 месяцев</strong><p>С принятия заявки к рассмотрению после формальной экспертизы.</p></li>
      <li class="lx-timeline-step"><strong>Публикация сведений — до 15 рабочих дней</strong><p>После получения сведений подразделением публикации.</p></li>
      <li class="lx-timeline-step"><strong>Свидетельство — до 1 месяца</strong><p>После внесения в реестр.</p></li>
    </ol>
  </div>
  <p>Нормативный текст: <a href="https://new.fips.ru/documents/npa-rf/prikazy-minekonomrazvitiya-rf/prikaz-ministerstva-ekonomicheskogo-razvitiya-rf-ot-20-iyulya-2015-g-483.php" target="_blank" rel="noopener noreferrer">приказ Минэкономразвития № 483</a>.</p>

  <h3>Типичная практика</h3>
  <p>На практике регистрация чаще всего занимает от полугода до года-полутора, если не было отказа, нескольких запросов экспертизы и доплат. Это наш ориентир, а не норма: регламентные сроки — максимальные, фактические сроки зависят от загрузки Роспатента и сложности вашей заявки. Мы называем срок после проверки, как диапазон, и сообщаем, если картина меняется.</p>

  <h3>Что увеличивает срок</h3>
  <p>По регламенту сроки продлеваются при запросах дополнительных материалов, уведомлениях экспертизы, доводах заявителя, необходимости доплатить пошлину и при ходатайствах заявителя. Практический вывод: чем точнее подготовлена заявка (обозначение, перечень, изображение), тем меньше шансов получить запрос и потерять время. Именно поэтому проверка до подачи — часть «под ключ», а не опция.</p>
  <ul class="lx-checklist">
    <li>неточный или избыточный перечень товаров и услуг;</li>
    <li>недостающие документы или ошибки в оформлении изображения;</li>
    <li>неверно оплаченная пошлина или опоздание с платежом;</li>
    <li>сходство с ранее поданным знаком, требующее аргументации.</li>
  </ul>

  <h3>Ускоренная процедура</h3>
  <p>Ускорить саму экспертизу Роспатента платным способом нельзя в том смысле, который обычно подразумевают («заплатил — получил быстрее»). Допустим поиск ФИПС, о котором сказано выше: результаты поиска могут сократить срок первой корреспонденции экспертизы по существу, но это не замена экспертизе и не гарантия срока. Нам важно, чтобы вы не заказали «срочную регистрацию за 2 месяца» и не обнаружили, что такого срока в регламенте нет.</p>

  <aside class="lx-mid-cta lx-glass lx-reveal" aria-label="Заявка после блока сроков" style="margin-top:28px;padding:22px 24px;">
    <p class="lx-eyebrow" style="margin:0 0 8px;">Сроки по регламенту</p>
    <h3 style="margin:0 0 10px;font-size:clamp(1.05rem,2.5vw,1.25rem);font-weight:800;">Нужен ориентир под ваш знак?</h3>
    <p style="margin:0 0 16px;font-size:15px;line-height:1.65;">После брифа назовём диапазон сроков без обещания фиксированной даты — решение принимает Роспатент.</p>
    <div class="lx-hero-cta" style="margin-bottom:0;">
      <a class="lx-btn lx-btn-primary" href="#contact" data-lx-tz-form-open="terms">Уточнить сроки и смету</a>
      <a class="lx-btn lx-btn-ghost lx-btn--with-icon" href="<?php echo htmlspecialchars($lireate_whatsapp, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="whatsapp" data-lx-tz-messenger="whatsapp" data-lx-tz-placement="terms" data-lx-ym-goal="perehod_v_messendzher"><span>WhatsApp</span></a>
    </div>
  </aside>
</section>

<section class="lx-section lx-pilot-reveal" id="faq">
  <span class="lx-section-label">FAQ</span>
  <h2>Вопросы о регистрации товарного знака</h2>
<?php foreach ($faq_entities as $faq_pair) : ?>
  <details class="lx-faq lx-faq--pilot"><summary><?php echo htmlspecialchars($faq_pair[0], ENT_QUOTES, 'UTF-8'); ?></summary><p class="lx-faq-body"><?php echo htmlspecialchars($faq_pair[1], ENT_QUOTES, 'UTF-8'); ?></p></details>
<?php endforeach; ?>
</section>

<section class="lx-section lx-reveal" id="risks">
  <span class="lx-section-label">Риски</span>
  <h2>Риски и типичные ошибки при регистрации</h2>
  <p>Основной риск — отказ, и он остаётся даже при профессиональном сопровождении. Задача подрядчика — снизить вероятность типовых ошибок, а не отменить решение эксперта. Ниже — ошибки, которые встречаются чаще всего; они описаны на основе положений закона и регламента, а не конкретных историй клиентов.</p>
  <h3>Сходство с чужими знаками</h3>
  <p>Сходство оценивается по звучанию, написанию, смыслу и общему впечатлению, а также по однородности товаров и услуг. Поэтому одно и то же слово может быть зарегистрировано в разных сферах и отклонено в одной. Предварительная проверка по реестру и анализ специалиста дают разные уровни уверенности: проверка по <a href="/findtz/">/findtz/</a> показывает очевидные совпадения, а вывод о риске строится уже на сопоставлении конкретных знаков. Мы показываем вам результат проверки и честно оцениваем, стоит ли подавать заявку в нынешнем виде или имеет смысл доработать обозначение.</p>

  <h3>Неверный перечень товаров и услуг</h3>
  <p>Перечень — часть заявки, и менять его существенно после подачи нельзя. Роспатент проверяет, что вы заявляете, а не то, что подразумевали. Мы формулируем позиции так, чтобы они соответствовали реальной деятельности и были понятны эксперту. Если вы планируете выйти на новые категории, мы обсуждаем это заранее — дополнительный класс в начале дешевле, чем отдельная заявка позднее.</p>

  <h3>Пропуск сроков оплаты пошлин</h3>
  <p>Пошлины — часть процедуры, а не формальность. Мы фиксируем сроки платежей и напоминаем о них. Платите только по реквизитам и коду действия, которые мы подтвердили: бюджетные платежи не любят «примерно правильных» данных.</p>

  <h3>Самостоятельная подача без поиска</h3>
  <p>Самостоятельная подача законна и иногда оправданна — если знак простой, а перечень узкий и вы готовы разбираться. Проблема возникает, когда подачу совмещают с экономией на проверке. Подготовку документов, способы подачи и расчёт пошлин разобрали в <a href="/kak-zaregistrirovat-tovarnyy-znak-samostoyatelno-2026/">пошаговой инструкции по самостоятельной регистрации товарного знака</a>. Предварительную проверку можно заказать на <a href="/findtz/">странице проверки товарного знака</a>; отдельная услуга — <a href="/registraciya_tovarnogo_znaka_s_oplatoy_za_rezultat/">регистрация товарного знака с финансовой гарантией</a>.</p>
  <p>Если зарубежный рынок входит в ваши планы, помните: право на товарный знак территориально. Регистрация в России не создаёт охраны в Китае или других странах; для КНР см. <a href="/registraciya_tovarnogo_znaka_v_kitae/">регистрацию товарного знака в Китае</a>.</p>
</section>

<?php include __DIR__ . '/blocks/lireate-team.inc.php'; ?>

<section class="lx-section lx-reveal" id="refusal-1493">
  <span class="lx-section-label">Отказ и возражения</span>
  <h2>Отказ Роспатента, ст. 1493 ГК РФ и что делать дальше</h2>
  <p>Отказ по вашей заявке — решение об отказе в государственной регистрации по основаниям ст. 1483 ГК РФ. Это не конец истории: в пределах срока можно подать <strong>возражение заявителя</strong> по ст. 1500 ГК РФ, доработать обозначение и подать новую заявку или согласиться с отказом. Пошлины за уже пройденные этапы, как правило, не возвращаются — это риск, который снижается проверкой до подачи.</p>
  <p><strong>Ст. 1493 ГК РФ — другая процедура.</strong> Это право любого лица подать письменное обращение против <em>чужой</em> заявки после публикации сведений о ней и до принятия решения о регистрации. Если вы увидели в бюллетене ФИПС заявку конкурента, сходную с вашим брендом, обращение по ст. 1493 учитывается при экспертизе (ст. 1499 ГК РФ). Календарного срока «3 или 5 месяцев» в ст. 1493 нет — важно успеть до решения о регистрации чужого знака.</p>
  <h3>После отказа по вашей заявке</h3>
  <ul class="lx-checklist">
    <li>разобрать мотивы отказа и оценить шансы возражения заявителя (ст. 1500);</li>
    <li>при необходимости изменить обозначение или перечень и подать новую заявку;</li>
    <li>не путать отказ по своей заявке с обращением по ст. 1493 против чужой.</li>
  </ul>
  <p>Подготовка и подача обращения по ст. 1493, а также возражение заявителя на отказ — отдельные услуги LIREATE. Подробный маршрут по чужим заявкам: <a href="/vozrazhenie_protiv_registracii_tovarnogo_znaka/">возражение против регистрации товарного знака</a>.</p>
  <div class="lx-hero-cta" style="margin-top:20px;">
    <a class="lx-btn lx-btn-primary" href="#contact">Обсудить отказ или чужую заявку</a>
    <a class="lx-btn lx-btn-ghost lx-btn--with-icon" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="telegram" data-lx-ym-goal="perehod_v_telegramm"><span>Telegram</span></a>
    <a class="lx-btn lx-btn-ghost lx-btn--with-icon" href="<?php echo htmlspecialchars($lireate_whatsapp, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="whatsapp" data-lx-ym-goal="perehod_v_messendzher"><span>WhatsApp</span></a>
    <a class="lx-btn lx-btn-ghost lx-btn--with-icon" href="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max" data-lx-ym-goal="perehod_v_messendzher"><span>Max</span></a>
    <a class="lx-btn lx-btn-ghost" href="<?php echo htmlspecialchars($lireate_phone_tel, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($lireate_phone_display, ENT_QUOTES, 'UTF-8'); ?></a>
  </div>
</section>

<section class="lx-section lx-reveal" id="queries">
  <span class="lx-section-label">Запросы</span>
  <h2>Частые вопросы из поиска о регистрации бренда</h2>
  <p>Ниже — формулировки, с которыми к нам приходят до консультации. Ответы краткие; детали зависят от вашего обозначения и классов МКТУ.</p>

  <h3>Бренд на Wildberries и маркетплейсы</h3>
  <p>Запросы вроде «бренд на вайлдберриз» или «как добавить бренд на озон» обычно означают: площадка просит подтвердить права на название. Свидетельство Роспатента помогает, но не заменяет правила конкретного маркетплейса. Регистрация в реестре — база для переговоров с площадкой и конкурентами; мы подбираем классы МКТУ под ваш ассортимент.</p>

  <h3>Как зарегистрировать бренд и торговую марку в России</h3>
  <p>«Регистрация торговой марки в России» и «как зарегистрировать бренд» — про одну процедуру: заявка в Роспатент, экспертиза, пошлины (ориентир 35 000 ₽ за базовый цикл одного класса), свидетельство. Сначала имеет смысл <a href="/findtz/">проверить обозначение</a>, затем согласовать перечень товаров и услуг.</p>

  <h3>Возражение на заявку в порядке ст. 1493</h3>
  <p>Если речь о <strong>чужой</strong> заявке — это обращение по ст. 1493 ГК РФ, а не ответ на отказ по вашей. Срок — до решения о регистрации чужого знака. Мы оцениваем сходство и однородность и готовим документы; см. <a href="/vozrazhenie_protiv_registracii_tovarnogo_znaka/">услугу возражения</a>.</p>
</section>

<aside class="lx-bottom-cta lx-glass lx-reveal" aria-label="Заявка на сопровождение регистрации" style="margin-top:40px;padding:28px 26px;border-radius:22px;">
  <span class="lx-section-label">Следующий шаг</span>
  <h2 style="margin:8px 0 12px;font-size:clamp(1.35rem,3vw,1.75rem);">Регистрация под ключ с прозрачной сметой</h2>
  <p style="margin:0 0 18px;font-size:16px;line-height:1.7;">Проверка знака, подача в Роспатент и ответы экспертизе. Вознаграждение LIREATE и госпошлины — отдельными строками в договоре. Итог процедуры зависит от экспертизы: отказ возможен, и мы не продаём «100% регистрацию».</p>
  <ul class="lx-checklist" style="margin-bottom:20px;">
    <li>смета и сроки-ориентир — после брифа;</li>
    <li>без обязательства начинать работу сразу после консультации;</li>
    <li>удобнее в мессенджере — ответим в Telegram или MAX.</li>
  </ul>
  <div class="lx-hero-cta" style="margin-bottom:14px;">
    <a class="lx-btn lx-btn-primary lx-cta-glow" href="#contact">Получить консультацию</a>
    <a class="lx-btn lx-btn-ghost lx-btn--with-icon" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="telegram"><span>Telegram</span></a>
    <a class="lx-btn lx-btn-ghost lx-btn--with-icon" href="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max"><span>MAX</span></a>
  </div>
  <p style="margin:0;font-size:13px;">Форма расчёта — в начале страницы в блоке «Получить расчёт регистрации».</p>
</aside>

<section class="lx-section lx-reveal" id="related">
  <span class="lx-section-label">LIREATE</span>
  <h2>Смежные услуги LIREATE</h2>
  <p>Регистрация — начало, а не конец работы с товарным знаком. Вот что обычно нужно рядом.</p>
  <div class="lx-related-grid">
    <a class="lx-related-card" href="/registraciya_tovarnogo_znaka_s_oplatoy_za_rezultat/"><span class="lx-related-card-type">Услуга</span><strong>Регистрация товарного знака с финансовой гарантией</strong></a>
    <a class="lx-related-card" href="/vozrazhenie_protiv_registracii_tovarnogo_znaka/"><span class="lx-related-card-type">Услуга</span><strong>Возражение против регистрации</strong></a>
    <a class="lx-related-card" href="/prodlenie_tovarnogo_znaka/"><span class="lx-related-card-type">Услуга</span><strong>Продление товарного знака</strong></a>
    <a class="lx-related-card" href="/registraciya_tovarnogo_znaka_v_kitae/"><span class="lx-related-card-type">Услуга</span><strong>Регистрация в Китае</strong></a>
    <a class="lx-related-card" href="/zashchita_avtorskih_prav/"><span class="lx-related-card-type">Услуга</span><strong>Защита авторских прав</strong></a>
    <a class="lx-related-card" href="/patentnye-zadachi/poshliny-registraciya/"><span class="lx-related-card-type">Инструмент</span><strong>Калькулятор пошлин</strong></a>
    <a class="lx-related-card" href="/findtz/"><span class="lx-related-card-type">Услуга</span><strong>Проверка товарного знака</strong></a>
    <a class="lx-related-card" href="/contacts/"><span class="lx-related-card-type">Контакты</span><strong>Телефон и офис</strong></a>
  </div>
  <p>Нужна проверка знака до подачи — начните со страницы <a href="/findtz/">/findtz/</a>. Нужно продлить уже зарегистрированный знак — смотрите <a href="/prodlenie_tovarnogo_znaka/">продление товарного знака</a>. Планируете выход на рынок Китая — отдельный маршрут описан на странице <a href="/registraciya_tovarnogo_znaka_v_kitae/">регистрации в КНР</a>. Для контента, дизайна и программ — <a href="/zashchita_avtorskih_prav/">защита авторских прав</a>. Обращение по ст. 1493 против чужой заявки — <a href="/vozrazhenie_protiv_registracii_tovarnogo_znaka/">возражение против регистрации</a>.</p>
</section>

</main>

<?php
$lx_modal_tomail = 'Заявка: расчёт регистрации товарного знака (модальное окно)';
$lx_modal_consent_form = 'tz-landing-registraciya-modal';
$lx_modal_success = 'Заявка принята. Специалист свяжется с вами, чтобы уточнить детали для расчёта';
require dirname(__DIR__) . '/_shared/lireate-service-request-modal.inc.php';
?>

<?php include __DIR__ . '/lireate-service-footer.inc.php'; ?>
<?php include __DIR__ . '/blocks/lireate-sticky-mobile.inc.php'; ?>

<aside class="lx-dock" aria-label="Быстрый контакт">
  <a href="#contact" class="lx-dock-lead" title="Оставить заявку" aria-label="Оставить заявку"></a>
  <a id="dock-telegram" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" title="Telegram" aria-label="Telegram" target="_blank" rel="noopener noreferrer"></a>
  <a id="dock-whatsapp" class="lx-dock-whatsapp" href="<?php echo htmlspecialchars($lireate_whatsapp, ENT_QUOTES, 'UTF-8'); ?>" title="WhatsApp" aria-label="WhatsApp" target="_blank" rel="noopener noreferrer" data-lx-ym-goal="perehod_v_messendzher"></a>
  <a id="dock-max" class="lx-dock-max" href="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" title="MAX" aria-label="MAX" target="_blank" rel="noopener noreferrer"></a>
</aside>

<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-motion-init.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-reveal.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-hero-panel.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-steps-walk.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-mascot.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-service-extras.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-timeline.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-reviews.js', $lx_service_asset_dir); ?>"></script>
<?php include __DIR__ . '/lireate-lead-scripts.inc.php'; ?>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-service-request-modal.js', $lx_service_asset_dir); ?>?v=20261202-modal1"></script>
<script src="assets/registraciya-landing.js"></script>
<script src="assets/registraciya-pilot-v2.js"></script>
<script src="<?php echo lireate_service_asset_href('assets/registraciya-white-v3.js', $lx_service_asset_dir); ?>"></script><!-- lireate_tm_white_v3 -->
<?php include dirname(__DIR__) . '/_shared/lireate-metrika.inc.php'; ?>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-metrika-goals.js', $lx_service_asset_dir); ?>"></script>
  <script defer src="/template/js/lireate-service-metrika-goals.js?v=20261111svc3"></script><!-- lireate_design_service_mobile_bar_js_v1 -->
  <script defer src="/template/js/lireate-service-mobile-bar.js?v=20261111svc3"></script>

<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-light-v4.js', $lx_service_asset_dir); ?>"></script><!-- lireate_light_v4 -->
</body>
</html>

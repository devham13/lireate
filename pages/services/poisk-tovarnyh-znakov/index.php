<?php
header('Content-Type: text/html; charset=utf-8');
$path = '/poisk_tovarnyh_znakov/';
$host = isset($_SERVER['HTTP_HOST']) ? preg_replace('/[^a-zA-Z0-9.\-:]/', '', $_SERVER['HTTP_HOST']) : '';
$site_origin = ($host !== '' ? 'https://' . $host : '');
$canonical = $site_origin . $path;
$seo_title = 'Проверка товарного знака онлайн бесплатно — Лирейт';
$seo_description = 'Проверка товарного знака онлайн: бесплатный поиск в открытом реестре ФИПС и заявка на предварительный разбор в LIREATE. Не заменяет экспертную оценку сходства.';
$og_description = 'Бесплатная предварительная проверка товарного знака: открытый поиск по реестру и заявка в LIREATE. Экспертный отчёт о рисках — отдельная услуга.';
$og_type = 'website';

$og_description = isset($og_description) ? $og_description : $seo_description;
require_once dirname(__DIR__) . '/_shared/lireate-service-social-meta.inc.php';
$_lireate_og = lireate_service_resolve_og_urls($path, $site_origin, $seo_title);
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
$lireate_metrika_id = getenv('LIREATE_YANDEX_METRIKA_ID') ?: '';
$faq_entities = [
  ['Что такое бесплатная проверка товарного знака на этой странице?', 'Это сочетание самостоятельного поиска в открытом реестре Роспатента на портале ФИПС и возможности оставить предварительную заявку в LIREATE. Мы не обещаем полноту реестра «в один клик» и не выдаём юридическое заключение с гарантией регистрации.'],
  ['Чем отличается от экспертной проверки на /findtz/?', 'Страница /findtz/ — платная услуга с брифом, углублённым поиском и письменным отчётом о рисках сходства и однородности. Здесь вы начинаете сами онлайн и можете бесплатно запросить предварительный ориентир; без сметы и договора экспертный разбор не выполняется.'],
  ['Нужно ли платить за поиск на сайте ФИПС?', 'Базовый открытый поиск по реестру товарных знаков на fips.ru доступен без оплаты. Платные поиски ФИПС — отдельные услуги ведомства с собственными тарифами; LIREATE подключает их только по согласованию в рамках экспертной проверки, а не в бесплатной заявке.'],
  ['Проверяете ли вы логотип и изобразительные знаки бесплатно?', 'В предварительной заявке можно указать, что обозначение изобразительное или комбинированное. Глубина разбора графики ограничена форматом бесплатного запроса; для логотипа перед подачей заявки рекомендуем <a href="/findtz/">экспертную проверку товарного знака</a>.'],
  ['Сколько ждать ответ на бесплатную заявку?', 'Срок зависит от загрузки специалистов и полноты данных в форме. Мы свяжемся по телефону из заявки. Срочный письменный отчёт с анализом сходства — это уже услуга проверки по смете, не бесплатный поиск.'],
  ['Достаточно ли бесплатной проверки перед регистрацией?', 'Для первого ориентира — часто да. Перед уплатой госпошлин за заявку в Роспатент имеет смысл заказать экспертную проверку, если в реестре есть похожие знаки, название описательное или бренд критичен для бизнеса.'],
  ['Можно ли сразу заказать регистрацию после поиска?', 'Да. Если предварительная проверка не выявила явных конфликтов, следующий шаг — <a href="/registraciya_tovarnogo_znaka/">регистрация товарного знака</a> с подбором классов МКТУ. Регистрацию и исход экспертизы Роспатент гарантировать нельзя.'],
];
$lx_breadcrumb_current = 'Проверка товарного знака онлайн';
$lx_review_filter_services = ['registraciya-tovarnogo-znaka', 'prodlenie-tovarnogo-znaka'];
$schema_graph = [
  '@context' => 'https://schema.org',
  '@graph' => [
    ['@type' => 'Service', '@id' => $canonical . '#service', 'name' => 'Проверка товарного знака онлайн (предварительный поиск)', 'serviceType' => 'Бесплатный предварительный поиск по реестру Роспатента', 'url' => $canonical, 'description' => $seo_description, 'areaServed' => 'RU', 'provider' => ['@id' => $canonical . '#organization']],
  ['@type' => 'Offer', '@id' => $canonical . '#offer', 'itemOffered' => ['@id' => $canonical . '#service'], 'price' => '0', 'priceCurrency' => 'RUB', 'description' => 'Предварительная заявка на бесплатный поиск — без фиксированной стоимости экспертного отчёта', 'url' => $canonical . '#contact'],
    ['@type' => ['LegalService', 'Organization'], '@id' => $canonical . '#organization', 'name' => 'LIREATE', 'url' => $site_origin . '/', 'telephone' => '+7-960-048-49-57', 'sameAs' => [$lireate_telegram, $lireate_whatsapp, $lireate_max]],
    ['@type' => 'BreadcrumbList', 'itemListElement' => lireate_breadcrumb_schema_items($site_origin, 'Проверка товарного знака онлайн', $canonical)],
    ['@type' => 'FAQPage', 'mainEntity' => array_map(static function ($pair) {
      return ['@type' => 'Question', 'name' => $pair[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $pair[1]]];
    }, $faq_entities)],
  ],
];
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
  <link rel="stylesheet" href="/template/css/lireate-service-mobile-bar.css?v=20261111svc1" /><!-- lireate_design_service_mobile_bar_css_v1 -->
  <link rel="preload" href="<?php echo lireate_service_asset_href('assets/fonts/inter/inter-cyrillic.woff2', $lx_service_asset_dir); ?>" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/findtz-inter-font.css', $lx_service_asset_dir); ?>?v=20261225-poisk1">
  <script type="application/ld+json"><?php echo json_encode($schema_graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-light-v4.css', $lx_service_asset_dir); ?>"><!-- lireate_light_v4 -->
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/findtz-topnav-center.css', $lx_service_asset_dir); ?>?v=20261225-poisk1">
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/findtz-sidebar-no-collapse-v1.css', $lx_service_asset_dir); ?>?v=20261225-poisk1">
  <link rel="stylesheet" href="/template/css/lireate-six-services-photo-v4.css?v=20261128-hcv2"><!-- lireate_findtz_photo_v4_hero -->
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/findtz-inter-family-v1.css', $lx_service_asset_dir); ?>?v=20261225-poisk1">
  <?php lireate_sitewide_sidebar_v7_head(); ?>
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
<body class="lsv7-managed lsv7-sidebar-present lireate-svc-body lireate-theme-light-v4 lireate-findtz-topnav-center lireate-findtz-inter-v1 lireate-svc-topnav-center lx-photo-v4">
<?php lireate_sitewide_sidebar_v7_render(); ?>
<div class="lx-bg-glow" aria-hidden="true"></div>
<div class="lx-nav-shell">
  <header class="lx-nav-pill" role="banner">
    <a class="lx-logo" href="/">LIREATE</a>
    <nav class="lx-nav-links" aria-label="Разделы страницы">
      <a href="#online">Онлайн</a>
      <a href="#fips">ФИПС</a>
      <a href="#mktu">МКТУ</a>
      <a href="#scope">Что проверяем</a>
      <a href="#expert">Экспертиза</a>
      <a href="#compare-self">Сравнение</a>
      <a href="#steps">Заявка</a>
      <a href="#faq">FAQ</a>
      <a href="#contact">Контакт</a>
    </nav>
    <a class="lx-btn lx-btn-primary" href="#contact">Бесплатная заявка</a>
  </header>
</div>

<main id="primary" class="lireate-svc-page poisk-tovarnyh-znakov-page" role="main" tabindex="-1">

<section class="lx-hero" id="top">
  <div class="lx-hero-mascot-slot" data-lx-mascot="search"></div>
  <div class="lx-photo-v4-copy">
    <p class="lx-eyebrow">LIREATE · товарные знаки · открытый реестр</p>
    <h1>Проверка товарного знака онлайн</h1>
    <p class="lx-hero-lead"><strong>Проверка товарного знака</strong> начинается с бесплатного самостоятельного поиска по реестру Роспатента на ФИПС и при необходимости — с предварительной заявки в LIREATE. Это не замена экспертизы: для отчёта о сходстве и рисках отказа закажите <a href="/findtz/">экспертную проверку товарного знака</a> на отдельной странице.</p>
    <div class="lx-tags"><span>ФИПС</span><span>бесплатно</span><span>реестр ТЗ</span><span>предварительно</span></div>
    <div class="lx-hero-cta lx-findtz-messenger-cta" aria-label="Связаться с Лирейт">
      <a class="lx-btn lx-btn-primary" href="#contact">Оставить заявку на поиск</a>
      <a class="lx-btn lx-findtz-messenger-btn lx-findtz-messenger-btn--wa" id="hero-whatsapp" href="<?php echo htmlspecialchars($lireate_whatsapp, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-ym-goal="perehod_v_messendzher" aria-label="Написать в WhatsApp">
        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2C6.5 2 2 6.2 2 11.4c0 1.9.5 3.7 1.5 5.3L2 22l5.6-1.5c1.5.8 3.2 1.3 4.9 1.3 5.5 0 10-4.2 10-9.4S17.5 2 12 2zm5.8 13.5c-.2.6-1.2 1.1-1.7 1.1-.4 0-1.1.2-3.6-.9-3-1.3-5-4.4-5.1-4.6-.2-.3-1.2-1.6-1.2-3.1 0-1.5.8-2.2 1.1-2.5.3-.3.6-.4.8-.4.2 0 .4 0 .6.1.2 0 .4.2.5.5.2.5.6 1.7.7 1.8.1.1.1.3 0 .4 0 .1-.1.2-.2.3l-.3.3c-.1.1-.2.2-.1.4.1.2.5 1 1.1 1.6.8.7 1.5 1 1.7 1.1.2.1.3 0 .4-.1l.6-.7c.1-.2.3-.2.5-.1.8.3 2.8 1.3 3.2 1.5.3.2.5.3.6.4.1.2.1.7-.1 1.3z"/></svg>
        <span>WhatsApp</span>
      </a>
      <a class="lx-btn lx-findtz-messenger-btn lx-findtz-messenger-btn--max" id="hero-max" href="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-ym-goal="perehod_v_messendzher" aria-label="Написать в MAX">
        <svg viewBox="0 0 100 100" aria-hidden="true" focusable="false"><path fill="currentColor" d="M50.76 0.26c27.54 0 49.13 22.34 49.13 49.89S77.61 99.49 51.02 99.49c-9.44 0-14.01-1.33-21.37-6.54-.51-.36-1.2-.27-1.63.19-5.66 6.04-20.17 10.28-20.83 2.03 0-14.39-7.19-23.73-7.19-45.3C0 21.55 23.22 0.26 50.76 0.26zm.77 24.55c-13.06-.69-23.26 8.39-25.51 22.57-1.86 11.75 1.44 26.07 4.27 26.79 1.2.31 4.08-1.88 6.18-3.86.39-.37 1-.44 1.46-.15 3.27 2 6.97 3.5 11.05 3.71 13.41.7 25.3-9.8 26.01-23.21.7-13.41-10.02-25.14-23.43-25.84z"/></svg>
        <span>MAX</span>
      </a>
      <a class="lx-btn lx-findtz-messenger-btn lx-findtz-messenger-btn--tg" id="hero-telegram" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-ym-goal="perehod_v_telegramm" aria-label="Написать в Telegram">
        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M9.78 18.65l.28-4.23 7.68-6.92c.34-.31-.07-.46-.52-.19L7.74 13.3 3.64 12c-.88-.25-.89-.86.2-1.3l15.97-6.16c.73-.33 1.43.18 1.15 1.3l-2.72 12.81c-.19.91-.74 1.13-1.5.71L12.6 16.3l-1.99 1.93c-.23.23-.42.42-.83.42z"/></svg>
        <span>Telegram</span>
      </a>
    </div>
  </div>
  <aside class="lx-photo-v4-expert-stack" aria-label="Команда Лирейт">
    <article class="lx-photo-v4-expert-card lx-photo-v4-expert-card--photo-only">
      <div class="lx-photo-v4-expert-media lx-photo-v4-expert-media--findtz" data-photo="findtz-hero">
        <picture>
          <source type="image/webp" srcset="/template/images/findtz/findtz-hero.webp?v=20261225-poisk1">
          <img src="/template/images/findtz/findtz-hero.jpg?v=20261225-poisk1" alt="Специалист LIREATE — проверка товарного знака" width="1200" height="1800" loading="eager" decoding="async" fetchpriority="high">
        </picture>
        <div class="lx-photo-v4-expert-caption">
          <span class="lx-photo-v4-expert-caption-kicker">LIREATE / ПОИСК ПО РЕЕСТРУ</span>
          <p class="lx-photo-v4-expert-caption-lead">Сначала — открытый реестр, затем — экспертный отчёт при необходимости</p>
        </div>
      </div>
    </article>
  </aside>
  <div class="lx-hero-mini lx-hero-mini--after-photo">
    <div class="lx-mini-stat"><strong class="lx-stat-value">0 ₽</strong><span>открытый поиск ФИПС</span></div>
    <div class="lx-mini-stat"><strong class="lx-stat-value">заявка</strong><span>предварительный разбор</span></div>
    <div class="lx-mini-stat"><strong class="lx-stat-value"><a href="/findtz/">/findtz/</a></strong><span>экспертная проверка</span></div>
  </div>
</section>

<div class="lx-glass lx-glass-anim lx-photo-v4-summary" aria-label="Маршрут проверки">
  <div class="lx-panel-head"><span>Проверка · ориентиры</span><span class="lx-live">онлайн</span></div>
  <ul class="lx-feed">
    <li>Поиск слова или логотипа в реестре на ФИПС</li>
    <li>Оценка: есть ли похожие знаки в ваших классах</li>
    <li>Заявка в LIREATE на предварительный комментарий</li>
    <li>При рисках — <a href="/findtz/">экспертная проверка</a> с отчётом</li>
  </ul>
  <div class="lx-route" role="img" aria-label="Маршрут проверки">
    <ol class="lx-route-steps">
      <li><span class="lx-route-node">ФИПС</span><span class="lx-route-label">самостоятельно</span></li>
      <li><span class="lx-route-node">Заявка</span><span class="lx-route-label">LIREATE</span></li>
      <li><span class="lx-route-node lx-route-node--wide">Вывод</span><span class="lx-route-label">ориентир</span></li>
      <li><span class="lx-route-node">ТЗ</span><span class="lx-route-label">регистрация</span></li>
    </ol>
  </div>
</div>

<section class="lx-section lx-reveal" id="online">
  <span class="lx-section-label">Онлайн</span>
  <h2>Проверка товарного знака онлайн: что доступно бесплатно</h2>
  <p>Запрос «проверка товарного знака онлайн» обычно означает быстрый ответ: можно ли использовать название или логотип, не нарушая чужие права. Государство публикует открытые сведения о заявках и свидетельствах — ими можно пользоваться бесплатно. LIREATE не конкурирует с этим этапом: мы подсказываем, как искать корректно, и принимаем заявку на предварительный комментарий без обязательства заказывать платные услуги.</p>
  <p>Бесплатный формат здесь — это не «магическая кнопка», которая заменяет патентного поверенного. Это стартовая линия: вы видите совпадения в доступном реестре, понимаете масштаб совпадений, а мы при необходимости уточняем, стоит ли углубляться. Если нужен структурированный отчёт с аргументами под ст. 1483 ГК РФ и сопоставлением однородности товаров — переходите на страницу <a href="/findtz/"><strong>экспертной проверки товарного знака</strong></a>: там другой объём работы и смета по договору.</p>
  <p>Пользователи часто ищут «бесплатная проверка товарного знака», «поиск товарных знаков по названию» или «товарный знак проверка онлайн». Смысл один: не тратить десятки тысяч рублей на пошлины и сопровождение, пока не ясно, что обозначение вообще имеет шанс пройти экспертизу. Мы разделяем этот запрос и коммерческую услугу глубокого поиска: на /findtz/ вы платите за аналитику и ответственность исполнителя, здесь — получаете инструкции и канал для первичного обращения без оплаты отчёта.</p>
  <p>Онлайн-проверка не привязана к конкретному городу: реестр Роспатента общий для РФ. Если вы планируете также охрану в других странах, открытый поиск по РФ не заменит международные базы — такие задачи обсуждаются отдельно в рамках регистрации или расширенной проверки, а не в бесплатной заявке на этой странице.</p>
  <p>Сохраняйте скриншоты выдачи ФИПС с датой: они пригодятся при разговоре со специалистом и при сравнении ситуации через несколько недель, когда в реестр попадут новые заявки конкурентов.</p>
  <div class="lx-card-grid">
    <article class="lx-card"><h3>Словесное название</h3><p>Проверка бренда, слогана, части комбинированного знака по тексту в реестре.</p></article>
    <article class="lx-card"><h3>Логотип</h3><p>Ориентир по изобразительным и комбинированным обозначениям; глубокий графический анализ — в платной проверке.</p></article>
    <article class="lx-card"><h3>Маркетплейсы и стартап</h3><p>Перед выходом на WB, Ozon или в рекламу — снизить шанс столкнуться с чужим знаком в классе товаров.</p></article>
  </div>
</section>

<section class="lx-section lx-reveal" id="fips">
  <span class="lx-section-label">ФИПС</span>
  <h2>Как проверить товарный знак самостоятельно на ФИПС</h2>
  <p>Федеральный институт промышленной собственности (ФИПС) ведёт открытый реестр товарных знаков и знаков обслуживания Российской Федерации. На портале fips.ru в разделе «Открытые реестры» доступен поиск по словесным элементам, номеру заявки или свидетельства, правообладателю и классам МКТУ. Это основной инструмент бесплатной проверки для предпринимателя.</p>
  <ol class="lx-checklist">
    <li>Зафиксируйте точное написание бренда (кириллица/латиница, пробелы, цифры).</li>
    <li>Откройте поиск по товарным знакам и введите слово или ключевую часть обозначения.</li>
    <li>Отфильтруйте результаты по статусу (действующий, заявка) и классам МКТУ ваших товаров.</li>
    <li>Сохраните номера совпадений — они пригодятся в заявке LIREATE или при экспертной проверке.</li>
  </ol>
  <p>Поиск товарного знака по названию показывает документы, где встречается строка, но не объясняет, сочтёт ли экспертиза Роспатента знаки сходными до степени смешения. Фонетика, смысл, доминирующий элемент комбинированного знака и перечень однородных товаров остаются за рамками простого списка выдачи. Подробная инструкция для самостоятельной работы — в материале <a href="/rospatent-fips-proverit-tovarnyy-znak-onlayn-besplatno/">как проверить знак в открытом реестре Роспатента</a>.</p>
  <p>Если в выдаче много совпадений или обозначение описывает товар («супер-кофе», «быстрый ремонт»), бесплатный онлайн-поиск всё равно полезен: он показывает, что конкуренция за сходные слова уже есть. Дальше разумно заказать экспертную проверку, а не полагаться на интуицию.</p>
  <h3>Типичные ошибки при самостоятельном поиске</h3>
  <p>Первая ошибка — проверять только точное совпадение букв в одном классе МКТУ, игнорируя смежные классы и сходные категории товаров. Вторая — не смотреть заявки со статусом «формальная экспертиза» или «экспертиза по существу»: они ещё не свидетельства, но могут стать препятствием. Третья — полагаться на поиск в интернете и маркетплейсах вместо реестра: отсутствие карточки на Ozon не означает отсутствие регистрации у конкурента.</p>
  <p>Четвёртая ошибка — смешивать проверку домена и проверку товарного знака. Домен в зоне .ru может быть свободен, а слово — охраняемо в классе 35 или 9. Пятая — откладывать поиск до печати тиража упаковки: чем раньше вы смотрите реестр, тем дешевле исправить название.</p>
</section>

<section class="lx-section lx-reveal" id="mktu">
  <span class="lx-section-label">МКТУ</span>
  <h2>Поиск товарного знака по названию и классам МКТУ</h2>
  <p>Товарный знак охраняется в отношении указанных в свидетельстве товаров и услуг, сгруппированных по классам Международной классификации (МКТУ). Поиск «по названию» без классов даёт шум: одно слово может быть зарегистрировано на мебель (класс 20) и не мешать вам в софте (класс 9), если перечни не однородны — но экспертиза может сочтеть иначе при близком сегменте.</p>
  <p>Перед ФИПС соберите список реальных товаров и услуг ближайших двух лет: что продаёте сейчас и что планируете. Сопоставьте с классами через справочник <a href="/mktu/">МКТУ</a> на сайте LIREATE или официальные пояснения Роспатента. В заявке на бесплатный поиск укажите предполагаемые классы — специалисту проще прокомментировать результаты.</p>
  <p>Патентный поиск товарного знака в узком смысле — это не изобретения, а знаки обслуживания и товарные знаки. Не путайте с поиском по патентам на технические решения: другой реестр, другие правила. Если вы производитель и хотите защитить и имя, и устройство, процедуры разные; на этой странице речь только о знаке.</p>
  <p>Поиск зарегистрированных товарных знаков по названию в открытом реестре покажет правообладателя. Это важно при due diligence сделки: покупка бизнеса без проверки бренда может привести к требованиям от третьих лиц. Бесплатный этап не заменяет юридический аудит сделки, но отсекает очевидные конфликты.</p>
</section>

<section class="lx-section lx-reveal" id="scope">
  <span class="lx-section-label">Объём</span>
  <h2>Что проверяем в предварительной заявке: таблица</h2>
  <p>Ниже — сравнение этапов. Предварительная заявка на этой странице не дублирует услугу /findtz/: там полноценный поиск с отчётом по смете.</p>
  <div class="lx-table-wrap lx-table-wrap--stack" role="region" aria-label="Что проверяем, где и что вы получаете" tabindex="0">
  <table class="lx-table lx-fee-table" aria-label="Что проверяем, где и что вы получаете">
    <thead>
      <tr>
        <th scope="col">Что проверяем</th>
        <th scope="col">Где / как</th>
        <th scope="col">Что вы получаете</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td data-label="Что проверяем">Словесное обозначение, транслитерация</td>
        <td data-label="Где / как">Открытый реестр Роспатента на ФИПС (самостоятельно)</td>
        <td data-label="Что вы получаете">Список совпадений в интерфейсе ФИПС, бесплатно</td>
      </tr>
      <tr>
        <td data-label="Что проверяем">Изобразительный или комбинированный знак</td>
        <td data-label="Где / как">ФИПС (классификация / текстовые элементы) + заявка LIREATE</td>
        <td data-label="Что вы получаете">Ориентир по виду знака; детальный разбор — по <a href="/findtz/">экспертной проверке</a></td>
      </tr>
      <tr>
        <td data-label="Что проверяем">Классы МКТУ и однородность товаров</td>
        <td data-label="Где / как">Бриф в заявке + реестр по классам</td>
        <td data-label="Что вы получаете">Предварительный комментарий специалиста без гарантии исхода</td>
      </tr>
      <tr>
        <td data-label="Что проверяем">Сходство до степени смешения, ст. 1483 ГК РФ</td>
        <td data-label="Где / как">Услуга <a href="/findtz/">проверки товарного знака</a> (платно по смете)</td>
        <td data-label="Что вы получаете">Письменный отчёт, рекомендации по подаче или доработке</td>
      </tr>
      <tr>
        <td data-label="Что проверяем">Готовность к подаче заявки в Роспатент</td>
        <td data-label="Где / как"><a href="/registraciya_tovarnogo_znaka/">Регистрация товарного знака</a> после проверки</td>
        <td data-label="Что вы получаете">Сопровождение подачи; решение принимает Роспатент</td>
      </tr>
    </tbody>
  </table>
  </div>
  <p>Мы не обещаем, что предварительный комментарий найдёт все знаки в мире или заменит платные поиски ФИПС. Дата среза реестра всегда актуальна только на момент запроса: новые заявки публикуются ежедневно.</p>
  <p>Колонка «что вы получаете» намеренно честная: бесплатный путь даёт ориентир, а не юридическую гарантию. Если вам нужен документ для инвестора или франчайзи с перечнем найденных знаков и текстом рисков — это уже формат отчёта на <a href="/findtz/">экспертной проверке</a>, где объём и цена фиксируются в договоре, а не на лендинге.</p>
</section>

<section class="lx-section lx-reveal" id="expert">
  <span class="lx-section-label">Экспертиза</span>
  <h2>Чем бесплатный поиск отличается от проверки на /findtz/</h2>
  <p>На <a href="/findtz/">странице экспертной проверки товарного знака</a> LIREATE собирает бриф, ищет тождественные и сходные обозначения в релевантных классах, оценивает риски отказа и фиксирует выводы в отчёте. Это платная услуга: вознаграждение определяется сметой, госпошлины будущей заявки в неё не входят.</p>
  <p>Текущая страница /poisk_tovarnyh_znakov/ — про самообслуживание и бесплатную предварительную заявку. Вы не покупаете отчёт автоматически. Если после ФИПС остаются вопросы («похоже, но не тождество», «другой класс, но тот же сегмент»), именно экспертная проверка снимает неопределённость перед уплатой пошлин.</p>
  <p>Платная проверка товарного знака в LIREATE включает сопоставление с практикой Роспатента: мы отделяем формальные риски от оценочных. В бесплатной заявке мы не дублируем этот объём письменно — иначе услуга /findtz/ потеряла бы смысл. Обе страницы дополняют друг друга в воронке: сначала самостоятельно и бесплатно, затем экспертно по договору.</p>
  <p>Запрос «платная проверка товарного знака» часто ведёт на /findtz/. Запрос «бесплатная проверка» — сюда. Мы не смешиваем URL, чтобы не путать ожидания и не обещать отчёт без оплаты работы специалиста.</p>
  <div class="lx-price-grid">
    <div class="lx-price-card"><strong>Здесь</strong><span>онлайн + заявка 0 ₽ за открытый поиск ФИПС</span></div>
    <div class="lx-price-card"><strong><a href="/findtz/">/findtz/</a></strong><span>экспертный поиск и отчёт — по смете после брифа</span></div>
    <div class="lx-price-card"><strong>Роспатент</strong><span>госэкспертиза только после подачи заявки</span></div>
  </div>
</section>

<section class="lx-section lx-reveal" id="when">
  <span class="lx-section-label">Сценарии</span>
  <h2>Когда имеет смысл бесплатная проверка, а когда — экспертная</h2>
  <p>Бесплатная проверка товарного знака уместна на раннем этапе: вы выбираете из нескольких названий, готовите MVP продукта или проверяете идею перед договором с дизайнером. Достаточно открытого реестра и короткой заявки, если совпадений нет или они явно далеки по классу и смыслу.</p>
  <p>Экспертная проверка на /findtz/ нужна, когда ставки высокие: инвестиции в упаковку и рекламу, выход на федеральный рынок, спор с конкурентом, комбинированный знак с графикой. Также — если ФИПС показал сходные действующие свидетельства в ваших классах МКТУ.</p>
  <p>Для ИП, ООО и физлиц правила поиска одинаковы; меняется только заявитель при будущей регистрации (ст. 1492 ГК РФ). На маркетплейсах внутренние правила площадки не заменяют реестр Роспатента, но конфликт с охраняемым знаком может привести к блокировке карточек — поэтому поиск до запуска ассортимента окупается временем.</p>
  <p>Проверка на уникальность в бытовом смысле — это не математическая «единственность в мире», а отсутствие препятствующих знаков в релевантных классах. Два бренда могут сосуществовать, если перечни товаров не пересекаются по однородности. Бесплатный поиск помогает увидеть явные пересечения; тонкая грань однородности — тема экспертной проверки.</p>
  <p>Если вы копируете успешный бренд конкурента с лёгкой вариацией, реестр почти наверняка покажет исходный знак. Самостоятельная проверка в таких случаях экономит время: вы сразу видите, что вариант «+» или «Pro» не делает знак автоматически безопасным.</p>
</section>

<section class="lx-section lx-reveal" id="steps">
  <span class="lx-section-label">Заявка</span>
  <h2>Как оформить заявку на бесплатный поиск в LIREATE</h2>
  <p>После самостоятельного просмотра ФИПС заполните форму внизу страницы: имя и телефон, согласие на обработку персональных данных. В комментарии к разговору сообщите слово или опишите логотип, классы МКТУ и ссылку на найденные знаки, если они есть. Тема заявки — бесплатный поиск по товарному знаку.</p>
  <div class="lx-steps-walk" data-lx-steps-walk>
    <div class="lx-steps-walk-mascot-slot" aria-hidden="true"></div>
    <ol class="lx-steps-walk-list">
      <li class="lx-steps-walk-step"><span class="lx-card-num">01</span><h3>Поиск на ФИПС</h3><p><strong>самостоятельно.</strong> Зафиксируйте обозначение и классы товаров.</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">02</span><h3>Заявка на сайте</h3><p><strong>бесплатно.</strong> Предварительный запрос без оплаты отчёта.</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">03</span><h3>Решение о глубине</h3><p><strong>по ситуации.</strong> Подача, доработка знака или <a href="/findtz/">экспертная проверка</a>.</p></li>
    </ol>
  </div>
  <p>Ответ на заявку не является офертой на регистрацию и не гарантирует регистрацию в Роспатенте. Мы можем рекомендовать отложить подачу или изменить перечень товаров — без давления заказать платные услуги.</p>
  <p>Форма отправляет данные на /mail.php — тот же канал, что и другие услуги LIREATE. Укажите рабочий телефон: мы перезваниваем, а не только пишем в мессенджер. Если удобнее обсудить в Telegram или WhatsApp, воспользуйтесь кнопками в шапке hero — это параллельный канал, не замена формы для учёта заявки.</p>
  <p>К заявке можно приложить скриншот выдачи ФИПС или номер свидетельства, которое вас беспокоит. Чем точнее входные данные, тем полезнее предварительный комментарий. Логотип в переписке опишите словами или пришлите файл в мессенджере после звонка — в бесплатной форме на сайте поле для файла не требуется.</p>
</section>

<section class="lx-section lx-reveal" id="limits">
  <span class="lx-section-label">Ограничения</span>
  <h2>Ограничения онлайн-проверки и открытого реестра</h2>
  <div class="lx-risk-grid">
    <div class="lx-risk-item"><h3>Не все базы в одном окне</h3><p>Фирменные наименования, домены и зарубежные реестры требуют отдельного анализа.</p></div>
    <div class="lx-risk-item"><h3>Сходство ≠ совпадение строки</h3><p>Экспертиза учитывает звучание, смысл и графику — не только буквы.</p></div>
    <div class="lx-risk-item"><h3>Дата среза</h3><p>Новые заявки публикуются после вашего поиска; повторите проверку ближе к подаче.</p></div>
    <div class="lx-risk-item"><h3>Описательность</h3><p>Прямое указание на товар может ограничить охрану даже без конфликта в реестре.</p></div>
  </div>
  <p>Предварительный поиск не заменяет консультацию при споре с правообладателем. Если вы получили претензию, смотрите услуги по защите прав и возражениям — они не входят в бесплатную заявку на поиск.</p>
  <p>Изобразительные товарные знаки в открытом поиске сложнее: визуальное сходство не всегда находится по одному ключевому слову. Поиск изобразительных товарных знаков в профессиональном формате включает классификацию и анализ сильных элементов — это снова зона /findtz/, а не бесплатной кнопки.</p>
  <p>«Не нашёл в ФИПС» не означает безопасность: экспертиза может учесть транслитерацию, перевод, разбивку слова на части, известность чужого обозначения. Мы проговариваем эти ограничения, чтобы бесплатная проверка не создавала ложное чувство безнаказанности.</p>
</section>

<section class="lx-section lx-reveal" id="next">
  <span class="lx-section-label">Дальше</span>
  <h2>Следующие шаги после проверки товарного знака</h2>
  <p>Если риски приемлемы, подготовьте заявку в Роспатент: обозначение, классы МКТУ, перечень товаров и услуг, пошлины. Можно подать самостоятельно или поручить LIREATE — см. <a href="/registraciya_tovarnogo_znaka/">регистрация товарного знака</a>. Если риски высоки, сначала доработайте бренд или закажите <a href="/findtz/">экспертную проверку</a> с письменным отчётом.</p>
  <p>Действующий знак нужно продлевать до истечения срока охраны — иначе права прекратятся. Уже зарегистрированным брендам актуально <a href="/prodlenie_tovarnogo_znaka/">продление товарного знака</a>. Для оценки классов по ассортименту используйте справочник <a href="/mktu/">МКТУ</a> на сайте.</p>
  <h3>Госпошлины и момент проверки</h3>
  <p>Государственные пошлины за подачу заявки и экспертизу по существу уплачиваются при подаче; при отказе по основаниям, связанным с отсутствием охраноспособности или сходством, деньги в бюджет, как правило, не возвращаются. Поэтому логика «сначала проверка, потом пошлины» выгодна даже при уверенности в бренде. Бесплатный онлайн-поиск — нулевая стоимость входа; экспертная проверка — осознанная инвестиция перед пошлинами; регистрация под ключ — следующий этап с отдельным договором.</p>
  <p>Если проверка показала, что название занято, варианты не сводятся к «добавить точку». Иногда помогает сузить перечень товаров, иногда — изменить доминирующий элемент логотипа, иногда — выбрать новое имя. LIREATE не навязывает регистрацию любой ценой: в предварительном разговоре можно услышать рекомендацию не подавать заявку — это нормальный исход честной проверки.</p>
  <p>Для команд с несколькими брендами имеет смысл проверять линейку последовательно: мастер-бренд, суббренды, названия коллекций. Один бесплатный запрос — одно обозначение или связанная группа; при серии названий лучше сразу перейти на <a href="/findtz/">экспертную проверку</a> с единым брифом, чтобы не дробить анализ.</p>
</section>

<section class="lx-section lx-reveal" id="compare-self">
  <span class="lx-section-label">Сравнение</span>
  <h2>Самостоятельная проверка и сопровождение LIREATE</h2>
  <p>Многие клиенты начинают с вечернего поиска на ФИПС и утром присылают нам номера знаков из выдачи. Такой сценарий экономит время консультации: мы не тратим первые минуты на объяснение, куда нажать на портале, а обсуждаем смысл найденного. Если вы ни разу не открывали реестр, всё равно можно оставить заявку — мы кратко подскажем шаги по телефону, но основная инструкция собрана на этой странице и в статье про ФИПС.</p>
  <p>Сопровождение LIREATE на этапе бесплатного поиска — это не конкуренция с государственным сервисом, а надстройка для тех, кому нужен человеческий ответ после цифр в таблице. Юристы и маркетологи используют страницу как единую точку входа для коллег: отправить ссылку на /poisk_tovarnyh_znakov/ проще, чем объяснять разницу между URL проверки и регистрации.</p>
  <p>Когда проект созревает, клиенты переходят на платные услуги в том же кабинете коммуникации: тот же телефон, те же мессенджеры, другой договор. Мы не смешиваем бесплатный и платный объём в одной накладной без вашего согласия.</p>
</section>

<?php include __DIR__ . '/blocks/lireate-reviews.inc.php'; ?>

<section class="lx-section lx-reveal" id="faq">
  <span class="lx-section-label">FAQ</span>
  <h2>Вопросы о бесплатной проверке товарного знака</h2>
<?php foreach ($faq_entities as $faq_pair) : ?>
  <details class="lx-faq"><summary><?php echo htmlspecialchars($faq_pair[0], ENT_QUOTES, 'UTF-8'); ?></summary><div><?php echo $faq_pair[1]; ?></div></details>
<?php endforeach; ?>
</section>

<?php include __DIR__ . '/blocks/lireate-vk-cases.inc.php'; ?>
<?php
$lx_lead_topic = 'Бесплатный поиск товарного знака — заявка с сайта';
$lx_lead_tomail = 'Бесплатный поиск ТЗ — poisk_tovarnyh_znakov';
$lx_lead_consent_form = 'lx-poisk-tz';
$lx_lead_submit_label = 'Получить консультацию';
include __DIR__ . '/blocks/lireate-contact-section.inc.php';
?>

<section class="lx-section lx-reveal" id="related">
  <span class="lx-section-label">LIREATE</span>
  <h2>Смежные услуги</h2>
  <div class="lx-related-grid">
    <a class="lx-related-card lx-related-card--accent" href="/findtz/"><span class="lx-related-card-type">Платно</span><strong>Экспертная проверка товарного знака (/findtz/)</strong></a>
    <a class="lx-related-card" href="/registraciya_tovarnogo_znaka/"><span class="lx-related-card-type">Услуга</span><strong>Регистрация товарного знака</strong></a>
    <a class="lx-related-card" href="/rospatent-fips-proverit-tovarnyy-znak-onlayn-besplatno/"><span class="lx-related-card-type">Статья</span><strong>Проверить знак на ФИПС самостоятельно</strong></a>
    <a class="lx-related-card" href="/prodlenie_tovarnogo_znaka/"><span class="lx-related-card-type">Услуга</span><strong>Продление товарного знака</strong></a>
    <a class="lx-related-card" href="/mktu/"><span class="lx-related-card-type">Справочник</span><strong>Классы МКТУ</strong></a>
    <a class="lx-related-card" href="/contacts/"><span class="lx-related-card-type">Контакты</span><strong>Телефон и офис</strong></a>
  </div>
</section>

</main>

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
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-carousel.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-steps-walk.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-mascot.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-service-extras.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-reviews.js', $lx_service_asset_dir); ?>"></script>
<?php include __DIR__ . '/lireate-lead-scripts.inc.php'; ?>
<?php include dirname(__DIR__) . '/_shared/lireate-metrika.inc.php'; ?>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-metrika-goals.js', $lx_service_asset_dir); ?>"></script>
  <script defer src="/template/js/lireate-service-metrika-goals.js?v=20261111svc3"></script><!-- lireate_design_service_mobile_bar_js_v1 -->
  <script defer src="/template/js/lireate-service-mobile-bar.js?v=20261111svc3"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-light-v4.js', $lx_service_asset_dir); ?>"></script><!-- lireate_light_v4 -->
  <script defer src="/template/js/lireate-six-services-photo-v4.js?v=20261128-hcv2"></script><!-- lireate_findtz_photo_v4_hero -->
</body>
</html>
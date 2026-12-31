<?php
header('Content-Type: text/html; charset=utf-8');
$path = '/prodlenie_tovarnogo_znaka/';
$host = isset($_SERVER['HTTP_HOST']) ? preg_replace('/[^a-zA-Z0-9.\-:]/', '', $_SERVER['HTTP_HOST']) : '';
$site_root = ($host !== '' ? 'https://' . $host : '');
$canonical = $site_root . $path;
$seo_title = 'Продление товарного знака в Роспатенте — LIREATE';
$seo_description = 'Продление товарного знака в Роспатенте: сроки по ст. 1491 ГК РФ, подготовка заявления и сопровождение подачи. Онлайн-подача и риски пропуска дедлайна. LIREATE.';
$og_description = 'Продлим срок охраны товарного знака: сверим дедлайн по реестру, подготовим заявление и сопроводим подачу в Роспатенте.';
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
$faq_entities = [
  ['Какой срок действия товарного знака?', 'По ст. 1491 ГК РФ — 10 лет с даты подачи заявки; продление возможно неограниченно при уплате пошлин.'],
  ['Когда подавать заявление?', 'В последний год действия права; при пропуске — дополнительные 6 месяцев с пошлиной по п. 2.25 Положения о пошлинах.'],
  ['Сколько стоит продление в Роспатенте?', 'П. 2.22: 22 000 руб. + 2 000 руб. за класс свыше 5 и 500 руб. за позицию свыше 10 в классе. Сверяйте с rospatent.gov.ru.'],
  ['Можно ли продлить онлайн?', 'Да, через портал Роспатента и Госуслуги с корректной оплатой и кодом юридически значимого действия.'],
  ['Что если не продлить вовремя?', 'Исключительное право прекращается; обозначение может занять третье лицо.'],
  ['Гарантируете ли продление?', 'Нет. Решение принимает Роспатент после проверки документов и оплаты.'],
];
$lx_breadcrumb_current = 'Продление товарного знака';
$lx_review_filter_services = ['prodlenie-tovarnogo-znaka', 'registraciya-tovarnogo-znaka-v-kitae'];
$lx_page_updated_iso = '2026-12-25';
$lx_trust_verified = array(
    array(
        'title' => 'ООО «ЛИРЕЙТ»',
        'text' => 'ИНН 1648040894, ОГРН 1151673001578. Документы компании — в разделе /docs/ на сайте.', // pragma: allowlist secret
    ),
    array(
        'title' => 'Патентный поверенный',
        'text_html' => 'Хайретдинов Рустем Афузалович — регистрационный номер 2230 в реестре Роспатента; копия свидетельства — в <a href="/docs/">разделе «Документы»</a>.',
    ),
    array(
        'title' => 'Прозрачная смета',
        'text' => 'Госпошлины и вознаграждение LIREATE показываем отдельными строками; решение о продлении принимает Роспатент.',
    ),
);
$schema_graph = [
  '@context' => 'https://schema.org',
  '@graph' => [
    [
      '@type' => 'Service',
      '@id' => $canonical . '#service',
      'name' => 'Продление товарного знака',
      'url' => $canonical,
      'description' => $seo_description,
      'areaServed' => 'RU',
      'dateModified' => $lx_page_updated_iso,
      'provider' => ['@id' => $canonical . '#organization'],
      'offers' => [
        '@type' => 'Offer',
        'price' => '22000',
        'priceCurrency' => 'RUB',
        'name' => 'Базовая госпошлина за продление (п. 2.22 таблицы Роспатента)',
        'description' => '22 000 ₽ — базовая пошлина; доплаты за классы и позиции и льготный период п. 2.25 — отдельно. Сопровождение LIREATE по смете.',
        'url' => $canonical . '#pricing',
      ],
    ],
    ['@type' => ['LegalService', 'Organization'], '@id' => $canonical . '#organization', 'name' => 'LIREATE', 'url' => $site_root . '/', 'telephone' => '+7-960-048-49-57', 'sameAs' => [$lireate_telegram, $lireate_whatsapp, $lireate_max]],
    ['@type' => 'BreadcrumbList', 'itemListElement' => lireate_breadcrumb_schema_items($site_root, 'Продление товарного знака', $canonical)],
    ['@type' => 'FAQPage', 'mainEntity' => array_map(function ($pair) {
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

</head>
<body class="lsv7-managed lsv7-sidebar-present lireate-svc-body lireate-theme-light-v4 lireate-svc-topnav-center">
<?php lireate_sitewide_sidebar_v7_render(); ?>
<div class="lx-bg-glow" aria-hidden="true"></div>
<div class="lx-nav-shell">
  <header class="lx-nav-pill" role="banner">
    <a class="lx-logo" href="/">LIREATE</a>
    <nav class="lx-nav-links" aria-label="Разделы страницы">
      <a href="#when">Когда нужна</a>
      <a href="#program">Этапы</a>
      <a href="#pricing">Стоимость</a>
      <a href="#reviews">Отзывы</a>
      <a href="#faq">FAQ</a>
      <a href="#contact">Заявка</a>
    </nav>
    <a class="lx-btn lx-btn-primary" href="#contact">Консультация</a>
  </header>
</div>

<main id="primary" class="lireate-svc-page prodlenie-tovarnogo-znaka-page" role="main" tabindex="-1">

<section class="lx-hero" id="top">
  <div class="lx-hero-mascot-slot" data-lx-mascot="renewal"></div>
  <div>
    <p class="lx-eyebrow">LIREATE · товарные знаки · продление</p>
    <h1>Продление товарного знака в Роспатенте</h1>
    <p class="lx-hero-lead">Сверяем дедлайн по реестру, считаем пошлины и сопровождаем подачу — без гарантий решения Роспатента.</p>
    <div class="lx-tags"><span>ст. 1491 ГК РФ</span><span>п. 2.22</span><span>ФИПС</span></div>
    <div class="lx-hero-cta">
      <a class="lx-btn lx-btn-primary" href="#contact">Оставить заявку</a>
      <a class="lx-btn lx-btn-ghost lx-btn--with-icon" id="hero-telegram" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="telegram"><span>Написать в Telegram</span></a>
      <a class="lx-btn lx-btn-ghost lx-btn--with-icon" id="hero-max" href="<?php echo htmlspecialchars(defined('LIREATE_MAX_CHANNEL_URL') ? LIREATE_MAX_CHANNEL_URL : 'https://max.ru/channel_lireate', ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max"><span>Написать в Max</span></a>
    </div>
    <div class="lx-hero-mini">
      <div class="lx-mini-stat"><strong class="lx-stat-value" data-lx-count-end="10" data-lx-count-suffix=" лет">10 лет</strong><span>каждое продление</span></div>
      <div class="lx-mini-stat"><strong class="lx-stat-value">12 мес.</strong><span>окно подачи в последний год</span></div>
      <div class="lx-mini-stat"><strong class="lx-stat-value">+6 мес.</strong><span>льготный период с ходатайством</span></div>
    </div>
  </div>
  <div class="lx-glass lx-glass-anim" aria-label="Календарь продления">
    <div class="lx-panel-head"><span>Календарь · ориентиры</span><span class="lx-live">Роспатент</span></div>
    <div class="lx-kpi-row">
      <div class="lx-kpi"><b class="lx-stat-value">п. 2.22</b><small>базовая пошлина 22 000 ₽</small></div>
      <div class="lx-kpi"><b class="lx-stat-value">п. 2.25</b><small>ходатайство 3 000 ₽</small></div>
      <div class="lx-kpi"><b class="lx-stat-value">онлайн</b><small>подача через портал ведомства</small></div>
    </div>
    <ul class="lx-feed">
      <li>Проверка даты окончания срока в свидетельстве и реестре</li>
      <li>Расчёт пошлин по числу классов МКТУ и позиций перечня</li>
      <li>Подача заявления о продлении в установленные сроки</li>
      <li>Запись о продлении в Госреестр</li>
    </ul>
    <div class="lx-route" role="img" aria-label="Маршрут продления">
      <ol class="lx-route-steps">
        <li><span class="lx-route-node">Срок</span><span class="lx-route-label">календарь</span></li>
        <li><span class="lx-route-node">₽</span><span class="lx-route-label">пошлины</span></li>
        <li><span class="lx-route-node">ФИПС</span><span class="lx-route-label">подача</span></li>
        <li><span class="lx-route-node lx-route-node--wide">Роспатент</span><span class="lx-route-label">решение</span></li>
        <li><span class="lx-route-node">+10</span><span class="lx-route-label">лет охраны</span></li>
      </ol>
    </div>
  </div>
</section>

<section class="lx-section lx-reveal" id="when">
  <span class="lx-section-label">Когда нужна</span>
  <h2>Продление товарного знака: сигналы к действию</h2>
  <div class="lx-carousel" data-lx-carousel tabindex="0" aria-label="Когда продлевать знак">
    <button type="button" class="lx-carousel-prev" aria-label="Предыдущий слайд">‹</button>
    <div class="lx-carousel-viewport">
      <ol class="lx-carousel-track">
        <li class="lx-carousel-slide"><article class="lx-card"><h3>Истекает 10 лет</h3><p>Ст. 1491 ГК РФ; сверка по ФИПС.</p></article></li>
        <li class="lx-carousel-slide"><article class="lx-card"><h3>Портфель брендов</h3><p>Единый календарь дедлайнов.</p></article></li>
        <li class="lx-carousel-slide"><article class="lx-card"><h3>Пропущен последний год</h3><p>6 месяцев и пошлина п. 2.25.</p></article></li>
        <li class="lx-carousel-slide"><article class="lx-card"><h3>Смена правообладателя</h3><p>Сверка реестра и договоров.</p></article></li>
        <li class="lx-carousel-slide"><article class="lx-card"><h3>Экспорт в КНР</h3><p>Отдельно — <a href="/registraciya_tovarnogo_znaka_v_kitae/">регистрация в Китае</a>.</p></article></li>
      </ol>
    </div>
    <button type="button" class="lx-carousel-next" aria-label="Следующий слайд">›</button>
    <div class="lx-carousel-dots"></div>
  </div>
</section>

<section class="lx-section lx-reveal" id="law">
  <span class="lx-section-label">Правовая рамка</span>
  <h2>Сроки продления по ст.&nbsp;1491 ГК РФ</h2>
  <p>Исключительное право на товарный знак действует десять лет с даты подачи заявки в Роспатент и может продлеваться на каждые следующие деся лет без ограничения числа продлений — если соблюдены сроки и формальности (ст.&nbsp;1491 ГК РФ). Последний год действия срока — основное окно для подачи заявления о продлении; пропуск ведёт к прекращению права, если не уложиться в предусмотренный законом льготный период с дополнительной пошлиной.</p>
  <p>На практике сверяют три источника дат: бумажное свидетельство, электронную выписку и открытый реестр ФИПС. Расхождение встречается после смены правообладателя или записей об уступке — до подачи на продление записи в реестре должны соответствовать текущему владельцу.</p>
  <p>Пошлины за продление установлены Положением о пошлинах (ориентир — п.&nbsp;2.22 за базовое продление, п.&nbsp;2.25 при подаче в льготные шесть месяцев после истечения срока). Госпошлины оплачиваются отдельно от вознаграждения патентного поверенного или юриста. Таблица сумм на этой странице — ориентир; актуальные цифры проверяйте в действующей таблице Роспатента.</p>
  <p>После продления в Госреестр вносят запись о новом сроке охраны. Использование знака без продления в период, когда право уже прекращено, создаёт риск претензий со стороны других правообладателей и усложняет повторную подачу той же заявки.</p>
  <p>По ст.&nbsp;1491 ГК РФ заявление о продлении может быть подано в последний год действия исключительного права. Если срок пропущен, закон допускает подачу в течение шести месяцев после дня истечения срока при условии уплаты дополнительной пошлины. Если и этот льготный период истёк, право на товарный знак прекращается — обозначение может свободно использоваться третьими лицами, если они получат собственную охрану.</p>
  <p>Заявление подаёт правообладатель или его представитель. В материалах указывают номер свидетельства и перечень МКТУ из реестра; изменить состав классов при продлении нельзя — продление поддерживает уже зарегистрированную охрану, а не расширяет её. Новые товары и услуги включают отдельной заявкой.</p>
  <p>Госпошлины за продление установлены Положением о пошлинах (ПП РФ от 10.12.2008 №&nbsp;941): п.&nbsp;2.22 — 22&nbsp;000&nbsp;₽ за продление в установленный срок (плюс доплаты за классы свыше пяти и позиции свыше десяти в классе по той же таблице); п.&nbsp;2.25 — дополнительные 3&nbsp;000&nbsp;₽ при подаче в льготные шесть месяцев. Оплата проходит через систему Роспатента с кодом юридически значимого действия; ошибка в реквизитах часто приостанавливает рассмотрение до уточнения.</p>
  <p>Продление не пересматривает существо знака: если обозначение используют в ином виде, чем в свидетельстве, это отдельный риск нарушения, а не основание отказать в продлении. Но если правообладатель в реестре не совпадает с тем, кто платит пошлину, заявление возвращают до исправления записей об уступке или смене наименования.</p>
</section>

<section class="lx-section lx-reveal" id="program">
  <span class="lx-section-label">Как работаем</span>
  <h2>Этапы сопровождения продления</h2>
  <div class="lx-steps-walk" data-lx-steps-walk>
    <div class="lx-steps-walk-mascot-slot" aria-hidden="true"></div>
    <ol class="lx-steps-walk-list">
      <li class="lx-steps-walk-step"><span class="lx-card-num">01</span><h3>Выписка</h3><p><strong>1–3 дня.</strong> Свидетельство, ФИПС, МКТУ.</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">02</span><h3>Пошлины</h3><p><strong>1–2 дня.</strong> П. 2.22 и при необходимости 2.25.</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">03</span><h3>Подача</h3><p><strong>1 день.</strong> Портал Роспатента / Госуслуги.</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">04</span><h3>Реестр</h3><p><strong>по регламенту.</strong> Запись о продлении.</p></li>
    </ol>
  </div>
</section>

<section class="lx-section lx-reveal" id="pricing">
  <span class="lx-section-label">Стоимость</span>
  <h2>Пошлины Роспатента и услуги LIREATE</h2>
  <p>Базовая строка в таблице Роспатента — п. 2.22; разбор сумм и доплат — в статье о <a href="/prodlenie_tovarnogo_znaka_gosposhlina/">госпошлине за продление товарного знака</a>. Ориентир госпошлин за регистрацию нового знака в России (1 класс МКТУ) — 35&nbsp;000&nbsp;₽ по п.&nbsp;2.1, 2.4 и 2.11 — см. <a href="/registraciya_tovarnogo_znaka/#pricing">регистрацию товарного знака</a>.</p>
  <div class="lx-table-wrap lx-table-wrap--stack" role="region" aria-label="Сроки и пошлины продления товарного знака" tabindex="0">
    <table class="lx-table">
      <thead>
        <tr><th scope="col">Ситуация</th><th scope="col">Срок подачи</th><th scope="col">Госпошлина (ориентир)</th></tr>
      </thead>
      <tbody>
        <tr><td data-label="Ситуация">Продление в последний год охраны</td><td data-label="Срок подачи">ст. 1491 ГК РФ</td><td data-label="Госпошлина (ориентир)">п.&nbsp;2.22 — 22&nbsp;000&nbsp;₽ (база)</td></tr>
        <tr><td data-label="Ситуация">Доплата за классы свыше 5</td><td data-label="Срок подачи">вместе с заявлением</td><td data-label="Госпошлина (ориентир)">+2&nbsp;000&nbsp;₽ за класс (таблица Роспатента)</td></tr>
        <tr><td data-label="Ситуация">Льготные 6 месяцев после истечения</td><td data-label="Срок подачи">п.&nbsp;2.25 Положения о пошлинах</td><td data-label="Госпошлина (ориентир)">+3&nbsp;000&nbsp;₽ к базе</td></tr>
        <tr><td data-label="Ситуация">Сопровождение LIREATE</td><td data-label="Срок подачи">по договору</td><td data-label="Госпошлина (ориентир)">по смете после брифа</td></tr>
      </tbody>
    </table>
  </div>
  <div class="lx-price-grid">
    <div class="lx-price-card"><strong data-lx-count-end="22000" data-lx-count-sep="space" data-lx-count-suffix=" ₽">22 000 ₽</strong><span>п. 2.22 — базовая пошлина за продление (ПП РФ № 941, rospatent.gov.ru)</span></div>
    <div class="lx-price-card"><strong>по смете</strong><span>сопровождение LIREATE отдельно от госпошлин</span></div>
  </div>
  <div class="lx-calc" data-lx-calc="prodlenie-tz" id="calc">
    <label>Классов МКТУ <input type="number" data-lx-calc-classes min="1" max="45" value="5"></label>
    <label><input type="checkbox" data-lx-calc-late> Льготные 6 месяцев (п. 2.25, +3 000 ₽)</label>
    <p class="lx-calc-out">Ориентир госпошлины: <strong data-lx-calc-out-gov>22 000 ₽</strong></p>
    <p class="lx-calc-note">Только официальные пошлины; не оферта. Сверяйте с rospatent.gov.ru.</p>
  </div>
</section>

<section class="lx-section lx-reveal" id="risks">
  <span class="lx-section-label">Риски</span>
  <h2>Риски пропуска срока продления</h2>
  <div class="lx-risk-grid">
    <div class="lx-risk-item"><h3>Прекращение права</h3><p>После истечения срока без продления охрана по ст. 1491 ГК РФ прекращается.</p></div>
    <div class="lx-risk-item"><h3>Регистрация третьим лицом</h3><p>Сходное обозначение может занять другой заявитель.</p></div>
    <div class="lx-risk-item"><h3>Ошибка в платёжке</h3><p>Неверный код действия — приостановка; в льготном периоде время ограничено.</p></div>
  </div>
</section>

<?php include __DIR__ . '/blocks/lireate-trust.inc.php'; ?>

<?php include __DIR__ . '/blocks/lireate-reviews.inc.php'; ?>

<section class="lx-section lx-reveal" id="faq">
  <span class="lx-section-label">FAQ</span>
  <h2>Вопросы о продлении товарного знака</h2>
<?php foreach ($faq_entities as $faq_pair) : ?>
  <details class="lx-faq"><summary><?php echo htmlspecialchars($faq_pair[0], ENT_QUOTES, 'UTF-8'); ?></summary><p><?php echo htmlspecialchars($faq_pair[1], ENT_QUOTES, 'UTF-8'); ?></p></details>
<?php endforeach; ?>
</section>

<?php
$lx_lead_topic = 'Заявка: продление ТЗ';
$lx_lead_tomail = 'Продление товарного знака — заявка с сайта';
$lx_lead_consent_form = 'lx-prodlenie-tz';
include __DIR__ . '/blocks/lireate-contact-section.inc.php';
?>

<section class="lx-section lx-reveal" id="related">
  <span class="lx-section-label">LIREATE</span>
  <h2>Смежные услуги</h2>
  <div class="lx-related-grid">
    <a class="lx-related-card" href="/patentnye-zadachi/poshliny-prodlenie/"><span class="lx-related-card-type">Инструмент</span><strong>Калькулятор продления</strong></a>
    <a class="lx-related-card" href="/findtz/"><span class="lx-related-card-type">Услуга</span><strong>Проверка товарного знака</strong></a>
    <a class="lx-related-card" href="/registraciya_tovarnogo_znaka/"><span class="lx-related-card-type">Услуга</span><strong>Регистрация товарного знака</strong></a>
    <a class="lx-related-card" href="/registraciya_tovarnogo_znaka_v_kitae/"><span class="lx-related-card-type">Услуга</span><strong>Регистрация в Китае</strong></a>
    <a class="lx-related-card" href="/news/"><span class="lx-related-card-type">Блог</span><strong>Новости LIREATE</strong></a>
    <a class="lx-related-card" href="/contacts/"><span class="lx-related-card-type">Контакты</span><strong>Телефон и офис</strong></a>
  </div>
</section>

<p class="lx-page-updated lx-wrap">Страница обновлена: <time datetime="<?php echo htmlspecialchars($lx_page_updated_iso, ENT_QUOTES, 'UTF-8'); ?>">25 декабря 2026</time></p>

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
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-carousel.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-steps-walk.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-mascot.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-service-extras.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-calculator.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-reviews.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-mobile-bar.js', $lx_service_asset_dir); ?>"></script>
<?php include __DIR__ . '/lireate-lead-scripts.inc.php'; ?>
<?php include dirname(__DIR__) . '/_shared/lireate-metrika.inc.php'; ?>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-metrika-goals.js', $lx_service_asset_dir); ?>"></script>
  <script defer src="/template/js/lireate-service-metrika-goals.js?v=20261111svc3"></script><!-- lireate_design_service_mobile_bar_js_v1 -->
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-light-v4.js', $lx_service_asset_dir); ?>"></script><!-- lireate_light_v4 -->
</body>
</html>

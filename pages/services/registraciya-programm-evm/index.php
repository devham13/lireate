<?php
header('Content-Type: text/html; charset=utf-8');
$path = '/registraciya_programm_evm/';
$host = isset($_SERVER['HTTP_HOST']) ? preg_replace('/[^a-zA-Z0-9.\-:]/', '', $_SERVER['HTTP_HOST']) : '';
$site_base = ($host !== '' ? 'https://' . $host : '');
$canonical = $site_base . $path;
$seo_title = 'Регистрация программы для ЭВМ в Роспатенте — LIREATE';
$seo_description = 'Регистрация программы для ЭВМ в Роспатенте и баз данных: документы, депонируемые материалы, пошлины 5 000 ₽, срок 62 раб. дня. Сопровождение LIREATE.';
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
    'Обязательно ли регистрировать программу в Роспатенте?',
    'Нет. Исключительное право на программу возникает с момента создания (ст. 1262, 1259 ГК РФ). Регистрация добровольная, но даёт официальное свидетельство.',
  ),
  array(
    'Сколько стоит госпошлина за регистрацию ПО?',
    'Регистрация программы для ЭВМ или базы данных — 5 000 ₽ по ст. 333.30 НК РФ (ред. 389-ФЗ, с 01.01.2025). Изменения в реестр — 3 000 ₽ за каждое изменение.',
  ),
  array(
    'Можно ли в одной заявке зарегистрировать программу и базу данных?',
    'Нет. На каждую программу и каждую базу данных подаётся отдельная заявка.',
  ),
  array(
    'Защищает ли регистрация ПО название приложения?',
    'Нет. Имя и иконку на витрине обычно охраняют товарным знаком. См. <a href="/registraciya_tovarnogo_znaka/">регистрацию товарного знака</a> на LIREATE.',
  ),
  array(
    'Что входит в защиту сайта?',
    'Договоры с разработчиками, регистрация кода, при необходимости знак и претензионная работа. Объём определяем после аудита.',
  ),
  array(
    'Гарантируете ли регистрацию?',
    'Нет. Решение принимает Роспатент после проверки материалов.',
  ),
  array(
    'Какие документы нужны для регистрации программы в Роспатенте?',
    'Заявление, реферат с назначением программы, депонируемые материалы (фрагменты исходного текста), сведения об авторах и правообладателе. Перечень уточняем по вашему продукту.',
  ),
  array(
    'Как зарегистрировать программу для ЭВМ в Роспатенте онлайн?',
    'Материалы подаются через портал Роспатента; мы готовим пакет, согласуем реферат и фрагменты кода, помогаем с оплатой пошлины 5 000 ₽ и отслеживаем статус заявки.',
  ),
);
$schema_graph = array(
  '@context' => 'https://schema.org',
  '@graph' => array(
    array(
      '@type' => 'Service',
      '@id' => $canonical . '#service',
      'name' => 'Регистрация программы для ЭВМ в Роспатенте',
      'url' => $canonical,
      'description' => $seo_description,
      'areaServed' => 'RU',
      'provider' => array('@id' => $canonical . '#organization'),
      'offers' => array(
        '@type' => 'Offer',
        'price' => '5000',
        'priceCurrency' => 'RUB',
        'name' => 'Госпошлина за регистрацию программы для ЭВМ',
        'description' => 'Пошлина Роспатента по ст. 333.30 НК РФ; сопровождение LIREATE оплачивается отдельно.',
        'url' => $canonical . '#pricing',
      ),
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
      'itemListElement' => lireate_breadcrumb_schema_items($site_base, 'Регистрация программ для ЭВМ и баз данных', $canonical),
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
$lx_lead_submit_label = 'Получить консультацию';
$lx_lead_success_text = 'Спасибо, заявка принята.';
$lx_hero_max_href = defined('LIREATE_MAX_CHANNEL_URL') ? LIREATE_MAX_CHANNEL_URL : 'https://max.ru/channel_lireate';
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
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/registraciya-programm-evm-hero.css', $lx_service_asset_dir); ?>?v=20261222-evm5">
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
<body class="lsv7-managed lsv7-sidebar-present lireate-svc-body lireate-theme-light-v4 lireate-svc-topnav-center registraciya-programm-evm-layout">
<?php lireate_sitewide_sidebar_v7_render(); ?>
<div class="lx-bg-glow" aria-hidden="true"></div>
<div class="lx-nav-shell">
  <header class="lx-nav-pill" role="banner">
    <a class="lx-logo" href="/">LIREATE</a>
    <nav class="lx-nav-links" aria-label="Разделы страницы">
      <a href="#included">Состав</a>
      <a href="#dokumenty">Документы</a>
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

<main id="primary" class="lireate-svc-page registraciya-programm-evm-page" role="main" tabindex="-1">

<section class="lx-hero" id="top">
  <div class="lx-hero-mascot-slot" data-lx-mascot="software"></div>
  <div>
    <p class="lx-eyebrow">LIREATE · ПО и БД · ст. 1262 ГК РФ</p>
    <h1>Регистрация программы для ЭВМ в Роспатенте и баз данных</h1>
    <p class="lx-hero-lead"><strong>Регистрация программы для ЭВМ в Роспатенте</strong> — добровольная госрегистрация по ст. 1262 ГК РФ: реферат, депонируемые материалы, пошлина <strong>5&nbsp;000&nbsp;₽</strong>. Сопровождение LIREATE — за 15 минут назовём стоимость работ после брифа.</p>
    <div class="lx-tags" aria-label="Темы услуги"><span>программа для ЭВМ</span><span>база данных</span><span>Роспатент</span></div>
    <div class="lx-hero-cta">
      <a class="lx-btn lx-btn-primary" href="#contact">Оставить заявку</a>
      <a class="lx-btn lx-btn-ghost lx-btn--with-icon" id="hero-telegram" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="telegram"><span>Написать в Telegram</span></a>
      <a class="lx-btn lx-btn-ghost lx-btn--with-icon" id="hero-max" href="<?php echo htmlspecialchars($lx_hero_max_href, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max"><span>Написать в Max</span></a>
    </div>
    <div class="lx-hero-mini lx-hero-mini--evm-menu-safe">
      <div class="lx-mini-stat"><strong class="lx-stat-value">2015</strong><span>на рынке с</span></div>
      <div class="lx-mini-stat"><strong class="lx-stat-value">15</strong><span>специалистов</span></div>
      <div class="lx-mini-stat"><strong class="lx-stat-value">15 мин</strong><span>ответ на заявку</span></div>
    </div>
  </div>
  <div class="lx-glass lx-glass-anim" aria-label="Краткий маршрут">
    <div class="lx-panel-head"><span>Регистрация · маршрут</span><span class="lx-live">LIREATE</span></div>
    <div class="lx-kpi-row">
      <div class="lx-kpi"><b class="lx-stat-value">ст. 1262</b><small>госрегистрация по желанию</small></div>
      <div class="lx-kpi"><b class="lx-stat-value">62 дн.</b><small>предельный срок услуги</small></div>
      <div class="lx-kpi"><b class="lx-stat-value">ст. 333.30</b><small>госпошлины НК РФ</small></div>
    </div>
    <ul class="lx-feed">
      <li>Аудит прав на код и БД</li>
      <li>Реферат и депонируемые материалы</li>
      <li>Оплата госпошлины</li>
      <li>Свидетельство о регистрации</li>
    </ul>
  </div>
</section>

<section class="lx-section lx-reveal" id="included">
  <span class="lx-section-label">Состав услуги</span>
  <h2>Что входит</h2>
  <div class="lx-card-grid">
    <article class="lx-card" id="registraciya-po"><h3>Регистрация программы для ЭВМ</h3><p>Заявление, реферат, депонируемые материалы, сопровождение в Роспатенте.</p></article>
    <article class="lx-card" id="registraciya-bd"><h3>Регистрация базы данных</h3><p>Описание структуры, объём, СУБД — отдельная заявка на каждую БД.</p></article>
    <article class="lx-card" id="zaschita-sajta"><h3>Защита сайта и приложений</h3><p>Договоры с разработчиками, регистрация кода, комплекс с товарным знаком при необходимости.</p></article>
  </div>
</section>

<section class="lx-section lx-reveal" id="dokumenty">
  <span class="lx-section-label">Документы</span>
  <h2>Документы для регистрации программы в Роспатенте</h2>
  <p>Заявка подаётся на каждую программу и каждую базу данных отдельно. Мы сверяем состав с регламентом госуслуги и вашей структурой прав на код.</p>
  <ul class="lx-checklist">
    <li><strong>Заявление</strong> с данными правообладателя и авторов.</li>
    <li><strong>Реферат</strong> — назначение, область применения, язык, объём (типично 1–3 страницы).</li>
    <li><strong>Депонируемые материалы</strong> — фрагмент исходного текста или объектный код с комментариями; не обязательно весь репозиторий.</li>
    <li><strong>Документы о правах</strong> — договор с разработчиком, служебное задание, приказы (если автор — сотрудник).</li>
  </ul>
  <p>Для базы данных дополнительно описывают структуру, СУБД и назначение. Тексты и экраны приложения сами по себе не заменяют регистрацию, если нужно зафиксировать именно код.</p>
</section>

<section class="lx-section lx-reveal" id="depon">
  <span class="lx-section-label">Материалы</span>
  <h2>Что входит в депонируемые материалы</h2>
  <p>Роспатент проверяет комплектность, а не новизну продукта на рынке. Поэтому в депозит выбирают репрезентативные фрагменты: начало и ключевые модули, интерфейсы API, схему БД — по согласованию с вами.</p>
  <p>Мы помогаем отделить конфиденциальные части (ключи, закрытые алгоритмы) и не включать в депозит лишнее. Если планируется сделка или инвестиции, регистрация часто идёт параллельно с аудитом договоров с подрядчиками — см. <a href="/zashchita_avtorskih_prav/">защиту авторских прав</a> при спорах о коде.</p>
</section>

<section class="lx-section lx-reveal" id="when">
  <span class="lx-section-label">Для кого</span>
  <h2>Когда нужна регистрация программ и защита сайта</h2>
  <ul class="lx-checklist">
    <li>Выпускаете SaaS, мобильное приложение или внутренний софт</li>
    <li>Нужно зафиксировать права на код перед инвестициями или сделкой</li>
    <li>Собираете коммерческую базу данных клиентов или каталог</li>
    <li>Конкурент копирует функционал сайта или интерфейс</li>
    <li>Разработчик на аутсорсе — нужен договор с переходом прав</li>
  </ul>
</section>

<section class="lx-section lx-reveal" id="program">
  <span class="lx-section-label">Этапы</span>
  <h2>Этапы регистрации и защиты</h2>
  <div class="lx-steps-walk" data-lx-steps-walk>
    <div class="lx-steps-walk-mascot-slot" aria-hidden="true"></div>
    <ol class="lx-steps-walk-list">
      <li class="lx-steps-walk-step"><span class="lx-card-num">01</span><h3>Аудит</h3><p><strong>1–3 дня.</strong> Объект, авторы, договоры, риски.</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">02</span><h3>Пакет документов</h3><p><strong>3–7 дней.</strong> Реферат, фрагменты кода, заявление.</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">03</span><h3>Пошлины и подача</h3><p><strong>1–2 дня.</strong> Оплата, подача через портал Роспатента.</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">04</span><h3>Свидетельство</h3><p><strong>до 62 раб. дн.</strong> По регламенту госуслуги регистрации ПО/БД.</p></li>
    </ol>
  </div>
</section>

<section class="lx-section lx-reveal" id="terms">
  <span class="lx-section-label">Сроки</span>
  <h2>Сроки Роспатента</h2>
  <p>Предельный срок госуслуги по регистрации программы или базы данных — <strong>62 рабочих дня</strong> с даты приёма заявки (страница услуги на <a href="https://rospatent.gov.ru/ru/stateservices/gosudarstvennaya-registraciya-programmy-dlya-elektronnyh-vychislitelnyh-mashin-ili-bazy-dannyh-i-vydacha-svidetelstv-o-gosudarstvennoy-registracii-programmy-dlya-elektronnyh-vychislitelnyh-mashin-ili-bazy-dannyh-ih-dublikatov" target="_blank" rel="noopener noreferrer">rospatent.gov.ru</a>).</p>
</section>

<section class="lx-section lx-reveal" id="izmeneniya">
  <span class="lx-section-label">Реестр</span>
  <h2>Изменения в реестре и переход права</h2>
  <p>После регистрации в госреестре можно внести изменения: правообладателя, название, сведения об авторах. Госпошлина за каждое изменение — <strong>3&nbsp;000&nbsp;₽</strong> по ст. 333.30 НК РФ.</p>
  <p>Регистрация отчуждения или залога по договору и перехода права без договора оплачивается отдельно (5&nbsp;000&nbsp;₽ за первый объект и 3&nbsp;000&nbsp;₽ за каждый следующий в одном обращении — см. таблицу ниже). Сопровождаем подготовку договора и подачу заявления в Роспатент.</p>
</section>

<section class="lx-section lx-reveal" id="pricing">
  <span class="lx-section-label">Стоимость</span>
  <h2>Пошлины Роспатента и сопровождение LIREATE</h2>
  <div class="lx-table-wrap" role="region" aria-label="Пошлины за регистрацию программ для ЭВМ" tabindex="0">
    <table class="lx-table" style="width:100%;border-collapse:collapse;margin:0 0 1rem">
      <thead>
        <tr><th scope="col">Действие</th><th scope="col">Госпошлина</th><th scope="col">Основание</th></tr>
      </thead>
      <tbody>
        <tr><td>Регистрация программы для ЭВМ или базы данных</td><td>5&nbsp;000&nbsp;₽</td><td>ст. 333.30 НК РФ</td></tr>
        <tr><td>Регистрация изменений в реестре (каждое)</td><td>3&nbsp;000&nbsp;₽</td><td>ст. 333.30 НК РФ</td></tr>
        <tr><td>Отчуждение / залог / переход без договора</td><td>5&nbsp;000&nbsp;₽ + 3&nbsp;000&nbsp;₽ за каждый следующий объект</td><td>ст. 333.30 НК РФ</td></tr>
        <tr><td>Сопровождение LIREATE</td><td>по смете</td><td>договор после брифа</td></tr>
      </tbody>
    </table>
  </div>
  <div class="lx-price-grid">
    <div class="lx-price-card"><strong>за 15 минут</strong><span>Рассчитаем стоимость сопровождения после брифа</span></div>
    <div class="lx-price-card"><strong>5&nbsp;000&nbsp;₽</strong><span>Регистрация программы для ЭВМ или базы данных — по <a href="https://www.consultant.ru/document/cons_doc_LAW_28165/2401c8f5ae279ddb026b3249beb2198a5b59a78f/" target="_blank" rel="noopener noreferrer">ст. 333.30 НК РФ</a></span></div>
    <div class="lx-price-card"><strong>3&nbsp;000&nbsp;₽</strong><span>Регистрация изменений в реестр — за каждое изменение по <a href="https://www.consultant.ru/document/cons_doc_LAW_28165/2401c8f5ae279ddb026b3249beb2198a5b59a78f/" target="_blank" rel="noopener noreferrer">ст. 333.30 НК РФ</a></span></div>
    <div class="lx-price-card"><strong>5&nbsp;000&nbsp;₽ + 3&nbsp;000&nbsp;₽</strong><span>Регистрация отчуждения или залога по договору и перехода права без договора: <strong>5&nbsp;000&nbsp;₽</strong> за первый объект и <strong>3&nbsp;000&nbsp;₽</strong> за каждый следующий — <a href="https://www.consultant.ru/document/cons_doc_LAW_28165/2401c8f5ae279ddb026b3249beb2198a5b59a78f/" target="_blank" rel="noopener noreferrer">ст. 333.30 НК РФ</a></span></div>
  </div>
  <p class="lx-calc-note">Госпошлины — по <a href="https://www.consultant.ru/document/cons_doc_LAW_28165/2401c8f5ae279ddb026b3249beb2198a5b59a78f/" target="_blank" rel="noopener noreferrer">ст. 333.30 НК РФ</a> (ред. 389-ФЗ, с 01.01.2025). Сопровождение LIREATE оплачивается отдельно; стоимость назовём за 15 минут.</p>
  <a class="lx-btn lx-btn-primary" href="#contact">Рассчитать стоимость за 15 минут</a>
</section>

<section class="lx-section lx-reveal" id="related">
  <span class="lx-section-label">Смежное</span>
  <h2>Смежные услуги</h2>
  <div class="lx-related-grid">
    <a class="lx-related-card" href="/registraciya_programmnogo_obespecheniya/"><span class="lx-related-card-type">Услуга</span><strong>Регистрация программного обеспечения</strong></a>
    <a class="lx-related-card" href="/zashchita_avtorskih_prav/"><span class="lx-related-card-type">Услуга</span><strong>Защита авторских прав и споры о коде</strong></a>
    <a class="lx-related-card" href="/registraciya_tovarnogo_znaka/"><span class="lx-related-card-type">Услуга</span><strong>Регистрация товарного знака для приложения</strong></a>
    <a class="lx-related-card" href="/patentnyy_poverennyy/"><span class="lx-related-card-type">Услуга</span><strong>Патентный поверенный</strong></a>
  </div>
</section>

<section class="lx-section lx-reveal" id="blog">
  <span class="lx-section-label">Блог</span>
  <h2>Материалы по программам и БД</h2>
  <div class="lx-related-grid">
    <a class="lx-related-card" href="/sposobyi_zaschityi_kompyuternoy_programmyi_ot_nezakonnogo_ispolzovaniya/"><span class="lx-related-card-type">Статья</span><strong>Защита программы от незаконного использования</strong></a>
    <a class="lx-related-card" href="/registraciya_programmnogo_koda_dlya_zaschityi_prilozheniya_ot_kopirovaniya/"><span class="lx-related-card-type">Статья</span><strong>Регистрация кода приложения</strong></a>
    <a class="lx-related-card" href="/zaschita_kompyuternoy_programmyi_i_bazyi_dannyix_pravovyie_metodyi/"><span class="lx-related-card-type">Статья</span><strong>Защита программы и БД</strong></a>
    <a class="lx-related-card" href="/zashchita_avtorskih_prav/"><span class="lx-related-card-type">Услуга</span><strong>Защита авторских прав</strong></a>
  </div>
</section>

<section class="lx-section lx-reveal" id="faq">
  <span class="lx-section-label">FAQ</span>
  <h2>Вопросы о программах для ЭВМ и базах данных</h2>
<?php foreach ($faq_entities as $faq_pair) : ?>
  <details class="lx-faq"><summary><?php echo htmlspecialchars($faq_pair[0], ENT_QUOTES, 'UTF-8'); ?></summary><p><?php echo $faq_pair[1]; ?></p></details>
<?php endforeach; ?>
</section>

<?php
$lx_lead_topic = 'Заявка: регистрация ПО';
$lx_lead_tomail = 'Регистрация программ для ЭВМ — заявка с сайта';
$lx_lead_consent_form = 'lx-registraciya-po';
include __DIR__ . '/blocks/lireate-contact-section.inc.php';
?>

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
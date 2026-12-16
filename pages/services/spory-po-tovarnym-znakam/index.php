<?php
header('Content-Type: text/html; charset=utf-8');
$path = '/spory-po-tovarnym-znakam/';
$host = isset($_SERVER['HTTP_HOST']) ? preg_replace('/[^a-zA-Z0-9.\-:]/', '', $_SERVER['HTTP_HOST']) : '';
$site_root = ($host !== '' ? 'https://' . $host : '');
$canonical = $site_root . $path;
$seo_title = 'Споры по товарным знакам — защита, претензии и суд | Лирейт';
$seo_description = 'Получили претензию за товарный знак или конкурент использует ваш бренд? Анализ документов, подготовка позиции, претензий и исков, сопровождение спора. Лирейт.';
$og_type = 'website';
$og_image = $site_root . '/template/images/OG_image.jpg';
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
    'Получили претензию — с чего начать?',
    'Передайте текст претензии и приложения, сведения о знаке и о том, как вы используете обозначение. Согласуем первый этап: разбор документов и дальнейшие действия — ответ, переговоры или подготовка к суду. Подробнее: <a href="/poluchili_pretenziyu_ot_pravoobladatelya_chto_proverit/">что проверить в претензии</a>.',
  ),
  array(
    'Что делать, если иск уже подан?',
    'Нужны иск, приложения и материалы, которые у вас есть по делу. Сопоставим требования с вашей позицией, подготовим отзыв и процессуальные документы в согласованном объёме. Общий порядок защиты описан в материале <a href="/pretenziya_za_ispolzovanie_tovarnogo_znaka_kak_otvetit/">как отвечать на претензию и иск</a>.',
  ),
  array(
    'Можно ли обсудить снижение требований о компенсации?',
    'Да, если сторона готова к переговорам и есть основания обсуждать размер требований. Мы не обещаем автоматического снижения: оценим расчёт и доказательства по документам дела. См. также <a href="/kak_obosnovat_snizhenie_kompensatsii_za_narushenie_prav/">обоснование снижения компенсации</a>.',
  ),
  array(
    'Можно ли урегулировать спор до суда?',
    'Часто да: через ответ на претензию, переговоры или изменение использования обозначения. Для споров с организациями в общем случае важен досудебный порядок по АПК РФ — оценим по составу сторон и требованиям.',
  ),
  array(
    'Что подготовить продавцу маркетплейса?',
    'Текст уведомления площадки или правообладателя, ссылку на карточку, сведения о товаре и поставке, документы на обозначение. Разные площадки: <a href="/pretenziya_pravoobladatelya_na_wildberries_deystviya_prodavtsa/">Wildberries</a>, <a href="/pretenziya_pravoobladatelya_na_ozon_chto_proverit_prodavtsu/">Ozon</a>.',
  ),
  array(
    'Можно ли обратиться только за ответом на претензию?',
    'Да. Объём работ фиксируем в поручении: можно согласовать анализ и подготовку ответа без полного судебного сопровождения. Порядок ответа: <a href="/otvet_na_pretenziyu_pravoobladatelya_tovarnogo_znaka_poryadok_srok_30_dney_i_obrazec/">ответ правообладателю</a>.',
  ),
  array(
    'От чего зависит стоимость?',
    'От стадии спора, объёма документов, количества требований и состава поручения: анализ, претензия или ответ, иск или отзыв, представительство. Итоговый состав работ и оплату согласуем до начала этапа.',
  ),
  array(
    'Можно ли защищать название без регистрации?',
    'Иные средства индивидуализации и фактическое использование иногда участвуют в споре, но зарегистрированный товарный знак — основной инструмент правообладателя по ГК РФ ч. 4. Оценим документы по вашей ситуации.',
  ),
);
$schema_graph = array(
  '@context' => 'https://schema.org',
  '@graph' => array(
    array(
      '@type' => 'Service',
      '@id' => $canonical . '#service',
      'name' => 'Споры по товарным знакам',
      'url' => $canonical,
      'description' => $seo_description,
      'areaServed' => 'RU',
      'provider' => array('@id' => $canonical . '#organization'),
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
      'itemListElement' => lireate_breadcrumb_schema_items($site_root, 'Споры по товарным знакам', $canonical),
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
$lx_breadcrumb_current = 'Споры по товарным знакам';
$lx_lead_submit_label = 'Обсудить мой спор';
?><!DOCTYPE html>
<html lang="ru" data-lireate-telegram="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" data-lireate-whatsapp="<?php echo htmlspecialchars($lireate_whatsapp, ENT_QUOTES, 'UTF-8'); ?>" data-lireate-max="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" data-lireate-metrika-id="<?php echo htmlspecialchars(preg_replace('/\D/', '', (string) $lireate_metrika_id), ENT_QUOTES, 'UTF-8'); ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($seo_title, ENT_QUOTES, 'UTF-8'); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($seo_description, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="canonical" href="<?php echo htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:title" content="<?php echo htmlspecialchars($seo_title, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:description" content="<?php echo htmlspecialchars($seo_description, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:url" content="<?php echo htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:type" content="<?php echo htmlspecialchars($og_type, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:image" content="<?php echo htmlspecialchars($og_image, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?php echo htmlspecialchars($seo_title, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="twitter:description" content="<?php echo htmlspecialchars($seo_description, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-service-dark.css', $lx_service_asset_dir); ?>">
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-light-v4.css', $lx_service_asset_dir); ?>"><!-- lireate_light_v4 -->
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-svc-topnav-center.css', $lx_service_asset_dir); ?>">
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/spory-dispute-page.css', $lx_service_asset_dir); ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'"><noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap"></noscript>
  <script type="application/ld+json"><?php echo json_encode($schema_graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
  <?php lireate_sitewide_sidebar_v7_head(); ?>
</head>
<body class="lsv7-managed lsv7-sidebar-present lireate-svc-body lireate-theme-light-v4 lireate-svc-topnav-center spory-po-tovarnym-znakam-page">
<?php lireate_sitewide_sidebar_v7_render(); ?>
<div class="lx-bg-glow" aria-hidden="true"></div>
<div class="lx-nav-shell">
  <header class="lx-nav-pill" role="banner">
    <a class="lx-logo" href="/">LIREATE</a>
    <nav class="lx-nav-links lx-nav-links--spory-anchors" aria-label="Разделы страницы">
      <a href="#situacii">Ситуации</a>
      <a href="#zashchita-ot">От требований</a>
      <a href="#zashchita-znaka">Защита знака</a>
      <a href="#marketplace">Маркетплейсы</a>
      <a href="#dokumenty">Документы</a>
      <a href="#etapy">Этапы</a>
      <a href="#stoimost">Стоимость</a>
      <a href="#faq">FAQ</a>
    </nav>
    <a class="lx-btn lx-btn-primary" href="#contact">Обсудить спор</a>
  </header>
</div>

<main id="primary" class="lireate-svc-page" role="main" tabindex="-1">

<?php include __DIR__ . '/blocks/lireate-breadcrumbs.inc.php'; ?>

<section class="lx-hero lx-spory-hero" id="top">
  <div class="lx-hero-mascot-slot" data-lx-mascot="registration" hidden aria-hidden="true"></div>
  <div class="lx-hero-copy">
    <p class="lx-eyebrow">LIREATE · товарные знаки · споры</p>
    <h1>Юрист по спорам о товарных знаках</h1>
    <p class="lx-hero-lead">Получили претензию или иск? Ваш бренд использует конкурент? Разберём документы и требования сторон, подготовим правовую позицию и согласуем дальнейшие действия — от ответа на претензию до сопровождения дела в суде.</p>
    <div class="lx-hero-cta lx-hero-cta--scenarios">
      <a class="lx-btn lx-btn-primary" href="#zashchita-ot" data-lx-spory-scenario data-lx-spory-side="defendant" data-lx-spory-stage="pretension">Мне предъявили требования</a>
      <a class="lx-btn lx-btn-ghost" href="#zashchita-znaka" data-lx-spory-scenario data-lx-spory-side="holder" data-lx-spory-stage="use">Хочу защитить свой товарный знак</a>
    </div>
    <div class="lx-hero-lower">
      <p class="lx-hero-note">Для первого обращения опишите ситуацию. Если есть претензия, иск или номер товарного знака, укажите это в сообщении. Телефон: <a href="<?php echo htmlspecialchars($lireate_phone_tel, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($lireate_phone_display, ENT_QUOTES, 'UTF-8'); ?></a></p>
      <div class="lx-hero-cta lx-hero-cta--messengers">
        <a class="lx-btn lx-btn-ghost lx-btn--with-icon" id="hero-telegram" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="telegram"><span>Написать в Telegram</span></a>
        <a class="lx-btn lx-btn-ghost lx-btn--with-icon" id="hero-max" href="<?php echo htmlspecialchars(defined('LIREATE_MAX_CHANNEL_URL') ? LIREATE_MAX_CHANNEL_URL : 'https://max.ru/channel_lireate', ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max"><span>Написать в Max</span></a>
      </div>
    </div>
    <div class="lx-hero-mini lx-spory-hero-mini">
      <div class="lx-mini-stat"><strong class="lx-stat-value">ответчик</strong><span>ответ на претензию и иск</span></div>
      <div class="lx-mini-stat"><strong class="lx-stat-value">правообладатель</strong><span>претензия и защита знака</span></div>
      <div class="lx-mini-stat"><strong class="lx-stat-value">документы</strong><span>анализ до следующего шага</span></div>
    </div>
  </div>
<?php include __DIR__ . '/blocks/lireate-hero-team.inc.php'; ?>
  <div class="lx-glass lx-glass-anim lx-spory-hero-panel" aria-label="Два сценария спора по товарному знаку">
    <div class="lx-panel-head">
      <span>ТЗ · стороны спора</span>
      <span class="lx-live">ГК РФ ч. 4</span>
    </div>
    <ul class="lx-feed">
      <li>Ответ на претензию и иск</li>
      <li>Защита знака и претензия нарушителю</li>
      <li>Споры на маркетплейсах</li>
    </ul>
    <div class="lx-spory-duo-chart" role="img" aria-label="Схема: правообладатель и ответчик в споре по товарному знаку">
      <div class="lx-spory-duo-node lx-spory-duo-node--holder" aria-hidden="true">
        <span class="lx-spory-duo-icon">®</span>
        <span class="lx-spory-duo-label">Правообладатель</span>
        <span class="lx-spory-duo-caption">Претензия · иск · защита</span>
      </div>
      <span class="lx-spory-duo-connector" aria-hidden="true"></span>
      <div class="lx-spory-duo-node lx-spory-duo-node--defendant" aria-hidden="true">
        <span class="lx-spory-duo-icon">§</span>
        <span class="lx-spory-duo-label">Ответчик</span>
        <span class="lx-spory-duo-caption">Ответ · позиция · суд</span>
      </div>
    </div>
    <div class="lx-route lx-spory-route" role="img" aria-label="Этапы: аудит документов, претензия, суд">
      <ol class="lx-route-steps">
        <li><span class="lx-route-node">Аудит</span><span class="lx-route-label">документы</span></li>
        <li><span class="lx-route-node">Претензия</span><span class="lx-route-label">переговоры</span></li>
        <li><span class="lx-route-node lx-route-node--wide">Суд</span><span class="lx-route-label">по поручению</span></li>
      </ol>
    </div>
  </div>
</section>

<section class="lx-section lx-reveal" id="situacii">
  <span class="lx-section-label">Ситуация</span>
  <h2>С какой ситуацией вы столкнулись?</h2>
  <div class="lx-risk-grid lx-spory-situations">
    <article class="lx-card lx-spory-situation-card" data-lx-spory-icon="pretension"><h3>Претензия правообладателя</h3><p>Направили требование прекратить использование или выплатить компенсацию. Нужен разбор оснований и подготовка ответа.</p></article>
    <article class="lx-card lx-spory-situation-card" data-lx-spory-icon="lawsuit"><h3>Иск в суде</h3><p>Дело уже в суде или иск получен — оценим доводы, сроки и объём защиты.</p></article>
    <article class="lx-card lx-spory-situation-card" data-lx-spory-icon="brand"><h3>Конкурент использует бренд</h3><p>Сходное название, логотип или упаковка — сопоставим права и фактическое использование.</p></article>
    <article class="lx-card lx-spory-situation-card" data-lx-spory-icon="marketplace"><h3>Спор на маркетплейсе</h3><p>Жалоба на карточку, блокировка или требование по чужому знаку на Wildberries, Ozon и других площадках.</p></article>
  </div>
</section>

<section class="lx-section lx-reveal" id="storony">
  <span class="lx-section-label">Стороны</span>
  <h2>Правообладатель и ответчик</h2>
  <p class="lx-hero-lead lx-spory-section-lead">Сдвиньте бегунок, чтобы сравнить типичные задачи сторон в споре по товарному знаку — без обещаний исхода, только порядок работ по документам.</p>
  <div class="lx-compare lx-spory-compare" data-lx-compare>
    <div class="lx-compare-panel lx-compare-before">
      <h3>Правообладатель</h3>
      <ul class="lx-spory-compare-list">
        <li>Фиксация использования обозначения</li>
        <li>Претензия и переговоры</li>
        <li>Иск о прекращении и компенсации — по документам дела</li>
      </ul>
    </div>
    <div class="lx-compare-panel lx-compare-after" aria-hidden="true">
      <h3>Ответчик</h3>
      <ul class="lx-spory-compare-list">
        <li>Разбор претензии и сроков ответа</li>
        <li>Позиция по сходству и использованию</li>
        <li>Отзыв и сопровождение в суде — по поручению</li>
      </ul>
    </div>
    <input type="range" class="lx-compare-range" min="0" max="100" value="50" aria-label="Сравнение ролей правообладателя и ответчика">
  </div>
</section>

<section class="lx-section lx-reveal" id="zashchita-ot">
  <span class="lx-section-label">Ответчик</span>
  <h2>Защита от претензий и исков по товарным знакам</h2>
  <p class="lx-hero-lead" style="margin-bottom:1rem;font-size:0.95rem;">Вам направили претензию, требуют компенсацию или уже подали иск? Проверим, на чём основаны требования, какие действия вам вменяют и чем подтверждён расчёт. Согласуем позицию, документы и объём дальнейшего сопровождения.</p>
  <div class="lx-risk-grid">
    <div class="lx-risk-item">
      <h3>Получили претензию правообладателя</h3>
      <p>Изучим претензию и приложения, сведения о знаке, документы о товаре и обстоятельства использования обозначения. Подготовим ответ в пределах согласованного поручения. Если возможны переговоры, обсудим условия их проведения.</p>
    </div>
    <div class="lx-risk-item">
      <h3>Подали иск о нарушении прав на товарный знак</h3>
      <p>Проанализируем иск и материалы дела, сопоставим доводы сторон, подготовим отзыв и необходимые процессуальные документы. Представительство и отдельные судебные стадии включаются в согласованный объём работ.</p>
    </div>
    <div class="lx-risk-item">
      <h3>Требуют компенсацию за использование товарного знака</h3>
      <p>Проверим основание денежного требования, расчёт и доказательства. Оценим, какие возражения можно заявить и есть ли основания обсуждать размер требований. Возможность снижения и итог зависят от обстоятельств дела (ст. 1515 ГК РФ).</p>
    </div>
  </div>
  <p style="margin-top:1.25rem"><a class="lx-btn lx-btn-primary" href="#contact" data-lx-spory-form-preset data-lx-spory-side="defendant" data-lx-spory-stage="pretension">Обсудить полученную претензию</a></p>
</section>

<section class="lx-section lx-reveal" id="zashchita-znaka">
  <span class="lx-section-label">Правообладатель</span>
  <h2>Защита товарного знака от незаконного использования</h2>
  <p class="lx-hero-lead" style="margin-bottom:1rem;font-size:0.95rem;">Конкурент использует ваш знак, похожее название или логотип? Сопоставим права на знак с фактическим использованием, изучим доступные материалы и предложим порядок защиты с учётом задачи бизнеса.</p>
  <div class="lx-risk-grid">
    <div class="lx-risk-item">
      <h3>Претензия нарушителю и переговоры</h3>
      <p>Определим предмет требований и состав подтверждающих материалов. Подготовим претензию и согласуем дальнейшие действия после ответа другой стороны.</p>
    </div>
    <div class="lx-risk-item">
      <h3>Иск и сопровождение судебного спора</h3>
      <p>Подготовим позицию и согласованные документы для обращения в суд. Объём представительства, участие в заседаниях и работа на следующих стадиях фиксируются отдельно.</p>
    </div>
    <div class="lx-risk-item">
      <h3>Требования о прекращении использования и компенсации</h3>
      <p>Обсудим, какие требования соответствуют ситуации, чем они подтверждаются и какие документы необходимо собрать. Условия взыскания определяются после анализа дела.</p>
    </div>
  </div>
  <p style="margin-top:1.25rem"><a class="lx-btn lx-btn-primary" href="#contact" data-lx-spory-form-preset data-lx-spory-side="holder" data-lx-spory-stage="use">Обсудить защиту моего знака</a></p>
</section>

<section class="lx-section lx-reveal" id="marketplace">
  <span class="lx-section-label">Маркетплейсы</span>
  <h2>Споры о товарных знаках на маркетплейсах</h2>
  <p>В карточке товара используют ваш бренд или вам предъявили требования за продажу товара? Разберём содержание претензии или жалобы, сведения о знаке, карточку и документы о поставке. Определим, какая помощь требуется в рамках правил площадки и возможного спора между сторонами.</p>
  <div class="lx-spory-mp-flow" role="img" aria-label="Схема спора на маркетплейсе: карточка товара, уведомление площадки, документы продавца, правовая позиция">
    <ol class="lx-spory-mp-steps">
      <li><span class="lx-spory-mp-num">1</span><span class="lx-spory-mp-title">Карточка и обозначение</span><span class="lx-spory-mp-desc">Жалоба или блокировка</span></li>
      <li><span class="lx-spory-mp-num">2</span><span class="lx-spory-mp-title">Уведомление площадки</span><span class="lx-spory-mp-desc">Текст требований</span></li>
      <li><span class="lx-spory-mp-num">3</span><span class="lx-spory-mp-title">Документы продавца</span><span class="lx-spory-mp-desc">Поставка и переписка</span></li>
      <li><span class="lx-spory-mp-num">4</span><span class="lx-spory-mp-title">Правовая позиция</span><span class="lx-spory-mp-desc">Ответ или претензия</span></li>
    </ol>
  </div>
  <div class="lx-compare" style="margin-top:1rem">
    <div class="lx-compare-panel">
      <h3>Претензия к продавцу Wildberries или Ozon</h3>
      <p>Разберём уведомление площадки и претензию правообладателя, подскажем по документам и дальнейшим шагам. Не обещаем автоматического восстановления карточки — решение принимает площадка по своим правилам.</p>
    </div>
    <div class="lx-compare-panel">
      <h3>Использование вашего бренда в карточке другого продавца</h3>
      <p>Сопоставим ваши права на знак с содержанием карточки, подготовим обращение к продавцу, площадке или иск — по согласованному сценарию. Подробнее: <a href="/chuzhoy_brend_v_kartochke_tovara_kogda_voznikaet_spor/">чужой бренд в карточке</a>.</p>
    </div>
  </div>
  <p style="margin-top:1.25rem"><a class="lx-btn lx-btn-primary" href="#contact" data-lx-spory-form-preset data-lx-spory-side="marketplace" data-lx-spory-stage="other">Разобрать ситуацию на маркетплейсе</a></p>
</section>

<section class="lx-section lx-reveal" id="dokumenty">
  <span class="lx-section-label">Анализ</span>
  <h2>Что проверим в документах по вашему спору</h2>
  <div class="lx-spory-doc-map lx-reveal" role="img" aria-label="Схема проверки документов: центр — спор, вокруг — сведения о знаке, претензия, поставка, стадия">
    <span class="lx-spory-doc-core">Материалы спора</span>
    <ul class="lx-spory-doc-orbit">
      <li>Знак и стороны</li>
      <li>Претензия / иск</li>
      <li>Обозначение на товаре</li>
      <li>Поставка и переписка</li>
      <li>Расчёт требований</li>
      <li>Стадия и даты</li>
    </ul>
  </div>
  <div class="lx-price-grid">
    <div class="lx-price-card"><strong>Сведения о знаке и участниках</strong><span>Чтобы понять основание требований</span></div>
    <div class="lx-price-card"><strong>Спорное обозначение и товары</strong><span>Сопоставить предмет охраны и конфликт</span></div>
    <div class="lx-price-card"><strong>Претензия, иск и приложения</strong><span>Выделить доводы и доказательства</span></div>
    <div class="lx-price-card"><strong>Поставка и переписка</strong><span>Восстановить обстоятельства</span></div>
    <div class="lx-price-card"><strong>Денежное требование</strong><span>Оценить расчёт и возражения</span></div>
    <div class="lx-price-card"><strong>Стадия и даты</strong><span>Определить очередность действий</span></div>
  </div>
  <p style="margin-top:1rem">Формат результата первого этапа согласуем с вами: устная консультация с планом действий или письменная позиция — в зависимости от поручения.</p>
</section>

<section class="lx-section lx-reveal" id="etapy">
  <span class="lx-section-label">Маршрут</span>
  <h2>Как проходит работа по спору</h2>
  <div class="lx-steps-walk lx-spory-steps-walk" data-lx-steps-walk>
    <ol class="lx-steps-walk-list">
      <li class="lx-steps-walk-step"><span class="lx-card-num">01</span><h3>Описание и первый этап</h3><p>Получаем описание ситуации и согласуем первый этап работ.</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">02</span><h3>Анализ документов</h3><p>Изучаем материалы и формируем правовую позицию.</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">03</span><h3>Документы по поручению</h3><p>Готовим претензию, ответ, иск, отзыв и иные документы в согласованном объёме.</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">04</span><h3>Переговоры и разбирательство</h3><p>Участвуем в согласованных переговорах или процессе, если это входит в поручение.</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">05</span><h3>Итог этапа</h3><p>Обсуждаем результат и дальнейшие действия.</p></li>
    </ol>
  </div>
</section>

<section class="lx-section lx-reveal" id="stoimost">
  <span class="lx-section-label">Стоимость</span>
  <h2>Стоимость юридической помощи</h2>
  <p>Стоимость зависит от стадии спора, объёма документов, количества требований и состава поручения. Можно согласовать отдельный анализ, подготовку претензии или ответа, иск или отзыв, а также сопровождение судебного дела. Итоговый состав работ и оплату фиксируем до начала соответствующего этапа.</p>
  <div class="lx-price-grid">
    <div class="lx-price-card"><strong>Анализ документов</strong><span>Позиция и план действий</span></div>
    <div class="lx-price-card"><strong>Претензия или ответ</strong><span>Досудебный этап</span></div>
    <div class="lx-price-card"><strong>Иск или отзыв</strong><span>Судебные документы</span></div>
    <div class="lx-price-card"><strong>Сопровождение дела</strong><span>По согласованному объёму</span></div>
  </div>
  <p style="margin-top:1.25rem"><a class="lx-btn lx-btn-primary" href="#contact" data-lx-spory-form-preset>Получить расчёт по моей ситуации</a></p>
  <aside class="lx-spory-cta-band lx-reveal" aria-label="Связаться с LIREATE">
    <p>Нужен разбор претензии или защита знака — опишите ситуацию, согласуем первый этап.</p>
    <a class="lx-btn lx-btn-primary" href="#contact">Обсудить спор</a>
  </aside>
</section>

<?php
$lx_vk_cases_title = 'Практика по похожим делам';
$lx_vk_section_label = 'Практика';
$lx_vk_cases_lead = 'Реальные публикации LIREATE ВКонтакте. Заголовки и тексты — как в источнике, без выдуманных исходов.';
include __DIR__ . '/blocks/lireate-vk-cases.inc.php';
?>

<?php include __DIR__ . '/blocks/lireate-team.inc.php'; ?>

<section class="lx-section lx-reveal" id="faq">
  <span class="lx-section-label">FAQ</span>
  <h2>Ответы на вопросы</h2>
<?php foreach ($faq_entities as $faq_pair) : ?>
  <details class="lx-faq"><summary><?php echo htmlspecialchars($faq_pair[0], ENT_QUOTES, 'UTF-8'); ?></summary><p><?php echo $faq_pair[1]; ?></p></details>
<?php endforeach; ?>
</section>

<?php
$lx_lead_topic = 'Заявка: споры по товарным знакам (лендинг)';
$lx_lead_tomail = 'Споры по товарным знакам — заявка с сайта';
$lx_lead_consent_form = 'lx-spory-tm-landing';
include __DIR__ . '/blocks/lireate-contact-section.inc.php';
?>

<section class="lx-section lx-reveal" id="related">
  <span class="lx-section-label">LIREATE</span>
  <h2>Смежные услуги</h2>
  <div class="lx-related-grid">
    <a class="lx-related-card" href="/spory_po_ispolzovaniju_tovarnogo_znaka/"><span class="lx-related-card-type">Услуга</span><strong>Судебные споры по товарным знакам</strong><p class="lx-related-card-desc">Действующая страница о защите в суде</p></a>
    <a class="lx-related-card" href="/vozrazhenie_protiv_registracii_tovarnogo_znaka/"><span class="lx-related-card-type">Услуга</span><strong>Возражение против регистрации ТЗ</strong></a>
    <a class="lx-related-card" href="/findtz/"><span class="lx-related-card-type">Услуга</span><strong>Проверка товарного знака</strong></a>
    <a class="lx-related-card" href="/registraciya_tovarnogo_znaka/"><span class="lx-related-card-type">Услуга</span><strong>Регистрация товарного знака</strong></a>
  </div>
</section>

</main>

<?php include __DIR__ . '/lireate-service-footer.inc.php'; ?>
<?php include __DIR__ . '/blocks/lireate-sticky-mobile.inc.php'; ?>

<aside class="lx-dock" aria-label="Быстрый контакт">
  <a href="#contact" class="lx-dock-lead" title="Обсудить мой спор" aria-label="Обсудить мой спор"></a>
  <a id="dock-telegram" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" title="Telegram" aria-label="Telegram" target="_blank" rel="noopener noreferrer"></a>
  <a id="dock-max" class="lx-dock-max" href="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" title="MAX" aria-label="MAX" target="_blank" rel="noopener noreferrer"></a>
</aside>

<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-motion-init.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-hero-panel.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-reveal.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-mascot.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-service-extras.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-mobile-bar.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-light-v4.js', $lx_service_asset_dir); ?>"></script><!-- lireate_light_v4 -->
<?php include __DIR__ . '/lireate-lead-scripts.inc.php'; ?>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-contact.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/spory-dispute-form.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/spory-dispute-enhance.js', $lx_service_asset_dir); ?>"></script>
<?php include dirname(__DIR__) . '/_shared/lireate-metrika.inc.php'; ?>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-metrika-goals.js', $lx_service_asset_dir); ?>"></script>
</body>
</html>
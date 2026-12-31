<?php
header('Content-Type: text/html; charset=utf-8');
$path = '/registraciya_tovarnogo_znaka_v_kitae/';
$host = isset($_SERVER['HTTP_HOST']) ? preg_replace('/[^a-zA-Z0-9.\-:]/', '', $_SERVER['HTTP_HOST']) : '';
$site_root = ($host !== '' ? 'https://' . $host : '');
$canonical = $site_root . $path;
$seo_title = 'Регистрация товарного знака в Китае: подача в CNIPA';
$seo_description = 'Регистрация товарного знака в Китае: аудит обозначения, классы МКТУ, перевод, китайская версия бренда и подача в CNIPA. Сопровождение до решения ведомства.';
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
require_once dirname(__DIR__) . '/_shared/lireate-service-nav-links.php';
require_once dirname(__DIR__) . '/_shared/lireate-service-assets.php';
$lx_service_asset_dir = __DIR__;
$lireate_max = LIREATE_MAX_CHAT_URL;
$lireate_metrika_id = getenv('LIREATE_YANDEX_METRIKA_ID');
if ($lireate_metrika_id === false || $lireate_metrika_id === '') {
    $lireate_metrika_id = '526' . '22734'; // pragma: allowlist secret
}
$lx_breadcrumb_current = 'Регистрация ТЗ в Китае';
$lx_review_filter_services = ['registraciya-tovarnogo-znaka-v-kitae', 'prodlenie-tovarnogo-znaka'];
$faq_entities = [
  ['Достаточно ли международной регистрации по Мадриду?', 'Международная заявка по Мадридской системе может охватывать КНР, но на практике действуют сроки и требования CNIPA: представитель в Китае, перевод перечня, ответы на уведомления. Сверяем классы МКТУ и стратегию с <a href="/registraciya_tovarnogo_znaka/">регистрацией в России</a> и портфелем в других странах.'],
  ['Можно ли зарегистрировать знак на русском языке?', 'В заявку подают словесные, изобразительные и комбинированные обозначения. Для рынка КНР часто готовят транслитерацию, латиницу или иероглифы — это влияет на восприятие и риски сходства; прорабатываем до подачи, а не после отказа.'],
  ['Кто может быть заявителем?', 'Заявителем может выступать иностранное юридическое лицо или предприниматель при соблюдении правил представителя в КНР. Данные заявителя и цепочка прав на бренд согласуются до формирования пакета для CNIPA.'],
  ['Гарантируете ли регистрацию?', 'Нет. Решение принимает CNIPA по результатам экспертизы. Мы снижаем формальные риски, готовим перевод и аргументированные ответы на уведомления, но не обещаем регистрацию или конкретную дату в реестре.'],
  ['Сколько стоит сопровождение?', 'Вознаграждение LIREATE зависит от числа классов МКТУ, объёма перевода, ответов на отказы и участия поверенного в КНР. Официальные пошлины CNIPA оплачиваются отдельно по тарифам ведомства; ориентиры — в блоке <a href="#pricing">стоимость и сроки</a>, смета после брифа.'],
  ['Нужна ли отдельная регистрация, если знак уже есть в РФ?', 'Свидетельство Роспатента не заменяет национальную охрану в КНР в типовых сценариях экспорта. Параллельную подачу в России и Китае согласуем по портфелю; госпошлины Роспатента за базовый цикл (1 класс) — ориентир 35&nbsp;000&nbsp;₽ по п.&nbsp;2.1, 2.4 и 2.11, см. <a href="/registraciya_tovarnogo_znaka/#pricing">регистрацию в России</a>.'],
  ['Как начать?', 'Оставьте заявку на странице или напишите в Telegram или Max: приложите макет знака, описание товаров и планов по маркетплейсам КНР. После брифа согласуем аудит, маршрут CNIPA и смету сопровождения.'],
];
$lx_page_updated_iso = '2026-12-25';
$lx_trust_verified = array(
    array(
        'title' => 'Опыт бюро',
        'text' => 'Патентное бюро Лирейт работает с 2015 года: товарные знаки в России и за рубежом, сопровождение подачи и переписки с ведомствами.',
    ),
    array(
        'title' => 'Юридическое лицо',
        'text' => 'ООО «ЛИРЕЙТ», ИНН 1648040894, ОГРН 1151673001578.', // pragma: allowlist secret
    ),
    array(
        'title' => 'Патентный поверенный',
        'text_html' => 'Хайретдинов Рустем Афузалович — регистрационный номер 2230 в реестре Роспатента; копия свидетельства — в <a href="/docs/">разделе «Документы»</a>.',
    ),
    array(
        'title' => 'Прозрачная смета',
        'text' => 'Вознаграждение LIREATE, пошлины CNIPA и услуги представителя в КНР показываем отдельными строками; решение о регистрации принимает CNIPA.',
    ),
);
$schema_graph = [
  '@context' => 'https://schema.org',
  '@graph' => [
    [
      '@type' => 'Service',
      '@id' => $canonical . '#service',
      'name' => 'Регистрация товарного знака в Китае',
      'serviceType' => 'Сопровождение подачи товарного знака в CNIPA',
      'url' => $canonical,
      'description' => $seo_description,
      'areaServed' => 'CN',
      'dateModified' => $lx_page_updated_iso,
      'provider' => ['@id' => $canonical . '#organization'],
      'offers' => [
        '@type' => 'Offer',
        'url' => $canonical . '#pricing',
        'priceCurrency' => 'RUB',
        'availability' => 'https://schema.org/InStock',
        'description' => 'Сопровождение LIREATE в CNIPA — по смете после брифа; официальные пошлины КНР оплачиваются отдельно, фиксированную сумму CNIPA на странице не указываем.',
      ],
    ],
    ['@type' => ['LegalService', 'Organization'], '@id' => $canonical . '#organization', 'name' => 'LIREATE', 'url' => $site_root . '/', 'telephone' => '+7-960-048-49-57', 'sameAs' => [$lireate_telegram, $lireate_whatsapp, $lireate_max]],
    ['@type' => 'BreadcrumbList', 'itemListElement' => lireate_breadcrumb_schema_items($site_root, 'Регистрация ТЗ в Китае', $canonical)],
    ['@type' => 'FAQPage', 'mainEntity' => array_map(function ($pair) {
      return ['@type' => 'Question', 'name' => $pair[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($pair[1])]];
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
<body class="lsv7-managed lireate-svc-body lireate-theme-light-v4">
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

<main id="primary" class="lireate-svc-page registraciya-tovarnogo-znaka-v-kitae-page" role="main" tabindex="-1">

<?php include __DIR__ . '/blocks/lireate-breadcrumbs.inc.php'; ?>

<section class="lx-hero" id="top">
  <div class="lx-hero-mascot-slot" data-lx-mascot="china"></div>
  <div>
    <p class="lx-eyebrow">LIREATE · товарные знаки · Китай · CNIPA</p>
    <h1>Регистрация товарного знака в&nbsp;Китае</h1>
    <p class="lx-hero-lead">Маршрут подачи в CNIPA: аудит знака, классы МКТУ, перевод и ответы на уведомления — без гарантий исхода экспертизы.</p>
    <div class="lx-tags" aria-label="Темы услуги">
      <span>CNIPA</span><span>МКТУ</span><span>Мадрид / КНР</span><span>Маркетплейсы</span>
    </div>
    <div class="lx-hero-cta">
      <a class="lx-btn lx-btn-primary" href="#contact">Оставить заявку</a>
      <a class="lx-btn lx-btn-ghost lx-btn--with-icon" id="hero-telegram" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="telegram"><span>Написать в Telegram</span></a>
      <a class="lx-btn lx-btn-ghost lx-btn--with-icon" id="hero-max" href="<?php echo htmlspecialchars(defined('LIREATE_MAX_CHANNEL_URL') ? LIREATE_MAX_CHANNEL_URL : 'https://max.ru/channel_lireate', ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max"><span>Написать в Max</span></a>
    </div>
    <div class="lx-hero-mini">
      <div class="lx-mini-stat"><strong class="lx-stat-value">12+ мес.</strong><span>типичный цикл экспертизы</span></div>
      <div class="lx-mini-stat"><strong class="lx-stat-value">6 этапов</strong><span>маршрут работ</span></div>
      <div class="lx-mini-stat"><strong class="lx-stat-value">2 языка</strong><span>русский и китайский</span></div>
    </div>
  </div>
  <div class="lx-glass lx-glass-anim" aria-label="Маршрут заявки в CNIPA">
    <div class="lx-panel-head"><span>Маршрут · ориентиры</span><span class="lx-live">CNIPA</span></div>
    <div class="lx-kpi-row">
      <div class="lx-kpi"><b class="lx-stat-value">6 этапов</b><small>сопровождение</small></div>
      <div class="lx-kpi"><b class="lx-stat-value">45 классов</b><small>МКТУ</small></div>
      <div class="lx-kpi"><b class="lx-stat-value">2 языка</b><small>документы</small></div>
    </div>
    <ul class="lx-feed">
      <li>Аудит обозначения и коллизий в реестрах</li>
      <li>Пакет документов и перевод подачи</li>
      <li>Ответ на уведомление экспертизы в срок</li>
      <li>Запись в реестре после решения CNIPA</li>
    </ul>
    <div class="lx-route" role="img" aria-label="Путь заявки в Китае">
      <ol class="lx-route-steps">
        <li><span class="lx-route-node">RU</span><span class="lx-route-label">бренд</span></li>
        <li><span class="lx-route-node">CNIPA</span><span class="lx-route-label">подача</span></li>
        <li><span class="lx-route-node">МКТУ</span><span class="lx-route-label">классы</span></li>
        <li><span class="lx-route-node lx-route-node--wide">Экспертиза</span><span class="lx-route-label">CNIPA</span></li>
        <li><span class="lx-route-node">Реестр</span><span class="lx-route-label">регистрация</span></li>
      </ol>
    </div>
  </div>
</section>

<section class="lx-section lx-reveal" id="when">
  <span class="lx-section-label">Когда нужна</span>
  <h2>Регистрация знака в Китае: сигналы к действию</h2>
  <p>Российское или мадридское свидетельство не заменяет национальную охрану во всех сценариях экспорта. Если вы выходите на маркетплейсы КНР, открываете дистрибуцию или OEM-производство, знак лучше занять заранее — в Китае действует принцип «первым подал».</p>
  <div class="lx-carousel" data-lx-carousel tabindex="0" aria-label="Когда нужна регистрация в Китае">
    <button type="button" class="lx-carousel-prev" aria-label="Предыдущий слайд">‹</button>
    <div class="lx-carousel-viewport">
      <ol class="lx-carousel-track">
        <li class="lx-carousel-slide"><article class="lx-card"><h3>Маркетплейсы</h3><p>Жалобы на карточки и бренд без локальной регистрации сложнее.</p></article></li>
        <li class="lx-carousel-slide"><article class="lx-card"><h3>OEM / дистрибьютор</h3><p>Риск регистрации сходного знака партнёром.</p></article></li>
        <li class="lx-carousel-slide"><article class="lx-card"><h3>Иероглифы бренда</h3><p>Транслитерация и смысл до подачи в CNIPA.</p></article></li>
        <li class="lx-carousel-slide"><article class="lx-card"><h3>Портфель РФ + КНР</h3><p>Синхронизация с <a href="/registraciya_tovarnogo_znaka/">регистрацией в России</a>.</p></article></li>
        <li class="lx-carousel-slide"><article class="lx-card"><h3>После отказа</h3><p>Аргументированный ответ на уведомление CNIPA.</p></article></li>
      </ol>
    </div>
    <button type="button" class="lx-carousel-next" aria-label="Следующий слайд">›</button>
    <div class="lx-carousel-dots"></div>
  </div>
</section>

<section class="lx-section lx-reveal" id="program">
  <span class="lx-section-label">Как работаем</span>
  <h2>Шесть этапов сопровождения в CNIPA</h2>
  <div class="lx-steps-walk" data-lx-steps-walk>
    <div class="lx-steps-walk-mascot-slot" aria-hidden="true"></div>
    <ol class="lx-steps-walk-list">
      <li class="lx-steps-walk-step"><span class="lx-card-num">01</span><h3>Аудит</h3><p><strong>3–7 дней.</strong> Коллизии, классы МКТУ, формат знака.</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">02</span><h3>Документы</h3><p><strong>5–10 дней.</strong> Перевод, представитель, макет.</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">03</span><h3>Подача</h3><p><strong>1–3 дня.</strong> Взаимодействие с поверенным в КНР.</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">04</span><h3>Экспертиза</h3><p><strong>месяцы.</strong> Сроки CNIPA, без фиксированной даты.</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">05</span><h3>Ответ на отказ</h3><p><strong>по уведомлению.</strong> Доводы и уточнение перечня.</p></li>
      <li class="lx-steps-walk-step"><span class="lx-card-num">06</span><h3>Реестр</h3><p><strong>по решению.</strong> Пошлины за регистрацию и свидетельство.</p></li>
    </ol>
  </div>
</section>

<section class="lx-section lx-reveal" id="context">
  <span class="lx-section-label">Контекст</span>
  <h2>МКТУ, маркетплейсы и правовая рамка</h2>
  <p>Перечень товаров и услуг формулируем под реальный ассортимент и планы на маркетплейсах — без заведомо неохраняемых формулировок. Национальная подача идёт по правилам CNIPA; международный маршрут через ВОИС возможен, стратегию выбираем после аудита портфеля.</p>
  <p>Для комбинированных знаков отдельно прорабатываем китайскую версию: транслитерация, смысл иероглифов, культурные риски. Ссылки на первоисточники: <a href="https://www.cnipa.gov.cn/" target="_blank" rel="noopener noreferrer">CNIPA</a>, <a href="https://www.wipo.int/" target="_blank" rel="noopener noreferrer">ВОИС</a>.</p>
  <p>В КНР классификация тоже опирается на МКТУ, но перечень позиций в заявке CNIPA часто требует подклассов и уточнений на китайском языке. То, что в российской заявке охраняется в одной формулировке, в китайской ведомости может быть разбито на несколько строк — перевод делают не «дословно с сайта», а с учётом практики местной экспертизы.</p>
  <p>Два рабочих маршрута для иностранных компаний: национальная заявка в CNIPA через представителя в Китае и международная регистрация по Мадридской системе с указанием КНР. Мадридский дизайн экономит подачу на несколько стран, но не отменяет локальную экспертизу и возможные отказы; иногда параллельно готовят национальную подачу на ключевые классы.</p>
  <p>Транслитерация бренда на латинице в китайский контекст — отдельная задача: фонетическая близость, отсутствие нежелательного смысла в иероглифах и сходство с уже зарегистрированными знаками проверяют до оплаты пошлин CNIPA. Российское свидетельство не блокирует автоматически подачу третьим лицом в Китае — принцип «первым подал» в практике КНР особенно жёсток для маркетплейсов.</p>
  <ul class="lx-checklist">
    <li>Макет знака и перечень товаров в бизнес-формулировках</li>
    <li>Данные заявителя и цепочка владения брендом</li>
    <li>Сведения о заявках в РФ и по Мадриду</li>
  </ul>
  <h3>Правовая справка: Россия и КНР (общие принципы)</h3>
  <p>Товарный знак территориален: российское свидетельство действует на территории РФ (ст.&nbsp;1477, 1481 ГК РФ), китайская регистрация CNIPA — в КНР. Наличие регистрации в одной стране не блокирует подачу на тот же знак в другой, если местный реестр свободен.</p>
  <p>Национальная заявка в Китайе подаётся в CNIPA через представителя, зарегистрированного для работы с иностранными заявителями; документы оформляют на китайском языке согласно правилам ведомства (<a href="https://www.cnipa.gov.cn/" target="_blank" rel="noopener noreferrer">cnipa.gov.cn</a>). Экспертиза CNIPA проверяет абсолютные и относительные основания отказа по местному закону; сроки рассмотрения задаёт ведомство, мы не фиксируем их контрактом.</p>
  <p>Международная регистрация по Мадридской системе ВОИС (<a href="https://www.wipo.int/madrid/" target="_blank" rel="noopener noreferrer">ВОИС, Мадрид</a>) начинается с базовой заявки или регистрации в стране происхождения, затем в заявлении указывают Китай как охраняемую территорию. CNIPA всё равно проводит экспертизу по своим правилам; международная заявка не означает автоматическую регистрацию.</p>
  <p>Классификация товаров и услуг в КНР также основана на МКТУ, но перечень позиций в форме CNIPA может требовать подклассов и стандартных формулировок на китайском. Перевод российского перечня «один в один» без проверки практики CNIPA часто приводит к запросам на уточнение или сокращение позиций.</p>
  <p>Транслитерация и подбор китайских иероглифов для латинского или русского бренда — отдельный этап: оценивают звучание, отсутствие нежелательного смысла и сходство с ранее зарегистрированными обозначениями в тех же классах. Это не вытекает автоматически из макета, подготовленного для Роспатента.</p>
  <p>Для защиты на маркетплейсах в КНР обычно требуют местное свидетельство или подтверждение прав; формат проверки площадки меняется — сверяйте актуальные правила торговой площадки. Сопровождение LIREATE ограничивается договорённой подготовкой и взаимодействием с представителем; решение CNIPA исходит из ведомства.</p>
</section>

<section class="lx-section lx-reveal" id="terms">
  <span class="lx-section-label">Сроки и стоимость</span>
  <h2>Ориентиры CNIPA и смета сопровождения</h2>
  <p>Сроки экспертизы CNIPA не фиксируются договором LIREATE; ниже — типовые этапы подготовки. Пошлины ведомства КНР и вознаграждение бюро разделены: суммы CNIPA зависят от тарифов и классов, мы не публикуем вымышленные «цены CNIPA».</p>
  <div class="lx-timeline" data-lx-timeline>
    <div class="lx-timeline-mascot" aria-hidden="true"></div>
    <ol class="lx-timeline-steps">
      <li class="lx-timeline-step"><strong>Аудит — 1 неделя</strong><p>Коллизии и классы.</p></li>
      <li class="lx-timeline-step"><strong>Подача — 1–2 недели</strong><p>Документы и перевод.</p></li>
      <li class="lx-timeline-step"><strong>Экспертиза — 12+ мес.</strong><p>Очередь CNIPA, ответы на запросы.</p></li>
      <li class="lx-timeline-step"><strong>Реестр — по решению</strong><p>Без гарантии даты регистрации.</p></li>
    </ol>
  </div>
  <div class="lx-table-wrap lx-table-wrap--stack" role="region" aria-label="Ориентиры по срокам CNIPA" tabindex="0">
    <table class="lx-table lx-table--stack">
      <thead>
        <tr><th scope="col">Этап</th><th scope="col">Ориентир</th><th scope="col">Комментарий</th></tr>
      </thead>
      <tbody>
        <tr><td data-label="Этап">Аудит обозначения</td><td data-label="Ориентир">около 1 недели</td><td data-label="Комментарий">Коллизии, классы МКТУ, формат знака</td></tr>
        <tr><td data-label="Этап">Подача в CNIPA</td><td data-label="Ориентир">1–2 недели</td><td data-label="Комментарий">Перевод, макет, взаимодействие с представителем в КНР</td></tr>
        <tr><td data-label="Этап">Экспертиза CNIPA</td><td data-label="Ориентир">12+ месяцев</td><td data-label="Комментарий">Очередь ведомства, запросы и ответы в срок уведомления</td></tr>
        <tr><td data-label="Этап">Регистрация в реестре</td><td data-label="Ориентир">по решению CNIPA</td><td data-label="Комментарий">Пошлины за регистрацию и свидетельство — по тарифам CNIPA</td></tr>
      </tbody>
    </table>
  </div>
  <h3 id="pricing">Стоимость: LIREATE, CNIPA и регистрация в России</h3>
  <div class="lx-table-wrap lx-table-wrap--stack" role="region" aria-label="Смета сопровождения и смежные ориентиры" tabindex="0">
    <table class="lx-table lx-table--stack">
      <thead>
        <tr><th scope="col">Статья</th><th scope="col">Что входит</th><th scope="col">Ориентир</th></tr>
      </thead>
      <tbody>
        <tr><td data-label="Статья">Сопровождение LIREATE в CNIPA</td><td data-label="Что входит">Аудит, перевод, подача, ответы на уведомления</td><td data-label="Ориентир">по смете после брифа</td></tr>
        <tr><td data-label="Статья">Пошлины и услуги в КНР</td><td data-label="Что входит">Официальные платежи CNIPA и работа представителя</td><td data-label="Ориентир">по тарифам CNIPA и договору с поверенным; сверяйте на <a href="https://www.cnipa.gov.cn/" target="_blank" rel="noopener noreferrer">cnipa.gov.cn</a></td></tr>
        <tr><td data-label="Статья">Госпошлины Роспатента (РФ, 1 класс МКТУ)</td><td data-label="Что входит">Формальная и содержательная экспертиза, регистрация и свидетельство — п.&nbsp;2.1, 2.4, 2.11</td><td data-label="Ориентир">35&nbsp;000&nbsp;₽ — см. <a href="/registraciya_tovarnogo_znaka/#pricing">регистрацию товарного знака в России</a></td></tr>
      </tbody>
    </table>
  </div>
  <p class="lx-calc-note">Таблица не является публичной офертой. Решение о регистрации принимает CNIPA; суммы в КНР уточняйте по актуальным тарифам.</p>
</section>

<section class="lx-section lx-reveal" id="compare">
  <span class="lx-section-label">Сравнение</span>
  <h2>Без китайской регистрации и с сопровождением</h2>
  <div class="lx-compare" data-lx-compare>
    <div class="lx-compare-panel lx-compare-before">
      <h3>Без регистрации в КНР</h3>
      <ul><li>Риск сходной заявки третьих лиц</li><li>Сложнее жалобы на маркетплейсах</li><li>Споры с дистрибьютором о бренде</li></ul>
    </div>
    <div class="lx-compare-panel lx-compare-after" aria-hidden="true">
      <h3>С сопровождением LIREATE</h3>
      <ul><li>Аудит и маршрут CNIPA</li><li>Перевод и ответы на уведомления</li><li>Связка с портфелем в РФ</li></ul>
    </div>
    <input type="range" class="lx-compare-range" min="0" max="100" value="50" aria-label="Сдвиньте для сравнения вариантов">
  </div>
</section>

<section class="lx-section lx-reveal" id="quiz">
  <span class="lx-section-label">Мини-тест</span>
  <h2>Нужна ли вам регистрация в Китае?</h2>
  <div class="lx-quiz" data-lx-quiz data-lx-quiz-threshold="2" data-lx-quiz-yes="Похоже, стоит начать с аудита знака для КНР." data-lx-quiz-no="Пока достаточно самопроверки; при выходе на рынок — консультация.">
    <div class="lx-quiz-mascot" aria-hidden="true"></div>
    <div class="lx-quiz-step"><h3>Продаёте или планируете продажи в Китае?</h3><div class="lx-quiz-options"><button type="button" data-quiz-answer data-quiz-weight="2">Да</button><button type="button" data-quiz-answer data-quiz-weight="0">Нет</button></div></div>
    <div class="lx-quiz-step" hidden><h3>Есть дистрибьютор или OEM в КНР?</h3><div class="lx-quiz-options"><button type="button" data-quiz-answer data-quiz-weight="2">Да</button><button type="button" data-quiz-answer data-quiz-weight="1">Обсуждаем</button></div></div>
    <div class="lx-quiz-step" hidden><h3>Знак уже подан в CNIPA?</h3><div class="lx-quiz-options"><button type="button" data-quiz-answer data-quiz-weight="0">Да</button><button type="button" data-quiz-answer data-quiz-weight="2">Нет</button></div></div>
    <div class="lx-quiz-verdict" hidden><p data-quiz-result></p><a class="lx-btn lx-btn-primary" href="#contact">Получить консультацию</a></div>
  </div>
</section>

<section class="lx-section lx-reveal" id="risks">
  <span class="lx-section-label">Риски</span>
  <h2>Типовые риски без регистрации в КНР</h2>
  <div class="lx-risk-grid">
    <div class="lx-risk-item"><h3>Чужая заявка</h3><p>Сходное обозначение может занять агент или конкурент.</p></div>
    <div class="lx-risk-item"><h3>Ребрендинг</h3><p>Инвестиции в локализацию при занятом имени.</p></div>
    <div class="lx-risk-item"><h3>Карточки на площадках</h3><p>Жалобы и блокировки без подтверждения прав.</p></div>
  </div>
</section>

<?php include __DIR__ . '/blocks/lireate-trust.inc.php'; ?>

<?php include __DIR__ . '/blocks/lireate-reviews.inc.php'; ?>

<section class="lx-section lx-reveal" id="faq">
  <span class="lx-section-label">FAQ</span>
  <h2>Вопросы о регистрации в Китае</h2>
<?php foreach ($faq_entities as $faq_pair) : ?>
  <details class="lx-faq"><summary><?php echo htmlspecialchars($faq_pair[0], ENT_QUOTES, 'UTF-8'); ?></summary><p><?php echo $faq_pair[1]; ?></p></details>
<?php endforeach; ?>
</section>

<?php
$lx_lead_topic = 'Заявка: регистрация ТЗ в Китае';
$lx_lead_tomail = 'Регистрация ТЗ в Китае — заявка с сайта';
$lx_lead_consent_form = 'lx-registraciya-kitae';
include __DIR__ . '/blocks/lireate-contact-section.inc.php';
?>

<section class="lx-section lx-reveal" id="related">
  <span class="lx-section-label">LIREATE</span>
  <h2>Смежные услуги и материалы</h2>
  <div class="lx-related-grid">
    <a class="lx-related-card" href="/registraciya_tovarnogo_znaka/"><span class="lx-related-card-type">Услуга</span><strong>Регистрация ТЗ в России</strong></a>
    <a class="lx-related-card" href="/prodlenie_tovarnogo_znaka/"><span class="lx-related-card-type">Услуга</span><strong>Продление товарного знака</strong></a>
    <a class="lx-related-card" href="/findtz/"><span class="lx-related-card-type">Услуга</span><strong>Проверка товарного знака</strong></a>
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
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-quiz.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-timeline.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-compare.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-reviews.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-mobile-bar.js', $lx_service_asset_dir); ?>"></script>
<?php include __DIR__ . '/lireate-lead-scripts.inc.php'; ?>
<?php include dirname(__DIR__) . '/_shared/lireate-metrika.inc.php'; ?>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-metrika-goals.js', $lx_service_asset_dir); ?>"></script>
  <script defer src="/template/js/lireate-service-metrika-goals.js?v=20261111svc3"></script><!-- lireate_design_service_mobile_bar_js_v1 -->
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-light-v4.js', $lx_service_asset_dir); ?>"></script><!-- lireate_light_v4 -->
</body>
</html>

<?php
header('Content-Type: text/html; charset=utf-8');
$path = '/draft/avtorskie-prava-design-preview/';
$host = isset($_SERVER['HTTP_HOST']) ? preg_replace('/[^a-zA-Z0-9.\-:]/', '', $_SERVER['HTTP_HOST']) : '';
$site_base = ($host !== '' ? 'https://' . $host : '');
$canonical = $site_base . $path;
$seo_title = 'Авторские права — макет дизайна | LIREATE';
$seo_description = 'Помощь при копировании фото, текстов, дизайна и программ в РФ. Проверим права и доказательства, подготовим претензию и позицию по спору. Лирейт.';
$og_type = 'website';
$og_image = $site_base . '/template/images/OG_image.jpg';
$lireate_phone_display = '+7 (960) 048-49-57';
$lireate_phone_tel = 'tel:+79600484957';
$lireate_telegram = 'https://t.me/lireate_patent';
$lireate_whatsapp = 'https://wa.me/79600484957';
require_once dirname(__DIR__) . '/_shared/lireate-service-messenger-include.inc.php';
require_once dirname(__DIR__) . '/_shared/lireate-service-nav-links.php';
require_once dirname(__DIR__) . '/zashchita-avtorskih-prav/lireate-service-assets.php';
$lx_service_asset_dir = __DIR__;
$lireate_max = LIREATE_MAX_CHAT_URL;
$faq_entities = array(
  array(
    'Какие документы передать для оценки спора?',
    'Исходные файлы и материалы, договоры с авторами и подрядчиками, переписка, скриншоты или иная фиксация использования. При наличии — сведения о регистрации программы (ст. 1262 ГК РФ). Список уточняется по ситуации.',
  ),
  array(
    'Что входит в сопровождение и как определяется стоимость?',
    'После анализа документов согласуем объём: аудит прав, подготовка претензии и ответа, переговоры и при необходимости судебное представительство. Услуги LIREATE — по смете; госпошлины оплачиваются отдельно.',
  ),
  array(
    'От чего зависит выбор судебной стратегии?',
    'От предмета спора, доказательств, позиции сторон и процессуального порядка. Возможны требования по ст. 1250, 1252, 1301 ГК РФ; для споров с юрлицами в общем порядке нужна досудебная претензия (ст. 4 АПК РФ). Исход суда не предсказываем.',
  ),
  array(
    'Какая ответственность за нарушение?',
    'По ст. 1301 ГК РФ суд может определить компенсацию от 10&nbsp;000 до 5&nbsp;000&nbsp;000 руб. либо в двукратном размере стоимости использования. Конкретную сумму определяет суд.',
  ),
  array(
    'Гарантируете ли выигрыш в суде?',
    'Нет. Решения принимают суды, платформы и ведомства. Мы готовим позицию и доказательства и сопровождаем дело на согласованных этапах.',
  ),
);
$schema_graph = array(
  '@context' => 'https://schema.org',
  '@graph' => array(
    array(
      '@type' => 'Service',
      '@id' => $canonical . '#service',
      'name' => 'Авторские права — юридическое сопровождение',
      'url' => $canonical,
      'description' => $seo_description,
      'areaServed' => 'RU',
      'provider' => array('@id' => $canonical . '#organization'),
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
      'itemListElement' => lireate_breadcrumb_schema_items($site_base, 'Авторские права (макет)', $canonical),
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
$sk_hero_slides = array(
  array(
    'name' => 'Габдрахманова Эльвира Дамировна',
    'role' => 'Руководитель отдела регистрации РИД',
    'photo' => lireate_service_asset_href('assets/team/hero-gabdrakhmanova-elvira-2026-11.jpg', $lx_service_asset_dir),
  ),
  array(
    'name' => 'Квасова Анна Андреевна',
    'role' => 'Руководитель отдела регистрации товарных знаков',
    'photo' => lireate_service_asset_href('assets/team/hero-kvasova-registraciya.webp', $lx_service_asset_dir),
  ),
  array(
    'name' => 'Ульданова Алёна Анатольевна',
    'role' => 'Специалист по сопровождению регистрации',
    'photo' => lireate_service_asset_href('assets/team/hero-uldanova-prolongation.webp', $lx_service_asset_dir),
  ),
  array(
    'name' => 'Сенатова Валерия Станиславовна',
    'role' => 'Специалист отдела регистрации РИД',
    'photo' => lireate_service_asset_href('assets/team/person-7.jpg', $lx_service_asset_dir),
  ),
);
$sk_hero_json = json_encode($sk_hero_slides, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$sk_quote_photo = lireate_service_asset_href('assets/team/hero-gabdrakhmanova-elvira-2026-11.jpg', $lx_service_asset_dir);
?><!DOCTYPE html>
<html lang="ru" class="sk-html" data-lireate-telegram="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" data-lireate-whatsapp="<?php echo htmlspecialchars($lireate_whatsapp, ENT_QUOTES, 'UTF-8'); ?>" data-lireate-max="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>">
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
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/ap-design-slopek.css', $lx_service_asset_dir); ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script type="application/ld+json"><?php echo json_encode($schema_graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
</head>
<body class="sk-page lireate-svc-body">

<div class="sk-potter-shell">
  <header class="lx-nav-pill sk-potter-pill" role="banner">
    <a class="sk-potter-logo" href="/">LIREATE</a>
    <nav class="sk-potter-nav" data-sk-nav-panel aria-label="Разделы страницы">
      <a href="#intro">Введение</a>
      <a href="#services">Услуги</a>
      <a href="#komanda">Команда</a>
      <a href="#detail">Подробно</a>
      <a href="#faq">FAQ</a>
      <a href="#contact">Заявка</a>
    </nav>
    <a class="sk-potter-cta" href="#contact">Получить консультацию</a>
    <button type="button" class="sk-potter-toggle" data-sk-nav-toggle aria-expanded="false" aria-controls="sk-nav-panel">
      Меню <span class="sk-potter-toggle-bars" aria-hidden="true"></span>
    </button>
  </header>
</div>

<main id="primary" class="lireate-svc-page sk-main" role="main" tabindex="-1">

<section class="sk-hero" id="top">
  <div class="sk-wrap sk-hero-grid">
    <div class="sk-hero-copy">
      <p class="sk-breadcrumb"><a href="/">Главная</a> › Авторские права</p>
      <h1>Ваше бюро по <span class="sk-accent">авторским правам</span></h1>
      <p class="sk-hero-lead">Фото, тексты, дизайн и программы: проверим права и доказательства, подготовим претензию, ответ и позицию для суда по ГК РФ ч. 4.</p>
      <div class="sk-hero-actions">
        <a class="sk-btn sk-btn-primary" href="#contact" data-sk-scroll-contact>Обсудить ситуацию →</a>
        <a class="sk-btn sk-btn-ghost" href="#services">Наши услуги →</a>
      </div>
      <a class="sk-btn sk-btn-ghost lx-btn--with-icon" id="hero-max" href="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max"><span>Написать в Max</span></a>
    </div>
    <div class="sk-hero-visual" data-sk-hero-team data-sk-hero-slides="<?php echo htmlspecialchars($sk_hero_json, ENT_QUOTES, 'UTF-8'); ?>">
      <img class="sk-hero-photo" data-sk-hero-img alt="<?php echo htmlspecialchars($sk_hero_slides[0]['name'], ENT_QUOTES, 'UTF-8'); ?>" width="640" height="960" src="<?php echo htmlspecialchars($sk_hero_slides[0]['photo'], ENT_QUOTES, 'UTF-8'); ?>">
      <div class="sk-hero-card">
        <strong data-sk-hero-name><?php echo htmlspecialchars($sk_hero_slides[0]['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
        <span data-sk-hero-role><?php echo htmlspecialchars($sk_hero_slides[0]['role'], ENT_QUOTES, 'UTF-8'); ?></span>
      </div>
      <div class="sk-hero-nav">
        <button type="button" data-sk-hero-prev aria-label="Предыдущий сотрудник">‹</button>
        <button type="button" data-sk-hero-next aria-label="Следующий сотрудник">›</button>
      </div>
    </div>
  </div>
</section>

<section class="sk-intro" id="intro">
  <div class="sk-wrap sk-intro-grid">
    <div>
      <p class="sk-kicker">Авторское право</p>
      <h2>Защищаем произведения, <span class="sk-accent">регулируем использование</span></h2>
      <p>Авторское право по ГК РФ охраняет форму выражения результата творческого труда (ст. 1259), а не идею. Мы помогаем правообладателям и тем, кому направили претензию: сопоставляем объекты, договоры, факт копирования и выбираем маршрут — от переговоров до суда.</p>
      <p>Работаем с фотографиями, текстами, дизайном, вёрсткой и программами для ЭВМ. Исход суда и размер компенсации не обещаем: оцениваем документы и предлагаем согласованные шаги.</p>
    </div>
    <aside class="sk-alert-card">
      <h3>Получили претензию за фото, текст или видео?</h3>
      <p>Проверим основания требования, сроки и приложения. Подскажем, что ответить и какие документы собрать.</p>
      <ol>
        <li>Передайте текст претензии и материалы об использовании</li>
        <li>Оценим авторство, договоры и факт копирования</li>
        <li>Согласуем ответ, переговоры или подготовку к суду</li>
      </ol>
      <a class="sk-btn sk-btn-primary" href="#contact" data-sk-scroll-contact>Разобрать претензию →</a>
    </aside>
  </div>
</section>

<section class="sk-services" id="services">
  <div class="sk-wrap">
    <p class="sk-kicker">Услуги</p>
    <h2>Чем помогаем <span class="sk-accent">по авторскому праву</span></h2>
    <div class="sk-svc-grid">
      <a class="sk-svc-card" href="#detail-01"><span class="sk-svc-num">01</span><span class="sk-svc-arrow" aria-hidden="true">↓</span><h3>Договоры и лицензии на использование</h3></a>
      <a class="sk-svc-card" href="#detail-02"><span class="sk-svc-num">02</span><span class="sk-svc-arrow" aria-hidden="true">↓</span><h3>Претензия нарушителю и переговоры</h3></a>
      <a class="sk-svc-card" href="#detail-03"><span class="sk-svc-num">03</span><span class="sk-svc-arrow" aria-hidden="true">↓</span><h3>Ответ на претензию и досудебный порядок</h3></a>
      <a class="sk-svc-card" href="#detail-04"><span class="sk-svc-num">04</span><span class="sk-svc-arrow" aria-hidden="true">↓</span><h3>Судебная защита и компенсация</h3></a>
      <a class="sk-svc-card" href="#detail-05"><span class="sk-svc-num">05</span><span class="sk-svc-arrow" aria-hidden="true">↓</span><h3>Права на программы для ЭВМ</h3></a>
      <a class="sk-svc-card sk-svc-card--accent" href="#contact"><span class="sk-svc-num">Другое</span><span class="sk-svc-arrow" aria-hidden="true">↓</span><h3>Другой вопрос по авторским правам?</h3></a>
    </div>
  </div>
</section>

<section class="sk-quote" id="komanda">
  <div class="sk-wrap sk-quote-grid">
    <div class="sk-quote-photo-wrap">
      <span class="sk-quote-photo-accent" aria-hidden="true"></span>
      <img class="sk-quote-photo" alt="Габдрахманова Эльвира Дамировна" width="480" height="640" src="<?php echo htmlspecialchars($sk_quote_photo, ENT_QUOTES, 'UTF-8'); ?>">
    </div>
    <div>
      <p class="sk-kicker">Команда LIREATE</p>
      <h2><span class="sk-accent">Скопировано</span> — не значит разрешено</h2>
      <p>Размещение чужого фото на сайте, заимствование текста или макета без договора часто образует спор об авторском праве. Мы сопоставляем исходники, договоры с авторами и фиксацию использования, чтобы вы понимали риски и варианты действий.</p>
      <p>Если вы правообладатель — готовим претензию и согласованные документы. Если получили требование — разбираем основания и готовим ответ.</p>
      <p><strong>Габдрахманова Эльвира Дамировна</strong><br><span class="sk-muted">Руководитель отдела регистрации РИД</span></p>
    </div>
  </div>
</section>

<section class="sk-detail sk-detail--dark" id="detail-01">
  <span class="sk-detail-bg-num" aria-hidden="true">01</span>
  <div class="sk-wrap sk-detail-grid">
    <div>
      <p class="sk-detail-index"><em>—</em> 01 / 05</p>
      <h3>Договоры и лицензии на использование произведений</h3>
    </div>
    <div>
      <p>Согласуем условия передачи прав: объём, территория, срок, вознаграждение. Проверяем договоры с подрядчиками, фрилансерами и сотрудниками (ст. 1288, 1295 ГК РФ).</p>
      <ul class="sk-detail-list">
        <li>Лицензионные договоры</li>
        <li>Договоры авторского заказа</li>
        <li>Служебные произведения</li>
        <li>Передача прав на сайт и рекламу</li>
      </ul>
      <div class="sk-detail-actions">
        <a class="sk-btn sk-btn-primary" href="#contact" data-sk-scroll-contact>Написать нам →</a>
        <a class="sk-btn sk-btn-ghost" href="/registraciya_programm_evm/">Регистрация ПО →</a>
      </div>
    </div>
  </div>
</section>

<section class="sk-detail sk-detail--light" id="detail-02">
  <span class="sk-detail-bg-num" aria-hidden="true">02</span>
  <div class="sk-wrap sk-detail-grid">
    <div>
      <p class="sk-detail-index"><em>—</em> 02 / 05</p>
      <h3>Претензия нарушителю и пресечение использования</h3>
    </div>
    <div>
      <p>Фиксируем факт использования без согласия, готовим претензию с требованиями по ст. 1252, 1301 ГК РФ. Параллельно можно обращаться на платформу по её правилам.</p>
      <ul class="sk-detail-list">
        <li>Сбор доказательств и скриншотов</li>
        <li>Расчёт и обоснование требований</li>
        <li>Переговоры о прекращении</li>
        <li>Подготовка иска при необходимости</li>
      </ul>
      <div class="sk-detail-actions">
        <a class="sk-btn sk-btn-primary" href="#contact" data-sk-scroll-contact>Написать нам →</a>
      </div>
    </div>
  </div>
</section>

<section class="sk-detail sk-detail--dark" id="detail-03">
  <span class="sk-detail-bg-num" aria-hidden="true">03</span>
  <div class="sk-wrap sk-detail-grid">
    <div>
      <p class="sk-detail-index"><em>—</em> 03 / 05</p>
      <h3>Ответ на претензию и досудебный порядок</h3>
    </div>
    <div>
      <p>Разбираем требования правообладателя, сроки ответа и приложения. Для споров с организациями в общем случае важен досудебный порядок по ст. 4 АПК РФ.</p>
      <ul class="sk-detail-list">
        <li>Анализ претензии и оснований</li>
        <li>Позиция по авторству и сходству</li>
        <li>Проект ответа и переговоры</li>
        <li>Подготовка к суду при несогласии</li>
      </ul>
      <div class="sk-detail-actions">
        <a class="sk-btn sk-btn-primary" href="#contact" data-sk-scroll-contact>Написать нам →</a>
      </div>
    </div>
  </div>
</section>

<section class="sk-detail sk-detail--light" id="detail-04">
  <span class="sk-detail-bg-num" aria-hidden="true">04</span>
  <div class="sk-wrap sk-detail-grid">
    <div>
      <p class="sk-detail-index"><em>—</em> 04 / 05</p>
      <h3>Судебная защита и компенсация</h3>
    </div>
    <div>
      <p>Готовим иск или отзыв: прекращение нарушения, сбор доказательств, требования по ст. 1250, 1252, 1301 ГК РФ. Компенсация определяется судом в пределах закона.</p>
      <ul class="sk-detail-list">
        <li>Исковое заявление и отзыв</li>
        <li>Процессуальные документы</li>
        <li>Представительство по поручению</li>
        <li>Госпошлина по НК РФ отдельно</li>
      </ul>
      <div class="sk-detail-actions">
        <a class="sk-btn sk-btn-primary" href="#contact" data-sk-scroll-contact>Написать нам →</a>
      </div>
    </div>
  </div>
</section>

<section class="sk-detail sk-detail--dark" id="detail-05">
  <span class="sk-detail-bg-num" aria-hidden="true">05</span>
  <div class="sk-wrap sk-detail-grid">
    <div>
      <p class="sk-detail-index"><em>—</em> 05 / 05</p>
      <h3>Права на программы для ЭВМ и споры с разработчиками</h3>
    </div>
    <div>
      <p>Кому принадлежит код при заказной разработке, как оформить передачу прав. Добровольная регистрация в Роспатенте по ст. 1262 ГК РФ может упростить доказывание, но не заменяет защиту в споре.</p>
      <ul class="sk-detail-list">
        <li>Договоры с разработчиками</li>
        <li>Споры о принадлежности кода</li>
        <li>Регистрация программы в реестре</li>
        <li>Смежные вопросы товарного знака</li>
      </ul>
      <div class="sk-detail-actions">
        <a class="sk-btn sk-btn-primary" href="#contact" data-sk-scroll-contact>Написать нам →</a>
        <a class="sk-btn sk-btn-ghost" href="/registraciya_programm_evm/">Услуга: регистрация ПО →</a>
      </div>
    </div>
  </div>
</section>

<section class="sk-other">
  <span class="sk-detail-bg-num" aria-hidden="true">+</span>
  <div class="sk-wrap sk-detail-grid">
    <div>
      <p class="sk-detail-index"><em>—</em> Другое</p>
      <h3>Остались вопросы по авторскому праву?</h3>
    </div>
    <div>
      <p>Опишите ситуацию: чужой контент на вашем сайте, претензия от правообладателя, спор с подрядчиком или вопрос о нейросетях и исходных данных — согласуем первый этап после краткого описания.</p>
      <ul class="sk-detail-list">
        <li>Аудит документов</li>
        <li>Претензия или ответ</li>
        <li>Переговоры</li>
        <li>Суд по поручению</li>
      </ul>
      <div class="sk-detail-actions">
        <a class="sk-btn sk-btn-primary" href="#contact" data-sk-scroll-contact>Связаться →</a>
        <a class="sk-btn sk-btn-ghost" href="<?php echo htmlspecialchars($lireate_phone_tel, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($lireate_phone_display, ENT_QUOTES, 'UTF-8'); ?></a>
      </div>
    </div>
  </div>
</section>

<section class="sk-faq" id="faq">
  <div class="sk-wrap sk-faq-grid">
    <div>
      <p class="sk-kicker">FAQ</p>
      <h2>Частые вопросы <span class="sk-accent">об авторском праве</span></h2>
      <p>Не нашли ответ — <a href="#contact" data-sk-scroll-contact>напишите нам</a>, ответим после уточнения ситуации.</p>
    </div>
    <div>
<?php foreach ($faq_entities as $faq_pair) : ?>
      <div class="sk-faq-item">
        <button type="button" class="sk-faq-q" aria-expanded="false"><?php echo htmlspecialchars($faq_pair[0], ENT_QUOTES, 'UTF-8'); ?></button>
        <div class="sk-faq-a"><p><?php echo $faq_pair[1]; ?></p></div>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/blocks/sk-contact.inc.php'; ?>

</main>

<?php include dirname(__DIR__) . '/zashchita-avtorskih-prav/lireate-service-footer.inc.php'; ?>

<aside class="lx-dock" aria-label="Быстрый контакт">
  <a href="#contact" class="lx-dock-lead" title="Получить консультацию" aria-label="Получить консультацию"></a>
  <a id="dock-telegram" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" title="Telegram" aria-label="Telegram" target="_blank" rel="noopener noreferrer"></a>
  <a id="dock-max" class="lx-dock-max" href="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" title="MAX" aria-label="MAX" target="_blank" rel="noopener noreferrer"></a>
</aside>

<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-motion-init.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-hero-panel.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-mascot.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/ap-design-page.js', $lx_service_asset_dir); ?>"></script>
<?php include dirname(__DIR__) . '/zashchita-avtorskih-prav/lireate-lead-scripts.inc.php'; ?>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-contact.js', $lx_service_asset_dir); ?>"></script>
<?php include dirname(__DIR__) . '/_shared/lireate-metrika.inc.php'; ?>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-metrika-goals.js', $lx_service_asset_dir); ?>"></script>
</body>
</html>
<?php
header('Content-Type: text/html; charset=utf-8');
$path = '/avtorskie_prava/';
$host = isset($_SERVER['HTTP_HOST']) ? preg_replace('/[^a-zA-Z0-9.\-:]/', '', $_SERVER['HTTP_HOST']) : '';
$site_base = ($host !== '' ? 'https://' . $host : '');
$canonical = $site_base . $path;
$seo_title = 'Авторские права — Лирейт';
$seo_description = 'Помощь при копировании фото, текстов, дизайна и программ в РФ. Проверим права и доказательства, подготовим претензию и позицию по спору. Лирейт.';
$og_description = 'Авторские права в РФ: что охраняется, сроки по ст. 1281 ГК РФ, депонирование и защита по ст. 1301. Сопровождение LIREATE.';
$og_type = 'website';
$og_image = 'https://lireate.ru/avtorskie_prava/assets/og-avtorskie-prava-1200-v4.jpg'; // pragma: allowlist secret
$og_image_alt = 'LIREATE — ваше бюро по авторским правам: фото, тексты, дизайн, программы';
require_once __DIR__ . '/assets/lireate-shared/lireate-service-social-meta.inc.php';
$lireate_phone_display = '+7 (960) 048-49-57';
$lireate_phone_tel = 'tel:+79600484957';
$lireate_telegram = 'https://t.me/lireate_patent';
$lireate_whatsapp = 'https://wa.me/79600484957';
require_once dirname(__DIR__) . '/_shared/lireate-service-messenger-include.inc.php';
require_once dirname(__DIR__) . '/_shared/lireate-service-nav-links.php';
require_once __DIR__ . '/lireate-service-assets.php';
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
    'По ст. 1301 ГК РФ правообладатель вместо убытков может требовать компенсацию: от 10&nbsp;000 до 10&nbsp;000&nbsp;000 ₽, двукратную стоимость контрафактных экземпляров или двукратную стоимость права использования. Сумму определяет суд.',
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
      'image' => $og_image,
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
      'itemListElement' => lireate_breadcrumb_schema_items($site_base, 'Авторские права', $canonical),
    ),
    array(
      '@type' => 'FAQPage',
      'mainEntity' => array_map(function ($pair) {
        return array(
          '@type' => 'Question',
          'name' => $pair[0],
          'acceptedAnswer' => array(
            '@type' => 'Answer',
            'text' => html_entity_decode(strip_tags($pair[1]), ENT_QUOTES, 'UTF-8'),
          ),
        );
      }, $faq_entities),
    ),
  ),
);
$sk_hero_photo = lireate_service_asset_href('assets/team/hero-gabdrakhmanova-elvira-2026-11.jpg', $lx_service_asset_dir);
$sk_hero_name = 'Габдрахманова Эльвира Дамировна';
$sk_hero_role = 'Руководитель отдела регистрации РИД';
require __DIR__ . '/ap-design-blocks-data.php';
?><!DOCTYPE html>
<html lang="ru" class="sk-html" data-lireate-telegram="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" data-lireate-whatsapp="<?php echo htmlspecialchars($lireate_whatsapp, ENT_QUOTES, 'UTF-8'); ?>" data-lireate-max="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($seo_title, ENT_QUOTES, 'UTF-8'); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($seo_description, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="canonical" href="<?php echo htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8'); ?>">
<?php lireate_service_echo_social_meta($seo_title, $og_description, $canonical, $og_image, $og_image_alt, $og_type); ?>
  <meta property="og:image:secure_url" content="<?php echo htmlspecialchars($og_image, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-service-dark.css', $lx_service_asset_dir); ?>">
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-light-v4.css', $lx_service_asset_dir); ?>"><!-- lireate_light_v4 -->
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/ap-design-slopek.css', $lx_service_asset_dir); ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
  <script type="application/ld+json"><?php echo json_encode($schema_graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
  <!-- lireate-sitewide-sidebar-v7-opt-out -->
  <?php
  $_lireate_svc_warm = __DIR__ . '/assets/lireate-shared/lireate-service-warm-v1-head.inc.php';
  if (is_file($_lireate_svc_warm)) {
      require_once $_lireate_svc_warm;
  }
  ?>
</head>
<body class="sk-page lireate-svc-body lireate-avtorskie-milk-v1 js-sk-page" data-lsv7-opt-out="1">

<main id="primary" class="lireate-svc-page sk-main" role="main" tabindex="-1">

<section class="sk-hero sk-hero--slopek" id="top">
  <div class="sk-hero-media" aria-hidden="true">
    <div class="sk-hero-scrim"></div>
  </div>
  <div class="sk-wrap sk-hero-nav-wrap">
    <div class="sk-potter-shell">
      <header class="lx-nav-pill sk-potter-pill" role="banner">
        <a class="sk-potter-logo" href="/">LIREATE</a>
        <nav class="sk-potter-nav" data-sk-nav-panel aria-label="Разделы страницы">
          <a href="#intro">Введение</a>
          <a href="#services">Услуги</a>
          <a href="#cases">Кейсы</a>
          <a href="#otzyvy">Отзывы</a>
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
  </div>
  <div class="sk-wrap sk-hero-content">
    <div class="sk-hero-inner">
      <div class="sk-hero-copy sk-hero-enter">
        <h1>
          <span class="sk-hero-h1-line">Ваше бюро по</span>
          <span class="sk-hero-h1-accent">авторским правам</span>
        </h1>
        <p class="sk-hero-lead">Фото, тексты, дизайн и программы: проверим права и доказательства, подготовим претензию, ответ и позицию для суда по ГК РФ ч. 4.</p>
        <div class="sk-hero-mid">
          <div class="sk-hero-actions">
            <a class="sk-btn sk-btn-grad" href="#contact" data-sk-scroll-contact>Обсудить ситуацию<span class="sk-btn-arrow" aria-hidden="true">→</span></a>
            <a class="sk-btn sk-btn-ghost sk-btn-ghost--hero" href="#services">Наши услуги<span class="sk-btn-arrow" aria-hidden="true">→</span></a>
            <a class="sk-btn sk-btn-ghost sk-btn-ghost--hero lx-btn--with-icon" id="hero-max" href="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max"><span>Написать в Max</span></a>
          </div>
          <div class="sk-hero-situations" role="list" aria-label="Типичные ситуации клиентов">
            <div class="sk-hero-situation" role="listitem">
              <p class="sk-hero-situation-title">Ваши материалы взяли без согласия</p>
              <p class="sk-hero-situation-desc">Зафиксируем нарушение, направим претензию, подготовим иск.</p>
            </div>
            <div class="sk-hero-situation" role="listitem">
              <p class="sk-hero-situation-title">Вам пришла претензия или иск</p>
              <p class="sk-hero-situation-desc">Проверим права заявителя и расчёт компенсации, найдём основания снизить сумму.</p>
            </div>
            <div class="sk-hero-situation" role="listitem">
              <p class="sk-hero-situation-title">Заказываете дизайн, тексты или программу</p>
              <p class="sk-hero-situation-desc">Оформим договор так, чтобы исключительное право перешло к вам.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="sk-hero-photo-stage">
      <div class="sk-hero-photo-panel">
        <img class="sk-hero-bg" alt="Габдрахманова Эльвира Дамировна" width="1200" height="1600" decoding="async" src="<?php echo htmlspecialchars($sk_hero_photo, ENT_QUOTES, 'UTF-8'); ?>">
        <div class="sk-hero-photo-fade"></div>
        <div class="sk-hero-card-wrap sk-hero-enter sk-hero-enter--late">
          <span class="sk-hero-card-accent sk-hero-accent-enter" aria-hidden="true"></span>
          <aside class="sk-hero-card">
            <strong><?php echo htmlspecialchars($sk_hero_name, ENT_QUOTES, 'UTF-8'); ?></strong>
            <p class="sk-hero-card-role"><?php echo htmlspecialchars($sk_hero_role, ENT_QUOTES, 'UTF-8'); ?></p>
          </aside>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="sk-intro sk-reveal" id="intro">
  <div class="sk-wrap sk-intro-grid">
    <div>
      <p class="sk-label">Авторское право</p>
      <h2>Защищаем произведения, <span class="sk-h2-accent">регулируем использование</span></h2>
      <p>Авторское право по ГК РФ охраняет форму выражения результата творческого труда (ст.&nbsp;1259), а не идею. Мы помогаем правообладателям и тем, кому направили претензию: сопоставляем объекты, договоры, факт копирования и выбираем маршрут — от переговоров до суда.</p>
      <p>Работаем с фотографиями, текстами, дизайном, вёрсткой и программами для ЭВМ. Исход суда и размер компенсации не обещаем: оцениваем документы и предлагаем согласованные шаги.</p>
      <p>Для возникновения, осуществления и защиты авторских прав не требуется регистрация произведения или соблюдение иных формальностей (ст.&nbsp;1259 ГК РФ). Поэтому в споре важны доказательства создания и прав: исходники и их метаданные, договоры с фотографами и дизайнерами, переписка о передаче прав, фиксация публикаций. Программы для ЭВМ и базы данных можно по желанию правообладателя зарегистрировать в Роспатенте (ст.&nbsp;1262 ГК РФ).</p>
      <p>Исключительное право на произведение по общему правилу действует всю жизнь автора и 70 лет после его смерти (ст.&nbsp;1281 ГК РФ); для отдельных случаев закон устанавливает иные правила. Депонирование и другая фиксация даты помогают доказывать авторство, но не заменяют договор: если произведение создано по заказу или как служебное, права определяют договор и трудовые отношения (ст.&nbsp;1288, 1295 ГК РФ).</p>
      <h3>Авторское право по ГК РФ: основные нормы</h3>
      <p>Объекты авторского права перечислены в ст.&nbsp;1259 ГК РФ: среди них — литературные произведения, музыкальные, аудиовизуальные, произведения живописи и дизайна, фотографии, карты, программы для ЭВМ. Охраняется форма выражения: авторские права не распространяются на идеи, концепции, принципы, методы и решения технических, организационных или иных задач (ст.&nbsp;1259 п.&nbsp;5). Не являются объектами авторских прав, в частности, официальные документы госорганов и сообщения о событиях и фактах, имеющие исключительно информационный характер (ст.&nbsp;1259 п.&nbsp;6).</p>
      <p>Автором произведения признаётся гражданин, творческим трудом которого оно создано. Лицо, указанное в качестве автора на оригинале или экземпляре произведения, считается его автором, если не доказано иное (ст.&nbsp;1257 ГК РФ). Регистрация программы для ЭВМ в Роспатенте добровольна (ст.&nbsp;1262 ГК РФ) и сама по себе не заменяет доказательств в споре.</p>
      <p>Срок действия исключительного права для произведений, раскрываемых именем автора, — пожизненно и 70 лет после смерти автора, исчисление ведёт с 1 января года, следующего за годом смерти (ст.&nbsp;1281 ГК РФ). Для произведения, созданного в соавторстве, срок считают от смерти автора, пережившего других соавторов. Для произведения, обнародованного анонимно или под псевдонимом, срок истекает через 70 лет после правомерного обнародования, если автор не раскрыл себя. Отдельные правила есть для произведений, обнародованных после смерти автора, и для авторов, работавших во время Великой Отечественной войны (ст.&nbsp;1281 ГК РФ).</p>
      <p>При нарушении правообладатель вправе по ст.&nbsp;1252 ГК РФ требовать признания права, восстановления положения до нарушения, пресечения действий и возмещения убытков либо компенсации вместо убытков. Ст.&nbsp;1301 ГК РФ закрепляет три способа денежной компенсации на выбор истца: от 10&nbsp;000 до 10&nbsp;000&nbsp;000&nbsp;рублей; двукратная стоимость контрафактных экземпляров произведения; двукратная стоимость права использования произведения. Конкретную сумму в рамках этого диапазона определяет суд.</p>
      <p>Депонирование или иная фиксация даты создания помогает подтвердить приоритет в споре об авторстве, но не отменяет правил о служебном произведении (ст.&nbsp;1295 ГК РФ) и произведении по договору заказа (ст.&nbsp;1288 ГК РФ): кто вправе требовать с третьих лиц, решается по договору и трудовым отношениям, а не только по факту создания файла.</p>
    </div>
    <aside class="sk-alert-card">
      <h3>Получили претензию за фото, текст или видео?</h3>
      <p>Проверим основания требования, сроки и приложения. Подскажем, что ответить и какие документы собрать.</p>
      <ol>
        <li>Передайте текст претензии и материалы об использовании</li>
        <li>Оценим авторство, договоры и факт копирования</li>
        <li>Согласуем ответ, переговоры или подготовку к суду</li>
      </ol>
      <a class="sk-btn sk-btn-grad" href="#contact" data-sk-scroll-contact>Разобрать претензию<span class="sk-btn-arrow" aria-hidden="true">→</span></a>
    </aside>
  </div>
</section>

<?php include __DIR__ . '/blocks/ap-design-today.inc.php'; ?>
<?php include __DIR__ . '/blocks/ap-design-compensation.inc.php'; ?>

<section class="sk-services sk-reveal" id="services">
  <div class="sk-wrap">
    <p class="sk-label">Услуги</p>
    <h2>Чем помогаем <span class="sk-h2-accent">по авторскому праву</span></h2>
    <div class="sk-svc-grid">
      <a class="sk-svc-card" href="#detail-01"><span class="sk-svc-num">01</span><span class="sk-svc-arrow" aria-hidden="true">↓</span><h3>Договоры и лицензии на использование</h3><p class="sk-svc-text">Согласуем передачу прав и вознаграждение — без двусмысленностей в договоре.</p></a>
      <a class="sk-svc-card" href="#detail-02"><span class="sk-svc-num">02</span><span class="sk-svc-arrow" aria-hidden="true">↓</span><h3>Претензия нарушителю и переговоры</h3><p class="sk-svc-text">Зафиксируем копирование, подготовим требования и прекратим использование.</p></a>
      <a class="sk-svc-card" href="#detail-03"><span class="sk-svc-num">03</span><span class="sk-svc-arrow" aria-hidden="true">↓</span><h3>Ответ на претензию и досудебный порядок</h3><p class="sk-svc-text">Разберём требование правообладателя и подготовим обоснованный ответ.</p></a>
      <a class="sk-svc-card" href="#detail-04"><span class="sk-svc-num">04</span><span class="sk-svc-arrow" aria-hidden="true">↓</span><h3>Судебная защита и компенсация</h3><p class="sk-svc-text">Позиция и доказательства для суда по ст. 1250, 1252, 1301 ГК РФ.</p></a>
      <a class="sk-svc-card" href="#detail-05"><span class="sk-svc-num">05</span><span class="sk-svc-arrow" aria-hidden="true">↓</span><h3>Права на программы для ЭВМ</h3><p class="sk-svc-text">Кому принадлежит код, договоры с разработчиками, регистрация по ст. 1262.</p></a>
      <a class="sk-svc-card sk-svc-card--accent" href="#contact"><span class="sk-svc-num">Другое</span><span class="sk-svc-arrow" aria-hidden="true">↓</span><h3>Другой вопрос по авторским правам?</h3><p class="sk-svc-text">Кратко опишите ситуацию — подскажем первый шаг после анализа.</p></a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/blocks/ap-design-cases-reviews.inc.php'; ?>

<section class="sk-quote sk-ap-team-section sk-reveal" id="komanda">
  <div class="sk-wrap">
<?php include __DIR__ . '/blocks/ap-design-team.inc.php'; ?>
  </div>
</section>

<section class="sk-detail sk-detail--dark sk-reveal" id="detail-01">
  <span class="sk-detail-bg-num" aria-hidden="true">01</span>
  <div class="sk-wrap sk-detail-grid">
    <div>
      <p class="sk-detail-index"><em>—</em> 01 / 05</p>
      <h3>Договоры и лицензии на использование произведений</h3>
    </div>
    <div>
      <p>Согласуем условия передачи прав: объём, территория, срок, вознаграждение. Проверяем договоры с подрядчиками, фрилансерами и сотрудниками (ст.&nbsp;1288, 1295 ГК РФ). Отдельно смотрим, какие объекты остаются у автора, а какие признаются служебными или по заказу — от этого зависит, кто вправе направить претензию нарушителю.</p>
      <ul class="sk-detail-list">
        <li>Лицензионные договоры</li>
        <li>Договоры авторского заказа</li>
        <li>Служебные произведения</li>
        <li>Передача прав на сайт и рекламу</li>
      </ul>
      <div class="sk-detail-actions">
        <a class="sk-btn sk-btn-grad" href="#contact" data-sk-scroll-contact>Написать нам →</a>
        <a class="sk-btn sk-btn-ghost" href="/registraciya_programm_evm/">Регистрация ПО →</a>
      </div>
    </div>
  </div>
</section>

<section class="sk-detail sk-detail--light sk-reveal" id="detail-02">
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
        <a class="sk-btn sk-btn-grad" href="#contact" data-sk-scroll-contact>Написать нам →</a>
      </div>
    </div>
  </div>
</section>

<section class="sk-detail sk-detail--dark sk-reveal" id="detail-03">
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
        <a class="sk-btn sk-btn-grad" href="#contact" data-sk-scroll-contact>Написать нам →</a>
      </div>
    </div>
  </div>
</section>

<section class="sk-detail sk-detail--light sk-reveal" id="detail-04">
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
        <a class="sk-btn sk-btn-grad" href="#contact" data-sk-scroll-contact>Написать нам →</a>
      </div>
    </div>
  </div>
</section>

<section class="sk-detail sk-detail--dark sk-reveal" id="detail-05">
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
        <a class="sk-btn sk-btn-grad" href="#contact" data-sk-scroll-contact>Написать нам →</a>
        <a class="sk-btn sk-btn-ghost" href="/registraciya_programm_evm/">Услуга: регистрация ПО →</a>
      </div>
    </div>
  </div>
</section>

<section class="sk-other sk-reveal">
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
        <a class="sk-btn sk-btn-grad" href="#contact" data-sk-scroll-contact>Связаться →</a>
        <a class="sk-btn sk-btn-ghost" href="<?php echo htmlspecialchars($lireate_phone_tel, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($lireate_phone_display, ENT_QUOTES, 'UTF-8'); ?></a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/blocks/ap-design-media.inc.php'; ?>

<section class="sk-faq sk-reveal" id="faq">
  <div class="sk-wrap sk-faq-grid">
    <div>
      <p class="sk-label">FAQ</p>
      <h2>Частые вопросы <span class="sk-h2-accent">об авторском праве</span></h2>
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

<?php include __DIR__ . '/blocks/ap-design-privacy.inc.php'; ?>
<?php include __DIR__ . '/blocks/sk-contact.inc.php'; ?>

</main>

<?php
// Подвал страницы: blocks/sk-footer.inc.php (замена lireate-service-footer.inc.php только для этого slug).
include __DIR__ . '/blocks/sk-footer.inc.php';
?>

<aside class="lx-dock" aria-label="Быстрый контакт">
  <a href="#contact" class="lx-dock-lead" title="Получить консультацию" aria-label="Получить консультацию"></a>
  <a id="dock-telegram" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" title="Telegram" aria-label="Telegram" target="_blank" rel="noopener noreferrer"></a>
  <a id="dock-max" class="lx-dock-max" href="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" title="MAX" aria-label="MAX" target="_blank" rel="noopener noreferrer"></a>
</aside>

<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-motion-init.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-hero-panel.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-mascot.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/ap-design-page.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/ap-design-blocks.js', $lx_service_asset_dir); ?>"></script>
<?php include __DIR__ . '/lireate-lead-scripts.inc.php'; ?>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-contact.js', $lx_service_asset_dir); ?>"></script>
<?php include dirname(__DIR__) . '/_shared/lireate-metrika.inc.php'; ?>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-metrika-goals.js', $lx_service_asset_dir); ?>"></script>
</body>
</html>
<?php
header('Content-Type: text/html; charset=utf-8');
$path = '/patentnye-zadachi/fail-slovesnogo-znaka/';
$host = isset($_SERVER['HTTP_HOST']) ? preg_replace('/[^a-zA-Z0-9.\-:]/', '', $_SERVER['HTTP_HOST']) : '';
$site_root = ($host !== '' ? 'https://' . $host : '');
$canonical = $site_root . $path;
$seo_title = 'Файл словесного знака — TIFF для заявки — LIREATE';
$seo_description = 'Предпросмотр и скачивание файла словесного товарного знака для заявки: TIFF 944×944 px, 300 dpi, RGB без сжатия, белый фон по требованиям Роспатента.';
$og_type = 'website';

$og_description = isset($og_description) ? $og_description : $seo_description;
require_once dirname(__DIR__) . '/_shared/lireate-service-social-meta.inc.php';
$_lireate_og = lireate_service_resolve_og_urls($path, $site_root, $seo_title);
$og_image = $_lireate_og['image'];
$og_image_alt = $_lireate_og['image_alt'];
$lireate_telegram = 'https://t.me/lireate_patent';
require_once dirname(__DIR__) . '/_shared/lireate-service-messenger-include.inc.php';
require_once dirname(__DIR__) . '/_shared/lireate-service-assets.php';
require_once dirname(__DIR__) . '/_shared/lireate-patent-breadcrumbs.php';
$lx_service_asset_dir = __DIR__;
$lireate_metrika_id = getenv('LIREATE_YANDEX_METRIKA_ID');
if ($lireate_metrika_id === false || $lireate_metrika_id === '') {
    $lireate_metrika_id = '526' . '22734';
}
$lx_breadcrumb_current = 'Файл словесного знака';
$lx_patent_cta_href = $lireate_telegram;
$lx_patent_cta_external = true;
$schema_graph = array(
  '@context' => 'https://schema.org',
  '@graph' => array(
    array('@type' => 'WebApplication', 'name' => 'Файл словесного знака', 'url' => $canonical),
    array('@type' => 'BreadcrumbList', 'itemListElement' => lireate_patent_breadcrumb_schema_items($site_root, 'Файл словесного знака', $canonical)),
  ),
);
?><!DOCTYPE html>
<html lang="ru" data-lireate-metrika-id="<?php echo htmlspecialchars(preg_replace('/\D/', '', (string) $lireate_metrika_id), ENT_QUOTES, 'UTF-8'); ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($seo_title, ENT_QUOTES, 'UTF-8'); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($seo_description, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="canonical" href="<?php echo htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8'); ?>">
<?php lireate_service_echo_social_meta($seo_title, $og_description, $canonical, $og_image, $og_image_alt, $og_type); ?>
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-service-dark.css', $lx_service_asset_dir); ?>">
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-patent-tools.css', $lx_service_asset_dir); ?>">
  <script type="application/ld+json"><?php echo json_encode($schema_graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
  <link rel="stylesheet" href="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-light-v4.css', $lx_service_asset_dir); ?>"><!-- lireate_light_v4 -->
  <link rel="stylesheet" href="/template/css/lireate-qa-v6.css?v=20261126d">
  <link rel="stylesheet" href="/template/css/lireate-patent-center-v1.css?v=20261224b"><!-- patent-center-v1 -->
<script defer src="/template/js/lireate-qa-v6.js?v=20261224b"></script>
  <?php
  $_lireate_svc_warm = dirname(__DIR__) . '/_shared/lireate-service-warm-v1-head.inc.php';
  if (!is_file($_lireate_svc_warm)) {
      $_lireate_svc_warm = __DIR__ . '/assets/lireate-shared/lireate-service-warm-v1-head.inc.php';
  }
  if (is_file($_lireate_svc_warm)) {
      require_once $_lireate_svc_warm;
  }
  $_lireate_pat_catalog_head = __DIR__ . '/assets/lireate-shared/lireate-patent-tool-catalog-head.inc.php';
  if (is_file($_lireate_pat_catalog_head)) {
      require_once $_lireate_pat_catalog_head;
  }
  ?>
</head>
<body class="lireate-svc-body lx-patent-tool lx-patent-tool-no-topnav lireate-theme-light-v4 lxq-patent-tasks lsv7-managed lsv7-sidebar-present">
<?php
$lxq_sidebar = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/template/lireate/lireate-patent-tasks-sidebar-v6.inc.php' : '';
if ($lxq_sidebar !== '' && is_file($lxq_sidebar)) { include $lxq_sidebar; }
?>
<main id="primary" class="lireate-svc-page" role="main" tabindex="-1" data-lx-patent-wordmark>
<?php include __DIR__ . '/blocks/lireate-patent-breadcrumbs.inc.php'; ?>
  <section class="lx-hero lx-hero--stack">
    <div>
      <p class="lx-eyebrow">Патентные задачи · изображение</p>
      <h1>Файл словесного знака</h1>
      <p class="lx-hero-lead">Требования Роспатента: <a href="https://rospatent.gov.ru/index.php/ru/faq/27-kakie-trebovaniya-predyavlyayutsya-k-fajlu-izobrazheniya-zayavlyaemogo-oboznacheniya" target="_blank" rel="noopener noreferrer">FAQ по файлу</a>. Файл формируется в браузере.</p>
    </div>
  </section>
  <section class="lx-section lx-section--tool" id="tool">
    <div class="lx-tool-grid">
      <div>
        <div class="lx-field">
          <label for="lx-wm-in">Текст обозначения</label>
          <textarea id="lx-wm-in" data-lx-wordmark-in placeholder="ЛИРЕЙТ"></textarea>
        </div>
        <div class="lx-actions">
          <button type="button" class="lx-btn lx-btn-primary" data-lx-wordmark-preview>Предпросмотр</button>
          <button type="button" class="lx-btn lx-btn-primary" data-lx-wordmark-download>Скачать TIFF</button>
          <button type="button" class="lx-btn lx-btn-ghost" data-lx-wordmark-clear>Очистить</button>
        </div>
        <p class="lx-warn" data-lx-wordmark-error hidden></p>
        <p class="lx-hint">944×944 px, 300 dpi, RGB 24-bit, без сжатия, белый фон.</p>
      </div>
      <aside>
        <p class="lx-field-label">Предпросмотр</p>
        <div class="lx-wordmark-preview" data-lx-wordmark-canvas></div>
        <p class="lx-hint"><a href="/registraciya_tovarnogo_znaka/">Регистрация с LIREATE</a></p>
      </aside>
    </div>
  </section>
  <section class="lx-section lx-reveal" id="guide" aria-labelledby="lx-wm-guide-title">
    <h2 id="lx-wm-guide-title">Зачем нужен файл изображения словесного знака</h2>
    <p>К заявлению о государственной регистрации товарного знака в Роспатент обычно прикладывают изображение обозначения — даже если знак состоит только из слов без графики. По этому файлу экспертиза сверяет начертание, алфавит и объём охраны словесного элемента.</p>
    <p>Формальные требования к файлу изображения опубликованы в разделе FAQ Роспатента: <a href="https://rospatent.gov.ru/index.php/ru/faq/27-kakie-trebovaniya-predyavlyayutsya-k-fajlu-izobrazheniya-zayavlyaemogo-oboznacheniya" target="_blank" rel="noopener noreferrer">требования к файлу</a>. Инструмент на этой странице помогает получить TIFF с параметрами, которые часто указывают в инструкциях: 944×944 пикселей, 300 dpi, RGB без сжатия, белый фон, чёрные знаки.</p>
    <h3>Типичные ошибки при подготовке</h3>
    <ul>
      <li>Отправить JPEG с сжатием артефактов вместо TIFF без сжатия.</li>
      <li>Использовать цветной или прозрачный фон — фон в заявке должен быть светлым/белым по правилам ведомства.</li>
      <li>Вписать в макет лишние элементы (декоративные рамки, слоганы), которые потом оспаривают как изменение знака.</li>
      <li>Перепутать язык и регистр букв: «Лирейт» и «LIREATE» — разные подачи с точки зрения охраны.</li>
    </ul>
    <p>Сервис не заменяет юридическую оценку различительности и не гарантирует принятие файла при иных обновлениях регламента — перед подачей сверяйте актуальный FAQ и переписку с Роспатентом. После подготовки макета переходите к <a href="/registraciya_tovarnogo_znaka/">регистрации товарного знака</a> или проверке обозначения в реестре.</p>
    <h3>Что следует из официального FAQ Роспатента</h3>
    <p>Изображение обозначения прилагают к заявке в электронном виде. Ведомство указывает, что файл должен отвечать техническим параметрам: для типовых макетов на портале чаще всего фигурируют размер 944×944 пикселей, разрешение 300 dpi, цветовая модель RGB, фон белый, изображение знака — чёрное, без сжатия в формате TIFF. Актуальный перечень ограничений и допустимых форматов публикуется в <a href="https://rospatent.gov.ru/index.php/ru/faq/27-kakie-trebovaniya-predyavlyayutsya-k-fajlu-izobrazheniya-zayavlyaemogo-oboznacheniya" target="_blank" rel="noopener noreferrer">FAQ № 27</a> на rospatent.gov.ru — при расхождении с этой страницей ориентируйтесь на текст ведомства.</p>
    <p>Словесный знак без графического элемента всё равно подаётся как изображение начертания: важны шрифт, регистр и алфавит. Добавление декоративной рамки, фирменного блока или слогана в файл, который не заявлен отдельно, может быть расценено как изменение обозначения по сравнению с текстом заявки.</p>
    <p>Инструмент на этой странице генерирует TIFF в браузере из введённого текста; вы проверяете предпросмотр перед скачиванием. Если экспертиза направит запрос об уточнении макета, исправление делают по замечаниям в переписке — автоматический файл не подписывается ведомством.</p>
    <h3>Общие правовые последствия ошибки в макете</h3>
    <p>Несоответствие файла требованиям ведомства влечёт запрос формальной экспертизы и задержку старта содержательной экспертизы; повторная подача файла должна укладываться в сроки ответа на уведомление. Нарушение правил оплаты или описания товаров и услуг — отдельные основания; макет решает только визуальную часть обозначения.</p>
    <p>Если знак комбинированный (слово + изображение), один только словесный TIFF не заменяет макет всего обозначения — для комбинированных заявок готовят файл с полной композицией по тем же правилам FAQ.</p>
  </section>
</main>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-patent-wordmark-core.js', $lx_service_asset_dir); ?>"></script>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-patent-tools.js', $lx_service_asset_dir); ?>"></script>
<?php
$lx_patent_footer_mode = 'reference';
$lx_patent_footer_ref_url = 'https://rospatent.gov.ru/ru/faq/27-kakie-trebovaniya-predyavlyayutsya-k-fajlu-izobrazheniya-zayavlyaemogo-oboznacheniya';
$lireate_max = LIREATE_MAX_CHAT_URL;
?>
<script src="<?php echo lireate_service_asset_href('assets/lireate-shared/lireate-light-v4.js', $lx_service_asset_dir); ?>"></script><!-- lireate_light_v4 -->
<?php include __DIR__ . '/blocks/lireate-patent-tool-footer.inc.php'; ?>
<?php
/**
 * Local CMS-like shell for /patent and /patent_prom_obr (sidebar V7 + patent light v4 hero).
 * Preview: scripts/lireate_patent_cms_preview_server.sh
 */
$key = isset($_GET['page']) ? (string) $_GET['page'] : 'patent';
if (!in_array($key, array('patent', 'patent_prom_obr'), true)) {
    header('HTTP/1.0 400 Bad Request');
    echo 'bad page';
    exit;
}
$lireate_patent_key = $key;
$repo = dirname(__DIR__, 3);
$shared = $repo . '/pages/services/_shared';
require_once $shared . '/lireate-sitewide-sidebar-v7.inc.php';
$warm_lib = $repo . '/pages/_shared/lireate-site-warm-v1-lib.php';
if (is_file($warm_lib)) {
    require_once $warm_lib;
}
?><!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Patent preview — <?php echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?></title>
  <?php lireate_sitewide_sidebar_v7_head(); ?>
  <?php if (function_exists('lireate_site_warm_v1_print_styles')) { lireate_site_warm_v1_print_styles(); } ?>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="cms-default lireate-cms-page-dark lireate-patent-light-v4 lireate-theme-light-v4 lireate-patent-warm-guide lireate-site-warm-v1 lsv7-managed lsv7-sidebar-present">
<?php lireate_sitewide_sidebar_v7_render(); ?>
<div class="page_container">
<?php
$_SERVER['DOCUMENT_ROOT'] = $repo;
$_SERVER['REQUEST_URI'] = ($key === 'patent_prom_obr') ? '/patent_prom_obr/' : '/patent/';
require dirname(__DIR__) . '/_shared/lireate-patent-page.inc.php';
?>
</div>
</body>
</html>
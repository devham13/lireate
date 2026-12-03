<?php
$repo = dirname(__DIR__, 3);
require_once $repo . '/pages/_shared/lireate-preview-bootstrap.php';
require_once $repo . '/pages/_shared/lireate-preview-screenshot-shell.inc.php';
require_once $repo . '/pages/_shared/lireate-preview-prod-legacy-footer.inc.php';
$_SERVER['DOCUMENT_ROOT'] = $repo;
$_GET['prod_parity'] = '1';
?><!DOCTYPE html>
<html lang="ru">
<head>
<?php lireate_preview_screenshot_print_head('Партнёрам — preview Light V4', array('/template/page/partners/lireate-partners.css')); ?>
</head>
<?php lireate_preview_screenshot_body_open('cms-default lireate-partners-body', array('prod_parity' => true)); ?>
<div class="page_container">
<?php require $repo . '/template/page/partners/lireate-partners-cms.inc.php'; ?>
<?php lireate_preview_emit_prod_legacy_footer_css(); ?>
</div>
<?php lireate_preview_screenshot_body_close(); ?>
</html>
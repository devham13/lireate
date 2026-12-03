<?php
$repo = dirname(dirname(dirname(__DIR__)));
require_once $repo . '/pages/_shared/lireate-preview-bootstrap.php';
require_once $repo . '/pages/_shared/lireate-preview-screenshot-shell.inc.php';
require_once $repo . '/pages/_shared/lireate-preview-prod-legacy-footer.inc.php';
$_SERVER['DOCUMENT_ROOT'] = $repo;
$_GET['prod_parity'] = '1';
?><!DOCTYPE html>
<html lang="ru">
<head>
<?php lireate_preview_screenshot_print_head('О компании — preview Light V4', array()); ?>
</head>
<?php lireate_preview_screenshot_body_open('cms-default lireate-about-body lireate-company-v5', array('prod_parity' => true)); ?>
<div class="page_container">
<?php require $repo . '/template/page/o_kompanii/lireate-about-cms.inc.php'; ?>
<?php lireate_preview_emit_prod_legacy_footer_css(); ?>
</div>
<?php lireate_preview_screenshot_body_close(); ?>
</html>
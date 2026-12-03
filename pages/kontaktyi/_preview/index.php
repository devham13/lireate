<?php
$repo = dirname(__DIR__, 3);
$_SERVER['DOCUMENT_ROOT'] = $repo;
require_once $repo . '/pages/_shared/lireate-preview-bootstrap.php';
require_once $repo . '/pages/_shared/lireate-preview-screenshot-shell.inc.php';
require_once $repo . '/pages/_shared/lireate-preview-prod-legacy-footer.inc.php';
require_once $repo . '/template/page/kontaktyi/lireate-contacts-config.php';
$_GET['prod_parity'] = '1';
?><!DOCTYPE html>
<html lang="ru">
<head>
<?php lireate_preview_screenshot_print_head('Контакты — preview Light V4', array()); ?>
</head>
<?php lireate_preview_screenshot_body_open('cms-default lireate-contacts-body', array('prod_parity' => true)); ?>
<div class="page_container">
<?php require $repo . '/template/page/kontaktyi/lireate-contacts-cms.inc.php'; ?>
<?php lireate_preview_emit_prod_legacy_footer_css(); ?>
</div>
<?php lireate_preview_screenshot_body_close(); ?>
</html>
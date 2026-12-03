<?php
$repo = dirname(__DIR__, 4);
$_SERVER['DOCUMENT_ROOT'] = $repo;
$_SERVER['REQUEST_URI'] = '/uslugi/';
require_once $repo . '/template/page/uslugi/lireate-uslugi-lib.php';
require_once $repo . '/pages/_shared/lireate-preview-screenshot-shell.inc.php';
?><!DOCTYPE html>
<html lang="ru">
<head>
<?php lireate_preview_screenshot_print_head('Услуги — preview Light V4', array('/template/page/uslugi/lireate-uslugi.css')); ?>
</head>
<?php lireate_preview_screenshot_body_open('cms-default lireate-uslugi-body lireate-cms-page-dark'); ?>
<div id="lireate-uslugi">
<?php require $repo . '/template/page/uslugi/lireate-uslugi-cms.inc.php'; ?>
</div>
<?php lireate_preview_screenshot_body_close(); ?>
</html>
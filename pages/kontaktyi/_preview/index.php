<?php
$repo = dirname(__DIR__, 3);
$_SERVER['DOCUMENT_ROOT'] = $repo;
require_once $repo . '/pages/_shared/lireate-preview-bootstrap.php';
require_once $repo . '/pages/_shared/lireate-preview-screenshot-shell.inc.php';
require_once $repo . '/template/page/kontaktyi/lireate-contacts-config.php';
?><!DOCTYPE html>
<html lang="ru">
<head>
<?php lireate_preview_screenshot_print_head('Контакты — preview Light V4', array()); ?>
</head>
<?php lireate_preview_screenshot_body_open('cms-default lireate-contacts-body'); ?>
<?php require $repo . '/template/page/kontaktyi/lireate-contacts-cms.inc.php'; ?>
<?php lireate_preview_screenshot_body_close(); ?>
</html>
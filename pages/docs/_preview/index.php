<?php
$repo = dirname(__DIR__, 3);
require_once $repo . '/pages/_shared/lireate-preview-bootstrap.php';
require_once $repo . '/pages/_shared/lireate-preview-screenshot-shell.inc.php';
$_SERVER['DOCUMENT_ROOT'] = $repo;
?><!DOCTYPE html>
<html lang="ru">
<head>
<?php lireate_preview_screenshot_print_head('Документы — Light V4 preview', array()); ?>
</head>
<?php lireate_preview_screenshot_body_open('cms-default lireate-docs-body'); ?>
<?php
$inc = $repo . '/template/page/docs/lireate-docs-cms.inc.php';
if (is_file($inc)) {
    require $inc;
} else {
    require $repo . '/template/page/docs/lireate-docs-page.inc.php';
}
?>
<?php lireate_preview_screenshot_body_close(); ?>
</html>
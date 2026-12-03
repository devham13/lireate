<?php
$repo_root = dirname(dirname(dirname(__DIR__)));
require_once $repo_root . '/pages/_shared/lireate-preview-bootstrap.php';
require_once $repo_root . '/pages/_shared/lireate-preview-screenshot-shell.inc.php';
$_SERVER['DOCUMENT_ROOT'] = $repo_root;
if (!defined('LIREATE_REVIEWS_PREVIEW')) {
    define('LIREATE_REVIEWS_PREVIEW', true);
}
?><!DOCTYPE html>
<html lang="ru">
<head>
<?php lireate_preview_screenshot_print_head(
    'Отзывы — превью Light V4',
    array('/template/css/lireate-reviews-light-v4.css')
); ?>
</head>
<?php lireate_preview_screenshot_body_open('lireate-reviews-body lireate-reviews-preview'); ?>
<div class="wrapper"><div class="container content"><div class="page_container">
<?php require $repo_root . '/template/page/reviews.php'; ?>
</div></div></div>
<?php lireate_preview_screenshot_body_close(); ?>
</html>
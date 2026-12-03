<?php
$repo_root = dirname(dirname(dirname(__DIR__)));
require_once $repo_root . '/pages/_shared/lireate-preview-bootstrap.php';
require_once $repo_root . '/pages/_shared/lireate-preview-screenshot-shell.inc.php';
require_once $repo_root . '/pages/_shared/lireate-preview-prod-legacy-footer.inc.php';
$_SERVER['DOCUMENT_ROOT'] = $repo_root;
if (!defined('LIREATE_REVIEWS_PREVIEW')) {
    define('LIREATE_REVIEWS_PREVIEW', true);
}
$prod_parity = lireate_preview_is_prod_parity();
if (!$prod_parity && getenv('LIREATE_PREVIEW_PROD_PARITY') !== '1') {
    $_GET['prod_parity'] = '1';
    $prod_parity = true;
}
?><!DOCTYPE html>
<html lang="ru">
<head>
<?php lireate_preview_screenshot_print_head(
    'Отзывы — превью Light V4',
    array('/template/css/lireate-reviews-light-v4.css')
); ?>
</head>
<?php
lireate_preview_screenshot_body_open(
    'cms-default lireate-reviews-body',
    array('prod_parity' => $prod_parity)
);
?>
<div class="page_container">
<?php require $repo_root . '/template/page/reviews.php'; ?>
<?php if ($prod_parity) {
    lireate_preview_emit_prod_legacy_footer_css();
} ?>
</div>
<?php lireate_preview_screenshot_body_close(); ?>
</html>
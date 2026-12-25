<?php
$repo = dirname(dirname(dirname(__DIR__)));
if (!defined('LIREATE_NAV_V3_ASSET_QS')) {
    define('LIREATE_NAV_V3_ASSET_QS', '20261208-homefooter2');
}
require_once $repo . '/pages/_shared/lireate-preview-bootstrap.php';
require_once $repo . '/pages/_shared/lireate-preview-screenshot-shell.inc.php';
require_once $repo . '/pages/_shared/lireate-preview-prod-legacy-footer.inc.php';
$_SERVER['DOCUMENT_ROOT'] = $repo;
$_SERVER['REQUEST_URI'] = '/team/';
require_once $repo . '/template/page/team/lireate-team-config.php';
$_GET['prod_parity'] = '1';
?><!DOCTYPE html>
<html lang="ru">
<head>
<?php lireate_preview_screenshot_print_head('Команда — preview Light V4', array('/template/page/team/lireate-team.css')); ?>
</head>
<?php lireate_preview_screenshot_body_open('cms-default lireate-team-body', array('prod_parity' => true)); ?>
<div class="page_container">
<?php require $repo . '/template/page/team/lireate-team-cms.inc.php'; ?>
<?php lireate_preview_emit_prod_legacy_footer_css(); ?>
</div>
<?php lireate_preview_screenshot_body_close(); ?>
</html>
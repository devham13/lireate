<?php
$repo_root = dirname(dirname(dirname(__DIR__)));
require_once $repo_root . '/pages/_shared/lireate-preview-bootstrap.php';
require_once $repo_root . '/pages/_shared/lireate-preview-screenshot-shell.inc.php';
$_SERVER['DOCUMENT_ROOT'] = $repo_root;
define('LIREATE_PORTFOLIO_PREVIEW_FIXTURE', __DIR__ . '/portfolio-fixture.php');
if (!function_exists('lireate_cases_portfolio_strip')) {
    function lireate_cases_portfolio_strip()
    {
        return '<section class="lx-pf-cases" aria-label="Кейсы с видеоотзывами">'
            . '<h2 class="lx-pf-cases-title">Кейсы с видеоотзывами</h2>'
            . '<ul>'
            . '<li><a href="/portfolio/vf/">VF</a><span>Видеоотзыв · товарный знак</span></li>'
            . '<li><a href="/portfolio/berti/">Berti</a><span>Видеоотзыв · регистрация</span></li>'
            . '<li><a href="/portfolio/doza/">Doza</a><span>Видеоотзыв · сопровождение</span></li>'
            . '</ul></section>';
    }
}
?><!DOCTYPE html>
<html lang="ru">
<head>
<?php lireate_preview_screenshot_print_head(
    'Портфолио — превью Light V4',
    array('/template/css/lireate-portfolio-light-v4.css')
); ?>
</head>
<?php lireate_preview_screenshot_body_open('lireate-portfolio-body lireate-portfolio-preview'); ?>
<div class="wrapper"><div class="container content"><div class="page_container">
<?php require $repo_root . '/template/page/portfolio.php'; ?>
</div></div></div>
<?php lireate_preview_screenshot_body_close(); ?>
</html>
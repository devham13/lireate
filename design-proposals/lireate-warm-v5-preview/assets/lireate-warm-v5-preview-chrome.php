<?php
/**
 * Warm V5 preview chrome: настоящее menu-01 из template/parts (не legacy public-cms-sidebar).
 */
$warm_chrome_base = realpath(__DIR__ . '/../../..');
if ($warm_chrome_base === false) {
    return;
}
$left_nav = $warm_chrome_base . '/template/parts/leftSideNav.php';
if (is_file($left_nav)) {
    include $left_nav;
}
<?php
/**
 * Крошки: Главная → выпадающие «Услуги» → текущая страница.
 *
 * @var string $lx_breadcrumb_current
 */
if (!isset($lx_breadcrumb_current) || $lx_breadcrumb_current === '') {
    return;
}
if (!function_exists('lireate_service_nav_links')) {
    require_once __DIR__ . '/lireate-service-nav-links.php';
}
$lx_bc_links = lireate_service_nav_links();
?>
<style id="lx-breadcrumb-critical">
.lireate-svc-page .lx-breadcrumb-services-menu[hidden],
.lireate-svc-page .lx-breadcrumb-services:not(.is-open) .lx-breadcrumb-services-menu{display:none!important}
.lireate-svc-page .lx-breadcrumb-services-menu,
.lireate-svc-page .lx-breadcrumb-services-menu li{list-style:none!important;margin:0;padding-left:0!important}
.lireate-svc-page .lx-breadcrumb-services-menu li::after{content:none!important}
.lireate-svc-page button.lx-breadcrumb-services-trigger{-webkit-appearance:none;appearance:none;border:1px solid rgba(58,134,255,.35);border-radius:8px;background:rgba(243,248,255,.92);color:#1f212c}
</style>
<nav class="lx-breadcrumbs lx-breadcrumbs--in-page" aria-label="Хлебные крошки">
  <ol>
    <li><a href="/">Главная</a></li>
    <li class="lx-breadcrumb-services">
      <button type="button" class="lx-breadcrumb-services-trigger" id="lx-breadcrumb-services-trigger" aria-expanded="false" aria-haspopup="true" aria-controls="lx-breadcrumb-services-menu">Услуги</button>
      <ul class="lx-breadcrumb-services-menu" id="lx-breadcrumb-services-menu" role="menu" aria-labelledby="lx-breadcrumb-services-trigger" hidden>
<?php foreach ($lx_bc_links as $lx_bc_item) : ?>
        <li role="none">
          <a role="menuitem" href="<?php echo htmlspecialchars($lx_bc_item['href'], ENT_QUOTES, 'UTF-8'); ?>">
            <?php echo htmlspecialchars($lx_bc_item['label'], ENT_QUOTES, 'UTF-8'); ?>
          </a>
        </li>
<?php endforeach; ?>
      </ul>
    </li>
    <li aria-current="page"><?php echo htmlspecialchars($lx_breadcrumb_current, ENT_QUOTES, 'UTF-8'); ?></li>
  </ol>
</nav>
<?php
/**
 * CMS left sidebar (menu-01). PHP 5.6+.
 * Legacy inline menu CSS removed; styles: sitewide-sidebar-v7 + menu-01 (template/main.php).
 */
?>
<div id="veil"></div>
<section id="leftSideBar" class="lireate-public-cms-sidebar lsv7-sidebar lr-menu01" data-lireate-sidebar-origin="cms-leftSideNav" aria-label="Меню сайта">
  <div class="lpc-sidebar-head">
    <a class="leftSideLogo" href="/" aria-label="LIREATE — на главную"></a>
    <button type="button" class="lireate-public-cms-collapse" id="collapseSide" aria-label="Свернуть боковое меню" aria-pressed="false">
      <span class="lpc-collapse-icon" aria-hidden="true"></span>
    </button>
  </div>
<?php include dirname(__FILE__) . '/../lireate/lireate-sidebar-menu-01-body.inc.php'; ?>
  <div class="submitBox lr-menu01-callback js-modal-form" data-toggle="modal" data-frm="name,tel" data-mtitle="Оставьте заявку и мы свяжемся с вами в ближайшее время" data-tomail="Заказать обратный звонок" data-success="Мы перезвоним Вам в ближайшее время." data-btn="Отправить заявку">Обратный звонок</div>
</section>
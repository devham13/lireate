<?php
/** Главная: первый экран hero v4 (подключается из template/main.php). */
require_once __DIR__ . '/lireate-home-url.inc.php';
require_once __DIR__ . '/lireate-home-config.php';
$_lx_tg = LIREATE_HOME_TELEGRAM_URL;
$_lx_wa = LIREATE_HOME_WHATSAPP_URL;
$_lx_max = LIREATE_HOME_MAX_CHANNEL_URL;
$_lx_phone = LIREATE_HOME_PHONE_TEL;
$_lx_phone_disp = LIREATE_HOME_PHONE_DISPLAY;
$_lx_tm_dues = LIREATE_HOME_TM_DUES_FROM_DISPLAY;
$_lx_mtitle = 'Оставьте заявку и мы свяжемся с вами в ближайшее время';
$_lx_success = 'Мы перезвоним Вам в ближайшее время.';
$_lx_btn = 'Отправить заявку';
?>
<div class="lireate-hero-v4__inner lireate-hero-v4__inner--tm">
  <header class="lireate-hero-v4__head">
    <p class="lireate-legacy-hero-title">LIREATE · товарные знаки · под ключ</p>
    <h2 class="lireate-hero-v4__lead">Регистрация товарного знака под ключ в Роспатенте</h2>
    <p class="lireate-hero-v4__sub">Патентное бюро «Лирейт» · сопровождаем заявку до решения</p>
  </header>
  <div class="lireate-hero-v4__price" aria-label="Ориентир по госпошлинам">
    <span class="lireate-hero-v4__price-label">Госпошлины (1 класс МКТУ, до 10 позиций)</span>
    <strong class="lireate-hero-v4__price-value">от <?php echo htmlspecialchars($_lx_tm_dues, ENT_QUOTES, 'UTF-8'); ?></strong>
    <span class="lireate-hero-v4__price-note">Смета сопровождения — после проверки знака. <a href="<?php echo htmlspecialchars(lireate_home_abs_url('/registraciya_tovarnogo_znaka/#pricing-brief'), ENT_QUOTES, 'UTF-8'); ?>">Разбивка на сайте</a></span>
  </div>
  <ul class="lireate-hero-v4__facts lireate-hero-v4__facts--tm">
    <li>
      <span class="lireate-hero-v4__fact-num">2015</span>
      <span class="lireate-hero-v4__fact-lbl">работаем с этого года</span>
    </li>
    <li>
      <span class="lireate-hero-v4__fact-num" data-lx-count-to="15">15</span>
      <span class="lireate-hero-v4__fact-lbl">минут до ответа</span>
    </li>
    <li>
      <span class="lireate-hero-v4__fact-num lireate-hero-v4__fact-num--text" aria-hidden="true">✓</span>
      <span class="lireate-hero-v4__fact-lbl">пошлины и работа — отдельно</span>
    </li>
    <li>
      <span class="lireate-hero-v4__fact-num lireate-hero-v4__fact-num--text" aria-hidden="true">®</span>
      <span class="lireate-hero-v4__fact-lbl">проверка до подачи</span>
    </li>
  </ul>
  <div class="lireate-hero-v4__cta">
    <div class="lireate-hero-v4__cta-row">
      <div class="btn main-button js-modal-form lireate-hero-v4__btn lireate-hero-v4__btn--primary" data-toggle="modal" data-frm="name,tel" data-mtitle="<?php echo htmlspecialchars($_lx_mtitle, ENT_QUOTES, 'UTF-8'); ?>" data-tomail="Регистрация товарного знака под ключ (главная)" data-success="<?php echo htmlspecialchars($_lx_success, ENT_QUOTES, 'UTF-8'); ?>" data-btn="<?php echo htmlspecialchars($_lx_btn, ENT_QUOTES, 'UTF-8'); ?>">Оставить заявку</div>
      <a class="lireate-hero-v4__btn lireate-hero-v4__btn--ghost lireate-hero-v4__btn--phone" href="<?php echo htmlspecialchars($_lx_phone, ENT_QUOTES, 'UTF-8'); ?>" data-lx-ym-goal="klik_po_nomeru_telefona"><?php echo htmlspecialchars($_lx_phone_disp, ENT_QUOTES, 'UTF-8'); ?></a>
      <a class="lireate-hero-v4__btn lireate-hero-v4__btn--ghost" href="<?php echo htmlspecialchars($_lx_wa, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-ym-goal="perehod_v_messendzher">WhatsApp</a>
      <a class="lireate-hero-v4__btn lireate-hero-v4__btn--ghost" href="<?php echo htmlspecialchars($_lx_tg, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-ym-goal="perehod_v_telegramm">Telegram</a>
      <a class="lireate-hero-v4__btn lireate-hero-v4__btn--ghost" href="<?php echo htmlspecialchars($_lx_max, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-ym-goal="perehod_v_messendzher">Max</a>
    </div>
    <p class="lireate-hero-v4__note">Через 15 минут вы получите ответ на свой вопрос</p>
  </div>
</div>
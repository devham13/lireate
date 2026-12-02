<?php
/**
 * Popup «Оставить заявку» (публикуется вместе со slug, без ../_shared).
 * Переменные $lx_modal_tomail, $lx_modal_consent_form, $lx_modal_success задаёт index.php.
 */
if (!isset($lx_spam_guard)) {
    $lx_spam_guard = md5(date('m.Y'));
}
$lx_modal_host = isset($_SERVER['HTTP_HOST']) ? preg_replace('/[^a-zA-Z0-9.\-:]/', '', $_SERVER['HTTP_HOST']) : '';
$lx_modal_mail_action = $lx_modal_host !== '' ? ('https://' . $lx_modal_host . '/mail.php') : '/mail.php';
if (!isset($lx_modal_tomail)) {
    $lx_modal_tomail = 'Заявка с лендинга услуги (модальное окно)';
}
if (!isset($lx_modal_consent_form)) {
    $lx_modal_consent_form = 'svc-request-modal';
}
if (!isset($lx_modal_success)) {
    $lx_modal_success = 'Заявка принята. Специалист свяжется с вами в ближайшее время.';
}
?>
<div
  id="lx-svc-request-modal"
  class="lx-svc-request-modal"
  hidden
  role="dialog"
  aria-modal="true"
  aria-labelledby="lx-svc-request-modal-title"
>
  <div class="lx-svc-request-modal__backdrop" data-lx-svc-request-close tabindex="-1" aria-hidden="true"></div>
  <div class="lx-svc-request-modal__panel">
    <button type="button" class="lx-svc-request-modal__close" data-lx-svc-request-close aria-label="Закрыть">&times;</button>
    <h2 class="lx-svc-request-modal__title" id="lx-svc-request-modal-title">Оставить заявку</h2>
    <p class="lx-svc-request-modal__lead">Оставьте телефон — перезвоним и ответим на вопросы по услуге.</p>
    <form
      id="lx-svc-request-modal-form"
      class="lx-mail-lead-form lx-svc-request-modal__form"
      method="post"
      action="<?php echo htmlspecialchars($lx_modal_mail_action, ENT_QUOTES, 'UTF-8'); ?>"
      data-lx-lead-handler="request-modal"
      data-lx-mail-action="<?php echo htmlspecialchars($lx_modal_mail_action, ENT_QUOTES, 'UTF-8'); ?>"
      data-lx-success-text="<?php echo htmlspecialchars($lx_modal_success, ENT_QUOTES, 'UTF-8'); ?>"
      data-lireate-consent-managed="1"
      data-lireate-skip-legacy-consent="1"
      novalidate
    >
      <input type="hidden" name="mail_token" value="503066424d5f7b5ad2097703ef3404d2">
      <input type="hidden" name="fuck_spamers" value="<?php echo htmlspecialchars($lx_spam_guard, ENT_QUOTES, 'UTF-8'); ?>">
      <input type="hidden" name="mail" value="mailorder">
      <input type="hidden" name="form-type" value="order">
      <input type="hidden" name="tomail" value="<?php echo htmlspecialchars($lx_modal_tomail, ENT_QUOTES, 'UTF-8'); ?>">
      <input type="hidden" name="consent_form" value="<?php echo htmlspecialchars($lx_modal_consent_form, ENT_QUOTES, 'UTF-8'); ?>">
      <label for="lx-modal-phone">Телефон <span class="lx-req" aria-hidden="true">*</span></label>
      <input id="lx-modal-phone" name="tel" type="tel" required autocomplete="tel" placeholder="+7 …" inputmode="tel">
      <label for="lx-modal-name">Имя <span class="lx-opt">(необязательно)</span></label>
      <input id="lx-modal-name" name="name" type="text" autocomplete="name" placeholder="Как к вам обращаться">
      <?php
      $lx_consent_pd_id = 'lx-modal-consent';
      if (!function_exists('lireate_lead_consent_fields_path')) {
          $lx_resolve = dirname(__DIR__) . '/lireate-lead-consent-resolve.inc.php';
          if (is_file($lx_resolve)) {
              require_once $lx_resolve;
          }
      }
      $lx_consent_inc = function_exists('lireate_lead_consent_fields_path')
          ? lireate_lead_consent_fields_path(__DIR__)
          : '';
      if ($lx_consent_inc !== '' && is_file($lx_consent_inc)) {
          require $lx_consent_inc;
      }
      ?>
      <button type="submit" class="lx-btn lx-btn-primary lx-form-submit" style="width:100%;margin-top:12px;">Отправить заявку</button>
      <p class="lx-form-success" id="lx-modal-success" role="status" aria-live="polite"></p>
      <p class="lx-form-error" id="lx-modal-error" role="alert" hidden></p>
    </form>
  </div>
</div>
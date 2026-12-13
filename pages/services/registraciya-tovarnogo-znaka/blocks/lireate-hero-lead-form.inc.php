<?php
/** Короткая форма в hero: телефон + согласие → /mail.php (те же скрытые поля, что у #contact). */
$lx_spam_guard = md5(date('m.Y'));
$lx_mail_action = 'https://' . '[REDACTED]/mail.php'; // pragma: allowlist secret // pragma: allowlist secret
?>
<div class="lx-hero-lead-wrap" id="hero-lead">
  <form
    id="lireate-hero-lead-form"
    class="lx-lead-form--landing lx-lead-form--hero lx-mail-lead-form"
    method="POST"
    action="<?php echo htmlspecialchars($lx_mail_action, ENT_QUOTES, 'UTF-8'); ?>"
    data-lx-lead-handler="landing"
    data-lx-mail-action="<?php echo htmlspecialchars($lx_mail_action, ENT_QUOTES, 'UTF-8'); ?>"
    data-lead-topic="Заявка: расчёт регистрации товарного знака (hero)"
    data-lx-success-text="Заявка принята. Специалист свяжется с вами для расчёта"
    data-lireate-consent-managed="1"
    data-lireate-skip-legacy-consent="1"
    novalidate
  >
    <input type="hidden" name="mail_token" value="503066424d5f7b5ad2097703ef3404d2">
    <input type="hidden" name="fuck_spamers" value="<?php echo htmlspecialchars($lx_spam_guard, ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="mail" value="mailorder">
    <input type="hidden" name="form-type" value="order">
    <input type="hidden" name="tomail" value="Расчёт регистрации товарного знака (hero лендинг)">
    <input type="hidden" name="consent_form" value="tz-landing-registraciya">
    <label class="lx-hero-lead-label" for="lf-hero-phone">Телефон для расчёта</label>
    <div class="lx-hero-lead-row">
      <input id="lf-hero-phone" name="tel" type="tel" required autocomplete="tel" placeholder="+7 (960) 048-49-57" inputmode="tel">
      <button type="submit" class="lx-btn lx-btn-primary lx-hero-lead-submit">Получить расчёт</button>
    </div>
    <?php
    $lx_consent_pd_id = 'lf-hero-consent';
    if (!function_exists('lireate_lead_consent_fields_path')) {
        $lx_resolve = dirname(__DIR__) . '/lireate-lead-consent-resolve.inc.php';
        if (is_file($lx_resolve)) {
            require_once $lx_resolve;
        }
    }
    $lx_consent_inc = function_exists('lireate_lead_consent_fields_path')
        ? lireate_lead_consent_fields_path(__DIR__)
        : '';
    if ($lx_consent_inc === '') {
        trigger_error('lireate-lead-consent-fields.inc.php not found', E_USER_WARNING);
    } else {
        require $lx_consent_inc;
    }
    ?>
    <p class="lx-form-success lx-hero-lead-success" id="lf-hero-success" role="status" aria-live="polite"></p>
    <p class="lx-form-error lx-hero-lead-error" id="lf-hero-error" role="alert" hidden></p>
  </form>
</div>
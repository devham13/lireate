<?php
/** @var string $lireate_phone_tel $lireate_phone_display $lireate_telegram $lireate_whatsapp $lireate_max */
if (!isset($lx_messenger_hint)) {
    $lx_messenger_hint = 'Здравствуйте! Хочу зарегистрировать название ___. Мои товары или услуги — ___. Подскажите стоимость';
}
$lx_messenger_body = rawurlencode($lx_messenger_hint);
$lx_tg_prefill = (strpos($lireate_telegram, '?') === false)
    ? ($lireate_telegram . '?text=' . $lx_messenger_body)
    : ($lireate_telegram . '&text=' . $lx_messenger_body);
$lx_wa_prefill = (strpos($lireate_whatsapp, '?') === false)
    ? ($lireate_whatsapp . '?text=' . $lx_messenger_body)
    : ($lireate_whatsapp . '&text=' . $lx_messenger_body);
$lx_spam_guard = md5(date('m.Y'));
$lx_mail_action = 'https://' . 'lireate.ru/mail.php'; // pragma: allowlist secret
?>
<section class="lx-section lx-reveal lx-contact--landing" id="contact" tabindex="-1">
  <div class="lx-contact--landing-inner">
    <div class="lx-form-panel lx-form-panel--primary">
      <h2 class="lx-form-title" id="lf-title">Получить расчёт регистрации</h2>
      <p class="lx-form-lead">Оставьте телефон. Специалист уточнит название и перечень товаров или услуг для расчёта</p>
      <form
        id="lireate-lead-form"
        class="lx-lead-form--landing lx-mail-lead-form"
        method="POST"
        action="<?php echo htmlspecialchars($lx_mail_action, ENT_QUOTES, 'UTF-8'); ?>"
        data-lx-lead-handler="landing"
        data-lx-mail-action="<?php echo htmlspecialchars($lx_mail_action, ENT_QUOTES, 'UTF-8'); ?>"
        data-lead-topic="Заявка: расчёт регистрации товарного знака"
        data-lx-success-text="Заявка принята. Специалист свяжется с вами, чтобы уточнить детали для расчёта"
        data-lireate-consent-managed="1"
        data-lireate-skip-legacy-consent="1"
        novalidate
      >
        <input type="hidden" name="mail_token" value="503066424d5f7b5ad2097703ef3404d2">
        <input type="hidden" name="fuck_spamers" value="<?php echo htmlspecialchars($lx_spam_guard, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="mail" value="mailorder">
        <input type="hidden" name="form-type" value="order">
        <input type="hidden" name="tomail" value="Расчёт регистрации товарного знака (лендинг услуги)">
        <input type="hidden" name="consent_form" value="tz-landing-registraciya">
        <label for="lf-phone">Телефон <span class="lx-req" aria-hidden="true">*</span></label>
        <input id="lf-phone" name="tel" type="tel" required autocomplete="tel" placeholder="+7 …" inputmode="tel">
        <label for="lf-name">Имя <span class="lx-opt">(необязательно)</span></label>
        <input id="lf-name" name="name" type="text" autocomplete="name" placeholder="Как к вам обращаться">
        <?php
        $lx_consent_pd_id = 'lf-consent';
        $lx_consent_hide_marketing_checkbox = true;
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
        <button type="submit" class="lx-btn lx-btn-primary lx-form-submit" style="width:100%;margin-top:12px;">Получить расчёт</button>
        <p class="lx-form-success" id="lf-success" role="status" aria-live="polite"></p>
        <p class="lx-form-error" id="lf-error" role="alert" hidden></p>
      </form>
      <div class="lx-landing-messengers">
        <p class="lx-contact-side-label">Или напишите</p>
        <div class="lx-msg-grid">
          <a class="lx-msg-btn" id="link-telegram" data-lx-tz-messenger="telegram" data-lx-tz-placement="contact" data-lx-ym-goal="perehod_v_telegramm" href="<?php echo htmlspecialchars($lx_tg_prefill, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="telegram"><span>Telegram</span></a>
          <a class="lx-msg-btn" id="link-whatsapp" data-lx-tz-messenger="whatsapp" data-lx-tz-placement="contact" data-lx-ym-goal="perehod_v_messendzher" href="<?php echo htmlspecialchars($lx_wa_prefill, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="whatsapp"><span>WhatsApp</span></a>
          <a class="lx-msg-btn lx-msg-btn--max" id="link-max" data-lx-tz-messenger="max" data-lx-tz-placement="contact" data-lx-ym-goal="perehod_v_messendzher" href="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max"><span>MAX</span></a>
        </div>
        <p class="lx-messenger-hint">Подсказка для чата: «<?php echo htmlspecialchars($lx_messenger_hint, ENT_QUOTES, 'UTF-8'); ?>»</p>
        <p class="lx-landing-phone">Телефон: <a href="<?php echo htmlspecialchars($lireate_phone_tel, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($lireate_phone_display, ENT_QUOTES, 'UTF-8'); ?></a></p>
      </div>
    </div>
  </div>
</section>

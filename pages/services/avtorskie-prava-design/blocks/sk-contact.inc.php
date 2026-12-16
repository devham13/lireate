<?php
if (empty($lx_lead_topic)) {
    $lx_lead_topic = 'Заявка: авторские права (макет дизайна)';
}
if (empty($lx_lead_tomail)) {
    $lx_lead_tomail = 'Авторские права — заявка с макета дизайна';
}
if (empty($lx_lead_consent_form)) {
    $lx_lead_consent_form = 'lx-ap-design-draft';
}
if (empty($lx_lead_submit_label)) {
    $lx_lead_submit_label = 'Получить консультацию';
}
if (empty($lx_lead_success_text)) {
    $lx_lead_success_text = 'Заявка принята. Мы свяжемся с вами по указанному телефону.';
}
$lx_spam_guard = md5(date('m.Y'));
$lx_mail_action = 'https://' . 'lireate.ru/mail.php'; // pragma: allowlist secret
?>
<section class="sk-contact" id="contact">
  <div class="sk-wrap sk-contact-grid">
    <div class="sk-contact-copy">
      <p class="sk-kicker">Контакт</p>
      <h2>Обсудим <span class="sk-accent">ваше дело</span></h2>
      <p class="sk-lead">Передайте материалы о нарушении или претензии — согласуем аудит прав, претензию и дальнейшие шаги по ГК РФ ч. 4.</p>
      <div class="sk-contact-links">
        <a href="<?php echo htmlspecialchars($lireate_phone_tel, ENT_QUOTES, 'UTF-8'); ?>" class="sk-contact-row" data-lx-ym-goal="klik_po_nomeru_telefona">
          <span class="sk-contact-icon" aria-hidden="true">☎</span>
          <span><span class="sk-contact-label">Телефон</span><strong><?php echo htmlspecialchars($lireate_phone_display, ENT_QUOTES, 'UTF-8'); ?></strong></span>
        </a>
        <a href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" class="sk-contact-row" id="link-telegram" target="_blank" rel="noopener noreferrer" data-lx-ym-goal="perehod_v_telegramm">
          <span class="sk-contact-icon" aria-hidden="true">✈</span>
          <span><span class="sk-contact-label">Telegram</span><strong>t.me/lireate_patent</strong></span>
        </a>
        <a href="<?php echo htmlspecialchars($lireate_whatsapp, ENT_QUOTES, 'UTF-8'); ?>" class="sk-contact-row" id="link-whatsapp" target="_blank" rel="noopener noreferrer" data-lx-ym-goal="perehod_v_messendzher">
          <span class="sk-contact-icon" aria-hidden="true">W</span>
          <span><span class="sk-contact-label">WhatsApp</span><strong><?php echo htmlspecialchars($lireate_phone_display, ENT_QUOTES, 'UTF-8'); ?></strong></span>
        </a>
        <a href="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" class="sk-contact-row" id="link-max" target="_blank" rel="noopener noreferrer" data-lx-ym-goal="perehod_v_messendzher">
          <span class="sk-contact-icon" aria-hidden="true">M</span>
          <span><span class="sk-contact-label">MAX</span><strong>max.ru/channel_lireate</strong></span>
        </a>
      </div>
    </div>
    <div class="sk-contact-form-panel">
      <form
        id="lireate-lead-form"
        class="lx-mail-lead-form sk-lead-form"
        method="POST"
        action="<?php echo htmlspecialchars($lx_mail_action, ENT_QUOTES, 'UTF-8'); ?>"
        data-lx-mail-action="<?php echo htmlspecialchars($lx_mail_action, ENT_QUOTES, 'UTF-8'); ?>"
        data-lead-topic="<?php echo htmlspecialchars($lx_lead_topic, ENT_QUOTES, 'UTF-8'); ?>"
        data-lx-success-text="<?php echo htmlspecialchars($lx_lead_success_text, ENT_QUOTES, 'UTF-8'); ?>"
        data-lireate-consent-managed="1"
        data-lireate-skip-legacy-consent="1"
        novalidate
      >
        <input type="hidden" name="mail_token" value="503066424d5f7b5ad2097703ef3404d2">
        <input type="hidden" name="fuck_spamers" value="<?php echo htmlspecialchars($lx_spam_guard, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="mail" value="mailorder">
        <input type="hidden" name="form-type" value="order">
        <input type="hidden" name="tomail" value="<?php echo htmlspecialchars($lx_lead_tomail, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="consent_form" value="<?php echo htmlspecialchars($lx_lead_consent_form, ENT_QUOTES, 'UTF-8'); ?>">
        <label for="lf-phone" id="lf-contact-label">Телефон <span class="sk-req" aria-hidden="true">*</span></label>
        <input id="lf-phone" name="tel" type="tel" required autocomplete="tel" placeholder="+7 …" inputmode="tel">
        <?php
        $lx_consent_pd_id = 'lf-consent';
        $lx_consent_mkt_id = 'lf-consent-mkt';
        $lx_consent_inc = dirname(__DIR__) . '/assets/lireate-shared/lireate-lead-consent-fields.inc.php';
        if (is_file($lx_consent_inc)) {
            require $lx_consent_inc;
        }
        ?>
        <button type="submit" class="sk-btn sk-btn-primary lx-form-submit sk-form-submit">Получить консультацию</button>
        <div class="lx-form-alt">
          <span class="lx-form-alt-label">или напишите нам</span>
          <div class="lx-form-alt-icons">
            <a id="form-alt-telegram" class="lx-form-alt-link" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="telegram" data-lx-ym-goal="perehod_v_telegramm" aria-label="Telegram"></a>
            <a id="form-alt-whatsapp" class="lx-form-alt-link" href="<?php echo htmlspecialchars($lireate_whatsapp, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="whatsapp" data-lx-ym-goal="perehod_v_messendzher" aria-label="WhatsApp"></a>
            <a id="form-alt-max" class="lx-form-alt-link lx-form-alt-link--max" href="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max-white" data-lx-ym-goal="perehod_v_messendzher" aria-label="MAX"></a>
          </div>
        </div>
        <p class="sk-form-success" id="lf-success" role="status" aria-live="polite"></p>
        <p class="sk-form-error" id="lf-error" role="alert" hidden></p>
      </form>
    </div>
  </div>
</section>
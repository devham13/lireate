<?php
if (empty($lx_lead_topic)) {
    $lx_lead_topic = 'Заявка LIREATE';
}
if (empty($lx_lead_tomail)) {
    $lx_lead_tomail = $lx_lead_topic;
}
if (empty($lx_lead_consent_form)) {
    $lx_lead_consent_form = 'lx-new-service-lead';
}
if (empty($lx_lead_submit_label)) {
    $lx_lead_submit_label = 'Оставить заявку';
}
if (empty($lx_lead_success_text)) {
    $lx_lead_success_text = 'Заявка принята. Мы свяжемся с вами по указанному телефону.';
}
$lx_contact_h2 = isset($lx_contact_h2) ? $lx_contact_h2 : 'вашу задачу';
$lx_contact_lead = isset($lx_contact_lead) ? $lx_contact_lead : '';
$lx_spam_guard = md5(date('m.Y'));
$lx_mail_action = 'https://' . 'lireate.ru/mail.php'; // pragma: allowlist secret
?>
<section class="sk-contact sk-reveal" id="contact">
  <div class="sk-wrap sk-contact-grid">
    <div class="sk-contact-copy">
      <p class="sk-label">Контакт</p>
<?php if (!empty($lireate_landing_seo_layout_v1)) : ?>
      <p class="sk-section-kicker">Обсудим <span class="sk-h2-accent"><?php echo lireate_landing_h($lx_contact_h2); ?></span></p>
<?php else : ?>
      <h2>Обсудим <span class="sk-h2-accent"><?php echo lireate_landing_h($lx_contact_h2); ?></span></h2>
<?php endif; ?>
<?php if ($lx_contact_lead !== '') : ?>
      <p class="sk-lead"><?php echo lireate_landing_parse_inline($lx_contact_lead); ?></p>
<?php endif; ?>
      <div class="sk-contact-links">
        <a href="<?php echo lireate_landing_h($lireate_phone_tel); ?>" class="sk-contact-row" data-lx-ym-goal="klik_po_nomeru_telefona">
          <span class="sk-contact-icon" aria-hidden="true">☎</span>
          <span><span class="sk-contact-label">Телефон</span><strong><?php echo lireate_landing_h($lireate_phone_display); ?></strong></span>
        </a>
        <a href="<?php echo lireate_landing_h($lireate_telegram); ?>" class="sk-contact-row" id="link-telegram" target="_blank" rel="noopener noreferrer" data-lx-ym-goal="perehod_v_telegramm">
          <span class="sk-contact-icon" aria-hidden="true">✈</span>
          <span><span class="sk-contact-label">Telegram</span><strong>t.me/lireate_patent</strong></span>
        </a>
        <a href="<?php echo lireate_landing_h($lireate_whatsapp); ?>" class="sk-contact-row" id="link-whatsapp" target="_blank" rel="noopener noreferrer" data-lx-ym-goal="perehod_v_messendzher">
          <span class="sk-contact-icon" aria-hidden="true">W</span>
          <span><span class="sk-contact-label">WhatsApp</span><strong><?php echo lireate_landing_h($lireate_phone_display); ?></strong></span>
        </a>
        <a href="<?php echo lireate_landing_h($lireate_max); ?>" class="sk-contact-row" id="link-max" target="_blank" rel="noopener noreferrer" data-lx-ym-goal="perehod_v_messendzher">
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
        action="<?php echo lireate_landing_h($lx_mail_action); ?>"
        data-lx-mail-action="<?php echo lireate_landing_h($lx_mail_action); ?>"
        data-lead-topic="<?php echo lireate_landing_h($lx_lead_topic); ?>"
        data-lx-success-text="<?php echo lireate_landing_h($lx_lead_success_text); ?>"
        data-lireate-consent-managed="1"
        data-lireate-skip-legacy-consent="1"
        novalidate
      >
        <input type="hidden" name="mail_token" value="503066424d5f7b5ad2097703ef3404d2">
        <input type="hidden" name="fuck_spamers" value="<?php echo lireate_landing_h($lx_spam_guard); ?>">
        <input type="hidden" name="mail" value="mailorder">
        <input type="hidden" name="form-type" value="order">
        <input type="hidden" name="tomail" value="<?php echo lireate_landing_h($lx_lead_tomail); ?>">
        <input type="hidden" name="consent_form" value="<?php echo lireate_landing_h($lx_lead_consent_form); ?>">
        <label for="lf-phone" id="lf-contact-label">Телефон <span class="sk-req" aria-hidden="true">*</span></label>
        <input id="lf-phone" name="tel" type="tel" required autocomplete="tel" placeholder="+7 …" inputmode="tel">
        <?php
        $lx_consent_pd_id = 'lf-consent';
        $lx_consent_mkt_id = 'lf-consent-mkt';
        $lx_consent_inc = $lx_service_asset_dir . '/assets/lireate-shared/lireate-lead-consent-fields.inc.php';
        if (is_file($lx_consent_inc)) {
            require $lx_consent_inc;
        }
        ?>
        <button type="submit" class="sk-btn sk-btn-grad lx-form-submit sk-form-submit"><?php echo lireate_landing_h($lx_lead_submit_label); ?></button>
        <div class="lx-form-alt">
          <span class="lx-form-alt-label">или напишите нам</span>
          <div class="lx-form-alt-icons">
            <a id="form-alt-telegram" class="lx-form-alt-link" href="<?php echo lireate_landing_h($lireate_telegram); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="telegram" data-lx-ym-goal="perehod_v_telegramm" aria-label="Telegram"></a>
            <a id="form-alt-whatsapp" class="lx-form-alt-link" href="<?php echo lireate_landing_h($lireate_whatsapp); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="whatsapp" data-lx-ym-goal="perehod_v_messendzher" aria-label="WhatsApp"></a>
            <a id="form-alt-max" class="lx-form-alt-link lx-form-alt-link--max" href="<?php echo lireate_landing_h($lireate_max); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max-white" data-lx-ym-goal="perehod_v_messendzher" aria-label="MAX"></a>
          </div>
        </div>
      </form>
    </div>
  </div>
</section>
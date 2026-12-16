<?php
/**
 * Блок #contact: расширенная форма спора → /mail.php → amoCRM.
 *
 * @var string $lireate_phone_tel $lireate_phone_display $lireate_telegram $lireate_whatsapp $lireate_max
 */
if (empty($lx_lead_topic)) {
    $lx_lead_topic = 'Заявка: споры по товарным знакам';
}
if (empty($lx_lead_tomail)) {
    $lx_lead_tomail = 'Споры по товарным знакам — заявка с сайта';
}
if (empty($lx_lead_consent_form)) {
    $lx_lead_consent_form = 'lx-spory-tm-landing';
}
if (empty($lx_lead_submit_label)) {
    $lx_lead_submit_label = 'Обсудить мой спор';
}
if (empty($lx_lead_success_text)) {
    $lx_lead_success_text = 'Заявка принята. Специалист свяжется с вами по выбранному способу связи.';
}
$lx_lead_name_required = false;
$lx_spam_guard = md5(date('m.Y'));
$lx_mail_action = 'https://' . '[REDACTED]/mail.php'; // pragma: allowlist secret
?>
<section class="lx-section lx-reveal" id="contact">
  <div class="lx-contact">
    <div>
      <span class="lx-section-label">Контакт</span>
      <h2>Расскажите о вашем споре</h2>
      <p>Опишите ситуацию и укажите удобный способ связи. Состав анализа и дальнейшую работу согласуем после уточнения задачи.</p>
      <p>Телефон: <a href="<?php echo htmlspecialchars($lireate_phone_tel, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($lireate_phone_display, ENT_QUOTES, 'UTF-8'); ?></a></p>
      <div class="lx-msg-grid">
        <a class="lx-msg-btn" id="link-telegram" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="telegram" data-lx-ym-goal="perehod_v_telegramm"><span>Telegram</span></a>
        <a class="lx-msg-btn" id="link-whatsapp" href="<?php echo htmlspecialchars($lireate_whatsapp, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="whatsapp" data-lx-ym-goal="perehod_v_messendzher"><span>WhatsApp</span></a>
        <a class="lx-msg-btn lx-msg-btn--max" id="link-max" href="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max" data-lx-ym-goal="perehod_v_messendzher"><span>MAX</span></a>
      </div>
      <p class="lx-form-hint">Передачу претензий, исков и иных документов организуем после связи со специалистом по подтверждённому каналу.</p>
<?php include __DIR__ . '/lireate-contact-team-strip.inc.php'; ?>
    </div>
    <div class="lx-form-panel">
      <form
        id="lireate-lead-form"
        class="lx-mail-lead-form lx-spory-dispute-form"
        method="POST"
        action="<?php echo htmlspecialchars($lx_mail_action, ENT_QUOTES, 'UTF-8'); ?>"
        data-lx-mail-action="<?php echo htmlspecialchars($lx_mail_action, ENT_QUOTES, 'UTF-8'); ?>"
        data-lx-lead-handler="spory-dispute"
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
        <input type="hidden" name="tomail" id="lf-tomail" value="<?php echo htmlspecialchars($lx_lead_tomail, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="consent_form" value="<?php echo htmlspecialchars($lx_lead_consent_form, ENT_QUOTES, 'UTF-8'); ?>">
        <label for="lf-side">Сторона конфликта</label>
        <select id="lf-side" name="lx_side" required data-lx-spory-field="side">
          <option value="">Выберите…</option>
          <option value="defendant">Мне предъявили требования (ответчик)</option>
          <option value="holder">Защищаю свой товарный знак (правообладатель)</option>
          <option value="marketplace">Спор на маркетплейсе</option>
        </select>
        <label for="lf-stage">Стадия спора</label>
        <select id="lf-stage" name="lx_stage" required data-lx-spory-field="stage">
          <option value="">Выберите…</option>
          <option value="pretension">Претензия</option>
          <option value="lawsuit">Иск в суде</option>
          <option value="use">Незаконное использование знака</option>
          <option value="other">Другое</option>
        </select>
        <label for="lf-desc">Кратко о ситуации <span class="lx-req" aria-hidden="true">*</span></label>
        <textarea id="lf-desc" name="lx_desc" rows="4" required placeholder="Что произошло, какие документы есть, номер знака или ссылка на карточку товара"></textarea>
        <label for="lf-channel">Предпочтительный способ связи</label>
        <select id="lf-channel" name="lx_channel" required data-lx-spory-field="channel">
          <option value="phone">Звонок на телефон</option>
          <option value="telegram">Telegram</option>
          <option value="whatsapp">WhatsApp</option>
          <option value="max">MAX</option>
        </select>
        <label for="lf-phone" id="lf-contact-label">Телефон <span class="lx-req" aria-hidden="true">*</span></label>
        <input id="lf-phone" name="tel" type="tel" required autocomplete="tel" placeholder="+7 …" inputmode="tel">
        <label for="lf-name">Имя <span class="lx-opt">(необязательно)</span></label>
        <input id="lf-name" name="name" type="text" autocomplete="name" placeholder="Как к вам обращаться">
        <?php
        $lx_consent_pd_id = 'lf-consent';
        $lx_consent_mkt_id = 'lf-consent-mkt';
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
        <button type="submit" class="lx-btn lx-btn-primary lx-form-submit" style="width:100%;margin-top:12px;"><?php echo htmlspecialchars($lx_lead_submit_label, ENT_QUOTES, 'UTF-8'); ?></button>
        <div class="lx-form-alt">
          <span class="lx-form-alt-label">или напишите нам</span>
          <div class="lx-form-alt-icons">
            <a id="form-alt-telegram" class="lx-form-alt-link" href="<?php echo htmlspecialchars($lireate_telegram, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="telegram" data-lx-ym-goal="perehod_v_telegramm" aria-label="Telegram"></a>
            <a id="form-alt-whatsapp" class="lx-form-alt-link" href="<?php echo htmlspecialchars($lireate_whatsapp, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="whatsapp" data-lx-ym-goal="perehod_v_messendzher" aria-label="WhatsApp"></a>
            <a id="form-alt-max" class="lx-form-alt-link lx-form-alt-link--max" href="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max-white" data-lx-ym-goal="perehod_v_messendzher" aria-label="MAX"></a>
          </div>
        </div>
        <p class="lx-form-success" id="lf-success" role="status" aria-live="polite"></p>
        <p class="lx-form-error" id="lf-error" role="alert" hidden></p>
      </form>
    </div>
  </div>
</section>
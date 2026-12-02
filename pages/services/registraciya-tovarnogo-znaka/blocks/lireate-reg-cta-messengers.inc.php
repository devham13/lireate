<?php
/**
 * Кнопки мессенджеров и телефона для CTA на странице регистрации.
 *
 * @var string $lireate_telegram $lireate_whatsapp $lireate_max $lireate_phone_tel $lireate_phone_display
 * @var string $lx_cta_tz_placement
 */
if (!isset($lx_cta_tz_placement)) {
    $lx_cta_tz_placement = 'mid';
}
if (!isset($lx_messenger_body)) {
    $lx_messenger_body = rawurlencode("Здравствуйте! Вопрос по регистрации товарного знака.");
}
$lx_cta_tg_href = (strpos($lireate_telegram, '?') === false)
    ? ($lireate_telegram . '?text=' . $lx_messenger_body)
    : ($lireate_telegram . '&text=' . $lx_messenger_body);
$lx_cta_wa_href = (strpos($lireate_whatsapp, '?') === false)
    ? ($lireate_whatsapp . '?text=' . $lx_messenger_body)
    : ($lireate_whatsapp . '&text=' . $lx_messenger_body);
?>
  <a class="lx-btn lx-btn-ghost lx-btn--with-icon" href="<?php echo htmlspecialchars($lx_cta_tg_href, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="telegram" data-lx-tz-messenger="telegram" data-lx-tz-placement="<?php echo htmlspecialchars($lx_cta_tz_placement, ENT_QUOTES, 'UTF-8'); ?>" data-lx-ym-goal="perehod_v_telegramm"><span>Telegram</span></a>
  <a class="lx-btn lx-btn-ghost lx-btn--with-icon" href="<?php echo htmlspecialchars($lx_cta_wa_href, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="whatsapp" data-lx-tz-messenger="whatsapp" data-lx-tz-placement="<?php echo htmlspecialchars($lx_cta_tz_placement, ENT_QUOTES, 'UTF-8'); ?>" data-lx-ym-goal="perehod_v_messendzher"><span>WhatsApp</span></a>
  <a class="lx-btn lx-btn-ghost lx-btn--with-icon" href="<?php echo htmlspecialchars($lireate_max, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max" data-lx-tz-messenger="max" data-lx-tz-placement="<?php echo htmlspecialchars($lx_cta_tz_placement, ENT_QUOTES, 'UTF-8'); ?>" data-lx-ym-goal="perehod_v_messendzher"><span>MAX</span></a>
  <a class="lx-btn lx-btn-ghost lx-btn--with-icon" href="<?php echo htmlspecialchars($lireate_phone_tel, ENT_QUOTES, 'UTF-8'); ?>" data-lx-icon="phone" data-lx-ym-goal="klik_po_nomeru_telefona"><span><?php echo htmlspecialchars($lireate_phone_display, ENT_QUOTES, 'UTF-8'); ?></span></a>
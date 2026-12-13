<?php
/**
 * Кнопки Telegram / WhatsApp / MAX (п.2 — первый экран и CTA).
 * Ожидает $TELEGRAM, $WHATSAPP, $MAX из utils/links_store.php.
 */
if (empty($TELEGRAM)) {
    $TELEGRAM = 'https://t.me/lireate_patent';
}
if (empty($WHATSAPP)) {
    $WHATSAPP = 'https://wa.me/79600484957';
}
if (empty($MAX)) {
    $MAX = 'https://max.ru/u/f9LHodD0cOI8jsPagjibEve2cn5_xPW0X1sf3PhbS5TMijA78DnUeDEpUAI';
}
?>
<div class="lcom-msg-wrap" aria-label="Мессенджеры ЛИРЕЙТ">
    <p class="p2 lcom-msg-lead">Удобнее в мессенджере — ответим по регистрации товарного знака</p>
    <div class="lx-msg-grid">
        <a class="lx-msg-btn" href="<?php echo htmlspecialchars($TELEGRAM, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="telegram"><span>Telegram</span></a>
        <a class="lx-msg-btn" href="<?php echo htmlspecialchars($WHATSAPP, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="whatsapp"><span>WhatsApp</span></a>
        <a class="lx-msg-btn lx-msg-btn--max" href="<?php echo htmlspecialchars($MAX, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-lx-icon="max"><span>MAX</span></a>
    </div>
</div>
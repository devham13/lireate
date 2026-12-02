<?php
/**
 * Боковое фото карточки D (3:4 слева от текста). Ожидает $lx_story_key = mp|product|franchise.
 */
if (empty($lx_reg_layout_v) || $lx_reg_layout_v !== 'd' || empty($lx_story_key)) {
    return;
}
$lx_t = isset($lx_reg_v6_team) ? $lx_reg_v6_team : array();
$lx_c = isset($lx_reg_v6_cases) ? $lx_reg_v6_cases : array();
$lx_doc = isset($lx_reg_v6_doc_visual) ? $lx_reg_v6_doc_visual : '';
$lx_src = '';
$lx_alt = '';
$lx_cap = '';
$lx_person = false;
if ($lx_story_key === 'mp' && !empty($lx_c['svoya'])) {
    $lx_src = $lx_c['svoya']['src'];
    $lx_alt = $lx_c['svoya']['alt'];
    $lx_cap = 'Кейс VK: «Своя культура»';
} elseif ($lx_story_key === 'product' && !empty($lx_t['elvira'])) {
    $lx_src = $lx_t['elvira']['photo'];
    $lx_alt = $lx_t['elvira']['name'];
    $lx_cap = $lx_t['elvira']['role'];
    $lx_person = true;
} elseif ($lx_story_key === 'franchise') {
    if (!empty($lx_t['yury'])) {
        $lx_src = $lx_t['yury']['photo'];
        $lx_alt = $lx_t['yury']['name'];
        $lx_cap = $lx_t['yury']['role'];
        $lx_person = true;
    } elseif ($lx_doc !== '') {
        $lx_src = $lx_doc;
        $lx_alt = 'Регистрация товарного знака под ключ — LIREATE';
        $lx_cap = 'Свидетельство в договорах с партнёрами';
    }
}
if ($lx_src === '') {
    return;
}
$lx_img_cls = 'lx-reg-d-story-img' . ($lx_person ? ' lx-reg-photo-person' : ' lx-reg-photo-case');
?>
<figure class="lx-reg-d-story-media">
  <img class="<?php echo htmlspecialchars($lx_img_cls, ENT_QUOTES, 'UTF-8'); ?>" src="<?php echo lx_reg_v6_href($lx_src); ?>" alt="<?php echo htmlspecialchars($lx_alt, ENT_QUOTES, 'UTF-8'); ?>" width="<?php echo $lx_person ? '320' : '640'; ?>" height="<?php echo $lx_person ? '400' : '360'; ?>" loading="lazy" decoding="async">
  <?php if ($lx_cap !== '') : ?>
  <figcaption class="lx-reg-d-story-cap"><?php echo htmlspecialchars($lx_cap, ENT_QUOTES, 'UTF-8'); ?></figcaption>
  <?php endif; ?>
</figure>
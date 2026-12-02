<?php
/**
 * Обложка карточки-истории (вариант D). Ожидает $lx_story_key = mp|product|franchise.
 */
if (empty($lx_reg_layout_v) || $lx_reg_layout_v !== 'd' || empty($lx_story_key)) {
    return;
}
$lx_t = isset($lx_reg_v6_team) ? $lx_reg_v6_team : array();
$lx_c = isset($lx_reg_v6_cases) ? $lx_reg_v6_cases : array();
$lx_src = '';
$lx_alt = '';
$lx_cap = '';
if ($lx_story_key === 'mp' && !empty($lx_c['svoya'])) {
    $lx_src = $lx_c['svoya']['src'];
    $lx_alt = $lx_c['svoya']['alt'];
    $lx_cap = 'Кейс: маркетплейсы и партнёры';
} elseif ($lx_story_key === 'product' && !empty($lx_t['elvira'])) {
    $lx_src = $lx_t['elvira']['photo'];
    $lx_alt = $lx_t['elvira']['name'];
    $lx_cap = $lx_t['elvira']['role'];
} elseif ($lx_story_key === 'franchise' && !empty($lx_t['yury'])) {
    $lx_src = $lx_t['yury']['photo'];
    $lx_alt = $lx_t['yury']['name'];
    $lx_cap = $lx_t['yury']['role'];
}
if ($lx_src === '') {
    return;
}
?>
<figure class="lx-reg-d-story-cover">
  <img src="<?php echo lx_reg_v6_href($lx_src); ?>" alt="<?php echo htmlspecialchars($lx_alt, ENT_QUOTES, 'UTF-8'); ?>" width="640" height="<?php echo $lx_story_key === 'mp' ? '360' : '640'; ?>" loading="lazy" decoding="async">
  <?php if ($lx_cap !== '') : ?>
  <figcaption class="lx-reg-d-story-cap"><?php echo htmlspecialchars($lx_cap, ENT_QUOTES, 'UTF-8'); ?></figcaption>
  <?php endif; ?>
</figure>
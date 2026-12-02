<?php
/**
 * Горизонтальный storytelling для варианта E (только при ?regv=e).
 */
if (empty($lx_reg_layout_v) || $lx_reg_layout_v !== 'e') {
    return;
}
$lx_t = isset($lx_reg_v6_team) ? $lx_reg_v6_team : array();
$lx_c = isset($lx_reg_v6_cases) ? $lx_reg_v6_cases : array();
$lx_doc = isset($lx_reg_v6_doc_visual) ? $lx_reg_v6_doc_visual : '';
$lx_steps = array(
    array('k' => 'brand', 'label' => 'Бренд', 'hint' => 'Название и логотип'),
    array('k' => 'filing', 'label' => 'Заявка', 'hint' => 'Подача в Роспатент'),
    array('k' => 'expert', 'label' => 'Роспатент', 'hint' => 'Экспертиза по существу'),
    array('k' => 'cert', 'label' => 'Свидетельство', 'hint' => 'После положительного решения'),
    array('k' => 'shield', 'label' => 'Защита', 'hint' => 'Права в договорах и спорах'),
);
?>
<ol class="lx-reg-e-journey" data-lx-reg-e-journey aria-label="Путь регистрации товарного знака">
<?php foreach ($lx_steps as $i => $lx_step) : ?>
  <li class="lx-reg-e-step" data-lx-reg-reveal style="--lx-e-i: <?php echo (int) $i; ?>">
    <span class="lx-reg-e-step-ix" aria-hidden="true"><?php echo (int) ($i + 1); ?></span>
    <div class="lx-reg-e-step-media">
      <?php if ($lx_step['k'] === 'brand' && !empty($lx_t['elvira'])) : ?>
        <img src="<?php echo lx_reg_v6_href($lx_t['elvira']['photo']); ?>" alt="<?php echo htmlspecialchars($lx_t['elvira']['name'], ENT_QUOTES, 'UTF-8'); ?>" width="320" height="320" loading="lazy" decoding="async">
      <?php elseif ($lx_step['k'] === 'filing' && $lx_doc !== '') : ?>
        <img src="<?php echo lx_reg_v6_href($lx_doc); ?>" alt="Регистрация товарного знака под ключ — LIREATE" width="640" height="336" loading="lazy" decoding="async">
      <?php elseif ($lx_step['k'] === 'expert' && !empty($lx_t['anna'])) : ?>
        <img src="<?php echo lx_reg_v6_href($lx_t['anna']['photo']); ?>" alt="<?php echo htmlspecialchars($lx_t['anna']['name'], ENT_QUOTES, 'UTF-8'); ?>" width="320" height="320" loading="lazy" decoding="async">
      <?php elseif ($lx_step['k'] === 'cert' && $lx_doc !== '') : ?>
        <img src="<?php echo lx_reg_v6_href($lx_doc); ?>" alt="Электронное свидетельство Роспатента" width="640" height="336" loading="lazy" decoding="async">
      <?php elseif ($lx_step['k'] === 'shield') : ?>
        <?php if (!empty($lx_c['umnye'])) : ?>
        <img src="<?php echo lx_reg_v6_href($lx_c['umnye']['src']); ?>" alt="<?php echo htmlspecialchars($lx_c['umnye']['alt'], ENT_QUOTES, 'UTF-8'); ?>" width="640" height="360" loading="lazy" decoding="async">
        <?php elseif (!empty($lx_t['yury'])) : ?>
        <img src="<?php echo lx_reg_v6_href($lx_t['yury']['photo']); ?>" alt="<?php echo htmlspecialchars($lx_t['yury']['name'], ENT_QUOTES, 'UTF-8'); ?>" width="320" height="320" loading="lazy" decoding="async">
        <?php endif; ?>
      <?php endif; ?>
    </div>
    <div class="lx-reg-e-step-copy">
      <strong class="lx-reg-e-step-label"><?php echo htmlspecialchars($lx_step['label'], ENT_QUOTES, 'UTF-8'); ?></strong>
      <span class="lx-reg-e-step-hint"><?php echo htmlspecialchars($lx_step['hint'], ENT_QUOTES, 'UTF-8'); ?></span>
    </div>
  </li>
<?php endforeach; ?>
</ol>
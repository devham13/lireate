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
    array(
        'k' => 'brand',
        'label' => 'Бренд',
        'hint' => 'Название и логотип',
        'type' => 'case',
        'case' => 'svoya',
    ),
    array(
        'k' => 'filing',
        'label' => 'Заявка',
        'hint' => 'Подача в Роспатент',
        'type' => 'person',
        'person' => 'alyona',
    ),
    array(
        'k' => 'expert',
        'label' => 'Роспатент',
        'hint' => 'Экспертиза по существу',
        'type' => 'case',
        'case' => 'yugry',
    ),
    array(
        'k' => 'cert',
        'label' => 'Свидетельство',
        'hint' => 'После положительного решения',
        'type' => 'doc',
    ),
    array(
        'k' => 'shield',
        'label' => 'Защита',
        'hint' => 'Права в договорах и спорах',
        'type' => 'case',
        'case' => 'umnye',
    ),
);
?>
<ol class="lx-reg-e-journey" data-lx-reg-e-journey aria-label="Путь регистрации товарного знака">
<?php foreach ($lx_steps as $i => $lx_step) : ?>
  <li class="lx-reg-e-step" data-lx-reg-reveal style="--lx-e-i: <?php echo (int) $i; ?>">
    <span class="lx-reg-e-step-ix" aria-hidden="true"><?php echo (int) ($i + 1); ?></span>
    <div class="lx-reg-e-step-media lx-reg-e-step-media--<?php echo htmlspecialchars($lx_step['type'], ENT_QUOTES, 'UTF-8'); ?>">
      <?php if ($lx_step['type'] === 'case' && !empty($lx_c[$lx_step['case']])) : ?>
        <img class="lx-reg-photo-case" src="<?php echo lx_reg_v6_href($lx_c[$lx_step['case']]['src']); ?>" alt="<?php echo htmlspecialchars($lx_c[$lx_step['case']]['alt'], ENT_QUOTES, 'UTF-8'); ?>" width="640" height="360" loading="lazy" decoding="async">
      <?php elseif ($lx_step['type'] === 'person' && !empty($lx_t[$lx_step['person']])) : ?>
        <img class="lx-reg-photo-person" src="<?php echo lx_reg_v6_href($lx_t[$lx_step['person']]['photo']); ?>" alt="<?php echo htmlspecialchars($lx_t[$lx_step['person']]['name'], ENT_QUOTES, 'UTF-8'); ?>" width="320" height="400" loading="lazy" decoding="async">
      <?php elseif ($lx_step['type'] === 'doc' && $lx_doc !== '') : ?>
        <img class="lx-reg-photo-doc" src="<?php echo lx_reg_v6_href($lx_doc); ?>" alt="Электронное свидетельство Роспатента" width="640" height="336" loading="lazy" decoding="async">
      <?php endif; ?>
    </div>
    <div class="lx-reg-e-step-copy">
      <strong class="lx-reg-e-step-label"><?php echo htmlspecialchars($lx_step['label'], ENT_QUOTES, 'UTF-8'); ?></strong>
      <span class="lx-reg-e-step-hint"><?php echo htmlspecialchars($lx_step['hint'], ENT_QUOTES, 'UTF-8'); ?></span>
    </div>
  </li>
<?php endforeach; ?>
</ol>
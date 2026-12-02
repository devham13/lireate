<?php
/**
 * Визуальные реальные фото для превью C / D / E.
 */
$lx_block = (string) $lx_reg_v6_block;
$lx_t = isset($lx_reg_v6_team) ? $lx_reg_v6_team : array();
$lx_c = isset($lx_reg_v6_cases) ? $lx_reg_v6_cases : array();
$lx_doc = isset($lx_reg_v6_doc_visual) ? $lx_reg_v6_doc_visual : '';
$lx_v = $lx_v6;
?>
<div class="lx-reg-cde-visual lx-reg-cde-visual--<?php echo htmlspecialchars($lx_block, ENT_QUOTES, 'UTF-8'); ?> lx-reg-cde-visual--v<?php echo htmlspecialchars($lx_v, ENT_QUOTES, 'UTF-8'); ?>">
<?php if ($lx_block === 'brand-benefits') : ?>
<?php if ($lx_v === 'c') : ?>
  <div class="lx-reg-c-hero-photos" aria-hidden="true">
    <?php
    foreach (array('elvira', 'anna', 'yury') as $lx_key) {
        if (!empty($lx_t[$lx_key])) {
            lx_reg_v6_render_figure($lx_t[$lx_key], 'lx-reg-c-hero-fig');
        }
    }
    ?>
  </div>
<?php elseif ($lx_v === 'd') : /* фото — в карточках панелей */ ?>
<?php else : /* E: journey в основном блоке */ ?>
  <div class="lx-reg-e-visual-doc">
    <?php if ($lx_doc !== '') : ?>
    <figure class="lx-reg-cde-fig lx-reg-cde-fig--doc">
      <img src="<?php echo lx_reg_v6_href($lx_doc); ?>" alt="Регистрация товарного знака под ключ — LIREATE" loading="lazy" decoding="async" width="1200" height="630">
    </figure>
    <?php endif; ?>
    <?php if (!empty($lx_t['anna'])) {
        lx_reg_v6_render_figure($lx_t['anna'], 'lx-reg-cde-fig--portrait');
    } ?>
  </div>
<?php endif; ?>
<?php elseif ($lx_block === 'cases') : ?>
  <div class="lx-reg-cde-cases-strip">
    <?php
    foreach (array('umnye', 'svoya', 'yugry') as $lx_ck) {
        if (!empty($lx_c[$lx_ck])) {
            lx_reg_v6_render_case_tile($lx_c[$lx_ck], 'lx-reg-cde-case');
        }
    }
    ?>
    <?php if ($lx_v === 'c' && !empty($lx_t['alyona'])) {
        lx_reg_v6_render_figure($lx_t['alyona'], 'lx-reg-cde-team-mini');
    } ?>
  </div>
<?php elseif ($lx_block === 'pricing-brief') : ?>
  <div class="lx-reg-cde-pricing-visual">
    <?php if ($lx_doc !== '') : ?>
    <figure class="lx-reg-cde-fig lx-reg-cde-fig--doc">
      <img src="<?php echo lx_reg_v6_href($lx_doc); ?>" alt="Регистрация товарного знака под ключ — LIREATE" loading="lazy" decoding="async" width="1200" height="630">
    </figure>
    <?php endif; ?>
    <?php if ($lx_v !== 'd' && !empty($lx_t['elvira'])) {
        lx_reg_v6_render_figure($lx_t['elvira'], 'lx-reg-cde-pricing-portrait');
    } ?>
  </div>
<?php endif; ?>
</div>
<?php
/**
 * Декоративные реальные фото для блоков (v6). Тексты блоков не трогаем.
 * Ожидает: $lx_reg_v6_block, bootstrap подключён.
 */
if (empty($lx_reg_v6_block) || empty($lx_reg_layout_v)) {
    return;
}
$lx_v6 = $lx_reg_layout_v;
if ($lx_v6 === 'c' || $lx_v6 === 'd' || $lx_v6 === 'e') {
    include __DIR__ . '/lireate-reg-cde-visual.inc.php';
    return;
}
$lx_t = isset($lx_reg_v6_team) ? $lx_reg_v6_team : array();
$lx_c = isset($lx_reg_v6_cases) ? $lx_reg_v6_cases : array();
$lx_doc = isset($lx_reg_v6_doc_visual) ? $lx_reg_v6_doc_visual : '';
$lx_block = (string) $lx_reg_v6_block;
?>
<div class="lx-reg-v6-visual lx-reg-v6-visual--<?php echo htmlspecialchars($lx_block, ENT_QUOTES, 'UTF-8'); ?> lx-reg-v6-visual--v<?php echo htmlspecialchars($lx_v6, ENT_QUOTES, 'UTF-8'); ?>" data-lx-reg-parallax>
<?php if ($lx_block === 'brand-benefits') : ?>
<?php if ($lx_v6 === 'a') : ?>
  <div class="lx-reg-v6-bento lx-reg-v6-bento--brand">
    <?php if (!empty($lx_c['svoya'])) {
        lx_reg_v6_render_case_tile($lx_c['svoya'], 'lx-reg-v6-bento-span2');
    } ?>
    <?php if (!empty($lx_t['elvira'])) {
        lx_reg_v6_render_figure($lx_t['elvira'], 'lx-reg-v6-bento-tall');
    } ?>
    <?php if (!empty($lx_t['anna'])) {
        lx_reg_v6_render_figure($lx_t['anna'], '');
    } ?>
    <?php if (!empty($lx_t['alyona'])) {
        lx_reg_v6_render_figure($lx_t['alyona'], '');
    } ?>
  </div>
<?php else : ?>
  <div class="lx-reg-v6-editorial-strip lx-reg-v6-editorial-hero">
    <?php if (!empty($lx_t['elvira'])) {
        lx_reg_v6_render_figure($lx_t['elvira'], 'lx-reg-v6-editorial-half');
    } ?>
    <?php if (!empty($lx_t['anna'])) {
        lx_reg_v6_render_figure($lx_t['anna'], 'lx-reg-v6-editorial-half');
    } ?>
  </div>
<?php endif; ?>
<?php elseif ($lx_block === 'check-prep') : ?>
<?php if ($lx_v6 === 'a') : ?>
  <div class="lx-reg-v6-bento lx-reg-v6-bento--check">
    <?php if (!empty($lx_t['anna'])) {
        lx_reg_v6_render_figure($lx_t['anna'], 'lx-reg-v6-glass-over');
    } ?>
    <?php if (!empty($lx_t['alyona'])) {
        lx_reg_v6_render_figure($lx_t['alyona'], 'lx-reg-v6-glass-over');
    } ?>
    <?php if (!empty($lx_c['yugry'])) {
        lx_reg_v6_render_case_tile($lx_c['yugry'], 'lx-reg-v6-bento-wide');
    } ?>
  </div>
<?php else : ?>
  <div class="lx-reg-v6-editorial-strip">
    <?php if (!empty($lx_t['anna'])) {
        lx_reg_v6_render_figure($lx_t['anna'], 'lx-reg-v6-editorial-half');
    } ?>
    <?php if (!empty($lx_t['elvira'])) {
        lx_reg_v6_render_figure($lx_t['elvira'], 'lx-reg-v6-editorial-half');
    } ?>
  </div>
<?php endif; ?>
<?php elseif ($lx_block === 'pricing-brief') : ?>
<?php if ($lx_v6 === 'a') : ?>
  <div class="lx-reg-v6-bento lx-reg-v6-bento--pricing">
    <figure class="lx-reg-v6-doc lx-reg-v6-glass-over">
      <img src="<?php echo lx_reg_v6_href($lx_doc); ?>" alt="Регистрация товарного знака под ключ — LIREATE" loading="lazy" decoding="async" width="640" height="360">
    </figure>
    <?php if (!empty($lx_t['elvira'])) {
        lx_reg_v6_render_figure($lx_t['elvira'], 'lx-reg-v6-bento-tall');
    } ?>
  </div>
<?php else : ?>
  <figure class="lx-reg-v6-bleed lx-reg-v6-bleed--doc">
    <img src="<?php echo lx_reg_v6_href($lx_doc); ?>" alt="Регистрация товарного знака под ключ — LIREATE" loading="lazy" decoding="async" width="1200" height="630">
  </figure>
<?php endif; ?>
<?php elseif ($lx_block === 'expertise-notes') : ?>
<?php if ($lx_v6 === 'a') : ?>
  <?php if (!empty($lx_t['anna'])) {
      lx_reg_v6_render_figure($lx_t['anna'], 'lx-reg-v6-inset lx-reg-v6-glass-over');
  } ?>
<?php else : ?>
  <div class="lx-reg-v6-bleed lx-reg-v6-bleed--team">
    <?php if (!empty($lx_t['elvira'])) {
        lx_reg_v6_render_figure($lx_t['elvira'], 'lx-reg-v6-bleed-img');
    } ?>
  </div>
<?php endif; ?>
<?php elseif ($lx_block === 'cases') : ?>
<?php if ($lx_v6 === 'a') : ?>
  <div class="lx-reg-v6-bento lx-reg-v6-bento--cases">
    <?php if (!empty($lx_c['umnye'])) {
        lx_reg_v6_render_case_tile($lx_c['umnye'], '');
    } ?>
    <?php if (!empty($lx_c['svoya'])) {
        lx_reg_v6_render_case_tile($lx_c['svoya'], '');
    } ?>
    <?php if (!empty($lx_c['yugry'])) {
        lx_reg_v6_render_case_tile($lx_c['yugry'], '');
    } ?>
    <?php if (!empty($lx_t['yury'])) {
        lx_reg_v6_render_figure($lx_t['yury'], 'lx-reg-v6-bento-mini');
    } ?>
  </div>
<?php else : ?>
  <div class="lx-reg-v6-editorial-strip lx-reg-v6-editorial-cases">
    <?php if (!empty($lx_t['alyona'])) {
        lx_reg_v6_render_figure($lx_t['alyona'], 'lx-reg-v6-editorial-half');
    } ?>
    <?php if (!empty($lx_t['yury'])) {
        lx_reg_v6_render_figure($lx_t['yury'], 'lx-reg-v6-editorial-half');
    } ?>
  </div>
<?php endif; ?>
<?php endif; ?>
</div>
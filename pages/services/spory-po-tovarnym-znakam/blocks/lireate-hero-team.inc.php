<?php
/**
 * Слайдер команды в hero — отдельный список (data/hero-team-slides.json).
 */
$lx_service_dir = dirname(__DIR__);
require_once __DIR__ . '/lireate-spory-team-resolve.inc.php';
$lx_hero_team_list = lireate_spory_load_hero_team_slides($lx_service_dir);
if (count($lx_hero_team_list) === 0) {
    return;
}
$lx_hero_team_slide_count = count($lx_hero_team_list);
?>
<div class="lx-spory-hero-team lx-reveal" data-lx-spory-hero-team-slider aria-label="Команда по вашему делу">
  <div class="lx-spory-hero-team-head">
    <p class="lx-spory-hero-team-kicker">Команда по вашему делу</p>
<?php if ($lx_hero_team_slide_count > 1) : ?>
    <div class="lx-spory-hero-team-tools" data-lx-spory-hero-team-tools>
      <button type="button" class="lx-spory-hero-team-arrow" data-lx-spory-hero-team-prev aria-label="Предыдущий специалист">←</button>
      <button type="button" class="lx-spory-hero-team-arrow" data-lx-spory-hero-team-next aria-label="Следующий специалист">→</button>
    </div>
<?php endif; ?>
  </div>
  <div class="lx-spory-hero-team-viewport">
    <ul class="lx-spory-hero-team-track" role="list" tabindex="0">
<?php foreach ($lx_hero_team_list as $lx_ht_i => $lx_ht_member) :
    $lx_media_mod = isset($lx_ht_member['media_modifier']) ? trim((string) $lx_ht_member['media_modifier']) : '';
    $lx_media_class = 'lx-spory-hero-team-media';
    if ($lx_media_mod !== '') {
        $lx_media_class .= ' ' . $lx_media_mod;
    }
    $lx_img_w = isset($lx_ht_member['img_width']) ? (int) $lx_ht_member['img_width'] : 453;
    $lx_img_h = isset($lx_ht_member['img_height']) ? (int) $lx_ht_member['img_height'] : 378;
?>
      <li class="lx-spory-hero-team-slide" data-lx-spory-hero-slide-index="<?php echo (int) $lx_ht_i; ?>">
        <article class="lx-spory-hero-team-card">
          <div class="<?php echo htmlspecialchars($lx_media_class, ENT_QUOTES, 'UTF-8'); ?>">
            <img
              class="lx-spory-hero-team-photo"
              src="<?php echo htmlspecialchars($lx_ht_member['photo'], ENT_QUOTES, 'UTF-8'); ?>"
              alt=""
              width="<?php echo $lx_img_w; ?>"
              height="<?php echo $lx_img_h; ?>"
              loading="<?php echo $lx_ht_i === 0 ? 'eager' : 'lazy'; ?>"
              decoding="async"
            >
          </div>
          <div class="lx-spory-hero-team-meta">
            <p class="lx-spory-hero-team-name"><?php echo htmlspecialchars($lx_ht_member['name'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p class="lx-spory-hero-team-role"><?php echo htmlspecialchars($lx_ht_member['role'], ENT_QUOTES, 'UTF-8'); ?></p>
          </div>
        </article>
      </li>
<?php endforeach; ?>
    </ul>
  </div>
</div>
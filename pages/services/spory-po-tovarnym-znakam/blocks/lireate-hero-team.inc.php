<?php
/**
 * Слайдер команды в hero (4 специалиста, крупное фото).
 *
 * @var int $lx_hero_team_limit
 */
if (!isset($lx_hero_team_limit)) {
    $lx_hero_team_limit = 4;
}
$lx_hero_team_manifest = dirname(__DIR__) . '/data/team-members.json';
if (!is_file($lx_hero_team_manifest)) {
    return;
}
$lx_hero_team_raw = file_get_contents($lx_hero_team_manifest);
if ($lx_hero_team_raw === false) {
    return;
}
$lx_hero_team_data = json_decode($lx_hero_team_raw, true);
if (!is_array($lx_hero_team_data) || empty($lx_hero_team_data['enabled'])) {
    return;
}
$lx_hero_team_list = array();
$lx_hero_team_members = isset($lx_hero_team_data['members']) && is_array($lx_hero_team_data['members']) ? $lx_hero_team_data['members'] : array();
foreach ($lx_hero_team_members as $lx_ht_member) {
    if (empty($lx_ht_member['name']) || empty($lx_ht_member['photo'])) {
        continue;
    }
    $lx_ht_photo_abs = realpath(dirname(__DIR__) . '/' . ltrim((string) $lx_ht_member['photo'], '/'));
    if ($lx_ht_photo_abs === false || !is_file($lx_ht_photo_abs)) {
        continue;
    }
    $lx_hero_team_list[] = $lx_ht_member;
    if (count($lx_hero_team_list) >= (int) $lx_hero_team_limit) {
        break;
    }
}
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
<?php foreach ($lx_hero_team_list as $lx_ht_i => $lx_ht_member) : ?>
      <li class="lx-spory-hero-team-slide">
        <article class="lx-spory-hero-team-card">
          <div class="lx-spory-hero-team-media">
            <img
              class="lx-spory-hero-team-photo"
              src="<?php echo htmlspecialchars($lx_ht_member['photo'], ENT_QUOTES, 'UTF-8'); ?>"
              alt=""
              width="453"
              height="378"
              loading="<?php echo $lx_ht_i === 0 ? 'eager' : 'lazy'; ?>"
              decoding="async"
            >
          </div>
          <div class="lx-spory-hero-team-meta">
            <p class="lx-spory-hero-team-name"><?php echo htmlspecialchars($lx_ht_member['name'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p class="lx-spory-hero-team-role"><?php echo htmlspecialchars(isset($lx_ht_member['role']) ? (string) $lx_ht_member['role'] : '', ENT_QUOTES, 'UTF-8'); ?></p>
          </div>
        </article>
      </li>
<?php endforeach; ?>
    </ul>
  </div>
</div>
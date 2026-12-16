<?php
/**
 * Портреты команды в hero (первые N с валидным фото из team-members.json).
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
?>
<aside class="lx-spory-hero-team lx-reveal" aria-label="Специалисты LIREATE">
  <p class="lx-spory-hero-team-kicker">Команда по вашему делу</p>
  <ul class="lx-spory-hero-team-stack">
<?php foreach ($lx_hero_team_list as $lx_ht_i => $lx_ht_member) : ?>
    <li class="lx-spory-hero-team-item" style="--lx-spory-team-i:<?php echo (int) $lx_ht_i; ?>">
      <img
        class="lx-spory-hero-team-photo"
        src="<?php echo htmlspecialchars($lx_ht_member['photo'], ENT_QUOTES, 'UTF-8'); ?>"
        alt="<?php echo htmlspecialchars($lx_ht_member['name'], ENT_QUOTES, 'UTF-8'); ?>"
        width="112"
        height="112"
        loading="<?php echo $lx_ht_i === 0 ? 'eager' : 'lazy'; ?>"
        decoding="async"
      >
      <div class="lx-spory-hero-team-meta">
        <p class="lx-spory-hero-team-name"><?php echo htmlspecialchars($lx_ht_member['name'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p class="lx-spory-hero-team-role"><?php echo htmlspecialchars(isset($lx_ht_member['role']) ? (string) $lx_ht_member['role'] : '', ENT_QUOTES, 'UTF-8'); ?></p>
      </div>
    </li>
<?php endforeach; ?>
  </ul>
</aside>
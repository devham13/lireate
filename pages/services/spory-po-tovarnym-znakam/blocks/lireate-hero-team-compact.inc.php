<?php
/**
 * Компактная полоска портретов в hero (мобильный первый экран).
 */
$lx_hc_limit = 5;
$lx_hc_manifest = dirname(__DIR__) . '/data/team-members.json';
if (!is_file($lx_hc_manifest)) {
    return;
}
$lx_hc_raw = file_get_contents($lx_hc_manifest);
if ($lx_hc_raw === false) {
    return;
}
$lx_hc_data = json_decode($lx_hc_raw, true);
if (!is_array($lx_hc_data) || empty($lx_hc_data['enabled'])) {
    return;
}
$lx_hc_faces = array();
$lx_hc_members = isset($lx_hc_data['members']) && is_array($lx_hc_data['members']) ? $lx_hc_data['members'] : array();
foreach ($lx_hc_members as $lx_hc_member) {
    if (empty($lx_hc_member['name']) || empty($lx_hc_member['photo'])) {
        continue;
    }
    $lx_hc_abs = realpath(dirname(__DIR__) . '/' . ltrim((string) $lx_hc_member['photo'], '/'));
    if ($lx_hc_abs === false || !is_file($lx_hc_abs)) {
        continue;
    }
    $lx_hc_faces[] = $lx_hc_member;
    if (count($lx_hc_faces) >= $lx_hc_limit) {
        break;
    }
}
if (count($lx_hc_faces) === 0) {
    return;
}
?>
<div class="lx-spory-hero-team-compact" aria-label="Специалисты LIREATE на вашем деле">
  <p class="lx-spory-hero-team-compact-label">Команда LIREATE</p>
  <ul class="lx-spory-hero-team-compact-faces">
<?php foreach ($lx_hc_faces as $lx_hc_member) : ?>
    <li>
      <img
        src="<?php echo htmlspecialchars($lx_hc_member['photo'], ENT_QUOTES, 'UTF-8'); ?>"
        alt="<?php echo htmlspecialchars($lx_hc_member['name'], ENT_QUOTES, 'UTF-8'); ?>"
        width="52"
        height="52"
        loading="lazy"
        decoding="async"
      >
    </li>
<?php endforeach; ?>
  </ul>
</div>
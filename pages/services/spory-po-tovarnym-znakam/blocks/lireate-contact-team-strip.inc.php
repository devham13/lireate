<?php
/**
 * Компактная полоска портретов у формы (до 3 человек).
 */
$lx_ct_manifest = dirname(__DIR__) . '/data/team-members.json';
if (!is_file($lx_ct_manifest)) {
    return;
}
$lx_ct_raw = file_get_contents($lx_ct_manifest);
if ($lx_ct_raw === false) {
    return;
}
$lx_ct_data = json_decode($lx_ct_raw, true);
if (!is_array($lx_ct_data) || empty($lx_ct_data['enabled'])) {
    return;
}
$lx_ct_faces = array();
$lx_ct_members = isset($lx_ct_data['members']) && is_array($lx_ct_data['members']) ? $lx_ct_data['members'] : array();
foreach ($lx_ct_members as $lx_ct_member) {
    if (empty($lx_ct_member['name']) || empty($lx_ct_member['photo'])) {
        continue;
    }
    $lx_ct_abs = realpath(dirname(__DIR__) . '/' . ltrim((string) $lx_ct_member['photo'], '/'));
    if ($lx_ct_abs === false || !is_file($lx_ct_abs)) {
        continue;
    }
    $lx_ct_faces[] = $lx_ct_member;
    if (count($lx_ct_faces) >= 3) {
        break;
    }
}
if (count($lx_ct_faces) === 0) {
    return;
}
?>
<div class="lx-spory-contact-team" aria-label="С вами будут работать специалисты LIREATE">
  <ul class="lx-spory-contact-team-faces">
<?php foreach ($lx_ct_faces as $lx_ct_member) : ?>
    <li>
      <img src="<?php echo htmlspecialchars($lx_ct_member['photo'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($lx_ct_member['name'], ENT_QUOTES, 'UTF-8'); ?>" width="48" height="48" loading="lazy" decoding="async">
    </li>
<?php endforeach; ?>
  </ul>
  <p class="lx-spory-contact-team-text">Свяжется специалист LIREATE после уточнения задачи.</p>
</div>
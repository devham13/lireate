<?php
/**
 * Компактная полоска портретов у формы (3 сотрудницы из hero-team-slides.json).
 */
$lx_service_dir = dirname(__DIR__);
require_once __DIR__ . '/lireate-spory-team-resolve.inc.php';
$lx_ct_faces = lireate_spory_load_contact_strip_faces($lx_service_dir);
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
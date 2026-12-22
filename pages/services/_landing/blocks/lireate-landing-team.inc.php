<?php
if (!isset($lireate_landing_team_members)) {
    return;
}
$team_lead = isset($lx_team_lead) ? $lx_team_lead : 'Патентное бюро Лирейт: проверка обозначения, подача заявки и сопровождение регистрации.';
$team_accent = isset($lx_team_h2_accent) ? $lx_team_h2_accent : 'товарным знакам';
?>
    <p class="sk-label">Команда LIREATE</p>
    <h2>Специалисты по <span class="sk-h2-accent"><?php echo lireate_landing_h($team_accent); ?></span></h2>
    <p class="sk-ap-lead"><?php echo lireate_landing_h($team_lead); ?></p>
    <ul class="sk-ap-team-grid">
<?php foreach ($lireate_landing_team_members as $member) : ?>
      <li class="sk-ap-team-card">
        <img src="<?php echo lireate_landing_h(lireate_service_asset_href($member['photo'], $lx_service_asset_dir)); ?>" alt="<?php echo lireate_landing_h($member['name']); ?>" width="320" height="400" loading="lazy" decoding="async">
        <p class="sk-ap-team-name"><?php echo lireate_landing_h($member['name']); ?></p>
        <p class="sk-ap-team-role"><?php echo lireate_landing_h($member['role']); ?></p>
      </li>
<?php endforeach; ?>
    </ul>
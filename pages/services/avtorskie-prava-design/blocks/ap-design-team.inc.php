<?php
if (!isset($ap_sk_team_members)) {
  return;
}
$ap_sk_photo = function ($path) use ($site_base) {
  if ($path === '' || strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) {
    return $path;
  }
  return $site_base . $path;
};
?>
    <p class="sk-label">Команда LIREATE</p>
    <h2>Специалисты по <span class="sk-h2-accent">интеллектуальной собственности</span></h2>
    <p class="sk-ap-lead">12 сотрудниц патентного бюро: регистрация РИД, договоры, претензии и сопровождение споров. Полный состав — на странице <a href="/team">команды</a>.</p>
    <ul class="sk-ap-team-grid">
<?php foreach ($ap_sk_team_members as $member) : ?>
      <li class="sk-ap-team-card">
        <img src="<?php echo htmlspecialchars($ap_sk_photo($member['photo']), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($member['name'], ENT_QUOTES, 'UTF-8'); ?>" width="320" height="400" loading="lazy" decoding="async">
        <p class="sk-ap-team-name"><?php echo htmlspecialchars($member['name'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p class="sk-ap-team-role"><?php echo htmlspecialchars($member['role'], ENT_QUOTES, 'UTF-8'); ?></p>
      </li>
<?php endforeach; ?>
    </ul>
    <p class="sk-ap-team-more"><a class="sk-btn sk-btn-grad" href="/team">Вся команда<span class="sk-btn-arrow" aria-hidden="true">→</span></a></p>
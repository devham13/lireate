<?php
header('Content-Type: text/html; charset=utf-8');
require_once dirname(__DIR__, 3) . '/pages/home/_shared/lireate-home-lib.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title>Home lead consent fixture</title>
  <style>
    body { margin: 0; font-family: system-ui, sans-serif; background: #fff; padding: 24px; }
    .lh4-form { max-width: 420px; border: 1px solid #dce8f7; border-radius: 12px; padding: 16px; }
    .lx-consent { display: flex; gap: 8px; margin: 12px 0; font-size: 14px; line-height: 1.5; }
    input[type="tel"] { width: 100%; padding: 10px; margin: 6px 0 12px; box-sizing: border-box; }
    button[type="submit"] { width: 100%; padding: 12px; background: #e32020; color: #fff; border: 0; border-radius: 8px; }
  </style>
</head>
<body>
<form id="lh4-lead-form" class="ajax_form" method="post" action="/mail.php" data-lireate-consent-managed="1">
  <div class="lh4-form">
    <label>Телефон</label>
    <input type="tel" name="tel" placeholder="+7 …">
    <div class="lx-consent-stack">
      <?php lireate_home_render_consent_fields('lh4-fixture-pd', 'lh4-fixture-mkt'); ?>
    </div>
    <button type="submit">Получить консультацию</button>
  </div>
</form>
</body>
</html>
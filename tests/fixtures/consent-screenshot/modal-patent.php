<?php
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Patent modal consent fixture</title>
  <script>history.replaceState({}, '', '/patent');</script>
  <style>
    body { margin: 0; font-family: system-ui, sans-serif; background: #f3f8ff; }
    .modal-mail { display: block !important; opacity: 1; position: static; padding: 24px; }
    .modal-dialog { max-width: 420px; margin: 0 auto; background: #fff; border: 1px solid #dce8f7; border-radius: 12px; padding: 16px; }
    .lireate-consents label { display: block; margin: 8px 0; font-size: 13px; line-height: 1.45; }
    input[type="tel"], input[type="text"] { width: 100%; padding: 10px; margin: 6px 0 12px; box-sizing: border-box; }
    button[type="submit"] { width: 100%; padding: 12px; background: #e32020; color: #fff; border: 0; border-radius: 8px; font-weight: 700; }
  </style>
</head>
<body class="lireate-patent-light-v4">
<div class="modal modal-mail show">
  <div class="modal-dialog">
    <form class="ajax_form" method="post" action="/mail.php" id="patent-modal-fixture">
      <label>Телефон</label>
      <input type="tel" name="tel" placeholder="+7 …">
      <label>Имя</label>
      <input type="text" name="name" placeholder="Введите имя">
      <div class="lireate-consents">
        <input type="hidden" name="consent_form" value="legacy-0">
        <label><input type="checkbox" name="consent_request" value="1" required>
          Я даю <a href="/private_data">согласие на обработку персональных данных</a>.
          <a href="/politika_konfidencialnosti">Политика конфиденциальности</a>.</label>
        <label><input type="checkbox" class="lireate-consent-marketing-combined" value="1">
          Я согласен(-на) на <a href="/marketing-data-consent.html">обработку контактных данных для рекламы</a>
          и <a href="/advertising-consent.html">получение рекламы ЛИРЕЙТ</a>.</label>
      </div>
      <button type="submit">Отправить заявку</button>
    </form>
  </div>
</div>
<script src="/template/js/lireate-patent-light-v4.js"></script>
</body>
</html>
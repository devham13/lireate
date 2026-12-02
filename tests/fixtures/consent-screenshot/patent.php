<?php
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Consent screenshot — patent</title>
  <link rel="stylesheet" href="/template/css/lireate-patent-light-v4.css">
  <style>
    body { margin: 0; background: #fff; }
    #lireate-patent-v4 { padding: 32px 24px 48px; }
    #lireate-patent-v4 form.ajax_form {
      max-width: 420px;
      margin: 0 auto;
      padding: 24px;
      border: 1px solid var(--lp-line, #dce8f7);
      border-radius: 16px;
      background: #fff;
    }
    #lireate-patent-v4 form.ajax_form input[type="tel"],
    #lireate-patent-v4 form.ajax_form input[type="text"] {
      width: 100%;
      padding: 10px 12px;
      margin: 8px 0 12px;
      border: 1px solid #dce8f7;
      border-radius: 10px;
      font: inherit;
    }
    #lireate-patent-v4 form.ajax_form label.field-label {
      display: block;
      font-weight: 700;
      font-size: 14px;
      color: #1f212c;
    }
    #lireate-patent-v4 form.ajax_form button[type="submit"] {
      width: 100%;
      margin-top: 8px;
      padding: 12px;
      border: 0;
      border-radius: 10px;
      background: #e32020;
      color: #fff;
      font-weight: 800;
    }
  </style>
</head>
<body>
<div id="lireate-patent-v4" class="lp4-wrap">
  <h2 style="margin:0 0 16px;font-size:22px">Заявка на патентование</h2>
  <form class="ajax_form" method="post" action="/mail.php">
    <label class="field-label" for="pat-tel">Телефон</label>
    <input id="pat-tel" type="tel" name="tel" placeholder="+7 …" autocomplete="tel">
    <label class="field-label" for="pat-name">Имя</label>
    <input id="pat-name" type="text" name="name" placeholder="Как к вам обращаться">
    <button type="submit" id="submit">Отправить заявку</button>
  </form>
</div>
<script src="/template/js/lireate-patent-light-v4.js"></script>
</body>
</html>
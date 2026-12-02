<?php
header('Content-Type: text/html; charset=utf-8');
$root = dirname(dirname(dirname(__DIR__)));
$svc = $root . '/pages/services/registraciya-tovarnogo-znaka';
$_SERVER['DOCUMENT_ROOT'] = $root;

$lireate_phone_tel = 'tel:+79600484957';
$lireate_phone_display = '+7 (960) 048-49-57';
$lireate_telegram = 'https://t.me/lireate_patent';
$lireate_whatsapp = 'https://wa.me/79600484957';
$lireate_max = 'https://max.ru/channel_lireate';

chdir($svc);
ob_start();
include $svc . '/blocks/lireate-contact-form.inc.php';
$frag = ob_get_clean();

$css = array(
    '/pages/services/registraciya-tovarnogo-znaka/assets/lireate-shared/lireate-light-v4.css',
    '/pages/services/registraciya-tovarnogo-znaka/assets/registraciya-light-v4.css',
    '/pages/services/registraciya-tovarnogo-znaka/assets/registraciya-landing.css',
    '/pages/services/registraciya-tovarnogo-znaka/assets/registraciya-white-v3.css',
);
?>
<!DOCTYPE html>
<html lang="ru" class="lx-tm-white lireate-theme-light-v4 lireate-svc-page registraciya-tovarnogo-znaka-page registraciya-pilot-v2">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Consent screenshot — registraciya</title>
<?php foreach ($css as $href) { ?>
  <link rel="stylesheet" href="<?php echo htmlspecialchars($href, ENT_QUOTES, 'UTF-8'); ?>">
<?php } ?>
  <style>
    body { margin: 0; background: #f3f8ff; }
    #contact { scroll-margin-top: 0; padding: 24px 16px; }
    .registraciya-tovarnogo-znaka-page .lx-form-panel--primary {
      background: #fff !important;
      border: 1px solid #dce8f7 !important;
      box-shadow: 0 12px 32px rgba(31, 33, 44, 0.06);
    }
    .registraciya-tovarnogo-znaka-page .lx-form-title { color: #1f212c !important; }
    .registraciya-tovarnogo-znaka-page .lx-form-lead,
    .registraciya-tovarnogo-znaka-page label,
    .registraciya-tovarnogo-znaka-page .lx-opt { color: #5b6e87 !important; }
    .registraciya-tovarnogo-znaka-page label.lx-consent .lx-consent-text { color: #364963 !important; }
    .registraciya-tovarnogo-znaka-page .lx-btn-primary {
      background: #e32020 !important;
      color: #fff !important;
    }
  </style>
</head>
<body>
<?php echo $frag; ?>
</body>
</html>
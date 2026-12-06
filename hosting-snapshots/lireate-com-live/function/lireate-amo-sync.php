<?php
/**
 * LIREATE 2026-10-31: lcom-snapshot — после того как браузер отправил заявку в kilotukugil, дописываем в созданную им
 * сделку amoCRM UTM first-touch / yclid / _ym_uid / referrer, тег «Заявка с сайта lcom-snapshot», «Вид услуги».
 * Если сделка не нашлась — создаём сами. Принимает только одноразовый токен, выданный ajax.php (данные лежат вне docroot).
 */
header('Content-Type: application/json; charset=utf-8');
@ini_set('display_errors', '0');
$tok = isset($_POST['sync']) ? (string)$_POST['sync'] : '';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !preg_match('/^[a-f0-9]{32}$/', $tok)) { http_response_code(400); echo '{"ok":0}'; exit; }
@ignore_user_abort(true);
@set_time_limit(40);
require __DIR__ . '/lireate-amo-lead.php';
$fn = lireateAmoPrivDir() . '/pending/' . $tok . '.json';
$tmp = $fn . '.work';
if (!is_file($fn) || !@rename($fn, $tmp)) { echo '{"ok":0}'; exit; }
$rec = json_decode((string)@file_get_contents($tmp), true);
@unlink($tmp);
if (!is_array($rec) || time() - (int)$rec['t'] > 900) { echo '{"ok":0}'; exit; }
$id = lireateAmoSyncLead($rec, 4, 2);
echo json_encode(array('ok' => $id ? 1 : 0));

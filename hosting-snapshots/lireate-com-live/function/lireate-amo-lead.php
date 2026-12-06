<?php
/**
 * LIREATE 2026-10-31: создание сделки+контакта в amoCRM из форм сайта (example.invalid / lcom-snapshot).
 * Источник/тег/имя контакта — из конфига (source_enum, tag, contact_name), по умолчанию example.invalid.
 * Токен — только в ~/lireate-private/amo-config.php (вне docroot, 0600).
 * Лог без ПДн и без токена: ~/lireate-private/amo-leads.log
 */
if (!defined('LIREATE_AMO_LEAD')) {
define('LIREATE_AMO_LEAD', 1);
if (basename(isset($_SERVER['SCRIPT_FILENAME']) ? $_SERVER['SCRIPT_FILENAME'] : '') === basename(__FILE__)) { http_response_code(404); exit; }

function lireateAmoPrivDir() { return dirname(dirname(dirname(__DIR__))) . '/lireate-private'; }

function lireateAmoLog($row) {
    $row['t'] = date('c');
    @file_put_contents(lireateAmoPrivDir() . '/amo-leads.log', json_encode($row, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n", FILE_APPEND | LOCK_EX);
}

function lireateAmoPost($name) {
    if (isset($GLOBALS['LIREATE_AMO_SRC']) && is_array($GLOBALS['LIREATE_AMO_SRC'])) { $src = $GLOBALS['LIREATE_AMO_SRC']; return isset($src[$name]) ? trim(mb_substr(strip_tags((string)$src[$name]), 0, 500, 'UTF-8')) : ''; }
    return isset($_POST[$name]) ? trim(mb_substr(strip_tags((string)$_POST[$name]), 0, 500, 'UTF-8')) : '';
}

/**
 * $d: name, phone, email, form, service (enum id «Вид услуги» или 0), title, note (текст заявки)
 * UTM/yclid/_ym_uid/referrer берутся из $_POST (скрытые поля lireate-utm.js).
 */
function lireateAmoCreateLead($d) {
    $cfgFile = lireateAmoPrivDir() . '/amo-config.php';
    if (!is_file($cfgFile)) { lireateAmoLog(array('ok' => false, 'err' => 'no_config', 'form' => $d['form'])); return false; }
    $cfg = include $cfgFile;
    if (empty($cfg['token'])) { lireateAmoLog(array('ok' => false, 'err' => 'no_token', 'form' => $d['form'])); return false; }

    $digits = preg_replace('/\D/', '', (string)$d['phone']);
    if (strlen($digits) < 10 && empty($d['email'])) { lireateAmoLog(array('ok' => false, 'err' => 'no_contact', 'form' => $d['form'])); return false; }

    $track = array(
        484735 => 'utm_source', 484737 => 'utm_medium', 484739 => 'utm_campaign',
        484741 => 'utm_term', 492589 => 'utm_content', 492615 => 'yclid', 492593 => 'ym_uid',
    );
    $cf = array(array('field_id' => 569916, 'values' => array(array('enum_id' => (int)(isset($cfg['source_enum']) ? $cfg['source_enum'] : 952254))))); // Источник
    if (!empty($d['service'])) $cf[] = array('field_id' => 485215, 'values' => array(array('enum_id' => (int)$d['service'])));
    $utmSrc = '';
    foreach ($track as $fid => $key) {
        $v = lireateAmoPost($key);
        if ($v !== '') { $cf[] = array('field_id' => $fid, 'values' => array(array('value' => mb_substr($v, 0, 250, 'UTF-8')))); }
        if ($key === 'utm_source') $utmSrc = $v;
    }
    $ref = lireateAmoPost('lr_referrer');
    if ($ref === '' && !empty($_SERVER['HTTP_REFERER'])) $ref = (string)$_SERVER['HTTP_REFERER'];
    if ($ref !== '') $cf[] = array('field_id' => 492599, 'values' => array(array('value' => mb_substr($ref, 0, 250, 'UTF-8'))));

    $contactCf = array();
    if (strlen($digits) >= 10) $contactCf[] = array('field_code' => 'PHONE', 'values' => array(array('value' => '+' . (strlen($digits) == 10 ? '7' . $digits : (substr($digits, 0, 1) === '8' && strlen($digits) == 11 ? '7' . substr($digits, 1) : $digits)), 'enum_code' => 'WORK')));
    if (!empty($d['email'])) $contactCf[] = array('field_code' => 'EMAIL', 'values' => array(array('value' => $d['email'], 'enum_code' => 'WORK')));
    $contact = array('name' => $d['name'] !== '' ? $d['name'] : (isset($cfg['contact_name']) ? $cfg['contact_name'] : 'Клиент с сайта example.invalid'));
    if ($contactCf) $contact['custom_fields_values'] = $contactCf;

    $lead = array(
        'name' => mb_substr($d['title'], 0, 250, 'UTF-8'),
        'pipeline_id' => (int)$cfg['pipeline_id'],
        'status_id' => (int)$cfg['status_id'],
        'custom_fields_values' => $cf,
        '_embedded' => array(
            'tags' => array(array('name' => isset($cfg['tag']) ? $cfg['tag'] : 'Заявка с сайта example.invalid')),
            'contacts' => array($contact),
        ),
    );
    $res = lireateAmoReq($cfg, 'POST', '/api/v4/leads/complex', array($lead));
    $leadId = ($res['code'] == 200 && isset($res['json'][0]['id'])) ? (int)$res['json'][0]['id'] : 0;
    if ($leadId && !empty($d['note'])) {
        lireateAmoReq($cfg, 'POST', '/api/v4/leads/' . $leadId . '/notes', array(array('note_type' => 'common', 'params' => array('text' => mb_substr($d['note'], 0, 4000, 'UTF-8')))));
    }
    lireateAmoLog(array('ok' => (bool)$leadId, 'http' => $res['code'], 'lead_id' => $leadId, 'form' => $d['form'], 'utm_source' => mb_substr($utmSrc, 0, 50, 'UTF-8'), 'has_yclid' => lireateAmoPost('yclid') !== '', 'err' => $leadId ? null : mb_substr((string)$res['body'], 0, 300, 'UTF-8')));
    return $leadId;
}

function lireateAmoReq($cfg, $method, $path, $payload) {
    $ch = curl_init(rtrim($cfg['base'], '/') . $path);
    curl_setopt_array($ch, array(
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 12,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_HTTPHEADER => array('Authorization: Bearer ' . $cfg['token'], 'Content-Type: application/json'),
        CURLOPT_USERAGENT => 'lireate-forms/1.0',
    ));
    if ($payload !== null) curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_UNESCAPED_UNICODE));
    $body = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($body === false) $body = 'curl: ' . curl_error($ch);
    curl_close($ch);
    return array('code' => $code, 'body' => $body, 'json' => json_decode((string)$body, true));
}

/** Поля трекинга (UTM first-touch, yclid, _ym_uid, referrer) для PATCH сделки — только непустые. */
function lireateAmoTrackCf() {
    $track = array(484735 => 'utm_source', 484737 => 'utm_medium', 484739 => 'utm_campaign', 484741 => 'utm_term', 492589 => 'utm_content', 492615 => 'yclid', 492593 => 'ym_uid', 492599 => 'lr_referrer');
    $cf = array();
    foreach ($track as $fid => $key) { $v = lireateAmoPost($key); if ($v !== '') $cf[] = array('field_id' => $fid, 'values' => array(array('value' => mb_substr($v, 0, 250, 'UTF-8')))); }
    return $cf;
}

/**
 * lcom-snapshot: сделку создаёт внешний сервис (kilotukugil) по клику на форме. Здесь находим ЭТУ сделку
 * (воронка из конфига, создана после отправки формы, телефон контакта совпадает, нашего тега ещё нет)
 * и дописываем UTM/yclid/_ym_uid/referrer, тег, «Вид услуги», примечание. Не нашли — создаём сделку сами (без дублей).
 * $rec: t (unix), phone, name, service_enum, title, note, form + поля трекинга. Возвращает id сделки или 0.
 */
function lireateAmoSyncLead($rec, $tries = 4, $sleep = 2) {
    $cfgFile = lireateAmoPrivDir() . '/amo-config.php';
    if (!is_file($cfgFile)) { lireateAmoLog(array('ok' => false, 'err' => 'no_config', 'form' => $rec['form'])); return 0; }
    $cfg = include $cfgFile;
    if (empty($cfg['token'])) return 0;
    $GLOBALS['LIREATE_AMO_SRC'] = $rec;
    $want = substr(preg_replace('/\D/', '', (string)$rec['phone']), -10);
    $tag = isset($cfg['tag']) ? $cfg['tag'] : 'Заявка с сайта';
    $found = 0;
    for ($i = 0; $i < $tries && !$found && strlen($want) == 10; $i++) {
        if ($i) sleep($sleep);
        $q = '/api/v4/leads?with=contacts&limit=50&filter[pipeline_id][]=' . (int)$cfg['pipeline_id'] . '&filter[created_at][from]=' . ((int)$rec['t'] - 10);
        $r = lireateAmoReq($cfg, 'GET', $q, null);
        $leads = isset($r['json']['_embedded']['leads']) ? $r['json']['_embedded']['leads'] : array();
        foreach ($leads as $l) {
            $tags = array(); foreach ((array)@$l['_embedded']['tags'] as $t) $tags[] = $t['name'];
            if (in_array($tag, $tags, true) || empty($l['_embedded']['contacts'])) continue;
            foreach ($l['_embedded']['contacts'] as $c) {
                $cr = lireateAmoReq($cfg, 'GET', '/api/v4/contacts/' . (int)$c['id'], null);
                foreach ((array)@$cr['json']['custom_fields_values'] as $f) {
                    if (@$f['field_code'] !== 'PHONE') continue;
                    foreach ($f['values'] as $v) if (substr(preg_replace('/\D/', '', (string)$v['value']), -10) === $want) { $found = (int)$l['id']; break 4; }
                }
            }
        }
    }
    if (!$found) {
        $id = lireateAmoCreateLead(array('name' => $rec['name'], 'phone' => $rec['phone'], 'email' => '', 'form' => $rec['form'] . ':created', 'service' => (int)$rec['service_enum'], 'title' => $rec['title'], 'note' => $rec['note']));
        unset($GLOBALS['LIREATE_AMO_SRC']);
        return $id;
    }
    $cf = lireateAmoTrackCf();
    if (!empty($rec['service_enum'])) $cf[] = array('field_id' => 485215, 'values' => array(array('enum_id' => (int)$rec['service_enum'])));
    $patch = array('id' => $found, 'tags_to_add' => array(array('name' => $tag)));
    if ($cf) $patch['custom_fields_values'] = $cf;
    $res = lireateAmoReq($cfg, 'PATCH', '/api/v4/leads', array($patch));
    if (!empty($rec['note'])) lireateAmoReq($cfg, 'POST', '/api/v4/leads/' . $found . '/notes', array(array('note_type' => 'common', 'params' => array('text' => mb_substr($rec['note'], 0, 4000, 'UTF-8')))));
    lireateAmoLog(array('ok' => $res['code'] == 200, 'http' => $res['code'], 'lead_id' => $found, 'form' => $rec['form'] . ':updated', 'utm_source' => mb_substr(lireateAmoPost('utm_source'), 0, 50, 'UTF-8'), 'has_yclid' => lireateAmoPost('yclid') !== '', 'err' => $res['code'] == 200 ? null : mb_substr((string)$res['body'], 0, 300, 'UTF-8')));
    unset($GLOBALS['LIREATE_AMO_SRC']);
    return $found;
}

/** Обработать «зависшие» записи (браузер не вызвал sync): старше $age секунд, не больше $max за раз. */
function lireateAmoSyncStale($age = 180, $max = 3) {
    $dir = lireateAmoPrivDir() . '/pending';
    $n = 0;
    foreach ((array)@glob($dir . '/*.json') as $fn) {
        if ($n >= $max) break;
        if (@filemtime($fn) > time() - $age) continue;
        $tmp = $fn . '.work';
        if (!@rename($fn, $tmp)) continue;
        $rec = json_decode((string)@file_get_contents($tmp), true);
        @unlink($tmp);
        if (is_array($rec)) { $rec['form'] .= ':stale'; lireateAmoSyncLead($rec, 1, 0); }
        $n++;
    }
}
}

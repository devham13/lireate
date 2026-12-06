<?php
    @ini_set('display_errors', '0'); @ini_set('log_errors', '1'); @ini_set('error_log', dirname(dirname(dirname(__DIR__))) . '/tmp/lcom_php_errors.log'); // LIREATE 2026-10-31: предупреждения PHP не выводим в JSON-ответ формы, пишем в лог вне docroot
    header('Content-Type: application/json; charset=utf-8');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['consent_request']) || $_POST['consent_request'] !== '1') {
        http_response_code(422);
        echo json_encode(array('code' => 0, 'error' => 'consent_required'));
        exit;
    }
    $consent_marketing = isset($_POST['consent_marketing_data']) && $_POST['consent_marketing_data'] === '1';
    $consent_ads = isset($_POST['consent_ads']) && $_POST['consent_ads'] === '1';
    $advertising_allowed = $consent_marketing && $consent_ads;
    $consent_time = gmdate('Y-m-d\TH:i:s\Z');
    $consent_version = '2026-10-14';
    $consent_hashes = 'processing:8dd56a2c637a7091252892dce69ca2fee233e1c4ef60196f281a5a3efbdc068f; marketing:8f957cdd3074bd5e17a27e2a4a7c4c276119c7d97cdf27f662c3cce6b7ae6ba9; advertising:8d1b8a9a84c3062933be7239f861982a2e25dd83c708b696d5ce90338d17f39c';
    $consent_form = isset($_POST['consent_form']) ? substr(strip_tags($_POST['consent_form']), 0, 100) : '';
    $consent_ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
    $consent_agent = isset($_SERVER['HTTP_USER_AGENT']) ? substr($_SERVER['HTTP_USER_AGENT'], 0, 500) : '';
    $headers = "Content-type: text/html; charset=\"utf-8\"\r\n"; // LIREATE 2026-10-31: был без \r\n — заголовки письма склеивались
	$headers .= "MIME-Version: 1.0\r\n";
	$headers .= "From: example.invalid <info@example.invalid> \r\n";
	
    
    // LIREATE 2026-10-31: FILTER_SANITIZE_STRING устарел в PHP 8.1 (Deprecated ломал JSON) — заменён
    function lcomField($k, $max = 500) { return isset($_POST[$k]) ? htmlspecialchars(mb_substr(trim(strip_tags((string)$_POST[$k])), 0, $max, 'UTF-8'), ENT_QUOTES, 'UTF-8') : ''; }
    $name = lcomField('name', 200);
    $phone = lcomField('phone', 50);
    $service = lcomField('service', 200);
    $url = isset($_POST['url']) ? mb_substr(trim(strip_tags((string)$_POST['url'])), 0, 500, 'UTF-8') : '';
    
    $to = "lireateapp@yandex.ru"; 
    // емайл получателя 
    
    $subject = "Заявка с лендинга"; 
    // тема письма 

    $message = '
        <html>
        <head>
            <title>Заявка с сайта lcom-snapshot</title>
        </head>
        <body>
            <p>Заявка на услугу: '.$service.'</p>
            <p>Имя: '.$name.'</p>
            <p>Номер телефона: '.$phone.'</p>
            <p>URL: '.htmlspecialchars($url, ENT_QUOTES, 'UTF-8').'</p>
            <p>Согласие на ответ: да; версия: '.$consent_version.'</p>
            <p>SHA-256 текстов: '.$consent_hashes.'</p>
            <p>Данные для рекламы: '.($consent_marketing ? 'да' : 'нет').'</p>
            <p>Получение рекламы: '.($consent_ads ? 'да' : 'нет').'</p>
            <p>Реклама разрешена: '.($advertising_allowed ? 'да' : 'нет').'</p>
            <p>Время UTC: '.$consent_time.'; форма: '.htmlspecialchars($consent_form, ENT_QUOTES, 'UTF-8').'</p>
            <p>IP: '.htmlspecialchars($consent_ip, ENT_QUOTES, 'UTF-8').'; User-Agent: '.htmlspecialchars($consent_agent, ENT_QUOTES, 'UTF-8').'</p>
        </body>
        </html>';
    
    // LIREATE 2026-10-31: доступы к БД и amo — только в ~/lireate-private/amo-config.php (вне docroot).
    // Сбой БД больше не блокирует заявку: запись согласия уходит в резервный лог вне docroot, письмо отправляется, ответ — успех.
    $lcomPriv = dirname(dirname(dirname(__DIR__))) . '/lireate-private';
    $lcomCfg = is_file($lcomPriv . '/amo-config.php') ? (include $lcomPriv . '/amo-config.php') : array();
    $nowDate = date('d/m/Y').' '.date("H:i:s");
    $dbOk = false; $dbErr = '';
    try {
        if (empty($lcomCfg['db'])) throw new Exception('no_db_config');
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $db = new mysqli($lcomCfg['db']['host'], $lcomCfg['db']['user'], $lcomCfg['db']['pass'], $lcomCfg['db']['name']);
        $db->set_charset('utf8mb4');
        // таблицы forEmail в текущей БД хостинга reg.ru не было (после переезда) — создаём один раз
        $db->query('CREATE TABLE IF NOT EXISTS forEmail (id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, phone VARCHAR(64) NOT NULL DEFAULT \'\', description MEDIUMTEXT, date VARCHAR(32) NOT NULL DEFAULT \'\') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
        $statement = $db->prepare('INSERT INTO forEmail (phone, description, date) VALUES (?, ?, ?)');
        $statement->bind_param('sss', $phone, $message, $nowDate);
        $dbOk = $statement->execute();
        $db->close();
    } catch (Throwable $e) {
        $dbErr = substr(preg_replace('/\s+/', ' ', $e->getMessage()), 0, 200);
    }
    $logOk = false;
    if (!$dbOk) {
        $rec = array('t' => $consent_time, 'phone' => $phone, 'name' => $name, 'service' => $service, 'url' => $url,
            'consent_request' => '1', 'consent_version' => $consent_version, 'consent_hashes' => $consent_hashes,
            'consent_form' => $consent_form, 'ip' => $consent_ip, 'ua' => $consent_agent, 'db_err' => $dbErr);
        $lf = $lcomPriv . '/consent-fallback.log';
        $logOk = @file_put_contents($lf, json_encode($rec, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n", FILE_APPEND | LOCK_EX) !== false;
        @chmod($lf, 0600);
        error_log('lcom-snapshot ajax.php: DB недоступна, запись согласия в резервном логе (' . ($logOk ? 'ok' : 'FAIL') . ')');
    }
    $mailOk = @mail('lireateapp@yandex.ru', $subject, $message, $headers);
    @file_put_contents($lcomPriv . '/ajax-status.log', json_encode(array('t' => date('c'), 'db' => $dbOk, 'fallback_log' => $logOk, 'mail' => (bool)$mailOk, 'form' => $consent_form, 'amo_mode' => isset($lcomCfg['amo_mode']) ? $lcomCfg['amo_mode'] : 'off', 'db_err' => $dbOk ? null : $dbErr)) . "\n", FILE_APPEND | LOCK_EX); // без ПДн
    if (!$dbOk && !$logOk && !$mailOk) {
        http_response_code(500);
        echo json_encode(array('code' => 0, 'error' => 'storage_failed'));
        exit;
    }
    // amoCRM (режим из конфига): sync — сделку создаёт kilotukugil из браузера, мы дописываем в неё UTM/yclid/тег
    // через /function/lireate-amo-sync.php (а если её нет — создаём сами); create — создаём сразу; off — ничего.
    $amoMode = isset($lcomCfg['amo_mode']) ? $lcomCfg['amo_mode'] : 'off';
    $resp = array('code' => 1);
    if ($amoMode === 'sync' || $amoMode === 'create') {
        include __DIR__ . '/lireate-amo-lead.php';
        $svcTxt = html_entity_decode($service, ENT_QUOTES, 'UTF-8');
        $svcLow = mb_strtolower($svcTxt, 'UTF-8');
        $svcEnum = mb_strpos($svcLow, 'проверк') !== false ? 938871 : (mb_strpos($svcLow, 'регистрац') !== false ? 938869 : 0); // «Вид услуги»
        $nameTxt = html_entity_decode($name, ENT_QUOTES, 'UTF-8');
        $rec = array(
            't' => time(), 'phone' => $phone, 'name' => $nameTxt, 'service_enum' => $svcEnum,
            'form' => 'lcom-snapshot:' . $consent_form,
            'title' => 'Заявка с сайта lcom-snapshot' . ($svcTxt !== '' ? ': ' . mb_substr($svcTxt, 0, 120, 'UTF-8') : ''),
            'note' => "Заявка с сайта lcom-snapshot\nИмя: " . $nameTxt . "\nУслуга: " . $svcTxt . "\nСтраница: " . $url . "\nФорма: " . $consent_form
                . "\nСогласие на обработку ПДн: да, версия " . $consent_version . ", " . $consent_time . " UTC",
        );
        foreach (array('utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'yclid', 'ym_uid', 'lr_referrer', 'lr_landing') as $k) {
            $rec[$k] = isset($_POST[$k]) ? mb_substr(trim(strip_tags((string)$_POST[$k])), 0, 500, 'UTF-8') : '';
        }
        if ($amoMode === 'sync') {
            $pdir = $lcomPriv . '/pending';
            if (!is_dir($pdir)) { @mkdir($pdir, 0700); }
            $tok = bin2hex(random_bytes(16));
            if (@file_put_contents($pdir . '/' . $tok . '.json', json_encode($rec, JSON_UNESCAPED_UNICODE)) !== false) {
                @chmod($pdir . '/' . $tok . '.json', 0600);
                $resp['sync'] = $tok;
            } else {
                $amoMode = 'create';
            }
        }
        if ($amoMode === 'create') { $GLOBALS['LIREATE_AMO_SRC'] = $rec; lireateAmoCreateLead(array('name' => $nameTxt, 'phone' => $phone, 'email' => '', 'form' => $rec['form'], 'service' => $svcEnum, 'title' => $rec['title'], 'note' => $rec['note'])); }
        else { lireateAmoSyncStale(180, 2); } // заявки, для которых браузер не вызвал sync
    }
    echo json_encode($resp);

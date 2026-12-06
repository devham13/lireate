<?php
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['consent_request']) || $_POST['consent_request'] !== '1') {
        http_response_code(422);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array('error' => 'consent_required'));
        exit;
    }

    // Собираем данные
    $data = array(
        'name' => filter_var(trim($_POST['name']), FILTER_SANITIZE_STRING),                 // Имя посетителя
        'phone' => filter_var(trim($_POST['phone']), FILTER_SANITIZE_STRING),               // Телефонный номер поситетеля
        'trademark' => filter_var(trim($_POST['trademark']), FILTER_SANITIZE_STRING),       // Торговый знак для проверки
        'service' => filter_var(trim($_POST['service']), FILTER_SANITIZE_STRING),           // Услуга которую хочет посетитель получить
        'form_name' => filter_var(trim($_POST['form_name']), FILTER_SANITIZE_STRING),       // Форма с которой оставлена заявка
        'consent_request' => '1',
        'consent_marketing_data' => isset($_POST['consent_marketing_data']) && $_POST['consent_marketing_data'] === '1' ? '1' : '0',
        'consent_ads' => isset($_POST['consent_ads']) && $_POST['consent_ads'] === '1' ? '1' : '0',
        'consent_version' => '2026-10-14',
        'consent_form' => isset($_POST['consent_form']) ? substr(strip_tags($_POST['consent_form']), 0, 100) : '',
        'url' => filter_var(trim($_POST['url']), FILTER_SANITIZE_STRING),                   // URL адрес страницы сайта, с которой оставлена заявка
    );		
    
    // Куда отправляем
    $url = '/amo';
        
    // Отправляем запрос
    $curl = curl_init();
    curl_setopt($curl,CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl,CURLOPT_USERAGENT,'amoCRM-oAuth-client/1.0');
    curl_setopt($curl,CURLOPT_URL, $url);
    curl_setopt($curl,CURLOPT_CUSTOMREQUEST,'POST');
    curl_setopt($curl,CURLOPT_POST, 1);
    curl_setopt($curl,CURLOPT_POSTFIELDS, json_encode($data, JSON_UNESCAPED_UNICODE));
    curl_setopt($curl,CURLOPT_HTTPHEADER, $headers);
    curl_setopt($curl,CURLOPT_HEADER, false);
    curl_setopt($curl,CURLOPT_SSL_VERIFYPEER, 1);
    curl_setopt($curl,CURLOPT_SSL_VERIFYHOST, 2);
    $out=curl_exec($curl); #Инициируем запрос к API и сохраняем ответ в переменную
    /*$code=curl_getinfo($curl,CURLINFO_HTTP_CODE);
    curl_close($curl);
    $Response=json_decode($out,true);
    $account=$Response['response'];*/

    // Выводим ответ
    echo $out;

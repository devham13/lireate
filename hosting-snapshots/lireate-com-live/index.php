<?php
    
    // Подключаем функции
    include "function/sql.php";
         
    // 1. Поиск страницы
    // include 'function/page_search.php';
    
    // Подключаем константы для сайта
    include_once 'utils/links_store.php';
    
    
     // Получаем url и убираем get данные
    $pageUrl = urldecode($_SERVER['REQUEST_URI']);
    $pageUrl = explode('?', $pageUrl);
    $pageUrl = $pageUrl[0];
    
    if($pageUrl == '/personal_data_policy'){
        include 'pages/personal_data_policy/index.php';
    }else if($pageUrl == '/privacy_policy'){
        include 'pages/privacy_policy/index.php';
    }else if($pageUrl == '/spasibo'){
        include 'pages/spasibo/index.php';
    }else if($pageUrl == '/amo' || $pageUrl == '/sendAmo'){
        http_response_code(404);
        header('Content-Type: text/plain; charset=utf-8');
        echo 'Not found';
        exit;
    }
    else if($pageUrl == '/'){
        include 'pages/main/index.php';
    }
    else{
        header("Location: /");
        die();
    }
    
    
    
    
    
   
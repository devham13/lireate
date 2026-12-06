<?php
    
    // Подключаем функции
    include "function/sql.php";
         
    // 1. Поиск страницы (в локальном preview без БД пропускаем)
    if (!getenv('LIREATE_COM_PREVIEW')) {
        include 'function/page_search.php';
    }
    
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
    }else if($pageUrl == '/amo'){
        include 'controllers/amo/index.php';
    }else if($pageUrl == '/sendAmo'){
        include 'controllers/sendAmo.php';
    }
    else if($pageUrl == '/'){
        include 'pages/main/index.php';
    }
    else{
        header("Location: https://lireate.com/");
        die();
    }
    
    
    
    
    
   
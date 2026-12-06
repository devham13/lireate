<?php

    // Получаем url и убираем get данные
    $pageUrl = urldecode($_SERVER['REQUEST_URI']);
    $pageUrl = explode('?', $pageUrl);
    $pageUrl = $pageUrl[0];
    
    // Возможны 3 варианта
    // 1. Запрос главной страницы (т.е. кроме домена ничего в ссылке нету)
    if($pageUrl == '/'){
        $pageSetting = selectRow('page', 'Главная_страница');
        // Если требуется авторизация, то делаем переадресацию
        if($pageSetting['auth']){$pageSetting = selectRow('page', 'auth');}}
        
    // 2. Если в запросе указана какая страница, то убираем слэш  
    if($pageUrl != '/'){ $pageUrl = explode('/', $pageUrl);
        $pageSetting = selectRow('page', $pageUrl[1]);
        // Если требуется авторизация, то делаем переадресацию
        if($pageSetting['auth']){$pageSetting = selectRow('page', 'auth');}}
    
    // 3. Если указанной страницы не существует, то загружаем страницу 404
    if($pageSetting[url] == false){ $pageSetting = selectRow('page', '404');} 
    
    //Укорачиваем название массива с настройками для страницы
    $page = $pageSetting;
    
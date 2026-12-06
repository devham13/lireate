<?php
    require_once __DIR__ . '/lireate-http-guard.php';
    lireateDenyDirectHttp();
   
    //$url = '/?utm_term=%5B%D1%80%D0%B5%D0%B3%D0%B8%D1%81%D1%82%D1%80%D0%B0%D1%86%D0%B8%D1%8F%20%D1%82%D0%BE%D1%80%D0%B3%D0%BE%D0%B2%D0%BE%D0%B3%D0%BE%20%D0%BD%D0%B0%D0%B8%D0%BC%D0%B5%D0%BD%D0%BE%D0%B2%D0%B0%D0%BD%D0%B8%D1%8F%5D&matchtype=e&utm_source=google&utm_medium=cpc&utm_campaign=P)_Obsaa_RF_Ijevsk_Joskar-Ola_Kirov&gclid=EAIaIQobChMI15Ku-tik8wIViwCiAx3YhwfgEAAYASAAEgJU7PD_BwE';
    // ЭТАП 1. Функции которые необходимо только один раз, после получения данных их необходимо записать в файл tokens.json
    // Получение refresh token и access token
     
    /*
        Вопросы на ответа:
            1. Первое подключение что мне делать?
            - Раскоментируй первый этап, укажи данные указанные в амо для интеграции и ты получишь токены которые автоматически сохранятся в json
    */
    
    include 'amoApi/amo/functions.php';
    include 'amoApi/amo/get-newAccess.php';
    include 'amoApi/amo/add-contact.php';
    include 'amoApi/amo/add-leads.php';
    
    
    // Получаем данные из json
    $access_token = getTokens() -> {'access_token'};
    $refresh_token = getTokens() -> {'refresh_token'}; 
    $expires_in = getTokens() -> {'expires_in'}; 
    
    if(!$access_token){
        echo '<br>Токенов нету, пробуем получить новые';
        include 'amoApi/amo/get-access.php';
        getAccess();
        exit('Токены добавлены, наверное');
    }
    
    //Проверяем срок действия access tokena, если
    if($expires_in < time()){
        echo '<br>Токен уже просрочен и мы его обновляем?';
        echo '<br>Был ' .  $access_token;
            getNewAccess($refresh_token);
            $access_token = getTokens() -> {'access_token'};
            $refresh_token = getTokens() -> {'refresh_token'}; 
            $expires_in = getTokens() -> {'expires_in'};
        echo '<br>Стал ' .  $access_token;
        }else{echo 'Всё ок, токен свежий';}
    
    // Добавляем контакт
    $contact = [
		"namePerson"	=> $name,
		"phonePerson"	=> $phone,
	];
	
    $contactId = amoAddContact($access_token, $contact);
    
    
    // Добавляем сделку
    amoLead($access_token, urlDecoder($url), $contactId);
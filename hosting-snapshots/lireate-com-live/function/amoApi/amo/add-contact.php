<?php

    function amoAddContact($access_token, $name, $phone) {
        
        $contacts = array(
            [
                'first_name' => $name,
                "custom_fields_values" => [
                    [
                        'field_id' => 351657,
            			"values" => [
            			    ["value" => $phone,]
            			]
                    ],

                ]
            ]
        );
        
    	/* Формируем заголовки */
    	$headers = [
    		"Accept: application/json",
    		'Authorization: Bearer ' . $access_token
    	];
    	
    	$link='https://librend.amocrm.ru/api/v4/contacts';
   
    	$curl = curl_init(); //Сохраняем дескриптор сеанса cURL
    	/** Устанавливаем необходимые опции для сеанса cURL  */
    	curl_setopt($curl,CURLOPT_RETURNTRANSFER, true);
    	curl_setopt($curl,CURLOPT_USERAGENT,'amoCRM-oAuth-client/1.0');
    	curl_setopt($curl,CURLOPT_URL, $link);
    	curl_setopt($curl,CURLOPT_CUSTOMREQUEST,'POST');
    	curl_setopt($curl,CURLOPT_POSTFIELDS,json_encode($contacts));
    	curl_setopt($curl,CURLOPT_HTTPHEADER, $headers);
    	curl_setopt($curl,CURLOPT_HEADER, false);
    	curl_setopt($curl,CURLOPT_SSL_VERIFYPEER, 1);
    	curl_setopt($curl,CURLOPT_SSL_VERIFYHOST, 2);
    	$out=curl_exec($curl); #Инициируем запрос к API и сохраняем ответ в переменную
    	$code=curl_getinfo($curl,CURLINFO_HTTP_CODE);
    	curl_close($curl);
    	$Response=json_decode($out,true);
    	$account=$Response['response']['account'];
    	console('Новый контакт добавлен и вот его id: '.$Response["_embedded"]["contacts"][0]["id"]);
    	return $Response["_embedded"]["contacts"][0]["id"];
    
    }    
    

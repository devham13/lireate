<?php
    
    function amoLead($access_token, $url, $contactId) {
        $link='https://librend.amocrm.ru/api/v4/leads';
        $lead = array(
            [
                "name" =>  "Заявка с лендинга ",
                // Создатель сделки
                // "created_by" =>  0,
                "custom_fields_values" =>  [
                    
                    [   "field_id" =>  560970,
                        "field_name" =>  "utm_source",
                        "values" =>  [["value" =>  $url['utm_source']]]],
                        
                    [   "field_id" =>  560972,
                        "field_name" =>  "utm_medium",
                        "values" =>  [["value" =>  $url['utm_medium']]]],
                    
                    [   "field_id" =>  560974,
                        "field_name" =>  "utm_campaign",
                        "values" =>  [["value" =>  $url['utm_campaign']]]],
                    
                    [   "field_id" =>  560976,
                        "field_name" =>  "utm_content",
                        "values" =>  [["value" =>  $url['utm_content']]]],
                    
                    [   "field_id" =>  560978,
                        "field_name" =>  "utm_term",
                        "values" =>  [["value" =>  $url['utm_term']]]],
                ],
                
                "_embedded" =>  [
                    "tags" =>  [
                        [   "id" =>  544024,
                            "name" =>  "Заявка с лендинга"]
                    ],
                    "contacts" => [
                        [
                            "id" => $contactId,
                        ]
                    ]
                ]
            ],                                                                                                                                                                                         
        );
    
    	/* Формируем заголовки */
    	$headers = [
    		"Accept: application/json",
    		'Authorization: Bearer ' . $access_token
    	];
    	
    	$curl = curl_init(); //Сохраняем дескриптор сеанса cURL
    	/** Устанавливаем необходимые опции для сеанса cURL  */
    	curl_setopt($curl,CURLOPT_RETURNTRANSFER, true);
    	curl_setopt($curl,CURLOPT_USERAGENT,'amoCRM-oAuth-client/1.0');
    	curl_setopt($curl,CURLOPT_URL, $link);
    	curl_setopt($curl,CURLOPT_CUSTOMREQUEST,'POST');
    	curl_setopt($curl,CURLOPT_POSTFIELDS,json_encode($lead));
    	curl_setopt($curl,CURLOPT_HTTPHEADER, $headers);
    	curl_setopt($curl,CURLOPT_HEADER, false);
    	curl_setopt($curl,CURLOPT_SSL_VERIFYPEER, 1);
    	curl_setopt($curl,CURLOPT_SSL_VERIFYHOST, 2);
    	$out=curl_exec($curl); #Инициируем запрос к API и сохраняем ответ в переменную
    	$code=curl_getinfo($curl,CURLINFO_HTTP_CODE);
    	curl_close($curl);
    	$Response=json_decode($out,true);
    	$account=$Response['response'];
    	// echo '<b>Данные о сделке:</b>'; echo '<pre>'; print_r($Response); echo '</pre>';
    
    	return $Response;
    
    }    
    
    
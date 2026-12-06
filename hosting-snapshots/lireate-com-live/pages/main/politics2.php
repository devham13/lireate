<?php
    
    $subdomain = 'librend'; //Поддомен нужного аккаунта
    $link = 'https://' . $subdomain . '.amocrm.ru/api/v4/contacts/custom_fields'; //Формируем URL для запроса
    /** Получаем access_token из вашего хранилища */
    $access_token = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiIsImp0aSI6ImViNGY5MDg0MzdjNTU3N2U4NDkxYjE4MTM4YjJkN2ZjZWIwNzIxMDJmZjEyZGIwN2FmNTYyMjVhZDFjOTgwYjE3NWUzZDgyNmE2NGE4NGIwIn0.eyJhdWQiOiI2MmI4ZGU0Ni0wNmRkLTQ0MTEtOWM3NC1kZTYyMzNhNjEyNmYiLCJqdGkiOiJlYjRmOTA4NDM3YzU1NzdlODQ5MWIxODEzOGIyZDdmY2ViMDcyMTAyZmYxMmRiMDdhZjU2MjI1YWQxYzk4MGIxNzVlM2Q4MjZhNjRhODRiMCIsImlhdCI6MTYzMTI1MzI5OSwibmJmIjoxNjMxMjUzMjk5LCJleHAiOjE2MzEzMzk2OTksInN1YiI6IjI0MjMxNzAiLCJhY2NvdW50X2lkIjoxNjYyODAxNCwic2NvcGVzIjpbInB1c2hfbm90aWZpY2F0aW9ucyIsImNybSIsIm5vdGlmaWNhdGlvbnMiXX0.nZSK6Gd-n8yt5l6VyIuSIyBAktZYO1VP5rjErNdKHl6phvwISLzq_PTa7eZ8H5vIzDB_0Usr6JZP-tfydzo8vZTOzDl53kBUfcoF1_076mRVxB14zSzfAlqfZA79-KAyo5gDcl471nsPx1YYJ22b1103zctiNg293uRU9-iv4ec1Cex3ZTxhV4t0oq5lfJDBtg0OilN1YE2n896_c3RCYn_TnhkHMOkdIbiD8T-_4HSygQknFU80itu2FdaUgBf1T_RuXqX49Ea3nsH8F9HXmEbu1FC1Isk3H4nuJEpZT1KlRmCUICT339Cg4_HYUWpKDikcNY8v1vk1RCzFUn4eiw';
    
    //Формируем данные для отправки
    $data = [
        [ 
            "request_id"=> "123",
            "source_name"=> "ОАО Коспромсервис",
            "source_uid"=> "a1fee7c0fc436088e64ba2e8822ba2b3",
            "pipeline_id"=> 2194576,
            "created_at"=> 1590830520,
            "_embedded"=> [ 
                "leads"=> [
                    [ 
                        "name"=> "Тех обслуживание",
                        "visitor_uid"=> "5692210d-58d0-468c-acb2-dce7f93eef87",
                        "price"=> 5000,
                        "custom_fields_values"=> [
                            [ 
                                "field_id"=> 284785,
                                "values"=> [
                                    [ 
                                        "value"=> "Дополнительное поле"
                                    ]
                                ]
                            ]
                        ],
                        "_embedded"=> [ 
                            "tags"=> [
                                [ 
                                    "name"=> "Тег для примера"
                                ]
                            ]
                        ]
                    ]
                ],
                "contacts"=> [
                    [ 
                        "name"=> 234,
                        "first_name"=> "123213",
                        "last_name"=> 234,
                        "custom_fields_values"=> [
                            [ 
                                "field_code"=> "PHONE",
                                "values"=> [
                                    [ 
                                        "value"=> "+7912321323"
                                    ]
                                ]
                            ]
                        ]
                    ]
                ],
                "companies"=> [
                    [ 
                        "name"=> "ОАО Коспромсервис"
                    ]
                ]
            ],
            "metadata"=> [ 
                "ip"=> "123.222.2.22",
                "form_id"=> "a1fee7c0fc436088e64ba2e8822ba2b3ewrw",
                "form_sent_at"=> 1590830520,
                "form_name"=> "Форма заявки для полёта в космос",
                "form_page"=> "https://example.com",
                "referer"=> "https://www.google.com/search?&q=elon+musk"
            ]
        ]
    ];
    	
    
       
       
       
    /** Формируем заголовки */
    $headers = [
    	'Authorization: Bearer ' . $access_token
    ];
    /**
     * Нам необходимо инициировать запрос к серверу.
     * Воспользуемся библиотекой cURL (поставляется в составе PHP).
     * Вы также можете использовать и кроссплатформенную программу cURL, если вы не программируете на PHP.
     */
    $curl = curl_init(); //Сохраняем дескриптор сеанса cURL
    /** Устанавливаем необходимые опции для сеанса cURL  */
    //curl_setopt($curl,CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($curl,CURLOPT_HTTPHEADER,['Content-Type:application/json']);
    curl_setopt($curl,CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl,CURLOPT_USERAGENT,'amoCRM-oAuth-client/1.0');
    curl_setopt($curl,CURLOPT_URL, $link);
    curl_setopt($curl,CURLOPT_HTTPHEADER, $headers);
    curl_setopt($curl,CURLOPT_HEADER, false);
    curl_setopt($curl,CURLOPT_SSL_VERIFYPEER, 1);
    curl_setopt($curl,CURLOPT_SSL_VERIFYHOST, 2);
    $out = curl_exec($curl); //Инициируем запрос к API и сохраняем ответ в переменную
    $code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);
    /** Теперь мы можем обработать ответ, полученный от сервера. Это пример. Вы можете обработать данные своим способом. */
    $code = (int)$code;
    $errors = [
    	400 => 'Bad request',
    	401 => 'Unauthorized',
    	403 => 'Forbidden',
    	404 => 'Not found',
    	500 => 'Internal server error',
    	502 => 'Bad gateway',
    	503 => 'Service unavailable',
    ];
    
    try
    {
    	/** Если код ответа не успешный - возвращаем сообщение об ошибке  */
    	if ($code < 200 || $code > 204) {
    		throw new Exception(isset($errors[$code]) ? $errors[$code] : 'Undefined error', $code);
    	}
    }
    catch(\Exception $e)
    {
    	die('Ошибка: ' . $e->getMessage() . PHP_EOL . 'Код ошибки: ' . $e->getCode());
    }
    
    echo $code;
    echo $out;
    
?>


















<!--?php 
//Код для получения токенов

$subdomain = 'librend'; //Поддомен нужного аккаунта
    $link = 'https://' . $subdomain . '.amocrm.ru/oauth2/access_token'; //Формируем URL для запроса
    
    /** Соберем данные для запроса */
    $data = [
    	'client_id' => '7f9e3800-a959-4f9a-84b6-393914972b96',
    	'client_secret' => 'jyvzvlZGYuTKRLYBQd9pSeQObr7Qqb8l0MzPp8zuNcWw3aeIH9dc9vAS5NOj6HT9',
    	'grant_type' => 'refresh_token',
    	'refresh_token' => 'def50200861f79dec4c63411d637cb56c41ef2571560886e6458a6e6ac591a3a4f02ecf089dc07071d48917ba5a1afba863b7c1f6aa6ee3d0f44aaa4931ca94d2c9e96a29149e2f05add45aa8f0fd876c2391c6b79bde7a5671ca34641b241f257d257771bad9184061f982f7c4db9be78580a206f0d1a0e56ae9b2d6318be7ae57ed76645f350332ceb27594339e02faf8f4f69b07764494ca6150993131de35974e1f759e0fb1d162392a2411d6b7e07ce358f244999c9e331afa7664a05a6aa9d860a36416ea9fc54e16ca992c2227c15b1ab04390dcc0dcfeab704d88b280612c0ae305c6b3e00fdc63ce5c10b69b6da45475ffaabf8713ae44a40a68fbef5c9cd07135b92b8ce93f238c0e99222fee194ca23ad39eba670bf70d09eb04b1ed8b0bd14351030a1a123764b450095aaf40d793cd959c166fb587462c3d3597164fd19885352acf02ef96a2179d03d8155c0a7064d398068d9e1c5932844bc2c2643eacc50dd2c61bde491771fe8d21d05a500800b8142aaa4af061c9f8a9a71cc2948ddd4db713d5310df276be5d5fcfdc1fabfdde0a5b1acc20be1d548e51572748bf40a1b8ff28b080803b94aff99e75fb5cd056851f0a4fe27f8549888cc28061629255e9275a1',
    	'redirect_uri' => '/',
    ];
    
    /**
     * Нам необходимо инициировать запрос к серверу.
     * Воспользуемся библиотекой cURL (поставляется в составе PHP).
     * Вы также можете использовать и кроссплатформенную программу cURL, если вы не программируете на PHP.
     */
    $curl = curl_init(); //Сохраняем дескриптор сеанса cURL
    /** Устанавливаем необходимые опции для сеанса cURL  */
    curl_setopt($curl,CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl,CURLOPT_USERAGENT,'amoCRM-oAuth-client/1.0');
    curl_setopt($curl,CURLOPT_URL, $link);
    curl_setopt($curl,CURLOPT_HTTPHEADER,['Content-Type:application/json']);
    curl_setopt($curl,CURLOPT_HEADER, false);
    curl_setopt($curl,CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($curl,CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($curl,CURLOPT_SSL_VERIFYPEER, 1);
    curl_setopt($curl,CURLOPT_SSL_VERIFYHOST, 2);
    $out = curl_exec($curl); //Инициируем запрос к API и сохраняем ответ в переменную
    $code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);
    /** Теперь мы можем обработать ответ, полученный от сервера. Это пример. Вы можете обработать данные своим способом. */
    $code = (int)$code;
    $errors = [
    	400 => 'Bad request',
    	401 => 'Unauthorized',
    	403 => 'Forbidden',
    	404 => 'Not found',
    	500 => 'Internal server error',
    	502 => 'Bad gateway',
    	503 => 'Service unavailable',
    ];
    
    try
    {
    	/** Если код ответа не успешный - возвращаем сообщение об ошибке  */
    	if ($code < 200 || $code > 204) {
    		throw new Exception(isset($errors[$code]) ? $errors[$code] : 'Undefined error', $code);
    	}
    }
    catch(\Exception $e)
    {
    	die('Ошибка: ' . $e->getMessage() . PHP_EOL . 'Код ошибки: ' . $e->getCode());
    }
    
    /**
     * Данные получаем в формате JSON, поэтому, для получения читаемых данных,
     * нам придётся перевести ответ в формат, понятный PHP
     */
    $response = json_decode($out, true);
    
    $access_token = $response['access_token']; //Access токен
    //echo 'Акссес '.$access_token.'\n';
    $refresh_token = $response['refresh_token']; //Refresh токен
    //echo 'Рефреш '.$refresh_token.'\n';
    $token_type = $response['token_type']; //Тип токена
    $expires_in = $response['expires_in']; //Через сколько действие токена истекает
    ?-->



<!--?php Первый этап - получение аксес и рефреш токенов
    $subdomain = 'librend'; //Поддомен нужного аккаунта
    $link = 'https://' . $subdomain . '.amocrm.ru/oauth2/access_token'; //Формируем URL для запроса
    
    /** Соберем данные для запроса */
    $data = [
    	'client_id' => '62b8de46-06dd-4411-9c74-de6233a6126f',
    	'client_secret' => 'ev64rwvB3QF6UjdvRqbepW0ik2lUjVNuCtk2LVO0SqS6PunpdWx25GhAFj8Bus0E',
    	'grant_type' => 'authorization_code',
    	'code' => 'def50200fdefcc0929cf725dda1973efb89f7293e71a1183437ef7efe035732de0b29cff87bc2f06080303416298383002ae5e52c64bd4a129b3e7ef9eb9c589dbffdf7c89fe572e31958859c28bd7469a86ea13b13e0009a526d1c793b48a9d492b8dd5b036e26460e9b8250374d3967600d02755366bd628125923db3a63dfde2cf26a9d45f89f6742c736c0825f0edfc8a7e40fe95f4301eb755964f03ba31709af71da4e1d04be28f628d6a7d9410c201fb36c05e1da2ca5bdd6e112d4acad686be871664e45355b1a591993bf4325d7c05358063e5d234e933440be786d958fbe6ab78b46220245893ac637898343663a260a0b0f201973274a85059dcd1d79ecc8337a27ea5d7e3b1cf420e57a648c2df7ad109a105d4c068b1ac831598d1f04fb687837135362f7e0cdc452989b2aeec4fe40054c6e67081af70938d0cbaaf6754f2d12b95ba0ff6e129581aa73852a81ca8e9f16e3aa9e8e800f162419806049d28ffb342b32a13c1322400b1e18e54549c23184b7d8118f2c09932c9b60d2009ef56a18dfc086e63d4f80c95f44dc5b106afb5e16906dee6b73ade233e25f97595ef1a600f7ad1e85a51229a515bde80389b0c2071f26078f0a64',
    	'redirect_uri' => '/',
    ];
    
    /**
     * Нам необходимо инициировать запрос к серверу.
     * Воспользуемся библиотекой cURL (поставляется в составе PHP).
     * Вы также можете использовать и кроссплатформенную программу cURL, если вы не программируете на PHP.
     */
    $curl = curl_init(); //Сохраняем дескриптор сеанса cURL
    /** Устанавливаем необходимые опции для сеанса cURL  */
    curl_setopt($curl,CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl,CURLOPT_USERAGENT,'amoCRM-oAuth-client/1.0');
    curl_setopt($curl,CURLOPT_URL, $link);
    curl_setopt($curl,CURLOPT_HTTPHEADER,['Content-Type:application/json']);
    curl_setopt($curl,CURLOPT_HEADER, false);
    curl_setopt($curl,CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($curl,CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($curl,CURLOPT_SSL_VERIFYPEER, 1);
    curl_setopt($curl,CURLOPT_SSL_VERIFYHOST, 2);
    $out = curl_exec($curl); //Инициируем запрос к API и сохраняем ответ в переменную
    $code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);
    /** Теперь мы можем обработать ответ, полученный от сервера. Это пример. Вы можете обработать данные своим способом. */
    $code = (int)$code;
    $errors = [
    	400 => 'Bad request',
    	401 => 'Unauthorized',
    	403 => 'Forbidden',
    	404 => 'Not found',
    	500 => 'Internal server error',
    	502 => 'Bad gateway',
    	503 => 'Service unavailable',
    ];
    
    try
    {
    	/** Если код ответа не успешный - возвращаем сообщение об ошибке  */
    	if ($code < 200 || $code > 204) {
    		throw new Exception(isset($errors[$code]) ? $errors[$code] : 'Undefined error', $code);
    	}
    }
    catch(\Exception $e)
    {
    	die('Ошибка: ' . $e->getMessage() . PHP_EOL . 'Код ошибки: ' . $e->getCode());
    }
    
    /**
     * Данные получаем в формате JSON, поэтому, для получения читаемых данных,
     * нам придётся перевести ответ в формат, понятный PHP
     */
    $response = json_decode($out, true);
    
    $access_token = $response['access_token']; //Access токен
    echo ' Аксесс '.$access_token.'\n';
    $refresh_token = $response['refresh_token']; //Refresh токен
    echo ' рефреш '.$refresh_token.'\n';
    $token_type = $response['token_type']; //Тип токена
    $expires_in = $response['expires_in']; //Через сколько действие токена истекает
    
?-->














<!--style>
    #politics{
        background-color: #0d0f12;}
    #politics .content{
        padding:10px 0;
        justify-content:space-between;}
    #politics .link{
        font-size:13px;
        color:#bfc7d0;;
        border-bottom: 1px dashed #bfc7d0;}
        
    @media(max-width:1300px){
        #politics{
            border-top: 1px solid #40454b;
            background-color: #171a1e;}}
    @media(max-width:720px){
        #politics .content{display:block;}
        #politics .link{margin-bottom: 5px;}
    }
</style>

<div id='politics'>
    <div class="content">
        <p class="link">Согласие на обработку персональных данных</p>
        <p class="link">Политика конфиденциальности</p>
    </div>
</div-->
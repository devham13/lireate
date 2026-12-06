<?php
require_once dirname(__DIR__, 3) . '/lireate-http-guard.php';
lireateDenyUnlessIncluded(__FILE__);
function getAccess(){
    echo 'Функция начала выполняться';
    $subdomain = 'lireate'; //Поддомен нужного аккаунтаdata:image/gif;base64,R0lGODlhAQABAID/AMDAwAAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==
    $link = 'https://' . $subdomain . '.amocrm.ru/oauth2/access_token'; //Формируем URL для запроса
    
    /** Соберем данные для запроса */
    $data = [
    	'client_id' => getenv('AMO_CLIENT_ID') ?: '__SECRET_REDACTED__',
    	'client_secret' => getenv('AMO_CLIENT_SECRET') ?: '__SECRET_REDACTED__',
    	'grant_type' => 'authorization_code',
    	'code' => 'def502001ec9a5172168e793e7d95906f2910db7157f00a15311399335fd9bb996bb67c6c5a25c91c8e1e82f7e2ebe52281f541800aea0efb3279ed7db16b96e088705670c1a382413976a89c25b5d4b2c201e16bb4acc97cbf99a491f5fe9912681e01311f093266999b624e3840a0da975a48ab196583ffda22343e072f18e4ac81641e460ec53a730d1f1e3abb6aa2377180e6304d3a119146e516b7b83bd924386e364ebbed46954c7fafd82655e0e4f841a77fed4799902f15c32f22d6a80434dbdfbaa85161646d80a586b56923e8c25942abd7196548934d835d21bab6b77e1cb35caf6d16154f693dddf77568793ebe9109c2e768e913079f6ccb8dfa172054115890d1f3e9c84ad4ca17315b47709ad97c3dd9d4fd4e93932b8545e89adb38dba5f496385302dac63ef77ed6a8b7e428ce22491a76d48ecbb203bb488d40978a317cdcaf1e7575922028dd28e3753e73e45243d0950c41769efe0ba7c4d8c0cf3b5de5714907251dfff79c12a4d594f15b7a65fa1182793b04488e5ff79f2f87441d149639f0d3bcf5642ad41e960c4edb541a9f0b631528729a7a8ca8b531e2df5a3524288b144964d330a2daa5f4328e7ccd348d671ee83',
    	'redirect_uri' => '',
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
    $refresh_token = $response['refresh_token']; //Refresh токен
    $token_type = $response['token_type']; //Тип токена
    $expires_in = $response['expires_in']; //Через сколько действие токена истекает
    
    echo '<p> Аксеес: '. $access_token .' </p> ';
    echo '<p> Рефреш: '. $refresh_token .' </p> ';
    echo '<p> Тип токена: '. $token_type .' </p> ';
    echo '<p> Срок жизни токена: '. $expires_in .' </p> ';
    saveTokens($access_token, $refresh_token, $expires_in);
}
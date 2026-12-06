<?php
    require_once dirname(__DIR__, 3) . '/lireate-http-guard.php';
    require_once dirname(__DIR__, 3) . '/lireate-private-path.php';
    lireateDenyUnlessIncluded(__FILE__);

    function getTokens(){
        $f_json = lireateAmoOAuthTokensReadablePath();
        if (!is_readable($f_json)) {
            return null;
        }
    	$json = file_get_contents($f_json);
        return json_decode($json);
    };
    
    
    function saveTokens($access_token, $refresh_token, $expires_in){
        $tokensArray = array(
            "access_token" => $access_token,
            "refresh_token" => $refresh_token,
            "expires_in" => time() + $expires_in );
        $path = lireateAmoOAuthTokensPath();
        $dir = dirname($path);
        if (!is_dir($dir)) {
            @mkdir($dir, 0700, true);
        }
        file_put_contents($path, json_encode($tokensArray));
        @chmod($path, 0600);
    };
        
    
    
    function urlDecoder($url){
        $urlNotes = array(
            'utm_source' => '',
            'utm_medium' => '',
            'utm_campaign' => '',
            'utm_content' => '',
            'utm_term' => '',
            );
            
        preg_match('/utm_source=(.+?)&/', $url, $matches, PREG_OFFSET_CAPTURE);
        $urlNotes['utm_source'] = $matches[1][0];
        if(!$urlNotes['utm_source']){$urlNotes['utm_source'] = 'нет данных';}
        
        preg_match('/utm_medium=(.+?)&/', $url, $matches, PREG_OFFSET_CAPTURE);
        $urlNotes['utm_medium'] = $matches[1][0];
        if(!$urlNotes['utm_medium']){$urlNotes['utm_medium'] = 'нет данных';}
        
        preg_match('/utm_campaign=(.+?)&/', $url, $matches, PREG_OFFSET_CAPTURE);
        $urlNotes['utm_campaign'] = $matches[1][0];
        if(!$urlNotes['utm_campaign']){$urlNotes['utm_campaign'] = 'нет данных';}
        
        preg_match('/utm_content=(.+?)&/', $url, $matches, PREG_OFFSET_CAPTURE);
        $urlNotes['utm_content'] = $matches[1][0];
        if(!$urlNotes['utm_content']){$urlNotes['utm_content'] = 'нет данных';}
        
        preg_match('/utm_term=(.+?)&/', $url, $matches, PREG_OFFSET_CAPTURE);
        $urlNotes['utm_term'] = urldecode($matches[1][0]);
        if(!$urlNotes['utm_term']){$urlNotes['utm_term'] = 'нет данных';}
        
        return $urlNotes;
    }

  
     
     
<?php
    require_once __DIR__ . '/lireate-http-guard.php';
    lireateDenyUnlessIncluded(__FILE__);

    $json_str = file_get_contents('php://input');
    $data = json_decode($json_str, true);
    echo $data['name'];
    echo $data['phone'];
    echo $data['service'];
    echo $data['form_name'];
    echo $data['url'];
    

    
<?php

 
    $json_str = file_get_contents('php://input');
    $data = json_decode($json_str, true);
    echo $data['name'];
    echo $data['phone'];
    echo $data['service'];
    echo $data['form_name'];
    echo $data['url'];
    

    
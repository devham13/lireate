<?php

    include_once 'utils/isMobile.php';
    
     $WHATSAPP = 'https://wa.me/+79673677966';
     $TELEGRAM = 'https://t.me/lireate_brand';
    
    if(isMobile()){
        $WHATSAPP = 'whatsapp://send?phone=+79673677966';
    }
    
    
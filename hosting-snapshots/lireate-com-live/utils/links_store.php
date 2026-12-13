<?php

include_once 'utils/isMobile.php';

$WHATSAPP = 'https://wa.me/79600484957';
$TELEGRAM = 'https://t.me/lireate_patent';
$MAX = 'https://max.ru/u/f9LHodD0cOI8jsPagjibEve2cn5_xPW0X1sf3PhbS5TMijA78DnUeDEpUAI';

if (isMobile()) {
    $WHATSAPP = 'whatsapp://send?phone=79600484957';
}

?>
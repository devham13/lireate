<?php

include_once 'utils/isMobile.php';

$WHATSAPP = 'https://wa.me/79600484957';
$TELEGRAM = 'https://t.me/lireate_patent';
$MAX = 'https://max.ru/channel_lireate';

if (isMobile()) {
    $WHATSAPP = 'whatsapp://send?phone=79600484957';
}

?>
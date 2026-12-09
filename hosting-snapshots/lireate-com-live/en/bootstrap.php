<?php
/**
 * English homepage (/en/) — shared bootstrap. PHP 5.6 compatible.
 */
if (!defined('LIREATE_COM_HOME')) {
    define('LIREATE_COM_HOME', dirname(dirname(__FILE__)));
}
if (!defined('LIREATE_EN_DIR')) {
    define('LIREATE_EN_DIR', dirname(__FILE__));
}
if (!defined('LIREATE_EN_PARTIALS')) {
    define('LIREATE_EN_PARTIALS', LIREATE_EN_DIR . '/pages/main');
}

chdir(LIREATE_COM_HOME);
include_once LIREATE_COM_HOME . '/function/sql.php';
include_once LIREATE_COM_HOME . '/utils/links_store.php';
include_once LIREATE_EN_DIR . '/inc/lcom-en-data.php';
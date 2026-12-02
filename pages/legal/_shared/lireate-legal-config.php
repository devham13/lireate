<?php
/**
 * Конфиг юридических страниц CMS (apsw): политика и согласие на ПДн.
 */
if (!defined('LIREATE_LEGAL_TEMPLATE_VERSION')) {
    define('LIREATE_LEGAL_TEMPLATE_VERSION', '20261202v1');
}

if (!defined('LIREATE_LEGAL_ASSETS_BASE')) {
    define('LIREATE_LEGAL_ASSETS_BASE', '/template/page/legal');
}

if (!defined('LIREATE_LEGAL_POLICY_SLUG')) {
    define('LIREATE_LEGAL_POLICY_SLUG', 'politika_konfidencialnosti');
}

if (!defined('LIREATE_LEGAL_CONSENT_SLUG')) {
    define('LIREATE_LEGAL_CONSENT_SLUG', 'private_data');
}

if (!defined('LIREATE_LEGAL_POLICY_URL')) {
    define('LIREATE_LEGAL_POLICY_URL', '/politika_konfidencialnosti/');
}

if (!defined('LIREATE_LEGAL_CONSENT_URL')) {
    define('LIREATE_LEGAL_CONSENT_URL', '/private_data/');
}

if (!defined('LIREATE_LEGAL_CONTACTS_URL')) {
    define('LIREATE_LEGAL_CONTACTS_URL', '/contacts/');
}

if (!defined('LIREATE_LEGAL_METRIKA_ID')) {
    $lx_legal_metrika = getenv('LIREATE_YANDEX_METRIKA_ID');
    if ($lx_legal_metrika === false || $lx_legal_metrika === '') {
        $lx_legal_metrika = '25706671';
    }
    define('LIREATE_LEGAL_METRIKA_ID', (string) $lx_legal_metrika);
}

if (!defined('LIREATE_LEGAL_FOOTER_CSS_HREF')) {
    define('LIREATE_LEGAL_FOOTER_CSS_HREF', '/template/page/news/lireate-blog-footer-light-v4.css');
}
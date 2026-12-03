<?php
/**
 * Фрагменты разметки/стилей как в прод CMS template (footer.php), для parity-превью.
 * PHP 5.6. Только для _preview — не подключать на прод.
 */

if (!function_exists('lireate_preview_emit_prod_legacy_footer_css')) {
    function lireate_preview_emit_prod_legacy_footer_css()
    {
        echo "<style>\n";
        echo ".content{ padding-left: 270px; }\n";
        echo ".page_container { padding: 32px 10px 0 10px; }\n";
        echo "footer{ background-color: #262c40; padding-left:270px; }\n";
        echo "@media (max-width: 1250px){ footer{ padding-left:240px;}}\n";
        echo "@media (max-width: 991px){ footer{ padding-left:0px;}}\n";
        echo "</style>\n";
    }
}

if (!function_exists('lireate_preview_is_prod_parity')) {
    function lireate_preview_is_prod_parity()
    {
        if (getenv('LIREATE_PREVIEW_PROD_PARITY') === '1') {
            return true;
        }
        if (isset($_GET['prod_parity']) && (string) $_GET['prod_parity'] === '1') {
            return true;
        }
        return false;
    }
}
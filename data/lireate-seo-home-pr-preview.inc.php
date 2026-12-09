<?php
/**
 * Preview router shim: вся логика в lireate_seo_apply_output_fixes() (output-fixes.inc.php).
 */
if (!function_exists('lireate_seo_home_pr_preview_apply')) {
    function lireate_seo_home_pr_preview_apply($html)
    {
        if (function_exists('lireate_seo_apply_output_fixes')) {
            return lireate_seo_apply_output_fixes($html);
        }
        return $html;
    }
}
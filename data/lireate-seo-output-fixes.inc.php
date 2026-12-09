<?php
/**
 * SEO audit 2026-12-09: safe HTML output fixes (PHP 5.6).
 * Rewrites non-absolute template/ asset URLs and internal hrefs that redirect (301).
 * Loaded from lireate_seo_ob_filter_html(); does not change CMS DB.
 */

if (!function_exists('lireate_seo_output_fix_relative_template_urls')) {
    function lireate_seo_output_fix_relative_template_urls($html)
    {
        if (strpos($html, 'url(template/') === false && strpos($html, 'url(\'template/') === false
            && strpos($html, 'url("template/') === false) {
            return $html;
        }
        $html = preg_replace('/url\(\s*([\'"]?)template\//i', 'url($1/template/', $html);
        return $html;
    }
}

if (!function_exists('lireate_seo_output_fix_absolute_site_hrefs')) {
    function lireate_seo_output_fix_absolute_site_hrefs($html)
    {
        $html = preg_replace(
            '#href=(["\'])https?://([^/"\'\s]+)/findtz\1#i',
            'href=$1https://$2/findtz/$1',
            $html
        );
        $html = preg_replace(
            '#href=(["\'])https?://([^/"\'\s]+)/registraciya_tovarnogo_znaka\1#i',
            'href=$1https://$2/registraciya_tovarnogo_znaka/$1',
            $html
        );
        $html = preg_replace(
            '#href=(["\'])https?://([^/"\'\s]+)/reg-tz-main/?\1#i',
            'href=$1https://$2/registraciya_tovarnogo_znaka/$1',
            $html
        );
        $html = preg_replace(
            '#href=(["\'])https?://([^/"\'\s]+)/politika_konfidencialnosti\1#i',
            'href=$1https://$2/politika_konfidencialnosti/$1',
            $html
        );
        $html = preg_replace(
            '#href=(["\'])https?://([^/"\'\s]+)/private_data\1#i',
            'href=$1https://$2/private_data/$1',
            $html
        );
        return $html;
    }
}

if (!function_exists('lireate_seo_output_fix_internal_hrefs')) {
    function lireate_seo_output_fix_internal_hrefs($html)
    {
        $pairs = array(
            'href="/findtz"' => 'href="/findtz/"',
            "href='/findtz'" => "href='/findtz/'",
            'href="/news/"' => 'href="/news"',
            "href='/news/'" => "href='/news'",
            'href="/registraciya_tovarnogo_znaka"' => 'href="/registraciya_tovarnogo_znaka/"',
            "href='/registraciya_tovarnogo_znaka'" => "href='/registraciya_tovarnogo_znaka/'",
            'href="/reg-tz-main"' => 'href="/registraciya_tovarnogo_znaka/"',
            "href='/reg-tz-main'" => "href='/registraciya_tovarnogo_znaka/'",
            'href="/reg-tz-main/"' => 'href="/registraciya_tovarnogo_znaka/"',
            'href="/isk_o_narushenii_tovarnogo_znaka_trebovaniya_i_dokazatelstva"' => 'href="/isk_o_narushenii_tovarnogo_znaka_trebovaniya_i_dokazatelstva/"',
            'href="/kak_obzhalovat_reshenie_rospatenta_v_sude_po_intellektualnym_pravam"' => 'href="/kak_obzhalovat_reshenie_rospatenta_v_sude_po_intellektualnym_pravam/"',
            'href="/kompensatsiya_za_narushenie_prav_chto_proverit_po_deystvuyushchey_redaktsii_zakona"' => 'href="/kompensatsiya_za_narushenie_prav_chto_proverit_po_deystvuyushchey_redaktsii_zakona/"',
            'href="/neskolko_obektov_i_publikatsiy_kak_proveryat_raschet_trebovaniy"' => 'href="/neskolko_obektov_i_publikatsiy_kak_proveryat_raschet_trebovaniy/"',
            'href="/pretenziya_zhaloba_platforme_ili_isk_kakoy_put_vybrat"' => 'href="/pretenziya_zhaloba_platforme_ili_isk_kakoy_put_vybrat/"',
            'href="/politika_konfidencialnosti"' => 'href="/politika_konfidencialnosti/"',
            "href='/politika_konfidencialnosti'" => "href='/politika_konfidencialnosti/'",
            'href="/private_data"' => 'href="/private_data/"',
            "href='/private_data'" => "href='/private_data/'",
        );
        $html = str_replace(array_keys($pairs), array_values($pairs), $html);
        $html = lireate_seo_output_fix_absolute_site_hrefs($html);
        return $html;
    }
}

if (!function_exists('lireate_seo_apply_output_fixes')) {
    function lireate_seo_apply_output_fixes($html)
    {
        if (!is_string($html) || $html === '') {
            return $html;
        }
        $html = lireate_seo_output_fix_relative_template_urls($html);
        $html = lireate_seo_output_fix_internal_hrefs($html);
        return $html;
    }
}
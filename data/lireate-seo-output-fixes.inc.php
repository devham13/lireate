<?php
/**
 * SEO: safe HTML output fixes (PHP 5.6).
 * Href/template URL fixes + главная (live HTML): aria, lazy, schema, defer — без правки шаблонов.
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
        $patterns = array(
            array('#href=(["\'])https?://([^/"\'\s]+)/findtz\1#i', 'href=$1https://$2/findtz/$1'),
            array(
                '#href=(["\'])https?://([^/"\'\s]+)/registraciya_tovarnogo_znaka\1#i',
                'href=$1https://$2/registraciya_tovarnogo_znaka/$1'
            ),
            array(
                '#href=(["\'])https?://([^/"\'\s]+)/reg-tz-main/?\1#i',
                'href=$1https://$2/registraciya_tovarnogo_znaka/$1'
            ),
            array(
                '#href=(["\'])https?://([^/"\'\s]+)/politika_konfidencialnosti\1#i',
                'href=$1https://$2/politika_konfidencialnosti/$1'
            ),
            array(
                '#href=(["\'])https?://([^/"\'\s]+)/private_data\1#i',
                'href=$1https://$2/private_data/$1'
            ),
            array(
                '#href=(["\'])https?://([^/"\'\s]+)/kompensatsiya_za_narushenie_prav_chto_proverit_po_deystvuyushchey_redaktsii_zakona\1#i',
                'href=$1https://$2/kompensatsiya_za_narushenie_prav_chto_proverit_po_deystvuyushchey_redaktsii_zakona/$1'
            ),
            array(
                '#href=(["\'])https?://([^/"\'\s]+)/neskolko_obektov_i_publikatsiy_kak_proveryat_raschet_trebovaniy\1#i',
                'href=$1https://$2/neskolko_obektov_i_publikatsiy_kak_proveryat_raschet_trebovaniy/$1'
            ),
            array(
                '#href=(["\'])https?://([^/"\'\s]+)/pretenziya_zhaloba_platforme_ili_isk_kakoy_put_vybrat\1#i',
                'href=$1https://$2/pretenziya_zhaloba_platforme_ili_isk_kakoy_put_vybrat/$1'
            ),
            array(
                '#href=(["\'])https?://([^/"\'\s]+)/news/\1#i',
                'href=$1https://$2/news$1'
            ),
        );
        foreach ($patterns as $row) {
            $html = preg_replace($row[0], $row[1], $html);
        }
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

if (!function_exists('lireate_seo_output_fix_home_link_aria')) {
    function lireate_seo_output_fix_home_link_aria($html)
    {
        if (strpos($html, 'lh4-team-track') === false && strpos($html, 'lireate-home-light-v4') === false) {
            return $html;
        }
        $html = preg_replace_callback(
            '#(<article class="(?:service-card|case-card|blog-card)[^"]*"[^>]*>[\s\S]*?<h3>([^<]+)</h3>[\s\S]*?<a class="link-arrow")((?![^>]*\saria-label=)[^>]*>)#i',
            function ($m) {
                $title = trim(html_entity_decode(strip_tags($m[2]), ENT_QUOTES, 'UTF-8'));
                $label = 'Читать: ' . $title;
                return $m[1] . ' aria-label="' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '"' . $m[3];
            },
            $html
        );
        $html = preg_replace_callback(
            '#(<article class="lireate-home-blog-card"[^>]*>[\s\S]*?<h3 class="lireate-home-blog-card-title"[^>]*>[\s\S]*?>([^<]+)</a>[\s\S]*?<a class="lireate-home-blog-card-more")((?![^>]*\saria-label=)[^>]*>)#i',
            function ($m) {
                $title = trim(html_entity_decode(strip_tags($m[2]), ENT_QUOTES, 'UTF-8'));
                $label = 'Читать: ' . $title;
                return $m[1] . ' aria-label="' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '"' . $m[3];
            },
            $html
        );
        if (strpos($html, 'id="nextProcess"') !== false) {
            $html = preg_replace(
                '#<button([^>]*id="nextProcess"(?![^>]*\saria-label=)[^>]*)>#i',
                '<button$1 aria-label="Следующий этап">',
                $html,
                1
            );
        }
        return $html;
    }
}

if (!function_exists('lireate_seo_output_fix_home_team_lazy')) {
    function lireate_seo_output_fix_home_team_lazy($html)
    {
        if (strpos($html, 'lh4-team-track') === false) {
            return $html;
        }
        return preg_replace_callback(
            '#(<article class="team-card"[^>]*>[\s\S]*?<img)(\s)(?![^>]*\sloading=)#i',
            function ($m) {
                return $m[1] . $m[2] . 'loading="lazy" decoding="async" width="350" height="525" ';
            },
            $html
        );
    }
}

if (!function_exists('lireate_seo_output_fix_home_defer_lead_mail')) {
    function lireate_seo_output_fix_home_defer_lead_mail($html)
    {
        return preg_replace(
            '#<script(\s+[^>]*)?\ssrc="(/registraciya_tovarnogo_znaka/assets/lireate-shared/lireate-lead-mail\.js)"(?![^>]*\sdefer)#i',
            '<script defer$1 src="$2"',
            $html,
            1
        );
    }
}

if (!function_exists('lireate_seo_output_fix_home_schema_from_dom')) {
    function lireate_seo_output_fix_home_schema_from_dom($html)
    {
        if (strpos($html, 'FAQPage') !== false || strpos($html, 'id="faq"') === false) {
            return $html;
        }
        $faq_entities = array();
        if (preg_match_all(
            '#<details[^>]*class="[^"]*faq-item[^"]*"[^>]*>\s*<summary>([^<]+)#i',
            $html,
            $qs
        )) {
            $answers = array();
            if (preg_match_all(
                '#<details[^>]*class="[^"]*faq-item[^"]*"[^>]*>[\s\S]*?<div class="faq-answer">([\s\S]*?)</div>\s*</details>#i',
                $html,
                $as
            )) {
                $answers = $as[1];
            }
            $count = count($qs[1]);
            for ($i = 0; $i < $count; $i++) {
                $q = trim(preg_replace('/\s*<span[^>]*>.*$/s', '', $qs[1][$i]));
                $a_raw = isset($answers[$i]) ? $answers[$i] : '';
                $a = trim(preg_replace('/\s+/', ' ', strip_tags($a_raw)));
                if ($q === '' || $a === '') {
                    continue;
                }
                $faq_entities[] = array(
                    '@type' => 'Question',
                    'name' => $q,
                    'acceptedAnswer' => array(
                        '@type' => 'Answer',
                        'text' => $a,
                    ),
                );
            }
        }
        $steps = array();
        if (preg_match_all(
            '#<button[^>]*class="[^"]*process-card[^"]*"[^>]*>[\s\S]*?<h3>([^<]+)</h3>\s*<p>([^<]+)</p>#i',
            $html,
            $st,
            PREG_SET_ORDER
        )) {
            foreach ($st as $row) {
                $steps[] = array(
                    '@type' => 'HowToStep',
                    'name' => trim($row[1]),
                    'text' => trim($row[2]),
                );
            }
        }
        $chunks = '';
        if (count($faq_entities) > 0) {
            $chunks .= '<script type="application/ld+json">'
                . json_encode(
                    array(
                        '@context' => 'https://schema.org',
                        '@type' => 'FAQPage',
                        'mainEntity' => $faq_entities,
                    ),
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                )
                . "</script>\n";
        }
        if (count($steps) > 0) {
            $chunks .= '<script type="application/ld+json">'
                . json_encode(
                    array(
                        '@context' => 'https://schema.org',
                        '@type' => 'HowTo',
                        'name' => 'Как мы работаем: сопровождение по интеллектуальной собственности',
                        'description' => 'Этапы работы Лирейт от заявки до результата.',
                        'step' => $steps,
                    ),
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                )
                . "</script>\n";
        }
        if ($chunks !== '' && stripos($html, '</body>') !== false) {
            $html = preg_replace('/<\/body>/i', $chunks . '</body>', $html, 1);
        }
        return $html;
    }
}

if (!function_exists('lireate_seo_output_fix_home_page_enhancements')) {
    function lireate_seo_output_fix_home_page_enhancements($html)
    {
        if (!is_string($html) || $html === '') {
            return $html;
        }
        if (strpos($html, 'lireate-home-light-v4') === false && strpos($html, 'lh4-team-track') === false) {
            return $html;
        }
        $html = lireate_seo_output_fix_home_defer_lead_mail($html);
        $html = lireate_seo_output_fix_home_team_lazy($html);
        $html = lireate_seo_output_fix_home_link_aria($html);
        $html = lireate_seo_output_fix_home_schema_from_dom($html);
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
        $html = lireate_seo_output_fix_home_page_enhancements($html);
        return $html;
    }
}
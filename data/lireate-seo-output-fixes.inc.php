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

if (!function_exists('lireate_seo_output_fix_home_aria_article_chunk')) {
    /**
     * aria-label без тяжёлого regex по всей странице (PREG/backtrack на ~180 KB HTML).
     */
    function lireate_seo_output_fix_home_aria_article_chunk($html, $class_needle, $link_class)
    {
        $marker = '<article class="';
        $pos = 0;
        $len = strlen($html);
        while ($pos < $len) {
            $start = stripos($html, $marker, $pos);
            if ($start === false) {
                break;
            }
            $end = stripos($html, '</article>', $start);
            if ($end === false) {
                break;
            }
            $end += 10;
            $chunk = substr($html, $start, $end - $start);
            $title_raw = '';
            if (stripos($chunk, $class_needle) !== false
                && preg_match(
                    '#<h3 class="lireate-home-blog-card-title"[^>]*>[\s\S]*?>([^<]+)</a>#i',
                    $chunk,
                    $h3b
                )
            ) {
                $title_raw = $h3b[1];
            } elseif (stripos($chunk, $class_needle) !== false
                && preg_match('#<h3[^>]*>([^<]+)</h3>#i', $chunk, $h3)
            ) {
                $title_raw = $h3[1];
            }
            if ($title_raw !== ''
                && preg_match(
                    '#<a class="' . preg_quote($link_class, '#') . '"((?![^>]*\saria-label=)[^>]*)>#i',
                    $chunk,
                    $la
                )
            ) {
                $title = trim(html_entity_decode(strip_tags($title_raw), ENT_QUOTES, 'UTF-8'));
                $label = htmlspecialchars('Читать: ' . $title, ENT_QUOTES, 'UTF-8');
                $new_la = '<a class="' . $link_class . '" aria-label="' . $label . '"' . $la[1] . '>';
                $new_chunk = preg_replace(
                    '#<a class="' . preg_quote($link_class, '#') . '"((?![^>]*\saria-label=)[^>]*)>#i',
                    $new_la,
                    $chunk,
                    1
                );
                if ($new_chunk !== null && $new_chunk !== $chunk) {
                    $html = substr($html, 0, $start) . $new_chunk . substr($html, $end);
                    $end = $start + strlen($new_chunk);
                }
            }
            $pos = $end;
        }
        return $html;
    }
}

if (!function_exists('lireate_seo_output_fix_home_link_aria')) {
    function lireate_seo_output_fix_home_link_aria($html)
    {
        if (strpos($html, 'lh4-team-track') === false && strpos($html, 'lireate-home-light-v4') === false) {
            return $html;
        }
        foreach (array('service-card', 'case-card', 'blog-card') as $cls) {
            $html = lireate_seo_output_fix_home_aria_article_chunk($html, $cls, 'link-arrow');
        }
        $html = lireate_seo_output_fix_home_aria_article_chunk(
            $html,
            'lireate-home-blog-card',
            'lireate-home-blog-card-more'
        );
        if (strpos($html, 'id="nextProcess"') !== false) {
            $repl = preg_replace(
                '#<button([^>]*id="nextProcess"(?![^>]*\saria-label=)[^>]*)>#i',
                '<button$1 aria-label="Следующий этап">',
                $html,
                1
            );
            if ($repl !== null) {
                $html = $repl;
            }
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

if (!function_exists('lireate_seo_output_fix_home_business_profile_is_request')) {
    function lireate_seo_output_fix_home_business_profile_is_request($html)
    {
        $path = '/';
        if (function_exists('lireate_seo_request_path')) {
            $path = lireate_seo_request_path();
        } elseif (isset($_SERVER['REQUEST_URI'])) {
            $parsed = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            if ($parsed !== false && $parsed !== null && $parsed !== '') {
                $path = $parsed;
            }
        }
        if ($path === '/') {
            return true;
        }
        if (strcasecmp($path, '/index.php') === 0) {
            return (strpos($html, 'lireate-home-light-v4') !== false)
                || (strpos($html, 'lh4-team-track') !== false);
        }
        return false;
    }
}

if (!function_exists('lireate_seo_output_fix_home_business_profile_verification')) {
    /**
     * Главная (/ и /index.php с разметкой home): meta business-profile-verification сразу после <head>.
     */
    function lireate_seo_output_fix_home_business_profile_verification($html)
    {
        if (!is_string($html) || $html === '') {
            return $html;
        }
        if (stripos($html, 'name="business-profile-verification"') !== false) {
            return $html;
        }
        if (!lireate_seo_output_fix_home_business_profile_is_request($html)) {
            return $html;
        }
        $tag = '<meta name="business-profile-verification" content="oZqxMHDfoR-Sht6vXI_hBCicBfcISCc8Xk5Lxu97i24">';
        if (!preg_match('/<head\\b[^>]*>/i', $html, $m, PREG_OFFSET_CAPTURE)) {
            return $html;
        }
        $insert_at = $m[0][1] + strlen($m[0][0]);
        return substr($html, 0, $insert_at) . "\n" . $tag . substr($html, $insert_at);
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
        $orig = $html;
        $html = lireate_seo_output_fix_home_defer_lead_mail($html);
        if ($html === null || $html === '') {
            return $orig;
        }
        $html = lireate_seo_output_fix_home_team_lazy($html);
        if ($html === null || $html === '') {
            return $orig;
        }
        $html = lireate_seo_output_fix_home_link_aria($html);
        if ($html === null || $html === '') {
            return $orig;
        }
        $html = lireate_seo_output_fix_home_schema_from_dom($html);
        if ($html === null || $html === '') {
            return $orig;
        }
        return $html;
    }
}

if (!function_exists('lireate_seo_output_fix_blog_article_strip_legacy_footer')) {
    /**
     * Статьи блога: после lx-site-footer остаётся template/parts/footer.php (topLine + 2 ссылки).
     * Удаляем только этот блок; политика/согласие уже в тёмном подвале. Без regex по всей странице.
     */
    function lireate_seo_output_fix_blog_article_strip_legacy_footer($html)
    {
        if (!is_string($html) || $html === '') {
            return $html;
        }
        if (strpos($html, 'lx-site-footer') === false) {
            return $html;
        }
        $is_article = (strpos($html, 'lireate-legacy-article-lu') !== false)
            || (strpos($html, 'lireate-blog-body') !== false)
            || (strpos($html, 'id="articleBox"') !== false);
        if (!$is_article) {
            return $html;
        }
        $pos = 0;
        $len = strlen($html);
        while ($pos < $len) {
            $start = stripos($html, '<footer', $pos);
            if ($start === false) {
                break;
            }
            $gt = strpos($html, '>', $start);
            if ($gt === false) {
                break;
            }
            $open_tag = substr($html, $start, $gt - $start + 1);
            if (stripos($open_tag, 'lx-site-footer') !== false) {
                $pos = $gt + 1;
                continue;
            }
            $end = stripos($html, '</footer>', $gt);
            if ($end === false) {
                break;
            }
            $end += 9;
            $block = substr($html, $start, $end - $start);
            $is_legacy_policy = (strpos($block, 'topLine') !== false)
                && (strpos($block, 'paddingSection') !== false)
                && (strpos($block, 'private_data') !== false
                    || strpos($block, 'politika_konfidencialnosti') !== false);
            if ($is_legacy_policy) {
                $html = substr($html, 0, $start) . substr($html, $end);
                $len = strlen($html);
                continue;
            }
            $pos = $end;
        }
        return $html;
    }
}

if (!function_exists('lireate_seo_output_fix_blog_article_trim_footer_tail')) {
    /**
     * Статьи legacy: под lx-site-footer белая полоса (#articleBox padding-bottom) и тёмный хвост (body padding-bottom из ux-fixes).
     * Поздний <style> перед </body> перебивает lireate-ux-fixes.css на проде.
     */
    function lireate_seo_output_fix_blog_article_trim_footer_tail($html)
    {
        if (!is_string($html) || $html === '') {
            return $html;
        }
        if (strpos($html, 'lireate-legacy-article-lu') === false) {
            return $html;
        }
        if (strpos($html, 'lx-site-footer') === false) {
            return $html;
        }
        if (strpos($html, 'lireate-blog-article-footer-tail') !== false) {
            return $html;
        }
        $style = '<style id="lireate-blog-article-footer-tail">'
            . 'body.cms-default.lireate-legacy-article-lu{padding-bottom:0!important;}'
            . 'body.cms-default.lireate-legacy-article-lu:has(#articleBox .lireate-blog-page) #articleBox,'
            . 'body.cms-default.lireate-legacy-article-lu #articleBox:has(footer.lx-site-footer){'
            . 'padding-bottom:0!important;padding-top:28px!important;}'
            . '</style>';
        $pos = stripos($html, '</body>');
        if ($pos === false) {
            return $html;
        }
        return substr($html, 0, $pos) . $style . substr($html, $pos);
    }
}

if (!function_exists('lireate_seo_output_fix_cms_static_faq_block')) {
    /**
     * Видимый FAQ для CMS-услуг, где пары заданы в lireate-seo-cms-overrides.json (без правки MySQL).
     */
    function lireate_seo_output_fix_cms_static_faq_block($html)
    {
        if (!is_string($html) || $html === '') {
            return $html;
        }
        if (strpos($html, 'id="faq"') !== false || strpos($html, 'lireate-cms-static-faq') !== false) {
            return $html;
        }
        if (!function_exists('lireate_seo_request_path') || !function_exists('lireate_seo_static_page_meta')) {
            return $html;
        }
        $slug = trim(lireate_seo_request_path(), '/');
        if ($slug === '') {
            return $html;
        }
        $parts = explode('/', $slug);
        $slugOne = $parts[0];
        $meta = lireate_seo_static_page_meta($slugOne);
        if (!is_array($meta) || empty($meta['faq']) || !is_array($meta['faq'])) {
            return $html;
        }
        $chunks = array();
        $chunks[] = '<section class="lireate-cms-static-faq" id="faq" style="max-width:920px;margin:40px auto 48px;padding:0 20px">';
        $chunks[] = '<h2 style="font-size:1.35rem;margin:0 0 16px;color:#1f212c">Частые вопросы</h2>';
        foreach ($meta['faq'] as $pair) {
            if (!is_array($pair)) {
                continue;
            }
            $q = isset($pair['q']) ? trim((string) $pair['q']) : '';
            $a = isset($pair['a']) ? trim((string) $pair['a']) : '';
            if ($q === '' || $a === '') {
                continue;
            }
            $chunks[] = '<details class="faq-item" style="margin:0 0 12px;border:1px solid #e8ecf2;border-radius:12px;padding:8px 14px;background:#fff">';
            $chunks[] = '<summary style="cursor:pointer;font-weight:600;color:#1f212c">' . htmlspecialchars($q, ENT_QUOTES, 'UTF-8') . '</summary>';
            $chunks[] = '<div class="faq-answer" style="margin-top:10px;line-height:1.55;color:#333"><p>' . htmlspecialchars($a, ENT_QUOTES, 'UTF-8') . '</p></div>';
            $chunks[] = '</details>';
        }
        $chunks[] = '</section>';
        $block = implode("\n", $chunks);
        $footerPos = stripos($html, '<footer');
        if ($footerPos !== false) {
            return substr($html, 0, $footerPos) . $block . "\n" . substr($html, $footerPos);
        }
        $bodyPos = stripos($html, '</body>');
        if ($bodyPos !== false) {
            return substr($html, 0, $bodyPos) . $block . "\n" . substr($html, $bodyPos);
        }
        return $html . $block;
    }
}

if (!function_exists('lireate_seo_output_fix_og_title_description_from_document')) {
    /**
     * Для CMS-хабов: если SEO-слой отдал og:image без title/description, синхронизировать с финальным <title> и meta description.
     */
    function lireate_seo_output_fix_og_title_description_from_document($html)
    {
        if (!is_string($html) || $html === '') {
            return $html;
        }
        if (!function_exists('lireate_seo_request_path') || !function_exists('lireate_seo_cms_hubs_with_slash')) {
            return $html;
        }
        $path = trim(lireate_seo_request_path(), '/');
        if ($path === '') {
            return $html;
        }
        $slugOne = explode('/', $path)[0];
        if (!in_array($slugOne, lireate_seo_cms_hubs_with_slash(), true)) {
            return $html;
        }
        if (!preg_match('/<title>([^<]*)<\/title>/i', $html, $tm)) {
            return $html;
        }
        if (!preg_match('/<meta\s+name="description"\s+content="([^"]*)"/i', $html, $dm)) {
            return $html;
        }
        $titleRaw = trim(html_entity_decode(strip_tags($tm[1]), ENT_QUOTES, 'UTF-8'));
        $descRaw = trim(html_entity_decode($dm[1], ENT_QUOTES, 'UTF-8'));
        if ($titleRaw === '' && $descRaw === '') {
            return $html;
        }
        $titleEsc = htmlspecialchars($titleRaw, ENT_QUOTES, 'UTF-8');
        $descEsc = htmlspecialchars($descRaw, ENT_QUOTES, 'UTF-8');
        if ($titleRaw !== '') {
            if (preg_match('/<meta\s+property="og:title"/i', $html)) {
                $html = preg_replace(
                    '/<meta\s+property="og:title"\s+content="[^"]*"/i',
                    '<meta property="og:title" content="' . $titleEsc . '"',
                    $html,
                    1
                );
            } elseif (preg_match('/<meta\s+property="og:type"[^>]*>/i', $html, $typeM, PREG_OFFSET_CAPTURE)) {
                $insertAt = $typeM[0][1] + strlen($typeM[0][0]);
                $tag = "\n" . '<meta property="og:title" content="' . $titleEsc . "\" />\n";
                $html = substr($html, 0, $insertAt) . $tag . substr($html, $insertAt);
            }
        }
        if ($descRaw !== '') {
            if (preg_match('/<meta\s+property="og:description"/i', $html)) {
                $html = preg_replace(
                    '/<meta\s+property="og:description"\s+content="[^"]*"/i',
                    '<meta property="og:description" content="' . $descEsc . '"',
                    $html,
                    1
                );
            } elseif (preg_match('/<meta\s+property="og:title"[^>]*>/i', $html, $ogTitleM, PREG_OFFSET_CAPTURE)) {
                $insertAt = $ogTitleM[0][1] + strlen($ogTitleM[0][0]);
                $tag = "\n" . '<meta property="og:description" content="' . $descEsc . "\" />\n";
                $html = substr($html, 0, $insertAt) . $tag . substr($html, $insertAt);
            }
        }
        return $html;
    }
}

if (!function_exists('lireate_seo_output_fix_article_jsonld_meta_from_globals')) {
    function lireate_seo_output_fix_article_jsonld_meta_from_globals($html)
    {
        if (!is_string($html) || $html === '' || empty($GLOBALS['lireate_seo_article']) || !is_array($GLOBALS['lireate_seo_article'])) {
            return $html;
        }
        $title = isset($GLOBALS['lireate_seo_article']['title']) ? trim((string) $GLOBALS['lireate_seo_article']['title']) : '';
        $desc = isset($GLOBALS['lireate_seo_article']['description']) ? trim((string) $GLOBALS['lireate_seo_article']['description']) : '';
        if ($title === '' && $desc === '') {
            return $html;
        }
        return preg_replace_callback(
            '#<script\s+type="application/ld\+json">([\s\S]*?)</script>#i',
            function ($m) use ($title, $desc) {
                $raw = trim($m[1]);
                if ($raw === '' || strpos($raw, '@graph') === false) {
                    return $m[0];
                }
                $data = json_decode($raw, true);
                if (!is_array($data) || empty($data['@graph']) || !is_array($data['@graph'])) {
                    return $m[0];
                }
                $touched = false;
                foreach ($data['@graph'] as $idx => $node) {
                    if (!is_array($node) || empty($node['@type'])) {
                        continue;
                    }
                    $type = $node['@type'];
                    if ($type !== 'Article' && $type !== 'BlogPosting') {
                        continue;
                    }
                    if ($title !== '') {
                        $data['@graph'][$idx]['headline'] = $title;
                        $touched = true;
                    }
                    if ($desc !== '') {
                        $data['@graph'][$idx]['description'] = $desc;
                        $touched = true;
                    }
                }
                if (!$touched) {
                    return $m[0];
                }
                $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                if ($json === false || $json === '') {
                    return $m[0];
                }
                return '<script type="application/ld+json">' . $json . '</script>';
            },
            $html,
            1
        );
    }
}

if (!function_exists('lireate_seo_output_fix_mktu_class_prose')) {
    function lireate_seo_output_fix_mktu_class_prose($html)
    {
        if (!function_exists('lireate_seo_request_path')) {
            return $html;
        }
        $path = lireate_seo_request_path();
        if (!preg_match('#^/(\d{1,2})/?$#', $path, $m)) {
            return $html;
        }
        $classNum = (int) $m[1];
        // Prose prepared only for the LOW_QUALITY classes 20, 37, 42; other classes stay as is.
        if ($classNum !== 20 && $classNum !== 37 && $classNum !== 42) {
            return $html;
        }
        $inc = dirname(__FILE__) . '/lireate-seo-mktu-class-prose.inc.php';
        if (!is_file($inc)) {
            return $html;
        }
        require_once $inc;
        $row = lireate_seo_mktu_prose_for_class($classNum);
        if (!is_array($row)) {
            return $html;
        }
        $desc = lireate_seo_mktu_prose_build_description_html($row);
        if ($desc !== '') {
            $html = preg_replace(
                '/(<h2>\\s*Описание\\s*<\\/h2>\\s*)(<p>[\\s\\S]*?<\\/p>)/iu',
                '$1' . $desc,
                $html,
                1
            );
        }
        $extra = lireate_seo_mktu_prose_build_extra_html($row);
        if ($extra !== '' && preg_match('/<h2>\\s*(Товары|Услуги):/u', $html)) {
            $html = preg_replace('/<h2>\\s*(Товары|Услуги):/u', $extra . '$0', $html, 1);
        }
        return $html;
    }
}

if (!function_exists('lireate_seo_output_fix_portfolio_case_prose')) {
    function lireate_seo_output_fix_portfolio_case_prose($html)
    {
        if (strpos($html, 'article class="lx-case"') === false && strpos($html, '<article class="lx-case"') === false) {
            return $html;
        }
        if (!preg_match('/<article[^>]*data-lx-case="([a-z0-9\-]+)"/i', $html, $m)) {
            return $html;
        }
        $slug = strtolower($m[1]);
        $inc = dirname(__FILE__) . '/lireate-portfolio-case-prose.inc.php';
        if (!is_file($inc)) {
            return $html;
        }
        require_once $inc;
        $block = lireate_portfolio_case_prose_build_html($slug);
        if ($block === '') {
            return $html;
        }
        $needle = '<section class="lx-case-section" aria-labelledby="lx-case-video">';
        if (strpos($html, $needle) === false) {
            $needle = '<section class="lx-case-section" aria-labelledby="lx-case-cta">';
        }
        if (strpos($html, $needle) === false) {
            return $html;
        }
        if (strpos($html, 'lx-case-story-' . preg_replace('/[^a-z0-9\-]/', '', $slug)) !== false) {
            return $html;
        }
        return str_replace($needle, $block . $needle, $html);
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
        $html = lireate_seo_output_fix_home_business_profile_verification($html);
        $html = lireate_seo_output_fix_home_page_enhancements($html);
        $html = lireate_seo_output_fix_blog_article_strip_legacy_footer($html);
        $html = lireate_seo_output_fix_blog_article_trim_footer_tail($html);
        $html = lireate_seo_output_fix_cms_static_faq_block($html);
        $html = lireate_seo_output_fix_mktu_class_prose($html);
        $html = lireate_seo_output_fix_portfolio_case_prose($html);
        $html = lireate_seo_output_fix_og_title_description_from_document($html);
        $html = lireate_seo_output_fix_article_jsonld_meta_from_globals($html);
        return $html;
    }
}
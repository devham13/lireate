<?php
/**
 * LIREATE new service landing — text/block helpers (PHP 5.6).
 */

if (!function_exists('lireate_landing_h')) {
    function lireate_landing_h($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('lireate_landing_h2_html')) {
    function lireate_landing_h2_html($line, $accent)
    {
        $line = trim((string) $line);
        $accent = trim((string) $accent);
        if ($line === '') {
            return '';
        }
        if ($accent === '') {
            return lireate_landing_h($line);
        }
        return lireate_landing_h($line) . ' <span class="sk-h2-accent">' . lireate_landing_h($accent) . '</span>';
    }
}

if (!function_exists('lireate_landing_section_heading_html')) {
    /** Служебные подписи разделов (не H2 в дереве заголовков). */
    function lireate_landing_section_heading_html($line, $accent)
    {
        $inner = lireate_landing_h2_html($line, $accent);
        if ($inner === '') {
            return '';
        }
        return '<p class="sk-section-title">' . $inner . '</p>';
    }
}

if (!function_exists('lireate_landing_schema_offers')) {
    function lireate_landing_schema_offers($content, $canonical)
    {
        if (empty($content['pricing']) || !is_array($content['pricing'])) {
            return null;
        }
        $pricing = $content['pricing'];
        $currency = isset($pricing['priceCurrency']) ? $pricing['priceCurrency'] : 'RUB';
        $name = isset($pricing['name']) ? $pricing['name'] : (isset($content['h1']) ? $content['h1'] : 'Услуга');
        $description = isset($pricing['description']) ? $pricing['description'] : '';
        $offer = array(
            '@type' => 'Offer',
            'url' => $canonical,
            'priceCurrency' => $currency,
            'name' => $name,
        );
        if ($description !== '') {
            $offer['description'] = $description;
        }
        if (isset($pricing['lowPrice']) && isset($pricing['highPrice'])) {
            $offer['@type'] = 'AggregateOffer';
            $offer['lowPrice'] = (string) $pricing['lowPrice'];
            $offer['highPrice'] = (string) $pricing['highPrice'];
            $offer['offerCount'] = isset($pricing['offerCount']) ? (int) $pricing['offerCount'] : 2;
        } elseif (isset($pricing['price'])) {
            $offer['price'] = (string) $pricing['price'];
        }
        if (!empty($pricing['availability'])) {
            $offer['availability'] = $pricing['availability'];
        }
        return $offer;
    }
}

if (!function_exists('lireate_landing_format_checked_date')) {
    function lireate_landing_format_checked_date($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }
        if (preg_match('/^(\\d{4})-(\\d{2})-(\\d{2})$/', $value, $m)) {
            return $m[3] . '.' . $m[2] . '.' . $m[1];
        }
        if (preg_match('/^(\\d{2})\\.(\\d{2})\\.(\\d{4})$/', $value)) {
            return $value;
        }
        if (preg_match('/^(\\d{2})\\/(\\d{2})\\/(\\d{4})$/', $value, $m)) {
            return $m[1] . '.' . $m[2] . '.' . $m[3];
        }
        return $value;
    }
}

if (!function_exists('lireate_nsp_site_origin')) {
    function lireate_nsp_site_origin()
    {
        return 'https://' . 'lireate' . '.' . 'ru';
    }
}

if (!function_exists('lireate_nsp_asset_href')) {
    /** @param string $relative_path assets/... от каталога бандла на диске */
    function lireate_nsp_asset_href($relative_path, $bundle_dir, $web_prefix)
    {
        $relative_path = ltrim(str_replace('\\', '/', (string) $relative_path), '/');
        $base = rtrim((string) $bundle_dir, '/\\');
        $fs = $base . '/' . $relative_path;
        $q = is_file($fs) ? ('?v=' . rawurlencode((string) filemtime($fs))) : '?v=0';
        $prefix = rtrim((string) $web_prefix, '/');
        return htmlspecialchars($prefix . '/' . $relative_path . $q, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('lireate_landing_asset_href')) {
    function lireate_landing_asset_href($relative_path, $bundle_dir, $web_prefix, $page_dir)
    {
        if ($web_prefix !== '') {
            return lireate_nsp_asset_href($relative_path, $bundle_dir, $web_prefix);
        }
        if (function_exists('lireate_service_asset_href')) {
            return lireate_service_asset_href($relative_path, $page_dir);
        }
        return lireate_landing_h($relative_path);
    }
}

if (!function_exists('lireate_landing_href')) {
    function lireate_landing_href($relative_path)
    {
        $bundle = isset($GLOBALS['lireate_landing_href_bundle']) ? $GLOBALS['lireate_landing_href_bundle'] : '';
        $web = isset($GLOBALS['lireate_landing_href_web']) ? $GLOBALS['lireate_landing_href_web'] : '';
        $page = isset($GLOBALS['lireate_landing_href_page']) ? $GLOBALS['lireate_landing_href_page'] : '';
        return lireate_landing_asset_href($relative_path, $bundle, $web, $page);
    }
}

if (!function_exists('lireate_landing_filter_hero_points')) {
    function lireate_landing_filter_hero_points($points, $lead)
    {
        $out = array();
        $seen = array();
        $lead_fold = preg_replace('/\\s+/u', ' ', trim((string) $lead));
        $lead_norm = function_exists('mb_strtolower') ? mb_strtolower($lead_fold, 'UTF-8') : strtolower($lead_fold);
        foreach ((array) $points as $point) {
            $point = trim((string) $point);
            if ($point === '') {
                continue;
            }
            $point_fold = preg_replace('/\\s+/u', ' ', $point);
            $norm = function_exists('mb_strtolower') ? mb_strtolower($point_fold, 'UTF-8') : strtolower($point_fold);
            if ($norm === $lead_norm || isset($seen[$norm])) {
                continue;
            }
            $seen[$norm] = true;
            $out[] = $point;
        }
        return $out;
    }
}

if (!function_exists('lireate_landing_intro_text')) {
    function lireate_landing_intro_text($content)
    {
        if (!empty($content['intro'])) {
            return (string) $content['intro'];
        }
        $answer = isset($content['answer']) ? $content['answer'] : array();
        if (!empty($answer['text'])) {
            return (string) $answer['text'];
        }
        $lead = trim(isset($content['lead']) ? (string) $content['lead'] : '');
        foreach ((array) (isset($content['sections']) ? $content['sections'] : array()) as $sec) {
            foreach ((array) (isset($sec['blocks']) ? $sec['blocks'] : array()) as $block) {
                if (!isset($block['type']) || $block['type'] !== 'p' || empty($block['text'])) {
                    continue;
                }
                $text = trim((string) $block['text']);
                if ($text !== '' && $text !== $lead) {
                    return $text;
                }
            }
        }
        return '';
    }
}

if (!function_exists('lireate_landing_resolve_h1')) {
    function lireate_landing_resolve_h1($content)
    {
        $line = isset($content['hero_h1_line']) ? trim((string) $content['hero_h1_line']) : '';
        $accent = isset($content['hero_h1_accent']) ? trim((string) $content['hero_h1_accent']) : '';
        if ($line !== '' || $accent !== '') {
            return array('line' => $line, 'accent' => $accent);
        }
        $full = isset($content['h1']) ? trim((string) $content['h1']) : '';
        if ($full === '') {
            return array('line' => '', 'accent' => '');
        }
        $seps = array(' для ', ' — ', ' – ', ' как ', ' в Роспатенте', ' по шагам');
        foreach ($seps as $sep) {
            $pos = function_exists('mb_strrpos') ? mb_strrpos($full, $sep, 0, 'UTF-8') : strrpos($full, $sep);
            if ($pos !== false && $pos > 12) {
                $l = trim(function_exists('mb_substr') ? mb_substr($full, 0, $pos, 'UTF-8') : substr($full, 0, $pos));
                $a = trim(function_exists('mb_substr') ? mb_substr($full, $pos, null, 'UTF-8') : substr($full, $pos));
                if ($l !== '' && $a !== '') {
                    return array('line' => $l, 'accent' => $a);
                }
            }
        }
        if (function_exists('mb_strlen') && mb_strlen($full, 'UTF-8') > 38) {
            $words = preg_split('/\s+/u', $full);
            if (is_array($words) && count($words) > 4) {
                $accent_words = array_splice($words, -3);
                return array(
                    'line' => implode(' ', $words),
                    'accent' => implode(' ', $accent_words),
                );
            }
        }
        return array('line' => $full, 'accent' => '');
    }
}

if (!function_exists('lireate_landing_normalize_internal_href')) {
    /** Strip accidental markdown from internal paths; reject garbage with [ ] ( ). */
    function lireate_landing_normalize_internal_href($url)
    {
        $url = trim((string) $url);
        if ($url === '') {
            return '';
        }
        if (preg_match('/\[([^\]]*)\]\(([^)]+)\)/', $url, $m)) {
            $url = $m[2];
        }
        if (preg_match('/[\[\]()]/', $url)) {
            return '';
        }
        return $url;
    }
}

if (!function_exists('lireate_landing_sanitize_url')) {
    function lireate_landing_sanitize_url($url)
    {
        $url = lireate_landing_normalize_internal_href($url);
        if ($url === '') {
            return '';
        }
        if (strpos($url, '/') === 0) {
            if (strpos($url, '//') === 0) {
                return '';
            }
            return $url;
        }
        if (strncmp($url, 'https://', 8) === 0) {
            return $url;
        }
        return '';
    }
}

if (!function_exists('lireate_landing_plain_text')) {
    function lireate_landing_plain_text($text)
    {
        $text = (string) $text;
        $text = preg_replace('/\\[([^\\]]+)\\]\\([^)]+\\)/', '$1', $text);
        $text = preg_replace('/\\*\\*([^*]+)\\*\\*/', '$1', $text);
        $text = preg_replace('/\\*([^*]+)\\*/', '$1', $text);
        $text = preg_replace('/_([^_]+)_/', '$1', $text);
        return trim(preg_replace('/\\s+/u', ' ', $text));
    }
}

if (!function_exists('lireate_landing_example_figcaption')) {
    /** Avoid «Условный пример: Условная …» when title/text already starts with «Условн». */
    function lireate_landing_example_figcaption($block)
    {
        $titlePlain = lireate_landing_plain_text(isset($block['title']) ? $block['title'] : '');
        if ($titlePlain === '') {
            return '';
        }
        $textPlain = lireate_landing_plain_text(isset($block['text']) ? $block['text'] : '');
        $conditional = !empty($block['conditional']);
        $tag = $conditional ? 'Условный пример' : 'Пример';
        if ($conditional && (preg_match('/^Условн/iu', $titlePlain) || preg_match('/^Условн/iu', $textPlain))) {
            return lireate_landing_h($titlePlain);
        }
        return lireate_landing_h($tag) . ': ' . lireate_landing_h($titlePlain);
    }
}

if (!function_exists('lireate_landing_parse_inline')) {
    function lireate_landing_parse_inline($text)
    {
        $text = (string) $text;
        $out = '';
        $offset = 0;
        $len = strlen($text);
        while ($offset < $len) {
            $start = strpos($text, '[', $offset);
            if ($start === false) {
                $out .= lireate_landing_h(substr($text, $offset));
                break;
            }
            $out .= lireate_landing_h(substr($text, $offset, $start - $offset));
            $mid = strpos($text, '](', $start);
            $end = $mid === false ? false : strpos($text, ')', $mid);
            if ($mid === false || $end === false) {
                $out .= lireate_landing_h(substr($text, $start));
                break;
            }
            $label = substr($text, $start + 1, $mid - $start - 1);
            $url = substr($text, $mid + 2, $end - $mid - 2);
            $safe = lireate_landing_sanitize_url($url);
            if ($safe === '') {
                $out .= lireate_landing_h($label);
            } else {
                $extra = '';
                if (strncmp($safe, 'https://', 8) === 0) {
                    $extra = ' target="_blank" rel="noopener noreferrer"';
                }
                $out .= '<a href="' . lireate_landing_h($safe) . '"' . $extra . '>' . lireate_landing_h($label) . '</a>';
            }
            $offset = $end + 1;
        }
        return $out;
    }
}

if (!function_exists('lireate_landing_load_json')) {
    function lireate_landing_load_json($path)
    {
        if (!is_file($path)) {
            return null;
        }
        $raw = file_get_contents($path);
        if ($raw === false) {
            return null;
        }
        $data = json_decode($raw, true);
        if (!is_array($data)) {
            return null;
        }
        return $data;
    }
}

if (!function_exists('lireate_landing_render_block')) {
    function lireate_landing_render_block($block)
    {
        if (!is_array($block) || empty($block['type'])) {
            return '';
        }
        $type = $block['type'];
        $html = '';
        if ($type === 'p') {
            $html = '<p>' . lireate_landing_parse_inline($block['text']) . '</p>';
        } elseif ($type === 'h3') {
            $html = '<h3>' . lireate_landing_h(lireate_landing_plain_text($block['text'])) . '</h3>';
        } elseif ($type === 'note') {
            $html = '<aside class="lnw-note"><p>' . lireate_landing_parse_inline($block['text']) . '</p></aside>';
        } elseif ($type === 'list') {
            $html = '<ul class="lnw-list">';
            foreach ((array) $block['items'] as $item) {
                $html .= '<li>' . lireate_landing_parse_inline($item) . '</li>';
            }
            $html .= '</ul>';
        } elseif ($type === 'steps') {
            $html = '<ol class="lnw-steps">';
            foreach ((array) $block['items'] as $idx => $item) {
                if (!is_array($item)) {
                    continue;
                }
                $num = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                $html .= '<li class="lnw-step"><span class="lnw-step-num">' . $num . '</span>';
                $html .= '<h3>' . lireate_landing_h(lireate_landing_plain_text(isset($item['title']) ? $item['title'] : '')) . '</h3>';
                $html .= '<p>' . lireate_landing_parse_inline(isset($item['text']) ? $item['text'] : '') . '</p></li>';
            }
            $html .= '</ol>';
        } elseif ($type === 'table') {
            $html = '<div class="lnw-table-wrap"><table class="lnw-table">';
            if (!empty($block['caption'])) {
                $html .= '<caption>' . lireate_landing_h(lireate_landing_plain_text($block['caption'])) . '</caption>';
            }
            if (!empty($block['head']) && is_array($block['head'])) {
                $html .= '<thead><tr>';
                foreach ($block['head'] as $cell) {
                    $html .= '<th scope="col">' . lireate_landing_parse_inline($cell) . '</th>';
                }
                $html .= '</tr></thead>';
            }
            $html .= '<tbody>';
            foreach ((array) $block['rows'] as $row) {
                $html .= '<tr>';
                foreach ((array) $row as $cell) {
                    $html .= '<td>' . lireate_landing_parse_inline($cell) . '</td>';
                }
                $html .= '</tr>';
            }
            $html .= '</tbody></table></div>';
        } elseif ($type === 'example') {
            $conditional = !empty($block['conditional']);
            $html = '<figure class="lnw-example"' . ($conditional ? ' data-conditional="1"' : '') . '>';
            $caption = lireate_landing_example_figcaption($block);
            if ($caption !== '') {
                $html .= '<figcaption class="lnw-example-label">' . $caption . '</figcaption>';
            }
            $html .= '<p>' . lireate_landing_parse_inline(isset($block['text']) ? $block['text'] : '') . '</p></figure>';
        }
        return $html;
    }
}

if (!function_exists('lireate_landing_offer_schema_nodes')) {
    /**
     * @param array $content
     * @return array List of Offer/AggregateOffer nodes (may be empty).
     */
    function lireate_landing_offer_schema_nodes($content)
    {
        $offer = isset($content['offer']) ? $content['offer'] : null;
        if (!is_array($offer)) {
            return array();
        }
        $currency = isset($offer['priceCurrency']) ? $offer['priceCurrency'] : 'RUB';
        $desc = isset($offer['description']) ? $offer['description'] : '';
        $nodes = array();
        if (isset($offer['lowPrice']) && isset($offer['highPrice'])) {
            $nodes[] = array(
                '@type' => 'AggregateOffer',
                'priceCurrency' => $currency,
                'lowPrice' => (string) $offer['lowPrice'],
                'highPrice' => (string) $offer['highPrice'],
                'description' => $desc,
            );
        } elseif (isset($offer['price'])) {
            $nodes[] = array(
                '@type' => 'Offer',
                'price' => (string) $offer['price'],
                'priceCurrency' => $currency,
                'description' => $desc,
            );
        }
        return $nodes;
    }
}

if (!function_exists('lireate_landing_faq_schema')) {
    function lireate_landing_faq_schema($faq)
    {
        $entities = array();
        foreach ((array) $faq as $pair) {
            if (!is_array($pair)) {
                continue;
            }
            $entities[] = array(
                '@type' => 'Question',
                'name' => lireate_landing_plain_text(isset($pair['q']) ? $pair['q'] : ''),
                'acceptedAnswer' => array(
                    '@type' => 'Answer',
                    'text' => lireate_landing_plain_text(isset($pair['a']) ? $pair['a'] : ''),
                ),
            );
        }
        return $entities;
    }
}

if (!function_exists('lireate_landing_excerpt')) {
    function lireate_landing_excerpt($text, $max = 140)
    {
        $plain = preg_replace('/\s+/', ' ', strip_tags(lireate_landing_parse_inline((string) $text)));
        if ($plain === null) {
            $plain = '';
        }
        $plain = trim($plain);
        if (strlen($plain) <= $max) {
            return $plain;
        }
        $cut = substr($plain, 0, $max);
        $cut = preg_replace('/\s+\S*$/', '', $cut);
        if ($cut === null || $cut === '') {
            $cut = substr($plain, 0, $max);
        }
        return rtrim($cut, '.,; ') . '…';
    }
}

if (!function_exists('lireate_landing_section_teaser')) {
    function lireate_landing_section_teaser($section)
    {
        foreach ((array) $section['blocks'] as $block) {
            if (isset($block['type']) && $block['type'] === 'p' && !empty($block['text'])) {
                return lireate_landing_excerpt($block['text'], 150);
            }
        }
        return '';
    }
}

if (!function_exists('lireate_landing_section_bullets')) {
    function lireate_landing_section_bullets($section)
    {
        $items = array();
        foreach ((array) $section['blocks'] as $block) {
            if (!isset($block['type'])) {
                continue;
            }
            if ($block['type'] === 'list') {
                foreach ((array) $block['items'] as $item) {
                    $items[] = $item;
                }
            } elseif ($block['type'] === 'steps') {
                foreach ((array) $block['items'] as $step) {
                    if (is_array($step) && !empty($step['title'])) {
                        $items[] = $step['title'];
                    }
                }
            }
            if (count($items) >= 6) {
                break;
            }
        }
        return array_slice($items, 0, 6);
    }
}

if (!function_exists('lireate_landing_render_blocks_detail')) {
    function lireate_landing_render_blocks_detail($blocks)
    {
        $html = '';
        foreach ((array) $blocks as $block) {
            if (!is_array($block) || empty($block['type'])) {
                continue;
            }
            $type = $block['type'];
            if ($type === 'p') {
                $html .= '<p>' . lireate_landing_parse_inline($block['text']) . '</p>';
            } elseif ($type === 'h3') {
                $html .= '<h4 class="sk-detail-h3">' . lireate_landing_h(lireate_landing_plain_text($block['text'])) . '</h4>';
            } elseif ($type === 'note') {
                $html .= '<p class="sk-detail-note"><strong>Примечание.</strong> ' . lireate_landing_parse_inline($block['text']) . '</p>';
            } elseif ($type === 'list') {
                $html .= '<ul class="sk-detail-list">';
                foreach ((array) $block['items'] as $item) {
                    $html .= '<li>' . lireate_landing_parse_inline($item) . '</li>';
                }
                $html .= '</ul>';
            } elseif ($type === 'steps') {
                $html .= '<ol class="sk-detail-steps">';
                foreach ((array) $block['items'] as $idx => $item) {
                    if (!is_array($item)) {
                        continue;
                    }
                    $num = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                    $html .= '<li><span class="sk-detail-step-num">' . $num . '</span>';
                    $html .= '<strong>' . lireate_landing_h(lireate_landing_plain_text(isset($item['title']) ? $item['title'] : '')) . '</strong>';
                    $html .= '<span> ' . lireate_landing_parse_inline(isset($item['text']) ? $item['text'] : '') . '</span></li>';
                }
                $html .= '</ol>';
            } elseif ($type === 'table') {
                $heads = array();
                if (!empty($block['head']) && is_array($block['head'])) {
                    foreach ($block['head'] as $cell) {
                        $heads[] = preg_replace('/\\s+/', ' ', strip_tags(lireate_landing_parse_inline((string) $cell)));
                    }
                }
                $html .= '<div class="sk-detail-table-wrap sk-detail-table-wrap--stack">';
                if (!empty($block['caption'])) {
                    $html .= '<p class="sk-table-caption">' . lireate_landing_h(lireate_landing_plain_text($block['caption'])) . '</p>';
                }
                $html .= '<table class="sk-detail-table sk-detail-table--stack">';
                if (!empty($block['head']) && is_array($block['head'])) {
                    $html .= '<thead><tr>';
                    foreach ($block['head'] as $cell) {
                        $html .= '<th scope="col">' . lireate_landing_parse_inline($cell) . '</th>';
                    }
                    $html .= '</tr></thead>';
                }
                $html .= '<tbody>';
                foreach ((array) $block['rows'] as $row) {
                    $html .= '<tr>';
                    $col = 0;
                    foreach ((array) $row as $cell) {
                        $label = isset($heads[$col]) ? $heads[$col] : '';
                        $html .= '<td data-label="' . lireate_landing_h($label) . '">';
                        $html .= lireate_landing_parse_inline($cell);
                        $html .= '</td>';
                        $col += 1;
                    }
                    $html .= '</tr>';
                }
                $html .= '</tbody></table></div>';
            } elseif ($type === 'example') {
                $html .= '<div class="sk-detail-example">';
                $caption = lireate_landing_example_figcaption($block);
                if ($caption !== '') {
                    $html .= '<p class="sk-detail-example-label">' . $caption . '</p>';
                }
                $html .= '<p>' . lireate_landing_parse_inline(isset($block['text']) ? $block['text'] : '') . '</p></div>';
            }
        }
        return $html;
    }
}
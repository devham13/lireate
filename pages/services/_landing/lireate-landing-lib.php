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

if (!function_exists('lireate_landing_sanitize_url')) {
    function lireate_landing_sanitize_url($url)
    {
        $url = trim((string) $url);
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
            $html = '<h3>' . lireate_landing_h($block['text']) . '</h3>';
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
                $html .= '<h3>' . lireate_landing_h(isset($item['title']) ? $item['title'] : '') . '</h3>';
                $html .= '<p>' . lireate_landing_parse_inline(isset($item['text']) ? $item['text'] : '') . '</p></li>';
            }
            $html .= '</ol>';
        } elseif ($type === 'table') {
            $html = '<div class="lnw-table-wrap"><table class="lnw-table">';
            if (!empty($block['caption'])) {
                $html .= '<caption>' . lireate_landing_h($block['caption']) . '</caption>';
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
            $tag = $conditional ? 'Условный пример' : 'Пример';
            $html = '<figure class="lnw-example"' . ($conditional ? ' data-conditional="1"' : '') . '>';
            if (!empty($block['title'])) {
                $html .= '<figcaption class="lnw-example-label">' . lireate_landing_h($tag) . ': ' . lireate_landing_h($block['title']) . '</figcaption>';
            }
            $html .= '<p>' . lireate_landing_parse_inline(isset($block['text']) ? $block['text'] : '') . '</p></figure>';
        }
        return $html;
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
                'name' => isset($pair['q']) ? $pair['q'] : '',
                'acceptedAnswer' => array(
                    '@type' => 'Answer',
                    'text' => strip_tags(lireate_landing_parse_inline(isset($pair['a']) ? $pair['a'] : '')),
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
                $html .= '<h4 class="sk-detail-h3">' . lireate_landing_h($block['text']) . '</h4>';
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
                    $html .= '<strong>' . lireate_landing_h(isset($item['title']) ? $item['title'] : '') . '</strong>';
                    $html .= '<span> ' . lireate_landing_parse_inline(isset($item['text']) ? $item['text'] : '') . '</span></li>';
                }
                $html .= '</ol>';
            } elseif ($type === 'table') {
                $html .= '<div class="sk-detail-table-wrap"><table class="sk-detail-table">';
                if (!empty($block['caption'])) {
                    $html .= '<caption>' . lireate_landing_h($block['caption']) . '</caption>';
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
                $tag = !empty($block['conditional']) ? 'Условный пример' : 'Пример';
                $html .= '<div class="sk-detail-example">';
                if (!empty($block['title'])) {
                    $html .= '<p class="sk-detail-example-label">' . lireate_landing_h($tag) . ': ' . lireate_landing_h($block['title']) . '</p>';
                }
                $html .= '<p>' . lireate_landing_parse_inline(isset($block['text']) ? $block['text'] : '') . '</p></div>';
            }
        }
        return $html;
    }
}
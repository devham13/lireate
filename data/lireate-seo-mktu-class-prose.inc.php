<?php

if (!function_exists('lireate_prose_link_cb')) {
    function lireate_prose_link_cb($m)
    {
        $labels = array(
            '/mktu/' => '«Классы МКТУ»',
            '/patentnye-zadachi/redaktor-mktu/' => '«Редактор МКТУ»',
            '/prodlenie_tovarnogo_znaka/' => '«Продление товарного знака»',
            '/registraciya_tovarnogo_znaka/' => '«Регистрация товарного знака»',
        );
        $label = isset($labels[$m[2]]) ? $labels[$m[2]] : $m[2];
        return $m[1] . '<a href="' . $m[2] . '">' . $label . '</a>';
    }
}

if (!function_exists('lireate_prose_text_html')) {
    /** Escape prose and turn bare site paths like /prodlenie_tovarnogo_znaka/ into links. */
    function lireate_prose_text_html($text)
    {
        $html = htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
        return preg_replace_callback(
            '~(^|[\s(«])(/[a-z0-9_\-]+(?:/[a-z0-9_\-]+)*/)(?=$|[\s).,;:»])~u',
            'lireate_prose_link_cb',
            $html
        );
    }
}
/**
 * Editorial prose for /{1-45}/ MKTU class CMS pages (goods_and_services HTML is mostly classifier lists).
 * PHP 5.6. Loaded from lireate-seo-output-fixes.inc.php on production via data/ deploy.
 */

if (!function_exists('lireate_seo_mktu_prose_json_path')) {
    function lireate_seo_mktu_prose_json_path()
    {
        if (is_file(__DIR__ . '/lireate-seo-mktu-class-prose.json')) {
            return __DIR__ . '/lireate-seo-mktu-class-prose.json';
        }
        $doc = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim((string) $_SERVER['DOCUMENT_ROOT'], '/') : ''; // pragma: allowlist secret
        if ($doc !== '' && is_file($doc . '/data/lireate-seo-mktu-class-prose.json')) {
            return $doc . '/data/lireate-seo-mktu-class-prose.json';
        }
        return '';
    }
}

if (!function_exists('lireate_seo_mktu_prose_load_all')) {
    function lireate_seo_mktu_prose_load_all()
    {
        static $cache = null;
        if ($cache !== null) {
            return $cache;
        }
        $cache = array();
        $path = lireate_seo_mktu_prose_json_path();
        if ($path === '' || !is_readable($path)) {
            return $cache;
        }
        $raw = file_get_contents($path);
        if ($raw === false || $raw === '') {
            return $cache;
        }
        $data = json_decode($raw, true);
        if (!is_array($data)) {
            return $cache;
        }
        $cache = $data;
        return $cache;
    }
}

if (!function_exists('lireate_seo_mktu_prose_for_class')) {
    function lireate_seo_mktu_prose_for_class($classNum)
    {
        $key = (string) (int) $classNum;
        if ($key === '0') {
            return null;
        }
        $all = lireate_seo_mktu_prose_load_all();
        if (!isset($all[$key]) || !is_array($all[$key])) {
            return null;
        }
        return $all[$key];
    }
}

if (!function_exists('lireate_seo_mktu_prose_build_description_html')) {
    function lireate_seo_mktu_prose_build_description_html($row)
    {
        if (!is_array($row)) {
            return '';
        }
        $out = '';
        if (!empty($row['description_html']) && is_string($row['description_html'])) {
            return $row['description_html'];
        }
        if (!empty($row['description_paragraphs']) && is_array($row['description_paragraphs'])) {
            foreach ($row['description_paragraphs'] as $p) {
                if (!is_string($p) || trim($p) === '') {
                    continue;
                }
                $out .= '<p>' . lireate_prose_text_html($p) . "</p>\n";
            }
        }
        return $out;
    }
}

if (!function_exists('lireate_seo_mktu_prose_build_extra_html')) {
    function lireate_seo_mktu_prose_build_extra_html($row)
    {
        if (!is_array($row)) {
            return '';
        }
        if (!empty($row['extra_html']) && is_string($row['extra_html'])) {
            return $row['extra_html'];
        }
        $out = '';
        if (empty($row['extra_sections']) || !is_array($row['extra_sections'])) {
            return $out;
        }
        foreach ($row['extra_sections'] as $sec) {
            if (!is_array($sec)) {
                continue;
            }
            $h2 = isset($sec['h2']) ? trim((string) $sec['h2']) : '';
            if ($h2 === '') {
                continue;
            }
            $out .= '<h2>' . htmlspecialchars($h2, ENT_QUOTES, 'UTF-8') . "</h2>\n";
            if (!empty($sec['html']) && is_string($sec['html'])) {
                $out .= $sec['html'] . "\n";
            } elseif (!empty($sec['paragraphs']) && is_array($sec['paragraphs'])) {
                foreach ($sec['paragraphs'] as $p) {
                    if (!is_string($p) || trim($p) === '') {
                        continue;
                    }
                    $out .= '<p>' . lireate_prose_text_html($p) . "</p>\n";
                }
            }
            if (!empty($sec['list']) && is_array($sec['list'])) {
                $out .= "<ul>\n";
                foreach ($sec['list'] as $li) {
                    if (!is_string($li) || trim($li) === '') {
                        continue;
                    }
                    $out .= '<li>' . lireate_prose_text_html($li) . "</li>\n";
                }
                $out .= "</ul>\n";
            }
        }
        return $out;
    }
}
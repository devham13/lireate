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
 * Extra editorial blocks for /portfolio/<slug>/ case pages (rendered by data/lireate-cases-lib.php on prod).
 * PHP 5.6.
 */

if (!function_exists('lireate_portfolio_case_prose_json_path')) {
    function lireate_portfolio_case_prose_json_path()
    {
        if (is_file(__DIR__ . '/lireate-portfolio-case-prose.json')) {
            return __DIR__ . '/lireate-portfolio-case-prose.json';
        }
        $doc = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim((string) $_SERVER['DOCUMENT_ROOT'], '/') : ''; // pragma: allowlist secret
        if ($doc !== '' && is_file($doc . '/data/lireate-portfolio-case-prose.json')) {
            return $doc . '/data/lireate-portfolio-case-prose.json';
        }
        return '';
    }
}

if (!function_exists('lireate_portfolio_case_prose_load_all')) {
    function lireate_portfolio_case_prose_load_all()
    {
        static $cache = null;
        if ($cache !== null) {
            return $cache;
        }
        $cache = array();
        $path = lireate_portfolio_case_prose_json_path();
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

if (!function_exists('lireate_portfolio_case_prose_for_slug')) {
    function lireate_portfolio_case_prose_for_slug($slug)
    {
        $slug = strtolower(trim((string) $slug));
        if ($slug === '') {
            return null;
        }
        $all = lireate_portfolio_case_prose_load_all();
        if (!isset($all[$slug]) || !is_array($all[$slug])) {
            return null;
        }
        return $all[$slug];
    }
}

if (!function_exists('lireate_portfolio_case_prose_build_html')) {
    function lireate_portfolio_case_prose_build_html($slug)
    {
        $row = lireate_portfolio_case_prose_for_slug($slug);
        if (!is_array($row)) {
            return '';
        }
        if (!empty($row['html']) && is_string($row['html'])) {
            return $row['html'];
        }
        $slugEsc = preg_replace('/[^a-z0-9\-]/', '', strtolower($slug));
        $out = '';
        if (empty($row['sections']) || !is_array($row['sections'])) {
            return $out;
        }
        $n = 0;
        foreach ($row['sections'] as $sec) {
            if (!is_array($sec)) {
                continue;
            }
            $title = isset($sec['title']) ? trim((string) $sec['title']) : '';
            if ($title === '') {
                continue;
            }
            $n++;
            $id = 'lx-case-story-' . $slugEsc . '-' . $n;
            $out .= '<section class="lx-case-section" aria-labelledby="' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '">';
            $out .= '<h2 id="' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</h2>';
            if (!empty($sec['html']) && is_string($sec['html'])) {
                $out .= $sec['html'];
            } else {
                $paras = isset($sec['paragraphs']) && is_array($sec['paragraphs']) ? $sec['paragraphs'] : array();
                foreach ($paras as $p) {
                    if (!is_string($p) || trim($p) === '') {
                        continue;
                    }
                    $out .= '<p>' . lireate_prose_text_html($p) . '</p>';
                }
                if (!empty($sec['list']) && is_array($sec['list'])) {
                    $out .= '<ul>';
                    foreach ($sec['list'] as $li) {
                        if (!is_string($li) || trim($li) === '') {
                            continue;
                        }
                        $out .= '<li>' . lireate_prose_text_html($li) . '</li>';
                    }
                    $out .= '</ul>';
                }
            }
            $out .= '</section>';
        }
        return $out;
    }
}
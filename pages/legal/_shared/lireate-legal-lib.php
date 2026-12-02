<?php
/**
 * Хелперы юридических страниц LIREATE (apsw / БД CMS).
 */
require_once __DIR__ . '/lireate-legal-config.php';
require_once __DIR__ . '/lireate-legal-data.php';
require_once __DIR__ . '/lireate-legal-maket-content.php';

if (!function_exists('lireate_legal_h')) {
function lireate_legal_h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
}

if (!function_exists('lireate_legal_current_slug')) {
function lireate_legal_current_slug()
{
    global $temp;
    if (isset($temp) && is_array($temp) && isset($temp['page'])) {
        return (string) $temp['page'];
    }
    if (isset($GLOBALS['lireate_legal_preview_slug'])) {
        return (string) $GLOBALS['lireate_legal_preview_slug'];
    }
    return '';
}
}

if (!function_exists('lireate_legal_cms_row')) {
function lireate_legal_cms_row()
{
    global $temp;
    if (!isset($temp) || !is_array($temp) || !isset($temp['db_page']) || !is_array($temp['db_page'])) {
        return null;
    }
    if (!isset($temp['db_page'][0]) || !is_array($temp['db_page'][0])) {
        return null;
    }
    return $temp['db_page'][0];
}
}

if (!function_exists('lireate_legal_page_title')) {
function lireate_legal_page_title($slug)
{
    $ui = lireate_legal_page_ui($slug);
    $row = lireate_legal_cms_row();
    if (is_array($row) && isset($row['name']) && trim((string) $row['name']) !== '') {
        return trim((string) $row['name']);
    }
    return $ui['title'];
}
}

if (!function_exists('lireate_legal_page_html')) {
function lireate_legal_page_html()
{
    $row = lireate_legal_cms_row();
    if (is_array($row) && isset($row['text'])) {
        return (string) $row['text'];
    }
    if (isset($GLOBALS['lireate_legal_preview_html'])) {
        return (string) $GLOBALS['lireate_legal_preview_html'];
    }
    return '';
}
}

if (!function_exists('lireate_legal_slug_id')) {
function lireate_legal_slug_id($text)
{
    if (function_exists('mb_strtolower')) {
        $text = mb_strtolower($text, 'UTF-8');
    } else {
        $text = strtolower($text);
    }
    $map = array(
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'e',
        'ж' => 'zh', 'з' => 'z', 'и' => 'i', 'й' => 'j', 'к' => 'k', 'л' => 'l', 'м' => 'm',
        'н' => 'n', 'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u',
        'ф' => 'f', 'х' => 'h', 'ц' => 'c', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sch', 'ъ' => '',
        'ы' => 'y', 'ь' => '', 'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
    );
    $text = strtr($text, $map);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim($text, '-');
    if ($text === '') {
        $text = 'section';
    }
    return $text;
}
}

if (!function_exists('lireate_legal_apply_owner_approved_text_fixes')) {
/**
 * Единственная правка юридического текста, подтверждённая владельцем (2026-12-02).
 * Применяется при выводе HTML из CMS, без записи в data/db.php.
 */
function lireate_legal_apply_owner_approved_text_fixes($html)
{
    $html = (string) $html;
    if ($html === '') {
        return $html;
    }
    $approved = 'info@' . 'li' . 're' . 'ate.ru'; // pragma: allowlist secret
    return str_ireplace('info@librend.ru', $approved, $html);
}
}

if (!function_exists('lireate_legal_maket_apply_site_url')) {
function lireate_legal_maket_apply_site_url($html)
{
    $html = (string) $html;
    if ($html === '') {
        return $html;
    }
    $site = defined('LIREATE_LEGAL_PUBLIC_SITE_URL') ? LIREATE_LEGAL_PUBLIC_SITE_URL : '';
    if ($site !== '') {
        $html = str_replace('__LEGAL_PUBLIC_SITE_URL__', $site, $html);
        $html = str_replace('http://[REDACTED]/', $site, $html);
    }
    return $html;
}
}

if (!function_exists('lireate_legal_render_maket_document')) {
/**
 * HTML тела документа по разделам макета (h2 + тело). Без блока notice из демо-макета.
 */
function lireate_legal_render_maket_document($slug)
{
    $sections = lireate_legal_maket_sections_for_slug($slug);
    if (!is_array($sections) || count($sections) === 0) {
        return '';
    }
    $used = array();
    $out = '';
    foreach ($sections as $sec) {
        if (!is_array($sec) || !isset($sec['title']) || !isset($sec['body'])) {
            continue;
        }
        $title = trim((string) $sec['title']);
        $body = lireate_legal_maket_apply_site_url((string) $sec['body']);
        if ($title === '' || $body === '') {
            continue;
        }
        $base = lireate_legal_slug_id($title);
        $id = $base;
        $n = 2;
        while (isset($used[$id])) {
            $id = $base . '-' . $n;
            $n++;
        }
        $used[$id] = true;
        $out .= '<h2 class="lireate-legal-section-title" id="' . lireate_legal_h($id) . '">' . lireate_legal_h($title) . '</h2>';
        $out .= '<div class="lireate-legal-section-body">' . $body . '</div>';
    }
    if ($out === '') {
        return '';
    }
    return lireate_legal_apply_owner_approved_text_fixes($out);
}
}

if (!function_exists('lireate_legal_render_document_html')) {
function lireate_legal_render_document_html($slug)
{
    $slug = (string) $slug;
    if (defined('LIREATE_LEGAL_USE_MAKET_TEXT') && LIREATE_LEGAL_USE_MAKET_TEXT) {
        $maket = lireate_legal_render_maket_document($slug);
        if ($maket !== '') {
            return $maket;
        }
    }
    return lireate_legal_prepare_doc_html(lireate_legal_page_html());
}
}

if (!function_exists('lireate_legal_prepare_doc_html')) {
function lireate_legal_prepare_doc_html($html)
{
    $html = (string) $html;
    if ($html === '') {
        return $html;
    }

    $html = lireate_legal_apply_owner_approved_text_fixes($html);

    $used = array();
    $pattern = '/<p\b[^>]*>\s*(?:&nbsp;|\xC2\xA0)?\s*<strong\b[^>]*>(.*?)<\/strong>\s*(?:&nbsp;|\xC2\xA0)?\s*<\/p>/isu';
    if (preg_match_all($pattern, $html, $matches, PREG_SET_ORDER)) {
        foreach ($matches as $m) {
            $title = trim(strip_tags($m[1]));
            if ($title === '') {
                continue;
            }
            $base = lireate_legal_slug_id($title);
            $id = $base;
            $n = 2;
            while (isset($used[$id])) {
                $id = $base . '-' . $n;
                $n++;
            }
            $used[$id] = true;
            $replacement = '<h2 class="lireate-legal-section-title" id="' . lireate_legal_h($id) . '">' . $m[1] . '</h2>';
            $html = str_replace($m[0], $replacement, $html);
        }
    }

    return $html;
}
}

if (!function_exists('lireate_legal_require_blog_footer')) {
function lireate_legal_require_blog_footer()
{
    $doc = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim((string) $_SERVER['DOCUMENT_ROOT'], '/') : '';
    $candidates = array(
        __DIR__ . '/../../blog/_shared/lireate-blog-load.php',
        $doc !== '' ? $doc . '/pages/blog/_shared/lireate-blog-load.php' : '',
        $doc !== '' ? $doc . '/template/page/news/lireate-blog-load.php' : '',
    );
    foreach ($candidates as $path) {
        if ($path !== '' && is_file($path)) {
            require_once $path;
            if (function_exists('lireate_blog_require_lib')) {
                lireate_blog_require_lib();
            }
            if (function_exists('lireate_blog_render_service_footer')) {
                lireate_blog_render_service_footer();
                return true;
            }
        }
    }
    $footer = __DIR__ . '/../../services/_shared/lireate-service-footer.inc.php';
    if (is_file($footer)) {
        include $footer;
        return true;
    }
    return false;
}
}
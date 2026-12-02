<?php
if (!function_exists('lireate_legal_preview_absolutize_root_urls')) {
function lireate_legal_preview_absolutize_root_urls($html, $origin)
{
    $origin = rtrim((string) $origin, '/');
    if ($origin === '') {
        return $html;
    }
    return preg_replace(
        '/(\s(?:href|src|action)=["\'])\/(?!\/)/i',
        '$1' . $origin . '/',
        $html
    );
}
}

if (!function_exists('lireate_legal_preview_extract_txt_content')) {
function lireate_legal_preview_extract_txt_content($html)
{
    if (preg_match('/<div class="txt-content">\s*(.*?)\s*<\/div>\s*<\/div><!-- \/obj -->/isu', $html, $m)) {
        return $m[1];
    }
    return '';
}
}

if (!function_exists('lireate_legal_preview_prime_cms_html')) {
/**
 * Извлечь HTML документа из live-снимка до рендера оболочки (нужно для lireate_legal_page_html()).
 */
function lireate_legal_preview_prime_cms_html($snapshot_html, $slug)
{
    $inner = lireate_legal_preview_extract_txt_content($snapshot_html);
    $GLOBALS['lireate_legal_preview_slug'] = (string) $slug;
    $GLOBALS['lireate_legal_preview_html'] = $inner;
    return $inner;
}
}

if (!function_exists('lireate_legal_preview_patch_html')) {
function lireate_legal_preview_patch_html($html, $inner_html, $slug)
{
    $marker = '<!-- lireate-legal-preview:v1 -->';
    if (strpos($html, $marker) !== false) {
        return $html;
    }
    $GLOBALS['lireate_legal_preview_slug'] = $slug;
    if (!isset($GLOBALS['lireate_legal_preview_html']) || $GLOBALS['lireate_legal_preview_html'] === '') {
        $GLOBALS['lireate_legal_preview_html'] = lireate_legal_preview_extract_txt_content($html);
    }

    if (!preg_match('/<div class="page_container">/iu', $html, $m, PREG_OFFSET_CAPTURE)) {
        return $html;
    }
    $start = $m[0][1];
    $end = strpos($html, '</div><!-- /page_container -->', $start);
    if ($end === false) {
        return $html;
    }
    $section = '<div class="page_container">' . $marker
        . '<section id="lireate-legal">' . $inner_html . '</section>'
        . '</div><!-- /page_container -->';
    $patched = substr($html, 0, $start) . $section . substr($html, $end + strlen('</div><!-- /page_container -->'));

    if (strpos($patched, 'lireate-legal-body') === false) {
        $patched = preg_replace(
            '/(<body\b[^>]*\bclass=")([^"]*)(")/i',
            '$1$2 lireate-legal-body lireate-theme-light-v4$3',
            $patched,
            1
        );
    }
    return $patched;
}
}
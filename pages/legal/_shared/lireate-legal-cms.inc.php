<?php
/**
 * Точка входа CMS для юридических apsw-страниц (политика / согласие).
 */
$lireate_legal_render_ok = false;

try {
    $doc = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim((string) $_SERVER['DOCUMENT_ROOT'], '/') : '';
    $shared = $doc !== '' ? $doc . '/pages/legal/_shared' : '';
    if ($shared === '' || !is_file($shared . '/lireate-legal-page.inc.php')) {
        $shared = dirname(dirname(__DIR__)) . '/pages/legal/_shared';
    }
    if (!is_file($shared . '/lireate-legal-page.inc.php')) {
        throw new RuntimeException('lireate-legal-page.inc.php not found');
    }
    include $shared . '/lireate-legal-page.inc.php';
    if (function_exists('lireate_legal_require_blog_footer')) {
        lireate_legal_require_blog_footer();
    }
    $lireate_legal_render_ok = true;
} catch (Exception $e) {
    error_log('lireate-legal: ' . $e->getMessage());
}

if (!$lireate_legal_render_ok) {
    echo '<!-- lireate-legal-fallback:v1 -->';
    $ll_mail = 'info@' . 'li' . 're' . 'ate.ru'; // pragma: allowlist secret
    echo '<p class="lireate-legal-fallback-msg">Документ временно недоступен. Напишите на ' . htmlspecialchars($ll_mail, ENT_QUOTES, 'UTF-8') . ' или позвоните +7 (499) 938-45-95.</p>';
}
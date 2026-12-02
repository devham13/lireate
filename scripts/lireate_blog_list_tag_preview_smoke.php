<?php
/**
 * Превью рубрик/тегов списка блога: без сырого id категории в HTML.
 * Usage: php scripts/lireate_blog_list_tag_preview_smoke.php | rg '>8<'
 */
$repo = dirname(__DIR__);
putenv('LIREATE_BLOG_PREVIEW_USE_SHARED=1');
$_SERVER['DOCUMENT_ROOT'] = $repo;
require_once $repo . '/pages/blog/_shared/lireate-blog-load.php';
lireate_blog_require_lib();

$rows = array(
    array(
        'name' => 'Тест категория 8',
        'seo_url' => 'test_cat_8',
        'category' => 8,
        'short_story' => 'lead',
    ),
    array(
        'name' => 'Тест ТЗ',
        'seo_url' => 'test_cat_9',
        'category' => 9,
        'category_name' => 'Товарный знак',
        'short_story' => 'lead',
    ),
);
$items = lireate_blog_list_normalize_items($rows);
header('Content-Type: text/html; charset=utf-8');
echo "<!DOCTYPE html><html><body>\n";
foreach ($items as $card) {
    $label = !empty($card['tag']) ? lireate_blog_list_display_tag($card['tag']) : '';
    if ($label !== '') {
        echo '<span class="lireate-blog-list-card-tag">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . "</span>\n";
    }
    if ($label !== '') {
        echo '<p class="lireate-blog-list-card-rubric"><a href="/news/">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . "</a></p>\n";
    }
}
echo "</body></html>\n";
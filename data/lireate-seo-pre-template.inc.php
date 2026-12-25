<?php
/**
 * Include from index.php immediately before $template = template($db, $temp);
 */
$_lireate_data_dir = is_file(__DIR__ . '/lireate-seo-runtime.php') ? __DIR__ : (__DIR__ . '/data');
$_lireate_seo_rt = $_lireate_data_dir . '/lireate-seo-runtime.php';
$_lireate_seo_schema = $_lireate_data_dir . '/lireate-seo-schema.inc.php';
if (is_file($_lireate_seo_rt)) {
    require_once $_lireate_seo_rt;
}
if (is_file($_lireate_seo_schema)) {
    require_once $_lireate_seo_schema;
}
if (function_exists('lireate_seo_init_globals')) {
    lireate_seo_init_globals();
}

$_lireate_seo_page_meta = $_lireate_data_dir . '/lireate-seo-page-meta.inc.php';
if (is_file($_lireate_seo_page_meta)) {
    require_once $_lireate_seo_page_meta;
}

if (!empty($temp['news_sw']) && $temp['news_sw'] === 'news' && !empty($temp['db_page'][0]) && function_exists('lireate_seo_bind_news_article')) {
  $row = $temp['db_page'][0];
  lireate_seo_bind_news_article(
      $row,
      array(
          'seo_title' => isset($seo_title) ? $seo_title : '',
          'seo_description' => isset($seo_description) ? $seo_description : '',
      )
  );
  if (function_exists('lireate_seo_apply_static_page_meta_to_cfg')) {
      $newsSlug = isset($row['seo_url']) ? trim((string) $row['seo_url'], '/') : '';
      if ($newsSlug !== '' && lireate_seo_apply_static_page_meta_to_cfg($newsSlug, $cfg, $seo_title, $seo_description)) {
          if (!empty($GLOBALS['lireate_seo_article']) && is_array($GLOBALS['lireate_seo_article'])) {
              $GLOBALS['lireate_seo_article']['title'] = $seo_title;
              $GLOBALS['lireate_seo_article']['description'] = $seo_description;
          }
          if (!empty($GLOBALS['lireate_seo_og']) && is_array($GLOBALS['lireate_seo_og'])) {
              $GLOBALS['lireate_seo_og']['title'] = $seo_title;
              $GLOBALS['lireate_seo_og']['description'] = $seo_description;
          }
      }
  }
}

$__lb_path = function_exists('lireate_seo_request_path') ? lireate_seo_request_path() : '/';
if ($__lb_path === '/avtor' || $__lb_path === '/avtor/') {
    $GLOBALS['lireate_seo_page'] = 'avtor';
    if (isset($temp) && is_array($temp)) {
        $temp['apsw'] = false;
    }
    if (function_exists('lireate_seo_apply_static_page_meta_to_cfg')) {
        lireate_seo_apply_static_page_meta_to_cfg('avtor', $cfg, $seo_title, $seo_description);
    }
}

#!/usr/bin/env php
<?php
/** STDIN: article body HTML fragment → JSON { html, toc } */
require dirname(__DIR__) . '/pages/blog/_shared/lireate-blog-load.php';
lireate_blog_require_lib();
$in = stream_get_contents(STDIN);
$html = lireate_blog_prepare_body_html($in);
$toc = lireate_blog_extract_toc($html);
echo json_encode(array('html' => $html, 'toc' => $toc), JSON_UNESCAPED_UNICODE);
<?php
/**
 * Разметка юридических страниц (apsw) — Light V4.
 */
require_once __DIR__ . '/lireate-legal-lib.php';

$ll_slug = lireate_legal_current_slug();
if (!lireate_legal_is_supported_slug($ll_slug)) {
    echo '<!-- lireate-legal-unsupported-slug -->';
    return;
}

$ll_ui = lireate_legal_page_ui($ll_slug);
$ll_assets = LIREATE_LEGAL_ASSETS_BASE;
$ll_v = LIREATE_LEGAL_TEMPLATE_VERSION;
$ll_title = lireate_legal_page_title($ll_slug);
$ll_body = lireate_legal_prepare_doc_html(lireate_legal_page_html());
$ll_footer_base_css = '/template/page/news/lireate-blog-footer.css';
$ll_footer_css = defined('LIREATE_LEGAL_FOOTER_CSS_HREF')
    ? LIREATE_LEGAL_FOOTER_CSS_HREF
    : '/template/page/news/lireate-blog-footer-light-v4.css';

$ll_policy_active = ($ll_slug === LIREATE_LEGAL_POLICY_SLUG);
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo lireate_legal_h($ll_assets); ?>/lireate-legal.css?v=<?php echo lireate_legal_h($ll_v); ?>">
<link rel="stylesheet" href="<?php echo lireate_legal_h($ll_footer_base_css); ?>?v=<?php echo lireate_legal_h($ll_v); ?>">
<link rel="stylesheet" href="<?php echo lireate_legal_h($ll_footer_css); ?>?v=<?php echo lireate_legal_h($ll_v); ?>">
<link rel="stylesheet" href="/template/css/lireate-light-v4.css?v=<?php echo lireate_legal_h($ll_v); ?>"><!-- lireate_cms_light_v4 -->
<link rel="stylesheet" href="/template/css/lireate-cms-pages-light-v4.css?v=<?php echo lireate_legal_h($ll_v); ?>">
<script>
document.documentElement.classList.add('lireate-legal-html');
document.documentElement.setAttribute('data-lireate-metrika-id', '<?php echo lireate_legal_h(LIREATE_LEGAL_METRIKA_ID); ?>');
if (document.body) {
  document.body.classList.add('lireate-legal-body');
  document.body.classList.add('lireate-theme-light-v4');
}
</script>

<div class="lireate-legal-page" data-lireate-legal-version="<?php echo lireate_legal_h($ll_v); ?>" data-lireate-legal-slug="<?php echo lireate_legal_h($ll_slug); ?>">
  <div class="lireate-legal-wrap">
    <nav class="lireate-legal-crumb" aria-label="Хлебные крошки">
      <a href="/">Главная</a><span aria-hidden="true">/</span>
      <span>Документы</span><span aria-hidden="true">/</span>
      <span><?php echo lireate_legal_h($ll_ui['crumb']); ?></span>
    </nav>

    <header class="lireate-legal-hero">
      <div class="lireate-legal-hero-main">
        <p class="lireate-legal-eyebrow"><?php echo lireate_legal_h($ll_ui['eyebrow']); ?></p>
        <h1 class="lireate-legal-h1"><?php echo lireate_legal_h($ll_title); ?></h1>
        <p class="lireate-legal-lead"><?php echo lireate_legal_h($ll_ui['lead']); ?></p>
      </div>
      <aside class="lireate-legal-hero-aside">
        <b><?php echo lireate_legal_h($ll_ui['hero_aside_title']); ?></b>
        <?php echo lireate_legal_h($ll_ui['hero_aside_text']); ?>
      </aside>
    </header>

    <nav class="lireate-legal-tabs" aria-label="Документы">
      <a class="lireate-legal-tab<?php echo $ll_policy_active ? ' is-active' : ''; ?>" href="<?php echo lireate_legal_h(LIREATE_LEGAL_POLICY_URL); ?>"<?php echo $ll_policy_active ? ' aria-current="page"' : ''; ?>>Политика конфиденциальности</a>
      <a class="lireate-legal-tab<?php echo $ll_policy_active ? '' : ' is-active'; ?>" href="<?php echo lireate_legal_h(LIREATE_LEGAL_CONSENT_URL); ?>"<?php echo $ll_policy_active ? '' : ' aria-current="page"'; ?>>Согласие на обработку данных</a>
    </nav>

    <div class="lireate-legal-layout">
      <nav class="lireate-legal-toc" aria-label="Содержание документа">
        <div class="lireate-legal-toc-label">На этой странице</div>
        <div class="lireate-legal-toc-links" data-lireate-legal-toc></div>
      </nav>

      <article class="lireate-legal-content">
        <div class="lireate-legal-docbody">
          <?php echo $ll_body; ?>
        </div>

        <section class="lireate-legal-contact" aria-labelledby="lireate-legal-contact-title">
          <div>
            <h2 class="lireate-legal-contact-title" id="lireate-legal-contact-title">Остались вопросы?</h2>
            <p class="lireate-legal-contact-text">Свяжитесь с нами, если хотите уточнить информацию о работе с данными.</p>
          </div>
          <a class="lireate-legal-button" href="<?php echo lireate_legal_h(LIREATE_LEGAL_CONTACTS_URL); ?>" data-lx-ym-goal="legal_contacts">Перейти к контактам</a>
        </section>
      </article>
    </div>
  </div>
</div>
<script src="<?php echo lireate_legal_h($ll_assets); ?>/lireate-legal.js?v=<?php echo lireate_legal_h($ll_v); ?>" defer></script>
<script src="<?php echo lireate_legal_h($ll_assets); ?>/lireate-metrika-goals.js?v=<?php echo lireate_legal_h($ll_v); ?>" defer></script>
<script src="/template/js/lireate-light-v4.js?v=<?php echo lireate_legal_h($ll_v); ?>" defer></script><!-- lireate_cms_light_v4 -->
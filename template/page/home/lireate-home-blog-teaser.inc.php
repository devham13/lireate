<?php
/**
 * Legacy CMS blog teaser (main.php include). Same articles as Light V4 block; a11y + final URLs.
 */
$lh_teaser_posts = array(
    array(
        'title' => 'Иск о нарушении товарного знака: требования и доказательства',
        'url' => '/isk_o_narushenii_tovarnogo_znaka_trebovaniya_i_dokazatelstva/',
        'label' => 'Читать: иск о нарушении товарного знака',
    ),
    array(
        'title' => 'Компенсация за товарный знак: расчет и доказательства',
        'url' => '/kompensatsiya_za_narushenie_tovarnogo_znaka_raschet_i_dokazatelstva/',
        'label' => 'Читать: компенсация за товарный знак',
    ),
    array(
        'title' => 'Как обжаловать решение Роспатента в СИП',
        'url' => '/kak_obzhalovat_reshenie_rospatenta_v_sude_po_intellektualnym_pravam/',
        'label' => 'Читать: обжалование решения Роспатента в СИП',
    ),
);
?>
<div class="lireate-home-blog-cards" aria-label="Последние статьи блога">
<?php foreach ($lh_teaser_posts as $post) : ?>
  <article class="lireate-home-blog-card">
    <h3 class="lireate-home-blog-card-title">
      <a href="<?php echo htmlspecialchars($post['url'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?></a>
    </h3>
    <a class="lireate-home-blog-card-more" href="<?php echo htmlspecialchars($post['url'], ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?php echo htmlspecialchars($post['label'], ENT_QUOTES, 'UTF-8'); ?>">Читать</a>
  </article>
<?php endforeach; ?>
</div>
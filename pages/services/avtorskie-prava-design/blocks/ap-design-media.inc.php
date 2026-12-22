<?php
if (!isset($ap_sk_media_outlets) || !isset($lx_service_asset_dir)) {
  return;
}
?>
<section class="sk-ap-block sk-ap-block--light sk-reveal" id="media">
  <div class="sk-wrap">
    <p class="sk-label">Экспертиза</p>
    <h2>Где мы публикуемся</h2>
    <p class="sk-ap-lead">Профили и публикации Юрия Горбачева и патентного бюро LIREATE в отраслевых СМИ и профессиональных площадках.</p>
    <ul class="sk-ap-media-grid">
<?php foreach ($ap_sk_media_outlets as $outlet) :
  $logo_href = lireate_service_asset_href($outlet['logo'], $lx_service_asset_dir);
  $aria = isset($outlet['aria_label']) ? $outlet['aria_label'] : ('Профиль LIREATE на площадке ' . $outlet['name']);
?>
      <li>
        <a class="sk-ap-media-tile" href="<?php echo htmlspecialchars($outlet['url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo htmlspecialchars($aria, ENT_QUOTES, 'UTF-8'); ?>">
          <img src="<?php echo htmlspecialchars($logo_href, ENT_QUOTES, 'UTF-8'); ?>" alt="" width="160" height="48" loading="lazy" decoding="async">
        </a>
      </li>
<?php endforeach; ?>
    </ul>
  </div>
</section>
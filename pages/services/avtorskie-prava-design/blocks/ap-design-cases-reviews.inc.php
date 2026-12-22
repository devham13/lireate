<?php
if (!isset($ap_sk_cases) || !isset($ap_sk_video_reviews)) {
  return;
}
$ap_sk_abs = function ($path) use ($site_base) {
  if ($path === '' || strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) {
    return $path;
  }
  return $site_base . $path;
};
?>
<section class="sk-ap-block sk-ap-block--dark sk-reveal" id="cases">
  <div class="sk-wrap">
    <p class="sk-label">Практика</p>
    <h2>Кейсы по <span class="sk-h2-accent">авторским правам</span></h2>
    <p class="sk-ap-lead">Реальные дела нашей практики: маркетплейсы, фото, видео, тексты и дизайн. Итоги зависят от доказательств и решения суда или сторон — одинаковый результат не обещаем.</p>
    <div class="sk-ap-cases-grid">
<?php foreach ($ap_sk_cases as $case) : ?>
      <article class="sk-ap-case-card">
        <a class="sk-ap-case-media" href="<?php echo htmlspecialchars($case['url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo htmlspecialchars('Кейс: ' . $case['title'], ENT_QUOTES, 'UTF-8'); ?>">
          <img src="<?php echo lireate_service_asset_href($case['image'], $lx_service_asset_dir); ?>" alt="" width="800" height="640" loading="lazy" decoding="async">
        </a>
        <div class="sk-ap-case-body">
          <h3><a href="<?php echo htmlspecialchars($case['url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer"><?php echo htmlspecialchars($case['title'], ENT_QUOTES, 'UTF-8'); ?></a></h3>
          <p><?php echo htmlspecialchars($case['essence'], ENT_QUOTES, 'UTF-8'); ?></p>
          <a class="sk-ap-text-link" href="<?php echo htmlspecialchars($case['url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">Читать в VK →</a>
        </div>
      </article>
<?php endforeach; ?>
    </div>
    <p class="sk-ap-disclaimer">Каждый спор индивидуален: состав доказательств, позиция суда и контрагента могут отличаться. Мы не гарантируем тот же размер компенсации или исход.</p><?php // pragma: allowlist secret ?>
  </div>
</section>

<?php include __DIR__ . '/ap-design-deliverables.inc.php'; ?>

<section class="sk-ap-block sk-ap-block--light sk-reveal" id="otzyvy">
  <div class="sk-wrap">
    <p class="sk-label">Отзывы</p>
    <h2>Видеоотзывы <span class="sk-h2-accent">клиентов</span></h2>
    <p class="sk-ap-lead">Клиенты рассказывают о работе с LIREATE — видео с официальных страниц VK, Rutube и, при отсутствии зеркала, с YouTube.</p>
<?php
$ap_sk_reviews_total = count($ap_sk_video_reviews);
$ap_sk_reviews_visible = 9;
$ap_sk_reviews_first = $ap_sk_reviews_total > $ap_sk_reviews_visible
  ? array_slice($ap_sk_video_reviews, 0, $ap_sk_reviews_visible)
  : $ap_sk_video_reviews;
$ap_sk_reviews_rest = $ap_sk_reviews_total > $ap_sk_reviews_visible
  ? array_slice($ap_sk_video_reviews, $ap_sk_reviews_visible)
  : array();
?>
    <div class="sk-ap-reviews-grid">
<?php foreach ($ap_sk_reviews_first as $rev) :
  include __DIR__ . '/ap-design-review-card.inc.php';
endforeach; ?>
    </div>
<?php if (!empty($ap_sk_reviews_rest)) : ?>
    <details class="sk-ap-reviews-more">
      <summary class="sk-ap-reviews-more-summary">Показать все отзывы (<?php echo (int) $ap_sk_reviews_total; ?>)</summary>
      <div class="sk-ap-reviews-grid sk-ap-reviews-grid--more">
<?php foreach ($ap_sk_reviews_rest as $rev) :
  include __DIR__ . '/ap-design-review-card.inc.php';
endforeach; ?>
      </div>
    </details>
<?php endif; ?>
  </div>
</section>
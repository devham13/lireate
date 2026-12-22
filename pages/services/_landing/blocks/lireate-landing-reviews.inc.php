<?php
if (!isset($ap_sk_video_reviews) || !is_array($ap_sk_video_reviews)) {
    return;
}
$ap_sk_abs = function ($path) use ($site_base) {
    if ($path === '' || strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) {
        return $path;
    }
    return $site_base . $path;
};
$reviews_lead = isset($lx_reviews_lead) ? $lx_reviews_lead : 'Клиенты рассказывают о работе с «Лирейт» на видео.';
?>
<section class="sk-ap-block sk-ap-block--light sk-reveal" id="otzyvy">
  <div class="sk-wrap">
    <p class="sk-label">Отзывы</p>
    <h2>Видеоотзывы <span class="sk-h2-accent">клиентов</span></h2>
    <p class="sk-ap-lead"><?php echo lireate_landing_h($reviews_lead); ?></p>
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
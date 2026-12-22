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

<?php include __DIR__ . '/blocks/ap-design-deliverables.inc.php'; ?>

<section class="sk-ap-block sk-ap-block--light sk-reveal" id="otzyvy">
  <div class="sk-wrap">
    <p class="sk-label">Отзывы</p>
    <h2>Видеоотзывы <span class="sk-h2-accent">клиентов</span></h2>
    <p class="sk-ap-lead">Подборка со страницы <a href="/reviews">видеоотзывов</a>. Часть роликов — о регистрации товарных знаков, не об авторском праве; это отмечено в подписи.</p>
    <div class="sk-ap-reviews-grid">
<?php foreach ($ap_sk_video_reviews as $rev) :
  $poster = isset($rev['poster']) ? $rev['poster'] : '';
  $embed = isset($rev['embed']) ? $rev['embed'] : '';
  $watch = isset($rev['watch']) ? $rev['watch'] : '';
  $tm = !empty($rev['tm_review']);
  $aria = 'Воспроизвести отзыв: ' . $rev['title'];
?>
      <article class="sk-ap-review-card" data-sk-video-card>
<?php if ($tm) : ?>
        <p class="sk-ap-review-tag">Отзыв о регистрации товарного знака</p>
<?php endif; ?>
        <div class="sk-ap-review-player" data-embed-url="<?php echo htmlspecialchars($embed, ENT_QUOTES, 'UTF-8'); ?>">
          <button type="button" class="sk-ap-review-play" data-sk-video-play aria-label="<?php echo htmlspecialchars($aria, ENT_QUOTES, 'UTF-8'); ?>">
            <img src="<?php echo htmlspecialchars($ap_sk_abs($poster), ENT_QUOTES, 'UTF-8'); ?>" alt="" width="480" height="270" loading="lazy" decoding="async">
            <span class="sk-ap-review-play-icon" aria-hidden="true"></span>
          </button>
          <div class="sk-ap-review-iframe-slot" aria-hidden="true"></div>
        </div>
        <h3><?php echo htmlspecialchars($rev['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
<?php if (!empty($rev['city'])) : ?>
        <p class="sk-ap-review-city"><?php echo htmlspecialchars($rev['city'], ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>
        <a class="sk-ap-text-link" href="<?php echo htmlspecialchars($watch, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer"><?php echo $rev['platform'] === 'Rutube' ? 'Смотреть на Rutube' : 'Смотреть на YouTube'; ?> →</a>
      </article>
<?php endforeach; ?>
    </div>
    <p class="sk-ap-reviews-cta"><a class="sk-btn sk-btn-grad" href="/reviews">Все видеоотзывы<span class="sk-btn-arrow" aria-hidden="true">→</span></a></p>
  </div>
</section>
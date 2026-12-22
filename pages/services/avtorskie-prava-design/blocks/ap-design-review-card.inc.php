<?php
/** Одна плитка видеоотзыва; ожидает $rev, $lx_service_asset_dir, $ap_sk_abs. */
if (!isset($rev) || !is_array($rev)) {
  return;
}
$poster = isset($rev['poster']) ? $rev['poster'] : '';
$embed = isset($rev['embed']) ? $rev['embed'] : '';
$title = isset($rev['title']) ? $rev['title'] : '';
$city = isset($rev['city']) ? $rev['city'] : '';
$watch_vk = isset($rev['watch_vk']) ? $rev['watch_vk'] : '';
$watch_rutube = isset($rev['watch_rutube']) ? $rev['watch_rutube'] : '';
$watch_youtube = isset($rev['watch_youtube']) ? $rev['watch_youtube'] : '';
$aria = 'Воспроизвести отзыв: ' . $title;
$poster_href = $poster !== '' ? lireate_service_asset_href($poster, $lx_service_asset_dir) : '';
?>
      <article class="sk-ap-review-card" data-sk-video-card>
        <div class="sk-ap-review-player" data-embed-url="<?php echo htmlspecialchars($embed, ENT_QUOTES, 'UTF-8'); ?>">
          <button type="button" class="sk-ap-review-play" data-sk-video-play aria-label="<?php echo htmlspecialchars($aria, ENT_QUOTES, 'UTF-8'); ?>">
<?php if ($poster_href !== '') : ?>
            <img src="<?php echo htmlspecialchars($poster_href, ENT_QUOTES, 'UTF-8'); ?>" alt="" width="480" height="270" loading="lazy" decoding="async">
<?php endif; ?>
            <span class="sk-ap-review-play-icon" aria-hidden="true"></span>
          </button>
          <div class="sk-ap-review-iframe-slot" aria-hidden="true"></div>
        </div>
        <div class="sk-ap-review-meta">
          <h3><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></h3>
<?php if ($city !== '') : ?>
          <p class="sk-ap-review-city"><?php echo htmlspecialchars($city, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>
          <div class="sk-ap-review-links">
<?php if ($watch_vk !== '') : ?>
            <a class="sk-ap-text-link" href="<?php echo htmlspecialchars($watch_vk, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">Смотреть в VK →</a>
<?php endif; ?>
<?php if ($watch_rutube !== '') : ?>
            <a class="sk-ap-text-link" href="<?php echo htmlspecialchars($watch_rutube, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">Смотреть на Rutube →</a>
<?php endif; ?>
<?php if ($watch_youtube !== '') : ?>
            <a class="sk-ap-text-link" href="<?php echo htmlspecialchars($watch_youtube, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">Смотреть на YouTube →</a>
<?php endif; ?>
          </div>
        </div>
      </article>
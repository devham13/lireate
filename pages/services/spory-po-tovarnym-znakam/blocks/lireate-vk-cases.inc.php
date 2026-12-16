<?php
/**
 * Блок «Наши кейсы» (посты VK). Данные: pages/services/_shared/vk-cases.json → docroot/_shared/ при публикации.
 */
$lx_vk_cases = array();
$lx_vk_json_path = '';
$candidates = array(
    dirname(__DIR__) . '/assets/lireate-shared/vk-cases.json',
    dirname(__DIR__) . '/../_shared/vk-cases.json',
    dirname(dirname(__DIR__)) . '/_shared/vk-cases.json',
);
foreach ($candidates as $path) {
    if (is_file($path)) {
        $lx_vk_json_path = $path;
        break;
    }
}
if ($lx_vk_json_path !== '') {
    $raw = file_get_contents($lx_vk_json_path);
    if ($raw !== false) {
        $decoded = json_decode($raw, true);
        if (is_array($decoded) && !empty($decoded['cases']) && is_array($decoded['cases'])) {
            $lx_vk_cases = $decoded['cases'];
        }
    }
}

if (!function_exists('lireate_vk_case_dispute_score')) {
    function lireate_vk_case_dispute_score($lx_case_row)
    {
        if (!is_array($lx_case_row)) {
            return 0;
        }
        $lx_blob = '';
        if (!empty($lx_case_row['title'])) {
            $lx_blob .= (string) $lx_case_row['title'] . ' ';
        }
        if (!empty($lx_case_row['text'])) {
            $lx_blob .= (string) $lx_case_row['text'];
        }
        $lx_blob = function_exists('mb_strtolower') ? mb_strtolower($lx_blob, 'UTF-8') : strtolower($lx_blob);
        $lx_keys = array('претенз', 'иск', 'спор', 'нарушен', 'маркетплейс', 'wildberries', 'ozon', 'компенсац', 'защит');
        $lx_score = 0;
        foreach ($lx_keys as $lx_key) {
            if (strpos($lx_blob, $lx_key) !== false) {
                $lx_score++;
            }
        }
        return $lx_score;
    }
}

$lx_vk_cases_renderable = array();
foreach ($lx_vk_cases as $lx_vk_idx => $lx_case_row) {
    if (is_array($lx_case_row) && !empty($lx_case_row['title'])) {
        $lx_case_row['_lx_sort_idx'] = (int) $lx_vk_idx;
        $lx_case_row['_lx_dispute_score'] = lireate_vk_case_dispute_score($lx_case_row);
        $lx_vk_cases_renderable[] = $lx_case_row;
    }
}
if (empty($lx_vk_cases_renderable)) {
    return;
}
usort($lx_vk_cases_renderable, function ($a, $b) {
    $lx_sa = isset($a['_lx_dispute_score']) ? (int) $a['_lx_dispute_score'] : 0;
    $lx_sb = isset($b['_lx_dispute_score']) ? (int) $b['_lx_dispute_score'] : 0;
    if ($lx_sa !== $lx_sb) {
        return $lx_sb - $lx_sa;
    }
    $lx_ia = isset($a['_lx_sort_idx']) ? (int) $a['_lx_sort_idx'] : 0;
    $lx_ib = isset($b['_lx_sort_idx']) ? (int) $b['_lx_sort_idx'] : 0;
    return $lx_ia - $lx_ib;
});

$lx_vk_section_label = isset($lx_vk_section_label) ? $lx_vk_section_label : 'Практика';
$lx_vk_cases_title = isset($lx_vk_cases_title) ? $lx_vk_cases_title : 'Наши кейсы';
$lx_vk_cases_lead = isset($lx_vk_cases_lead)
    ? $lx_vk_cases_lead
    : 'Реальные ситуации из группы LIREATE ВКонтакте — без выдуманных цифр и имён.';
$lx_vk_css_href = '/_shared/lireate-vk-cases.css?v=2026-12-16-spory';
if (isset($lx_service_asset_dir) && function_exists('lireate_service_asset_href')) {
    $lx_vk_css_href = lireate_service_asset_href('assets/lireate-shared/lireate-vk-cases.css', $lx_service_asset_dir);
}
?>
<link rel="stylesheet" href="<?php echo htmlspecialchars($lx_vk_css_href, ENT_QUOTES, 'UTF-8'); ?>">
<section class="lx-section lx-reveal lireate-vk-cases lx-spory-vk-cases" id="cases" aria-labelledby="lireate-vk-cases-title">
  <div class="lireate-vk-cases-head">
    <span class="lx-section-label"><?php echo htmlspecialchars($lx_vk_section_label, ENT_QUOTES, 'UTF-8'); ?></span>
    <h2 id="lireate-vk-cases-title"><?php echo htmlspecialchars($lx_vk_cases_title, ENT_QUOTES, 'UTF-8'); ?></h2>
    <p class="lireate-vk-cases-lead"><?php echo htmlspecialchars($lx_vk_cases_lead, ENT_QUOTES, 'UTF-8'); ?></p>
  </div>
  <div class="lireate-vk-cases-grid">
<?php foreach ($lx_vk_cases_renderable as $lx_case) :
    $lx_img = isset($lx_case['image']) ? $lx_case['image'] : '';
    $lx_dt = isset($lx_case['datetime']) ? $lx_case['datetime'] : '';
    $lx_date_label = isset($lx_case['date_label']) ? $lx_case['date_label'] : $lx_dt;
    $lx_title = $lx_case['title'];
    $lx_text = isset($lx_case['text']) ? $lx_case['text'] : '';
    $lx_url = isset($lx_case['url']) ? $lx_case['url'] : '';
    ?>
    <?php
    $lx_vk_has_url = ($lx_url !== '');
    $lx_vk_aria = 'Открыть кейс в ВКонтакте: ' . $lx_title;
    ?>
    <article class="lireate-vk-case-card<?php echo $lx_vk_has_url ? ' lireate-vk-case-card--linked' : ''; ?>">
<?php if ($lx_vk_has_url) : ?>
      <a class="lireate-vk-case-hit" href="<?php echo htmlspecialchars($lx_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo htmlspecialchars($lx_vk_aria, ENT_QUOTES, 'UTF-8'); ?>"><span class="lireate-vk-case-hit-label">Подробнее в ВК</span></a>
<?php endif; ?>
      <div class="lireate-vk-case-media" data-lireate-case-media="img">
        <img class="lireate-vk-case-img" src="<?php echo htmlspecialchars($lx_img, ENT_QUOTES, 'UTF-8'); ?>" alt="" width="400" height="225" loading="lazy" decoding="async" onerror="lireateVkCaseImgError(this)">
      </div>
      <div class="lireate-vk-case-body">
<?php if ($lx_dt !== '') : ?>
        <time class="lireate-vk-case-date" datetime="<?php echo htmlspecialchars($lx_dt, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($lx_date_label, ENT_QUOTES, 'UTF-8'); ?></time>
<?php endif; ?>
        <h3 class="lireate-vk-case-title"><?php echo htmlspecialchars($lx_title, ENT_QUOTES, 'UTF-8'); ?></h3>
<?php if ($lx_text !== '') : ?>
        <p class="lireate-vk-case-text"><?php echo htmlspecialchars($lx_text, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>
<?php if ($lx_vk_has_url) : ?>
        <span class="lireate-vk-case-link">Подробнее в ВК</span>
<?php endif; ?>
      </div>
    </article>
<?php endforeach; ?>
  </div>
  <div class="lireate-vk-cases-footer">
    <a class="lireate-vk-cases-all lireate-vk-cases-all--lx" href="https://vk.com/lireate" target="_blank" rel="noopener noreferrer">Все кейсы</a>
  </div>
</section>
<script>
function lireateVkCaseImgError(img) {
  if (!img || !img.parentElement) {
    return;
  }
  var card = img.closest('.lireate-vk-case-card');
  var topic = '';
  if (card) {
    var h = card.querySelector('.lireate-vk-case-title');
    if (h) {
      topic = h.textContent || '';
    }
  }
  var wrap = document.createElement('div');
  wrap.className = 'lireate-vk-case-media lireate-vk-case-media--placeholder';
  wrap.setAttribute('data-lireate-case-media', 'placeholder');
  var safe = topic.replace(/</g, '') || 'Кейс LIREATE';
  wrap.innerHTML = '<div class="lireate-vk-case-ph-inner" aria-hidden="true"><span class="lireate-vk-case-ph-icon"></span><span class="lireate-vk-case-ph-badge">Кейс</span></div><p class="lireate-vk-case-ph-topic">' + safe + '</p>';
  img.parentElement.replaceWith(wrap);
}
</script>

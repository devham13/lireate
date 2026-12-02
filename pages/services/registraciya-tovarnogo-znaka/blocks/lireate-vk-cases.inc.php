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

$lx_vk_cases_renderable = array();
foreach ($lx_vk_cases as $lx_case_row) {
    if (is_array($lx_case_row) && !empty($lx_case_row['title'])) {
        $lx_vk_cases_renderable[] = $lx_case_row;
    }
}
if (empty($lx_vk_cases_renderable)) {
    return;
}

$lx_vk_featured_facts = array(
    'https://vk.com/wall-134889129_4187' => array(
        array('label' => 'Задача', 'text' => 'Зарегистрировать словесное обозначение «UMNYE SKAZKI / УМНЫЕ СКАЗКИ» в 9, 16, 35 и 41 классах МКТУ.'),
        array('label' => 'Сложность', 'text' => 'Два решения Роспатента об отказе до положительного исхода.'),
        array('label' => 'Действия LIREATE', 'text' => 'Сопровождение заявки и подготовка ответов в рамках согласованного объёма работ.'),
        array('label' => 'Результат', 'text' => 'Бренд зарегистрирован — см. публикацию в группе LIREATE.'),
    ),
    'https://vk.com/wall-134889129_4134' => array(
        array('label' => 'Задача', 'text' => 'Зарегистрировать слоган бренда одежды «Своя культура» («Лучше себя, а не лучше кого-то»).'),
        array('label' => 'Контекст', 'text' => 'Шестая регистрация товарного знака для этого правообладателя в сотрудничестве с LIREATE.'),
        array('label' => 'Действия LIREATE', 'text' => 'Подготовка и сопровождение заявки по согласованной схеме.'),
        array('label' => 'Результат', 'text' => 'Слоган зарегистрирован — см. публикацию в группе LIREATE.'),
    ),
);

$lx_vk_featured = array();
$lx_vk_other = array();
foreach ($lx_vk_cases_renderable as $lx_case_row) {
    $lx_url = isset($lx_case_row['url']) ? $lx_case_row['url'] : '';
    if ($lx_url !== '' && isset($lx_vk_featured_facts[$lx_url])) {
        $lx_vk_featured[] = $lx_case_row;
    } else {
        $lx_vk_other[] = $lx_case_row;
    }
}
?>
<link rel="stylesheet" href="/_shared/lireate-vk-cases.css?v=2026-11-10-cases-v3">
<section class="lx-section lx-reveal lireate-vk-cases" id="cases" aria-labelledby="lireate-vk-cases-title">
  <div class="lireate-vk-cases-head">
    <span class="lx-section-label">Практика</span>
    <h2 id="lireate-vk-cases-title">Наши кейсы</h2>
    <p class="lireate-vk-cases-lead">Реальные ситуации из группы LIREATE ВКонтакте — без выдуманных цифр и имён. Две истории ниже разобраны по шагам; остальные — в той же ленте.</p>
  </div>
<?php if (!empty($lx_vk_featured)) : ?>
  <p class="lireate-vk-cases-featured-head">Подтверждённые кейсы с подробностями</p>
  <div class="lireate-vk-cases-grid lireate-vk-cases-grid--featured">
<?php foreach ($lx_vk_featured as $lx_case) :
    $lx_img = isset($lx_case['image']) ? $lx_case['image'] : '';
    $lx_dt = isset($lx_case['datetime']) ? $lx_case['datetime'] : '';
    $lx_date_label = isset($lx_case['date_label']) ? $lx_case['date_label'] : $lx_dt;
    $lx_title = $lx_case['title'];
    $lx_text = isset($lx_case['text']) ? $lx_case['text'] : '';
    $lx_url = isset($lx_case['url']) ? $lx_case['url'] : '';
    $lx_facts = isset($lx_vk_featured_facts[$lx_url]) ? $lx_vk_featured_facts[$lx_url] : array();
    ?>
    <article class="lireate-vk-case-card lireate-vk-case-card--featured">
      <div class="lireate-vk-case-media" data-lireate-case-media="img">
        <img class="lireate-vk-case-img" src="<?php echo htmlspecialchars($lx_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($lx_title, ENT_QUOTES, 'UTF-8'); ?>" width="400" height="225" loading="lazy" decoding="async" onerror="lireateVkCaseImgError(this)">
      </div>
      <div class="lireate-vk-case-body">
<?php if ($lx_dt !== '') : ?>
        <time class="lireate-vk-case-date" datetime="<?php echo htmlspecialchars($lx_dt, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($lx_date_label, ENT_QUOTES, 'UTF-8'); ?></time>
<?php endif; ?>
        <h3 class="lireate-vk-case-title"><?php echo htmlspecialchars($lx_title, ENT_QUOTES, 'UTF-8'); ?></h3>
<?php if ($lx_text !== '') : ?>
        <p class="lireate-vk-case-text"><?php echo htmlspecialchars($lx_text, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>
<?php if (!empty($lx_facts)) : ?>
        <ul class="lireate-vk-case-facts">
<?php foreach ($lx_facts as $lx_fact) : ?>
          <li><strong><?php echo htmlspecialchars($lx_fact['label'], ENT_QUOTES, 'UTF-8'); ?>:</strong> <?php echo htmlspecialchars($lx_fact['text'], ENT_QUOTES, 'UTF-8'); ?></li>
<?php endforeach; ?>
        </ul>
<?php endif; ?>
<?php if ($lx_url !== '') : ?>
        <a class="lireate-vk-case-link" href="<?php echo htmlspecialchars($lx_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">Подробнее в ВК</a>
<?php endif; ?>
      </div>
    </article>
<?php endforeach; ?>
  </div>
<?php endif; ?>
  <div class="lireate-vk-cases-grid">
<?php foreach ($lx_vk_other as $lx_case) :
    $lx_img = isset($lx_case['image']) ? $lx_case['image'] : '';
    $lx_dt = isset($lx_case['datetime']) ? $lx_case['datetime'] : '';
    $lx_date_label = isset($lx_case['date_label']) ? $lx_case['date_label'] : $lx_dt;
    $lx_title = $lx_case['title'];
    $lx_text = isset($lx_case['text']) ? $lx_case['text'] : '';
    $lx_url = isset($lx_case['url']) ? $lx_case['url'] : '';
    ?>
    <article class="lireate-vk-case-card">
      <div class="lireate-vk-case-media" data-lireate-case-media="img">
        <img class="lireate-vk-case-img" src="<?php echo htmlspecialchars($lx_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($lx_title, ENT_QUOTES, 'UTF-8'); ?>" width="400" height="225" loading="lazy" decoding="async" onerror="lireateVkCaseImgError(this)">
      </div>
      <div class="lireate-vk-case-body">
<?php if ($lx_dt !== '') : ?>
        <time class="lireate-vk-case-date" datetime="<?php echo htmlspecialchars($lx_dt, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($lx_date_label, ENT_QUOTES, 'UTF-8'); ?></time>
<?php endif; ?>
        <h3 class="lireate-vk-case-title"><?php echo htmlspecialchars($lx_title, ENT_QUOTES, 'UTF-8'); ?></h3>
<?php if ($lx_text !== '') : ?>
        <p class="lireate-vk-case-text"><?php echo htmlspecialchars($lx_text, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>
<?php if ($lx_url !== '') : ?>
        <a class="lireate-vk-case-link" href="<?php echo htmlspecialchars($lx_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">Подробнее в ВК</a>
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

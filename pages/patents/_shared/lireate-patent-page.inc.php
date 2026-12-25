<?php
/** CMS content include for /patent and /patent_prom_obr. SEO <head> stays owned by the CMS. */
require_once __DIR__ . '/lireate-patent-data.php';
if (!function_exists('lp4_h')) {
    function lp4_h($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
if (!function_exists('lp4_patent_section_id')) {
    function lp4_patent_section_id($heading)
    {
        $map = array(
            'Коротко о главном' => 'lp4-summary',
            'Патентование изобретения: этапы работы' => 'lp4-stages',
            'Стоимость патента на изобретение и полезную модель' => 'lp4-pricing',
            'Изобретение и полезная модель: в чём разница' => 'lp4-compare',
            'Почему отказывают в патенте и как снизить риски' => 'lp4-risks',
            'Коротко о промышленном образце' => 'lp4-summary',
            'Патент на промышленный образец: этапы регистрации' => 'lp4-stages',
            'Стоимость патента на промышленный образец' => 'lp4-pricing',
            'Промышленный образец, товарный знак и изобретение' => 'lp4-compare',
            'Отказы по промышленному образцу и как снизить риски' => 'lp4-risks',
        );
        if (isset($map[$heading])) {
            return $map[$heading];
        }
        return 'lp4-sec-' . substr(md5($heading), 0, 8);
    }
}
$lp4_key = isset($lireate_patent_key) ? $lireate_patent_key : '';
$lp4 = lp4_page_data($lp4_key);
$lp4_phone = '+7 (960) 048-49-57';
$lp4_phone_href = 'tel:+79600484957';
$lp4_version = '20261225-guide-v1';
$lp4_tomail = ($lp4_key === 'patent_prom_obr') ? 'Рассчитать' : 'Заказать обратный звонок';
$lp4_modal_attrs = ' data-toggle="modal" data-frm="name,tel" data-mtitle="Оставьте заявку и мы свяжемся с вами в ближайшее время" data-success="Мы перезвоним Вам в ближайшее время." data-btn="Отправить заявку"';
$lp4_is_patent_guide = !empty($lp4['guide_sections']);
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php if ($lp4_is_patent_guide) : ?>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<?php else : ?>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Inter+Tight:wght@500;600;700;800&display=swap" rel="stylesheet">
<?php endif; ?>
<link rel="stylesheet" href="/template/css/lireate-patent-light-v4.css?v=<?php echo lp4_h($lp4_version); ?>">
<script>document.body.classList.add('lireate-theme-light-v4','lireate-patent-light-v4'<?php echo $lp4_is_patent_guide ? ",'lireate-patent-warm-guide'" : ''; ?>);</script>
<div id="lireate-patent-v4" class="lp4-root lp4-<?php echo lp4_h($lp4_key); ?>">
  <main class="lp4-main" id="lp4-main">
    <section class="lp4-hero lp4-wrap" id="lp4-about">
      <div class="lp4-hero-copy">
        <div class="lp4-kicker"><span aria-hidden="true" class="lp4-kicker-dot"></span><?php echo lp4_h($lp4['eyebrow']); ?></div>
        <h1><?php echo lp4_h($lp4['title']); ?></h1>
        <?php if (!empty($lp4['hero_subtitle'])) : ?>
        <p class="lp4-hero-subtitle"><?php echo lp4_h($lp4['hero_subtitle']); ?></p>
        <?php endif; ?>
        <?php if (!empty($lp4['lead'])) : ?>
        <p class="lp4-hero-lead"><?php echo lp4_h($lp4['lead']); ?></p>
        <?php endif; ?>
        <?php if (!empty($lp4['hero_price_hint'])) : ?>
        <p class="lp4-hero-price" id="lp4-pricing-hint"><?php echo lp4_h($lp4['hero_price_hint']); ?></p>
        <?php endif; ?>
        <?php if (!empty($lp4['lead_extra']) && is_array($lp4['lead_extra'])) : ?>
        <?php foreach ($lp4['lead_extra'] as $extra) : ?>
        <p class="lp4-hero-lead"><?php echo lp4_h($extra); ?></p>
        <?php endforeach; ?>
        <?php endif; ?>
        <div class="lp4-buttons">
          <button type="button" class="lp4-btn lp4-btn-main js-modal-form"<?php echo $lp4_modal_attrs; ?> data-tomail="<?php echo lp4_h($lp4_tomail); ?>"><?php echo lp4_h($lp4['hero_cta']); ?> <span aria-hidden="true">↗</span></button>
          <a class="lp4-btn lp4-btn-light" href="<?php echo $lp4_phone_href; ?>" data-lx-ym-goal="klik_po_nomeru_telefona"><?php echo lp4_h($lp4_phone); ?></a>
          <a class="lp4-btn lp4-btn-light" href="https://t.me/lireate_patent" target="_blank" rel="noopener noreferrer" data-lx-ym-goal="perehod_v_telegramm">Telegram <span aria-hidden="true">↗</span></a>
          <a class="lp4-btn lp4-btn-light" href="https://max.ru/channel_lireate" target="_blank" rel="noopener noreferrer" data-lx-ym-goal="perehod_v_messendzher">Max <span aria-hidden="true">↗</span></a>
          <a class="lp4-btn lp4-btn-light" href="https://wa.me/79600484957" target="_blank" rel="noopener noreferrer" data-lx-ym-goal="perehod_v_messendzher">WhatsApp <span aria-hidden="true">↗</span></a>
        </div>
        <?php if (!empty($lp4['page_updated'])) : ?>
        <p class="lp4-page-updated">Обновлено: <?php echo lp4_h($lp4['page_updated']); ?></p>
        <?php endif; ?>
      </div>
      <?php if (!empty($lp4['image'])) : ?>
      <figure class="lp4-photo-card">
        <div class="lp4-photo-frame"><img src="<?php echo lp4_h($lp4['image']); ?>" alt="<?php echo lp4_h($lp4['photo_alt']); ?>" width="640" height="848" fetchpriority="high"></div>
        <?php if (!empty($lp4['photo_caption'])) : ?>
        <figcaption class="lp4-photo-caption"><span>LIREATE / Экспертное сопровождение</span><strong><?php echo lp4_h($lp4['photo_caption']); ?></strong></figcaption>
        <?php endif; ?>
      </figure>
      <?php endif; ?>
    </section>
    <?php if ($lp4_is_patent_guide) : ?>
    <?php if (!empty($lp4['hero_facts'])) : ?>
    <div class="lp4-wrap lp4-stats lp4-stats--facts" aria-label="Факты о Лирейт">
      <?php foreach ($lp4['hero_facts'] as $metric) : ?>
      <div><span><?php echo lp4_h($metric[0]); ?></span><strong><?php echo lp4_h($metric[1]); ?></strong></div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php if (!empty($lp4['includes_items'])) : ?>
    <section class="lp4-section lp4-wrap" id="lp4-includes">
      <div class="lp4-section-head">
        <p class="lp4-section-eyebrow">Состав услуги</p>
        <h2>Что входит в патентование под ключ</h2>
      </div>
      <ul class="lp4-checklist-plain">
        <?php foreach ($lp4['includes_items'] as $item) : ?>
        <li><?php echo lp4_h($item); ?></li>
        <?php endforeach; ?>
      </ul>
    </section>
    <?php endif; ?>
    <section class="lp4-section lp4-wrap" id="lp4-criteria">
      <div class="lp4-section-head">
        <p class="lp4-section-eyebrow">Требования Роспатента</p>
        <h2><?php echo lp4_h(!empty($lp4['criteria_title']) ? $lp4['criteria_title'] : 'Что важно для патентования'); ?></h2>
      </div>
      <div class="lp4-card-grid">
        <?php foreach ($lp4['overview'] as $idx => $point) : ?>
        <article class="lp4-info-card"><span class="lp4-card-number">0<?php echo $idx + 1; ?></span><h3><?php echo lp4_h($point[0]); ?></h3><p><?php echo lp4_h($point[1]); ?></p></article>
        <?php endforeach; ?>
      </div>
      <?php if (!empty($lp4['criteria_note'])) : ?>
      <p class="lp4-criteria-note"><?php echo lp4_h($lp4['criteria_note']); ?></p>
      <?php endif; ?>
    </section>
    <?php foreach ($lp4['guide_sections'] as $guide_section) : ?>
    <?php
    $lp4_sec_heading = isset($guide_section['heading']) ? $guide_section['heading'] : '';
    $lp4_sec_id = lp4_patent_section_id($lp4_sec_heading);
    $lp4_paras = isset($guide_section['paragraphs']) && is_array($guide_section['paragraphs']) ? $guide_section['paragraphs'] : array();
    ?>
    <section class="lp4-section lp4-wrap<?php echo ($lp4_sec_id === 'lp4-summary') ? ' lp4-section-card' : ''; ?>" id="<?php echo lp4_h($lp4_sec_id); ?>">
      <div class="lp4-section-head">
        <?php if ($lp4_sec_id === 'lp4-summary') : ?><p class="lp4-section-eyebrow">Обзор</p><?php endif; ?>
        <h2><?php echo lp4_h($lp4_sec_heading); ?></h2>
        <?php if ($lp4_sec_id === 'lp4-summary' && !empty($lp4['summary_items'])) : ?>
        <ul class="lp4-summary-list">
          <?php foreach ($lp4['summary_items'] as $sum_item) : ?>
          <li><?php echo lp4_h($sum_item); ?></li>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>
      </div>
      <?php foreach ($lp4_paras as $para) : ?>
      <p class="lp4-prose"><?php echo lp4_h($para); ?></p>
      <?php endforeach; ?>
      <?php if ($lp4_sec_id === 'lp4-stages' && !empty($lp4['stages_timeline'])) : ?>
      <div class="lp4-table-wrap" role="region" aria-label="Этапы и ориентировочные сроки">
        <table class="lp4-data-table">
          <thead><tr><th scope="col">Шаг</th><th scope="col">Этап</th><th scope="col">Содержание</th><th scope="col">Срок</th></tr></thead>
          <tbody>
          <?php foreach ($lp4['stages_timeline'] as $stage) : ?>
            <tr><td><?php echo lp4_h($stage[0]); ?></td><td><?php echo lp4_h($stage[1]); ?></td><td><?php echo lp4_h($stage[2]); ?></td><td><?php echo lp4_h($stage[3]); ?></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        <p class="lp4-table-note">*Сроки Роспатента ориентировочные; смотрите уведомления по вашей заявке.</p>
      </div>
      <?php endif; ?>
      <?php if ($lp4_sec_id === 'lp4-pricing' && !empty($lp4['fees_table'])) : ?>
      <div class="lp4-table-wrap" role="region" aria-label="Госпошлины Роспатента">
        <table class="lp4-data-table" id="lp4-pricing">
          <?php foreach ($lp4['fees_table'] as $row_idx => $row) : ?>
          <?php if ($row_idx === 0) : ?>
          <thead><tr><?php foreach ($row as $cell) : ?><th scope="col"><?php echo lp4_h($cell); ?></th><?php endforeach; ?></tr></thead><tbody>
          <?php else : ?>
          <tr><?php foreach ($row as $cell) : ?><td><?php echo lp4_h($cell); ?></td><?php endforeach; ?></tr>
          <?php endif; ?>
          <?php endforeach; ?>
          </tbody>
        </table>
        <p class="lp4-table-note">Источник: <a href="https://rospatent.gov.ru/ru/activities/dues/table" target="_blank" rel="noopener noreferrer">таблица пошлин Роспатента</a>. Вознаграждение LIREATE — отдельная строка в смете после брифа.</p>
      </div>
      <?php endif; ?>
      <?php if ($lp4_sec_id === 'lp4-compare' && !empty($lp4['compare_table'])) : ?>
      <div class="lp4-table-wrap" role="region" aria-label="Сравнение изобретения и полезной модели">
        <table class="lp4-data-table">
          <?php foreach ($lp4['compare_table'] as $row_idx => $row) : ?>
          <?php if ($row_idx === 0) : ?>
          <thead><tr><?php foreach ($row as $cell) : ?><th scope="col"><?php echo lp4_h($cell); ?></th><?php endforeach; ?></tr></thead><tbody>
          <?php else : ?>
          <tr><?php foreach ($row as $cell) : ?><td><?php echo lp4_h($cell); ?></td><?php endforeach; ?></tr>
          <?php endif; ?>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </section>
    <?php endforeach; ?>
    <?php else : ?>
    <?php if (!empty($lp4['hero_facts'])) : ?>
    <div class="lp4-wrap lp4-stats lp4-stats--facts" aria-label="Факты о Лирейт">
      <?php foreach ($lp4['hero_facts'] as $metric) : ?>
      <div><span><?php echo lp4_h($metric[0]); ?></span><strong><?php echo lp4_h($metric[1]); ?></strong></div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <section class="lp4-section lp4-wrap" id="lp4-criteria">
      <div class="lp4-section-head">
        <p class="lp4-section-eyebrow"><?php echo $lp4_key === 'patent' ? 'Требования Роспатента' : 'Подготовка заявки'; ?></p>
        <h2><?php echo lp4_h(!empty($lp4['criteria_title']) ? $lp4['criteria_title'] : ($lp4_key === 'patent' ? 'Что важно для патентования' : $lp4['steps_heading'])); ?></h2>
      </div>
      <div class="lp4-card-grid">
        <?php foreach ($lp4['overview'] as $idx => $point) : ?>
        <article class="lp4-info-card"><span class="lp4-card-number">0<?php echo $idx + 1; ?></span><h3><?php echo lp4_h($point[0]); ?></h3><p><?php echo lp4_h($point[1]); ?></p></article>
        <?php endforeach; ?>
      </div>
      <?php if (!empty($lp4['criteria_note'])) : ?>
      <p class="lp4-criteria-note"><?php echo lp4_h($lp4['criteria_note']); ?></p>
      <?php endif; ?>
    </section>
    <section class="lp4-section lp4-section-tinted" id="lp4-geography">
      <div class="lp4-wrap">
        <div class="lp4-section-head">
          <p class="lp4-section-eyebrow">География защиты</p>
          <h2><?php echo lp4_h(!empty($lp4['countries_heading']) ? $lp4['countries_heading'] : 'Патентование в России и за рубежом'); ?></h2>
        </div>
        <div class="lp4-countries">
          <?php foreach ($lp4['countries'] as $country) : ?>
          <article class="lp4-country"><span><?php echo lp4_h($country[0]); ?></span><h3><?php echo lp4_h($country[1]); ?></h3><p><?php echo lp4_h($country[2]); ?></p></article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php if ($lp4_key === 'patent' && !empty($lp4['questions'])) : ?>
    <section class="lp4-section lp4-wrap" id="lp4-steps">
      <div class="lp4-section-head">
        <p class="lp4-section-eyebrow">Порядок сотрудничества</p>
        <h2><?php echo lp4_h($lp4['steps_heading']); ?></h2>
        <?php if (!empty($lp4['steps_intro'])) : ?><p><?php echo lp4_h($lp4['steps_intro']); ?></p><?php endif; ?>
      </div>
      <ul class="lp4-question-list">
        <?php foreach ($lp4['questions'] as $question) : ?>
        <li><?php echo lp4_h($question); ?></li>
        <?php endforeach; ?>
      </ul>
    </section>
    <?php elseif (!empty($lp4['steps'])) : ?>
    <section class="lp4-section lp4-wrap" id="lp4-steps">
      <div class="lp4-section-head">
        <p class="lp4-section-eyebrow">Порядок сотрудничества</p>
        <h2><?php echo lp4_h($lp4['steps_heading']); ?></h2>
      </div>
      <div class="lp4-steps">
        <?php foreach ($lp4['steps'] as $step) : ?>
        <details class="lp4-step" <?php echo $step[0] === '01' ? 'open' : ''; ?>><summary><span class="lp4-step-num"><?php echo lp4_h($step[0]); ?></span><strong><?php echo lp4_h($step[1]); ?></strong><span class="lp4-step-toggle" aria-hidden="true">+</span></summary><div class="lp4-step-detail"><p><?php echo lp4_h($step[2]); ?></p></div></details>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>
    <?php endif; ?>
    <section class="lp4-section lp4-section-tinted" id="lp4-guarantee">
      <div class="lp4-wrap lp4-guarantee">
        <div class="lp4-section-head">
          <p class="lp4-section-eyebrow">Гарантия Лирейт</p>
          <h2><?php echo lp4_h($lp4['guarantee_title']); ?></h2>
        </div>
        <ul class="lp4-guarantee-list">
          <?php foreach ($lp4['guarantee'] as $line) : ?>
          <li><?php echo lp4_h($line); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>
    <?php if (!empty($lp4['cases'])) : ?>
    <section class="lp4-section lp4-wrap" id="lp4-cases">
      <div class="lp4-section-head"><p class="lp4-section-eyebrow">Практика Лирейт</p><h2>Реальные истории патентования</h2><p>Примеры опубликованы в группе Лирейт ВКонтакте. По ссылкам можно ознакомиться с исходными публикациями.</p></div>
      <div class="lp4-card-grid lp4-case-grid">
        <?php foreach ($lp4['cases'] as $case) : ?><article class="lp4-case-card"><span><?php echo lp4_h($case[0]); ?></span><h3><?php echo lp4_h($case[1]); ?></h3><p><?php echo lp4_h($case[2]); ?></p><a href="<?php echo lp4_h($case[3]); ?>" target="_blank" rel="noopener noreferrer">Читать кейс во ВКонтакте ↗</a></article><?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>
    <?php if (!empty($lp4['faqs'])) : ?>
    <section class="lp4-section lp4-wrap" id="lp4-faq">
      <div class="lp4-section-head"><p class="lp4-section-eyebrow">FAQ</p><h2>Ответы на частые вопросы</h2></div>
      <div class="lp4-faq-list">
        <?php foreach ($lp4['faqs'] as $item) : ?><details class="lp4-faq"><summary><?php echo lp4_h($item[0]); ?><span aria-hidden="true">+</span></summary><p><?php echo lp4_h($item[1]); ?></p></details><?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>
    <?php if ($lp4_is_patent_guide && !empty($lp4['related_links'])) : ?>
    <section class="lp4-section lp4-wrap" id="lp4-related">
      <div class="lp4-section-head"><p class="lp4-section-eyebrow">Смежные услуги</p><h2>Что ещё может понадобиться</h2></div>
      <div class="lp4-card-grid lp4-related-grid">
        <?php foreach ($lp4['related_links'] as $rel) : ?>
        <article class="lp4-info-card lp4-related-card">
          <h3><a href="<?php echo lp4_h($rel[0]); ?>"><?php echo lp4_h($rel[1]); ?></a></h3>
          <p><?php echo lp4_h($rel[2]); ?></p>
        </article>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>
    <section class="lp4-section lp4-wrap" id="lp4-contact">
      <div class="lp4-contact"><div><p class="lp4-section-eyebrow">Обратная связь</p><h2>Расскажите о своей задаче</h2><p>Обсудим техническое решение или дизайн изделия, возможности защиты и дальнейшие шаги.</p></div>
        <div class="lp4-contact-actions"><button type="button" class="lp4-btn lp4-btn-main js-modal-form"<?php echo $lp4_modal_attrs; ?> data-tomail="<?php echo lp4_h($lp4_tomail); ?>">Оставить заявку ↗</button><a class="lp4-btn lp4-btn-light" href="<?php echo $lp4_phone_href; ?>" data-lx-ym-goal="klik_po_nomeru_telefona"><?php echo lp4_h($lp4_phone); ?></a><a class="lp4-contact-tg" href="https://t.me/lireate_patent" target="_blank" rel="noopener noreferrer" data-lx-ym-goal="perehod_v_telegramm">Или напишите в Telegram ↗</a></div>
      </div>
    </section>
  </main>
</div>
<?php if ($lp4_is_patent_guide) : ?>
<?php
    $lp4_schema_host = getenv('LIREATE_PUBLIC_SITE_HOST');
    if ($lp4_schema_host === false || $lp4_schema_host === '') {
        $lp4_schema_host = isset($_SERVER['HTTP_HOST']) ? (string) $_SERVER['HTTP_HOST'] : 'localhost';
    }
    $lp4_schema_host = preg_replace('/[^a-zA-Z0-9.\-:]/', '', (string) $lp4_schema_host);
    $lp4_site_base = 'https://' . $lp4_schema_host;
    $lp4_canonical_path = !empty($lp4['schema_canonical_path']) ? $lp4['schema_canonical_path'] : (($lp4_key === 'patent_prom_obr') ? '/patent_prom_obr/' : '/patent/');
    $lp4_canonical = rtrim($lp4_site_base, '/') . $lp4_canonical_path;
    $lp4_telegram = 'https://t.me/lireate_patent';
    $lp4_whatsapp = 'https://wa.me/79600484957';
    $lp4_max = 'https://max.ru/channel_lireate';
    $lp4_faq_entities = array();
    if (!empty($lp4['faqs'])) {
        foreach ($lp4['faqs'] as $faq_row) {
            $lp4_faq_entities[] = array(
                '@type' => 'Question',
                'name' => $faq_row[0],
                'acceptedAnswer' => array('@type' => 'Answer', 'text' => $faq_row[1]),
            );
        }
    }
    $lp4_schema_low = isset($lp4['schema_fees_low']) ? (int) $lp4['schema_fees_low'] : 15000;
    $lp4_schema_high = isset($lp4['schema_fees_high']) ? (int) $lp4['schema_fees_high'] : 0;
    $lp4_schema_service_name = !empty($lp4['schema_service_name']) ? $lp4['schema_service_name'] : (!empty($lp4['title']) ? $lp4['title'] : 'Патентование');
    $lp4_schema_service_type = !empty($lp4['schema_service_type']) ? $lp4['schema_service_type'] : $lp4_schema_service_name;
    $lp4_schema_desc = !empty($lp4['schema_description']) ? $lp4['schema_description'] : (isset($lp4['lead']) ? $lp4['lead'] : '');
    if ($lp4_schema_high > 0 && $lp4_schema_high > $lp4_schema_low) {
        $lp4_schema_offers = array(
            '@type' => 'AggregateOffer',
            'priceCurrency' => 'RUB',
            'lowPrice' => (string) $lp4_schema_low,
            'highPrice' => (string) $lp4_schema_high,
            'name' => 'Госпошлины Роспатента (базовый цикл)',
            'url' => $lp4_canonical . '#lp4-pricing',
            'description' => 'Минимальные суммы по таблице Роспатента без вознаграждения патентного бюро.',
        );
    } else {
        $lp4_schema_offers = array(
            '@type' => 'Offer',
            'priceCurrency' => 'RUB',
            'price' => (string) $lp4_schema_low,
            'name' => 'Госпошлины Роспатента (базовый цикл)',
            'url' => $lp4_canonical . '#lp4-pricing',
            'description' => 'Пошлины по таблице Роспатента без вознаграждения LIREATE.',
        );
    }
    $lp4_schema_graph = array(
        '@context' => 'https://schema.org',
        '@graph' => array(
            array(
                '@type' => 'Service',
                '@id' => $lp4_canonical . '#service',
                'name' => $lp4_schema_service_name,
                'serviceType' => $lp4_schema_service_type,
                'url' => $lp4_canonical,
                'description' => $lp4_schema_desc,
                'areaServed' => 'RU',
                'dateModified' => isset($lp4['page_updated_iso']) ? $lp4['page_updated_iso'] : '2026-12-25',
                'provider' => array('@id' => $lp4_canonical . '#organization'),
                'offers' => $lp4_schema_offers,
            ),
            array(
                '@type' => array('LegalService', 'Organization'),
                '@id' => $lp4_canonical . '#organization',
                'name' => 'LIREATE',
                'url' => $lp4_site_base . '/',
                'telephone' => '+7-960-048-49-57',
                'sameAs' => array($lp4_telegram, $lp4_whatsapp, $lp4_max),
            ),
            array(
                '@type' => 'FAQPage',
                'mainEntity' => $lp4_faq_entities,
            ),
        ),
    );
    $_lp4_breadcrumb_lib = dirname(__DIR__, 2) . '/services/_shared/lireate-service-nav-links.php';
    if (is_file($_lp4_breadcrumb_lib)) {
        require_once $_lp4_breadcrumb_lib;
        if (function_exists('lireate_breadcrumb_schema_items')) {
            $lp4_schema_graph['@graph'][] = array(
                '@type' => 'BreadcrumbList',
                'itemListElement' => lireate_breadcrumb_schema_items($lp4_site_base, $lp4_schema_service_name, $lp4_canonical),
            );
        }
    }
?>
<script type="application/ld+json"><?php echo json_encode($lp4_schema_graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
<?php endif; ?>
<script defer src="/template/js/lireate-patent-light-v4.js?v=<?php echo lp4_h($lp4_version); ?>"></script>
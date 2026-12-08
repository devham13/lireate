<?php
/**
 * Блок «Наши кейсы» для главной lireate.com (данные vk-cases.json).
 */
$lcom_vk_cases = array();
$lcom_vk_data_php = __DIR__ . '/data/vk-cases-data.php';
if (is_file($lcom_vk_data_php)) {
    include $lcom_vk_data_php;
    if (isset($lcom_vk_cases_data) && is_array($lcom_vk_cases_data)) {
        $lcom_vk_cases = $lcom_vk_cases_data;
    }
}

$lcom_vk_featured_facts = array(
    'https://vk.com/wall-134889129_4187' => array(
        array('label' => 'Задача', 'text' => 'Зарегистрировать словесное обозначение «UMNYE SKAZKI / УМНЫЕ СКАЗКИ» в 9, 16, 35 и 41 классах МКТУ.'),
        array('label' => 'Сложность', 'text' => 'Роспатент дважды вынес отказ по заявке (по публикации в группе LIREATE).'),
        array('label' => 'Действия', 'text' => 'Детали переписки в посте не раскрыты — в ВК описан исход после отказов.'),
        array('label' => 'Результат', 'text' => 'Бренд зарегистрирован (UMNYE SKAZKI / УМНЫЕ СКАЗКИ).'),
    ),
    'https://vk.com/wall-134889129_4134' => array(
        array('label' => 'Задача', 'text' => 'Зарегистрировать слоган «Лучше себя, а не лучше кого-то» для бренда одежды «Своя культура».'),
        array('label' => 'Сложность', 'text' => 'Шестая регистрация товарного знака для владельца бренда «Своя культура».'),
        array('label' => 'Действия', 'text' => 'В посте указана регистрация нового слогана — без отдельного перечня этапов.'),
        array('label' => 'Результат', 'text' => 'Новый слоган известного бренда одежды зарегистрирован.'),
    ),
);

$lcom_vk_renderable = array();
foreach ($lcom_vk_cases as $lcom_vk_row) {
    if (is_array($lcom_vk_row) && !empty($lcom_vk_row['title'])) {
        $lcom_vk_renderable[] = $lcom_vk_row;
    }
}
if (empty($lcom_vk_renderable)) {
    return;
}

$lcom_vk_featured = array();
$lcom_vk_other = array();
foreach ($lcom_vk_renderable as $lcom_vk_row) {
    $lcom_vk_url = isset($lcom_vk_row['url']) ? $lcom_vk_row['url'] : '';
    if ($lcom_vk_url !== '' && isset($lcom_vk_featured_facts[$lcom_vk_url])) {
        $lcom_vk_featured[] = $lcom_vk_row;
    } else {
        $lcom_vk_other[] = $lcom_vk_row;
    }
}
?>
<link rel="stylesheet" href="pages/main/css/lcom-cases.css?v=20261208-pr05">
<section id="lcom-cases" class="section lcom-vk-cases" aria-labelledby="lcom-vk-cases-title">
    <div class="content content-padding">
        <p class="lcom-vk-cases-kicker">Практика</p>
        <h2 class="section-title" id="lcom-vk-cases-title">Наши <span>кейсы</span></h2>
        <div class="title-bb"></div>
        <p class="p lcom-vk-cases-lead">Реальные ситуации из группы LIREATE ВКонтакте — без выдуманных цифр и имён. Две истории ниже разобраны по шагам; остальные — в той же ленте.</p>
<?php if (!empty($lcom_vk_featured)) : ?>
        <p class="lcom-vk-cases-featured-head">Подтверждённые кейсы с подробностями</p>
        <div class="lcom-vk-cases-featured-list">
<?php foreach ($lcom_vk_featured as $lcom_vk_case) :
    $lcom_vk_img = isset($lcom_vk_case['image']) ? $lcom_vk_case['image'] : '';
    $lcom_vk_dt = isset($lcom_vk_case['datetime']) ? $lcom_vk_case['datetime'] : '';
    $lcom_vk_date_label = isset($lcom_vk_case['date_label']) ? $lcom_vk_case['date_label'] : $lcom_vk_dt;
    $lcom_vk_title = $lcom_vk_case['title'];
    $lcom_vk_url = isset($lcom_vk_case['url']) ? $lcom_vk_case['url'] : '';
    $lcom_vk_facts = isset($lcom_vk_featured_facts[$lcom_vk_url]) ? $lcom_vk_featured_facts[$lcom_vk_url] : array();
    ?>
            <article class="lcom-vk-case-card lcom-vk-case-card--featured">
                <div class="lcom-vk-case-featured-inner">
                    <div class="lcom-vk-case-body">
<?php if ($lcom_vk_dt !== '') : ?>
                        <time class="lcom-vk-case-date" datetime="<?php echo htmlspecialchars($lcom_vk_dt, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($lcom_vk_date_label, ENT_QUOTES, 'UTF-8'); ?></time>
<?php endif; ?>
                        <h3 class="lcom-vk-case-title"><?php echo htmlspecialchars($lcom_vk_title, ENT_QUOTES, 'UTF-8'); ?></h3>
<?php if (!empty($lcom_vk_facts)) : ?>
                        <dl class="lcom-vk-case-facts">
<?php foreach ($lcom_vk_facts as $lcom_vk_fact) : ?>
                            <div class="lcom-vk-case-fact-row">
                                <dt><?php echo htmlspecialchars($lcom_vk_fact['label'], ENT_QUOTES, 'UTF-8'); ?></dt>
                                <dd><?php echo htmlspecialchars($lcom_vk_fact['text'], ENT_QUOTES, 'UTF-8'); ?></dd>
                            </div>
<?php endforeach; ?>
                        </dl>
<?php endif; ?>
<?php if ($lcom_vk_url !== '') : ?>
                        <a class="lcom-vk-case-link" href="<?php echo htmlspecialchars($lcom_vk_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">Подробнее в ВК</a>
<?php endif; ?>
                    </div>
<?php if ($lcom_vk_img !== '') : ?>
                    <div class="lcom-vk-case-thumb">
                        <img class="lcom-vk-case-img" src="<?php echo htmlspecialchars($lcom_vk_img, ENT_QUOTES, 'UTF-8'); ?>" alt="" width="160" height="90" decoding="async">
                    </div>
<?php endif; ?>
                </div>
            </article>
<?php endforeach; ?>
        </div>
<?php endif; ?>
        <div class="lcom-vk-cases-grid">
<?php foreach ($lcom_vk_other as $lcom_vk_case) :
    $lcom_vk_img = isset($lcom_vk_case['image']) ? $lcom_vk_case['image'] : '';
    $lcom_vk_dt = isset($lcom_vk_case['datetime']) ? $lcom_vk_case['datetime'] : '';
    $lcom_vk_date_label = isset($lcom_vk_case['date_label']) ? $lcom_vk_case['date_label'] : $lcom_vk_dt;
    $lcom_vk_title = $lcom_vk_case['title'];
    $lcom_vk_text = isset($lcom_vk_case['text']) ? $lcom_vk_case['text'] : '';
    $lcom_vk_url = isset($lcom_vk_case['url']) ? $lcom_vk_case['url'] : '';
    ?>
            <article class="lcom-vk-case-card<?php echo ($lcom_vk_img !== '') ? '' : ' lcom-vk-case-card--no-media'; ?>">
<?php if ($lcom_vk_img !== '') : ?>
                <div class="lcom-vk-case-media">
                    <img class="lcom-vk-case-img" src="<?php echo htmlspecialchars($lcom_vk_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($lcom_vk_title, ENT_QUOTES, 'UTF-8'); ?>" width="400" height="225" decoding="async">
                </div>
<?php endif; ?>
                <div class="lcom-vk-case-body">
<?php if ($lcom_vk_dt !== '') : ?>
                    <time class="lcom-vk-case-date" datetime="<?php echo htmlspecialchars($lcom_vk_dt, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($lcom_vk_date_label, ENT_QUOTES, 'UTF-8'); ?></time>
<?php endif; ?>
                    <h3 class="lcom-vk-case-title"><?php echo htmlspecialchars($lcom_vk_title, ENT_QUOTES, 'UTF-8'); ?></h3>
<?php if ($lcom_vk_text !== '') : ?>
                    <p class="lcom-vk-case-text"><?php echo htmlspecialchars($lcom_vk_text, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>
<?php if ($lcom_vk_url !== '') : ?>
                    <a class="lcom-vk-case-link" href="<?php echo htmlspecialchars($lcom_vk_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">Подробнее в ВК</a>
<?php endif; ?>
                </div>
            </article>
<?php endforeach; ?>
        </div>
        <div class="lcom-vk-cases-footer">
            <a class="lcom-vk-cases-all" href="https://vk.com/lireate" target="_blank" rel="noopener noreferrer">Все кейсы</a>
        </div>
    </div>
</section>
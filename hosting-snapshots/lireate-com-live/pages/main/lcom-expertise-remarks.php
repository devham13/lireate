<?php
/**
 * Блок «Если экспертиза направит замечания» (текст с услуги registraciya_tovarnogo_znaka).
 */
$lcom_expertise_refusal_host = implode('', array('l', 'i', 'r', 'e', 'a', 't', 'e', '.', 'r', 'u'));
$lcom_expertise_refusal_url = 'https://' . $lcom_expertise_refusal_host . '/registraciya_tovarnogo_znaka#refusal-1493';
?>
<link rel="stylesheet" href="pages/main/css/lcom-expertise-remarks.css?v=20261208-pr06">
<section id="lcom-expertise-remarks" class="section lcom-expertise-remarks" aria-labelledby="lcom-expertise-remarks-title">
    <div class="content content-padding">
        <p class="lcom-expertise-kicker">Экспертиза</p>
        <h2 class="section-title" id="lcom-expertise-remarks-title">Если <span>экспертиза</span> направит замечания</h2>
        <div class="title-bb"></div>
        <p class="p lcom-expertise-lead">Изучим документы Роспатента, объясним доводы экспертизы и предложим варианты: ответ в рамках сопровождения «под ключ», уточнение перечня, дополнение материалов. Решение о стратегии принимаете вы.</p>
        <p class="p lcom-expertise-split"><strong>В сопровождении по договору</strong> — подготовка ответов на запросы и уведомления в согласованном объёме работ. <strong>Отдельная услуга</strong> — возражение заявителя на отказ (ст. 1500 ГК РФ), переподача или работа по уже завершённой заявке; условия фиксируются отдельным договором. Отказ не всегда можно преодолеть.</p>
        <div class="lcom-expertise-cta">
            <button type="button" class="button-2 js-open-appearForm" data-service="Обсудить ситуацию (замечания экспертизы Роспатента)">Обсудить ситуацию</button>
            <a class="lcom-expertise-cta-link" href="<?php echo htmlspecialchars($lcom_expertise_refusal_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">Отказ и возражения</a>
        </div>
    </div>
</section>
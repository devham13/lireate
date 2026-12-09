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
        <p class="lcom-expertise-kicker">Examination</p>
        <h2 class="section-title" id="lcom-expertise-remarks-title">If <span>examination</span> issues remarks</h2>
        <div class="title-bb"></div>
        <p class="p lcom-expertise-lead">We review Rospatent documents, explain the examiner’s arguments, and outline options: a response under your turnkey contract, amending the goods list, or supplying further materials. You choose the strategy.</p>
        <p class="p lcom-expertise-split"><strong>Under your service agreement</strong>—we draft replies to Rospatent requests within the agreed scope. <strong>As a separate service</strong>—applicant’s objection to refusal (Civil Code art. 1500), re-filing, or work on a closed application; terms are set in a separate contract. Not every refusal can be overcome.</p>
        <div class="lcom-expertise-cta">
            <button type="button" class="button-2 js-open-appearForm" data-service="Discuss Rospatent examination remarks">Discuss your case</button>
            <a class="lcom-expertise-cta-link" href="<?php echo htmlspecialchars($lcom_expertise_refusal_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">Refusal and objections</a>
        </div>
    </div>
</section>
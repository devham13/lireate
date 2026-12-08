<?php
/**
 * Блок «Из чего складывается стоимость» (текст с услуги registraciya_tovarnogo_znaka).
 */
$lcom_ru_host = implode('', array('l', 'i', 'r', 'e', 'a', 't', 'e', '.', 'r', 'u'));
$lcom_pricing_detail_url = 'https://' . $lcom_ru_host . '/registraciya_tovarnogo_znaka#pricing';
$lcom_pricing_guarantee_url = 'https://' . $lcom_ru_host . '/registraciya_tovarnogo_znaka_s_oplatoy_za_rezultat/';
?>
<link rel="stylesheet" href="pages/main/css/lcom-pricing-brief.css?v=20261208-pr07">
<section id="lcom-pricing-brief" class="section lcom-pricing-brief" aria-labelledby="lcom-pricing-brief-title">
    <div class="content content-padding">
        <p class="lcom-pricing-kicker">Стоимость</p>
        <h2 class="section-title" id="lcom-pricing-brief-title">Из чего складывается <span>стоимость</span></h2>
        <div class="title-bb"></div>
        <p class="p lcom-pricing-lead">Для одного класса МКТУ, до 10 позиций и электронного свидетельства (таблица Роспатента, публикация 03.10.2025: <a href="https://rospatent.gov.ru/ru/activities/dues/table" target="_blank" rel="noopener noreferrer">rospatent.gov.ru</a>). Госпошлины и вознаграждение LIREATE — разные строки сметы.</p>

        <div class="lcom-pricing-steps" aria-label="Схема расходов по этапам">
            <div class="lcom-pricing-step">
                <p class="lcom-pricing-step-amount"><strong>17&nbsp;000&nbsp;₽</strong></p>
                <p class="lcom-pricing-step-desc">При подаче: п.&nbsp;2.1 — 4&nbsp;000&nbsp;₽ (регистрация заявки и формальная экспертиза) и п.&nbsp;2.4 — 13&nbsp;000&nbsp;₽ (экспертиза по существу), один класс, до 10 позиций</p>
            </div>
            <div class="lcom-pricing-step">
                <p class="lcom-pricing-step-amount"><strong>18&nbsp;000&nbsp;₽</strong></p>
                <p class="lcom-pricing-step-desc">После положительного решения: п.&nbsp;2.11 — регистрация знака и электронное свидетельство</p>
            </div>
            <div class="lcom-pricing-step lcom-pricing-step--work">
                <p class="lcom-pricing-step-amount"><strong>Работа LIREATE</strong></p>
                <p class="lcom-pricing-step-desc">Состав и вознаграждение — по договору после брифа: проверка, МКТУ, подача, переписка с экспертизой (объём фиксируется в договоре)</p>
            </div>
        </div>

        <p class="p lcom-pricing-factors"><strong>От чего растёт сумма:</strong> число классов МКТУ, позиции свыше 10 в классе, вариант обозначения (словесное, изобразительное, комбинированное) и объём сопровождения. Сверка с официальным источником — <a href="https://new.fips.ru/podacha-zayavki/kalkulyator-poshlin/" target="_blank" rel="noopener noreferrer">калькулятор ФИПС</a>.</p>

        <h3 class="lcom-pricing-table-title">Таблица-ориентир</h3>
        <div class="lcom-pricing-table-wrap">
            <table class="lcom-pricing-table">
                <thead>
                    <tr>
                        <th scope="col">Статья</th>
                        <th scope="col">Сумма и момент оплаты</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Подача и экспертиза</td>
                        <td>17&nbsp;000&nbsp;₽ на первом этапе <span class="lcom-pricing-table-note">(п.&nbsp;2.1 — 4&nbsp;000&nbsp;₽ + п.&nbsp;2.4 — 13&nbsp;000&nbsp;₽)</span></td>
                    </tr>
                    <tr>
                        <td>Регистрация и электронное свидетельство</td>
                        <td>18&nbsp;000&nbsp;₽ после положительного решения <span class="lcom-pricing-table-note">(п.&nbsp;2.11)</span></td>
                    </tr>
                    <tr>
                        <td>Работа LIREATE</td>
                        <td>Рассчитываем отдельно после уточнения задачи</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p class="p lcom-pricing-total">Госпошлины за полный базовый цикл составят <strong>35&nbsp;000&nbsp;₽</strong>. <a href="<?php echo htmlspecialchars($lcom_pricing_detail_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">Подробная разбивка и допклассы</a>. <a href="<?php echo htmlspecialchars($lcom_pricing_guarantee_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">Регистрация товарного знака с финансовой гарантией</a> — отдельная страница.</p>
        <button type="button" class="button-2 js-open-appearForm lcom-pricing-cta" data-service="Получить расчёт по моему знаку (госпошлины и сопровождение)">Получить расчёт по моему знаку</button>
    </div>
</section>
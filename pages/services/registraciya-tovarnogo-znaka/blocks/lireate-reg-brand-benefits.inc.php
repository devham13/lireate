<?php
/**
 * Блок «Что даст регистрация вашему бренду» — вкладки без обязательного JS (radio + CSS).
 */
?>
<section class="lx-section lx-pilot-reveal lx-reg-brand" id="brand-benefits" aria-labelledby="lx-reg-brand-title">
  <span class="lx-section-label">Зачем регистрировать</span>
  <h2 id="lx-reg-brand-title">Что даст регистрация вашему бренду</h2>
  <p class="lx-reg-brand-lead">Три типичные ситуации — выберите близкую. Решение о регистрации принимает Роспатент; свидетельство помогает подтвердить права, но не гарантирует отсутствие споров или блокировок на площадках.</p>

  <div class="lx-reg-brand-switcher" data-lx-reg-brand-tabs>
    <input class="lx-reg-brand-input" type="radio" name="lx-reg-brand-tab" id="lx-reg-brand-tab-mp" checked>
    <input class="lx-reg-brand-input" type="radio" name="lx-reg-brand-tab" id="lx-reg-brand-tab-product">
    <input class="lx-reg-brand-input" type="radio" name="lx-reg-brand-tab" id="lx-reg-brand-tab-franchise">

    <div class="lx-reg-brand-tablist" role="tablist" aria-label="Ситуация бизнеса">
      <label class="lx-reg-brand-tab" for="lx-reg-brand-tab-mp" id="lx-reg-brand-tab-mp-label" role="tab" aria-controls="lx-reg-brand-panel-mp" data-lx-reg-brand-tab="mp">
        <span class="lx-reg-brand-tab-title">Маркетплейсы</span>
      </label>
      <label class="lx-reg-brand-tab" for="lx-reg-brand-tab-product" id="lx-reg-brand-tab-product-label" role="tab" aria-controls="lx-reg-brand-panel-product" data-lx-reg-brand-tab="product">
        <span class="lx-reg-brand-tab-title">Свой продукт</span>
      </label>
      <label class="lx-reg-brand-tab" for="lx-reg-brand-tab-franchise" id="lx-reg-brand-tab-franchise-label" role="tab" aria-controls="lx-reg-brand-panel-franchise" data-lx-reg-brand-tab="franchise">
        <span class="lx-reg-brand-tab-title">Франшиза</span>
      </label>
    </div>

    <div class="lx-reg-brand-panels">
      <article class="lx-reg-brand-panel lx-glass" id="lx-reg-brand-panel-mp" role="tabpanel" aria-labelledby="lx-reg-brand-tab-mp-label" data-lx-reg-brand-panel="mp">
        <h3 class="lx-reg-brand-panel-title">Подтвердите права на свой бренд</h3>
        <p>Свидетельство Роспатента помогает подтвердить права на зарегистрированный знак при работе с маркетплейсами и партнёрами. Условия каждой площадки и пакет документов могут различаться — мы не обещаем автоматическое открытие витрины без проверки площадкой.</p>
        <p class="lx-reg-brand-note">До решения Роспатента действует заявка, а не свидетельство. Если важен запуск на площадке, обсудите сроки на брифе.</p>
        <a class="lx-btn lx-btn-primary" href="#contact" data-lx-tz-form-open="brand_mp">Обсудить мою ситуацию</a>
      </article>

      <article class="lx-reg-brand-panel lx-glass" id="lx-reg-brand-panel-product" role="tabpanel" aria-labelledby="lx-reg-brand-tab-product-label" data-lx-reg-brand-panel="product">
        <h3 class="lx-reg-brand-panel-title">Название и логотип — разные варианты охраны</h3>
        <p>Словесное обозначение, изобразительный знак и комбинированный вариант регистрируются по-разному. Выбор зависит от того, как бренд встречается на упаковке, в рекламе и на сайте. Если название и логотип используются порознь, иногда имеет смысл подать две заявки — решаем на этапе проверки, до уплаты пошлин.</p>
        <p class="lx-reg-brand-note">Регистрация не заменяет договор с производителем или дизайнером: авторские права на отдельные элементы оформляются иначе.</p>
        <a class="lx-btn lx-btn-primary" href="#contact" data-lx-tz-form-open="brand_product">Обсудить мою ситуацию</a>
      </article>

      <article class="lx-reg-brand-panel lx-glass" id="lx-reg-brand-panel-franchise" role="tabpanel" aria-labelledby="lx-reg-brand-tab-franchise-label" data-lx-reg-brand-panel="franchise">
        <h3 class="lx-reg-brand-panel-title">Знак в отношениях с партнёрами</h3>
        <p>Зарегистрированный знак можно использовать в договорах с партнёрами, дистрибьюторами и франчайзи как зафиксированное обозначение. Юридические условия передачи прав, лицензии и франшизы согласуются отдельно — свидетельство само по себе не заменяет договор.</p>
        <p class="lx-reg-brand-note">Мы помогаем подобрать классы МКТУ под реальную модель, но не обещаем защиту от копирования без активного контроля и соблюдения договорных условий.</p>
        <a class="lx-btn lx-btn-primary" href="#contact" data-lx-tz-form-open="brand_franchise">Обсудить мою ситуацию</a>
      </article>
    </div>
  </div>

  <p class="lx-reg-brand-more"><a href="#when">Подробнее о типичных ситуациях</a> — в разделе «Когда нужна услуга».</p>
</section>
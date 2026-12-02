<?php
/**
 * Блок «Что даст регистрация вашему бренду» — вкладки без обязательного JS (radio + CSS).
 */
?>
<?php
$lx_reg_brand_layout = isset($lx_reg_layout_v) ? $lx_reg_layout_v : 'a';
$lx_reg_brand_vcde = ($lx_reg_brand_layout === 'c' || $lx_reg_brand_layout === 'd' || $lx_reg_brand_layout === 'e');
?>
<section class="lx-section lx-reg-brand lx-reg-reveal-block<?php echo $lx_reg_brand_vcde ? ' lx-reg-brand--v' . htmlspecialchars($lx_reg_brand_layout, ENT_QUOTES, 'UTF-8') : ''; ?>" id="brand-benefits" aria-labelledby="lx-reg-brand-title" data-lx-reg-reveal>
  <div class="lx-reg-v6-shell">
  <?php $lx_reg_v6_block = 'brand-benefits'; include __DIR__ . '/lireate-reg-v6-visual.inc.php'; ?>
  <div class="lx-reg-v6-main">
  <span class="lx-section-label">Зачем регистрировать</span>
  <h2 id="lx-reg-brand-title">Что даст <span class="lx-h2-accent">регистрация</span> вашему бренду</h2>
  <p class="lx-reg-brand-lead">Три типичные ситуации — выберите близкую. Решение о регистрации принимает Роспатент; свидетельство помогает подтвердить права, но не гарантирует отсутствие споров или блокировок на площадках.</p>
<?php if ($lx_reg_brand_layout === 'e') {
    include __DIR__ . '/lireate-reg-e-journey.inc.php';
} ?>

  <div class="lx-reg-brand-stage<?php echo $lx_reg_brand_vcde ? ' lx-reg-brand-stage--' . htmlspecialchars($lx_reg_brand_layout, ENT_QUOTES, 'UTF-8') : ''; ?>">
    <span class="lx-reg-brand-watermark" aria-hidden="true">®</span>
  <div class="lx-reg-brand-switcher" data-lx-reg-brand-tabs>
    <input class="lx-reg-brand-input" type="radio" name="lx-reg-brand-tab" id="lx-reg-brand-tab-mp" checked>
    <input class="lx-reg-brand-input" type="radio" name="lx-reg-brand-tab" id="lx-reg-brand-tab-product">
    <input class="lx-reg-brand-input" type="radio" name="lx-reg-brand-tab" id="lx-reg-brand-tab-franchise">

    <div class="lx-reg-brand-tablist" role="tablist" aria-label="Ситуация бизнеса">
      <span class="lx-reg-brand-tab-indicator" aria-hidden="true" data-lx-reg-tab-indicator></span>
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
      <article class="lx-reg-brand-panel<?php echo $lx_reg_brand_layout === 'd' ? ' lx-reg-d-card' : ''; ?>" id="lx-reg-brand-panel-mp" role="tabpanel" aria-labelledby="lx-reg-brand-tab-mp-label" data-lx-reg-brand-panel="mp"<?php echo $lx_reg_brand_layout === 'd' ? ' data-lx-reg-d-card' : ''; ?>>
        <?php if ($lx_reg_brand_layout === 'd') : ?>
        <button type="button" class="lx-reg-d-card-head" data-lx-reg-d-toggle aria-expanded="false" aria-controls="lx-reg-d-body-mp">
          <span class="lx-reg-d-card-eyebrow">Ситуация</span>
          <span class="lx-reg-d-card-title">Маркетплейсы</span>
        </button>
        <div class="lx-reg-d-card-body" id="lx-reg-d-body-mp" hidden>
        <div class="lx-reg-d-card-layout">
        <?php
            $lx_story_key = 'mp';
            include __DIR__ . '/lireate-reg-d-story-cover.inc.php';
        ?>
        <div class="lx-reg-brand-panel-layout lx-reg-d-panel-stack">
        <?php else : ?>
        <div class="lx-reg-brand-panel-layout">
        <?php endif; ?>
          <div class="lx-reg-brand-panel-main">
        <h3 class="lx-reg-brand-panel-title">Подтвердите права на бренд для площадок и партнёров</h3>
        <p>Площадки, дистрибьюторы и крупные покупатели всё чаще просят подтвердить права на бренд. Сам по себе документ о подаче заявки и свидетельство — разные вещи: свидетельство выдаётся только после положительного решения Роспатента.</p>
        <p>Свидетельство помогает при работе с маркетплейсами и в переговорах с партнёрами, но условия каждой площадки и пакет документов могут различаться — регистрация в реестре не заменяет правила конкретного маркетплейса. Мы не обещаем «справку за сутки» или срок, которого нет в регламенте.</p>
        <p class="lx-reg-brand-note">Если горит запуск на площадке, расскажите об этом на старте — подскажем, какие документы реально получить до решения Роспатента, а какие нет.</p>
        <a class="lx-btn lx-btn-primary" href="#contact" data-lx-tz-form-open="brand_mp">Обсудить мою ситуацию</a>
          </div>
          <aside class="lx-reg-brand-panel-aside" aria-label="Кратко по вкладке">
            <p class="lx-reg-brand-aside-mark" aria-hidden="true">®</p>
            <ul class="lx-reg-brand-aside-list">
              <li>Свидетельство выдаётся только после положительного решения Роспатента.</li>
              <li>Регистрация в реестре не заменяет правила конкретного маркетплейса.</li>
              <li>Подскажем, какие документы реально получить до решения Роспатента, а какие нет.</li>
            </ul>
          </aside>
        </div>
        <?php if ($lx_reg_brand_layout === 'd') : ?></div></div></div><?php endif; ?>
      </article>

      <article class="lx-reg-brand-panel<?php echo $lx_reg_brand_layout === 'd' ? ' lx-reg-d-card' : ''; ?>" id="lx-reg-brand-panel-product" role="tabpanel" aria-labelledby="lx-reg-brand-tab-product-label" data-lx-reg-brand-panel="product"<?php echo $lx_reg_brand_layout === 'd' ? ' data-lx-reg-d-card' : ''; ?>>
        <?php if ($lx_reg_brand_layout === 'd') : ?>
        <button type="button" class="lx-reg-d-card-head" data-lx-reg-d-toggle aria-expanded="false" aria-controls="lx-reg-d-body-product">
          <span class="lx-reg-d-card-eyebrow">Ситуация</span>
          <span class="lx-reg-d-card-title">Свой продукт</span>
        </button>
        <div class="lx-reg-d-card-body" id="lx-reg-d-body-product" hidden>
        <div class="lx-reg-d-card-layout">
        <?php
            $lx_story_key = 'product';
            include __DIR__ . '/lireate-reg-d-story-cover.inc.php';
        ?>
        <div class="lx-reg-brand-panel-layout lx-reg-d-panel-stack">
        <?php else : ?>
        <div class="lx-reg-brand-panel-layout">
        <?php endif; ?>
          <div class="lx-reg-brand-panel-main">
        <h3 class="lx-reg-brand-panel-title">Логотип и название перед выходом на рынок</h3>
        <p>Чаще всего к нам приходят до запуска: готов логотип, выбрано название, есть сайт или макет упаковки. Регистрируют словесное обозначение, изображение или комбинированный знак — выбор зависит от того, как бренд будет встречаться покупателю.</p>
        <p>Если название и логотип используются порознь, иногда имеет смысл подавать две заявки. Это решение принимается на этапе проверки, до уплаты пошлин. При расширении линейки или ребрендинге охрана ограничена классами МКТУ в заявке (ст. 1492 ГК РФ): новая категория товаров — повод проверить, закрывает ли её действующий знак, или нужна дополнительная заявка либо класс.</p>
        <p class="lx-reg-brand-note">Новое обозначение при ребрендинге — отдельная заявка со своей проверкой; мы не обещаем регистрацию без экспертизы Роспатента.</p>
        <a class="lx-btn lx-btn-primary" href="#contact" data-lx-tz-form-open="brand_product">Обсудить мою ситуацию</a>
          </div>
          <aside class="lx-reg-brand-panel-aside" aria-label="Кратко по вкладке">
            <p class="lx-reg-brand-aside-mark" aria-hidden="true">®</p>
            <ul class="lx-reg-brand-aside-list">
              <li>Словесное, изобразительное или комбинированное обозначение — выбор зависит от того, как бренд встречается покупателю.</li>
              <li>Решение о двух заявках — на этапе проверки, до уплаты пошлин.</li>
              <li>Охрана ограничена классами МКТУ в заявке (ст. 1492 ГК РФ).</li>
            </ul>
          </aside>
        </div>
        <?php if ($lx_reg_brand_layout === 'd') : ?></div></div></div><?php endif; ?>
      </article>

      <article class="lx-reg-brand-panel<?php echo $lx_reg_brand_layout === 'd' ? ' lx-reg-d-card' : ''; ?>" id="lx-reg-brand-panel-franchise" role="tabpanel" aria-labelledby="lx-reg-brand-tab-franchise-label" data-lx-reg-brand-panel="franchise"<?php echo $lx_reg_brand_layout === 'd' ? ' data-lx-reg-d-card' : ''; ?>>
        <?php if ($lx_reg_brand_layout === 'd') : ?>
        <button type="button" class="lx-reg-d-card-head" data-lx-reg-d-toggle aria-expanded="false" aria-controls="lx-reg-d-body-franchise">
          <span class="lx-reg-d-card-eyebrow">Ситуация</span>
          <span class="lx-reg-d-card-title">Франшиза</span>
        </button>
        <div class="lx-reg-d-card-body" id="lx-reg-d-body-franchise" hidden>
        <div class="lx-reg-d-card-layout">
        <?php
            $lx_story_key = 'franchise';
            include __DIR__ . '/lireate-reg-d-story-cover.inc.php';
        ?>
        <div class="lx-reg-brand-panel-layout lx-reg-d-panel-stack">
        <?php else : ?>
        <div class="lx-reg-brand-panel-layout">
        <?php endif; ?>
          <div class="lx-reg-brand-panel-main">
        <h3 class="lx-reg-brand-panel-title">Знак в договорах с партнёрами и франчайзи</h3>
        <p>Зарегистрированный знак фиксирует, какое обозначение вы защищаете, и помогает прописать его в договорах с дистрибьюторами, франчайзи и другими партнёрами. Свидетельство само по себе не заменяет договор о франшизе, лицензии или дистрибуции — юридические условия передачи прав согласуются отдельно.</p>
        <p>На брифе подбираем классы МКТУ под реальную модель: что продаёте сейчас, что планируете передать партнёрам, как бренд будет использоваться на площадках и в рекламе. Это снижает риск «дыр» в охране, но не гарантирует отсутствия споров без контроля и соблюдения договорных условий.</p>
        <p class="lx-reg-brand-note">Подтверждение прав для контрагентов — см. также вкладку «Маркетплейсы»: площадки и партнёры часто запрашивают один и тот же пакет документов, но по разным регламентам.</p>
        <a class="lx-btn lx-btn-primary" href="#contact" data-lx-tz-form-open="brand_franchise">Обсудить мою ситуацию</a>
          </div>
          <aside class="lx-reg-brand-panel-aside" aria-label="Кратко по вкладке">
            <p class="lx-reg-brand-aside-mark" aria-hidden="true">®</p>
            <ul class="lx-reg-brand-aside-list">
              <li>Свидетельство само по себе не заменяет договор о франшизе, лицензии или дистрибуции.</li>
              <li>Подбираем классы МКТУ под реальную модель на брифе.</li>
              <li>Не гарантирует отсутствия споров без контроля и соблюдения договорных условий.</li>
            </ul>
          </aside>
        </div>
        <?php if ($lx_reg_brand_layout === 'd') : ?></div></div></div><?php endif; ?>
      </article>
    </div>
  </div>
  </div>
  </div>
  </div>
</section>
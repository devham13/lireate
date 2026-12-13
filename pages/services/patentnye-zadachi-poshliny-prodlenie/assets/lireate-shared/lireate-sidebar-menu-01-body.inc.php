<?php
/** Shared menu-01 navigation markup (CMS + sitewide V7 fragment). PHP 5.6+. */
?>
    <nav id="leftSideNav" class="lr-menu01-nav" aria-label="Разделы">
      <div class="lr-menu01-scroll">
        <div class="leftSideTitle lr-menu01-section-title">Направления</div>

        <div class="leftSideNaviButton js-question lr-menu01-row" data-lr-menu-group="tz">
          <span class="lr-menu01-row-main">
            <span class="lr-menu01-ico lr-menu01-ico--tz" aria-hidden="true"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><circle class="lr-ico-ring" cx="12" cy="12" r="9" fill="none"/><path class="lr-ico-mark" d="M10.5 8h2.75c1.45 0 2.45.95 2.45 2.15c0 1-.65 1.75-1.65 1.95l1.95 3.4H13.2l-1.65-2.95h-1.05V8z"/></svg></span>
            <span class="lr-menu01-label">Товарные знаки</span>
          </span>
          <div class="leftSideArrow" aria-hidden="true"></div>
        </div>
        <div class="js-answer lr-menu01-sub" hidden>
          <a href="/findtz/" class="leftSideNaviInSection">Проверка</a>
          <a href="/registraciya_tovarnogo_znaka/" class="leftSideNaviInSection">Регистрация</a><!-- lireate-menu:prodlenie-tovarnogo-znaka -->
          <a href="/prodlenie_tovarnogo_znaka/" class="leftSideNaviInSection">Продление</a>
        </div>

        <div class="leftSideNaviButton js-question lr-menu01-row" data-lr-menu-group="patent">
          <span class="lr-menu01-row-main">
            <span class="lr-menu01-ico" aria-hidden="true"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M9 18h6"/><path d="M10 22h4"/><path d="M12 2a6.8 6.8 0 0 0-4 12.2V17h8v-2.8A6.8 6.8 0 0 0 12 2z"/></svg></span>
            <span class="lr-menu01-label">Патенты</span>
          </span>
          <div class="leftSideArrow" aria-hidden="true"></div>
        </div>
        <div class="js-answer lr-menu01-sub" hidden>
          <a href="/patent" class="leftSideNaviInSection">Изобретения</a>
          <a href="/patent_prom_obr" class="leftSideNaviInSection">Промышленные образцы</a>
        </div>

        <a href="/zashchita_avtorskih_prav/" class="leftSideNaviButton lr-menu01-row lr-menu01-link">
          <span class="lr-menu01-row-main">
            <span class="lr-menu01-ico" aria-hidden="true"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="9"/><path d="M14.65 9.5a3.35 3.35 0 1 0 0 5"/></svg></span>
            <span class="lr-menu01-label">Авторское право</span>
          </span>
        </a>
        <a href="/registraciya_programm_evm/" class="leftSideNaviButton lr-menu01-row lr-menu01-link">
          <span class="lr-menu01-row-main">
            <span class="lr-menu01-ico" aria-hidden="true"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg></span>
            <span class="lr-menu01-label">Программы для ЭВМ</span>
          </span>
        </a>
        <a href="/dogovory/" class="leftSideNaviButton lr-menu01-row lr-menu01-link">
          <span class="lr-menu01-row-main">
            <span class="lr-menu01-ico" aria-hidden="true"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><path d="m11.8 13.2 1.7 1.7 3.6-3.6"/><path d="m15.6 12.4 2.9-2.9"/></svg></span>
            <span class="lr-menu01-label">Договоры</span>
          </span>
        </a>

        <div class="bottomLine lr-menu01-divider"></div>
        <div class="leftSideTitle lr-menu01-section-title">Бюро</div>

        <a href="/portfolio" class="leftSideNaviButton lr-menu01-row lr-menu01-link">
          <span class="lr-menu01-row-main">
            <span class="lr-menu01-ico lr-menu01-ico--sm" aria-hidden="true"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg></span>
            <span class="lr-menu01-label">Портфолио</span>
          </span>
        </a>
        <a href="/reviews" class="leftSideNaviButton lr-menu01-row lr-menu01-link">
          <span class="lr-menu01-row-main">
            <span class="lr-menu01-ico lr-menu01-ico--sm" aria-hidden="true"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="5" width="18" height="12" rx="3" fill="none"/><polygon class="lr-ico-play" points="10.5 8.5 15.5 12 10.5 15.5" fill="none"/></svg></span>
            <span class="lr-menu01-label">Видеоотзывы</span>
          </span>
        </a>

        <div class="leftSideNaviButton js-question lr-menu01-row" data-lr-menu-group="about">
          <span class="lr-menu01-row-main">
            <span class="lr-menu01-ico lr-menu01-ico--sm" aria-hidden="true"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
            <span class="lr-menu01-label">О компании</span>
          </span>
          <div class="leftSideArrow" aria-hidden="true"></div>
        </div>
        <div class="js-answer lr-menu01-sub" hidden>
          <a href="/o_kompanii" class="leftSideNaviInSection">О „Лирейт"</a>
          <a href="/team" class="leftSideNaviInSection">Команда</a>
          <a href="/partners" class="leftSideNaviInSection">Партнёры</a>
          <a href="/docs" class="leftSideNaviInSection">Документы</a>
          <a href="https://x.tochka.com/myprofile/lireat" class="leftSideNaviInSection" target="_blank" rel="noopener noreferrer">Оплата услуг</a>
        </div>

        <a href="/contacts/" class="leftSideNaviButton lr-menu01-row lr-menu01-link">
          <span class="lr-menu01-row-main">
            <span class="lr-menu01-ico lr-menu01-ico--sm" aria-hidden="true"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg></span>
            <span class="lr-menu01-label">Контакты</span>
          </span>
        </a>

        <div class="bottomLine lr-menu01-divider"></div>
        <div class="leftSideTitle lr-menu01-section-title">Полезное</div>

        <a href="/news" class="leftSideNaviButton lr-menu01-row lr-menu01-link">
          <span class="lr-menu01-row-main">
            <span class="lr-menu01-ico lr-menu01-ico--sm" aria-hidden="true"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg></span>
            <span class="lr-menu01-label">Блог</span>
          </span>
        </a>
        <a href="/mktu" class="leftSideNaviButton lr-menu01-row lr-menu01-link">
          <span class="lr-menu01-row-main">
            <span class="lr-menu01-ico lr-menu01-ico--sm" aria-hidden="true"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg></span>
            <span class="lr-menu01-label">Классы МКТУ</span>
          </span>
        </a>
<!-- lireate-menu:patentnye-zadachi -->
        <a href="/patentnye-zadachi/" class="leftSideNaviButton lr-menu01-row lr-menu01-link">
          <span class="lr-menu01-row-main">
            <span class="lr-menu01-ico lr-menu01-ico--sm" aria-hidden="true"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/></svg></span>
            <span class="lr-menu01-label">Патентные задачи</span>
          </span>
        </a>
      </div>

      <div class="lr-menu01-footer">
        <button type="button" class="lr-menu01-phone-toggle js-lr-phone-toggle" aria-expanded="false" aria-controls="lr-menu01-phone-panel">
          <span class="lr-menu01-row-main">
            <span class="lr-menu01-ico" aria-hidden="true"><svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.5 3.5 3.8 5.7c-.5.6-.4 1.7.4 3.3 1.4 2.7 4 5.5 6.6 7.2 2 1.3 3.3 1.5 4 1l2.3-1.6-1.5-2.8s-.6-.2-2.5-1.3c-1.3-.8-2.4-1.8-3.2-2.6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <span class="lr-menu01-label lr-menu01-phone-primary">+7 (960) 048-49-57</span>
          </span>
          <span class="leftSideArrow lr-menu01-phone-arrow" aria-hidden="true"></span>
        </button>
        <div id="lr-menu01-phone-panel" class="lr-menu01-phone-panel" hidden>
          <a href="tel:+79600484957" class="leftSideNaviInSection lr-menu01-phone-line leftSideTel" data-lx-ym-goal="klik_po_nomeru_telefona">+7 (960) 048-49-57</a>
          <a href="tel:+74999384595" class="leftSideNaviInSection lr-menu01-phone-line leftSideTel leftSideTelFirst" data-lx-ym-goal="klik_po_nomeru_telefona">+7 (499) 938-45-95</a>
          <button type="button" class="leftSideNaviInSection lr-menu01-phone-line lr-menu01-request-link js-modal-form" data-toggle="modal" data-frm="name,tel" data-mtitle="Оставьте заявку и мы свяжемся с вами в ближайшее время" data-tomail="Заказать обратный звонок" data-success="Мы перезвоним Вам в ближайшее время." data-btn="Отправить заявку">Оставить заявку</button>
        </div>
        <div class="leftSideSoc lr-menu01-soc"><!-- lireate-menu-redesign v1 -->
          <a class="lsn-soc--tg" href="https://t.me/lireate_patent" target="_blank" rel="noopener noreferrer" aria-label="Telegram" data-lx-ym-goal="perehod_v_telegramm"><svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M9.78 18.65l.28-4.23 7.68-6.92c.34-.31-.07-.46-.52-.19L7.74 13.3 3.64 12c-.88-.25-.89-.86.2-1.3l15.97-6.16c.73-.33 1.43.18 1.15 1.3l-2.72 12.81c-.19.91-.74 1.13-1.5.71L12.6 16.3l-1.99 1.93c-.23.23-.42.42-.83.42z"/></svg></a>
          <a class="lsn-soc--wa" href="https://wa.me/79600484957" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" data-lx-ym-goal="perehod_v_messendzher"><svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2C6.5 2 2 6.2 2 11.4c0 1.9.5 3.7 1.5 5.3L2 22l5.6-1.5c1.5.8 3.2 1.3 4.9 1.3 5.5 0 10-4.2 10-9.4S17.5 2 12 2zm5.8 13.5c-.2.6-1.2 1.1-1.7 1.1-.4 0-1.1.2-3.6-.9-3-1.3-5-4.4-5.1-4.6-.2-.3-1.2-1.6-1.2-3.1 0-1.5.8-2.2 1.1-2.5.3-.3.6-.4.8-.4.2 0 .4 0 .6.1.2 0 .4.2.5.5.2.5.6 1.7.7 1.8.1.1.1.3 0 .4 0 .1-.1.2-.2.3l-.3.3c-.1.1-.2.2-.1.4.1.2.5 1 1.1 1.6.8.7 1.5 1 1.7 1.1.2.1.3 0 .4-.1l.6-.7c.1-.2.3-.2.5-.1.8.3 2.8 1.3 3.2 1.5.3.2.5.3.6.4.1.2.1.7-.1 1.3z"/></svg></a>
          <a class="lsn-soc--max" href="https://max.ru/channel_lireate" target="_blank" rel="noopener noreferrer" aria-label="Max" data-lx-ym-goal="perehod_v_messendzher"><svg width="24" height="24" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><path fill="currentColor" d="M50.76 0.26c27.54 0 49.13 22.34 49.13 49.89S77.61 99.49 51.02 99.49c-9.44 0-14.01-1.33-21.37-6.54-.51-.36-1.2-.27-1.63.19-5.66 6.04-20.17 10.28-20.83 2.03 0-14.39-7.19-23.73-7.19-45.3C0 21.55 23.22 0.26 50.76 0.26zm.77 24.55c-13.06-.69-23.26 8.39-25.51 22.57-1.86 11.75 1.44 26.07 4.27 26.79 1.2.31 4.08-1.88 6.18-3.86.39-.37 1-.44 1.46-.15 3.27 2 6.97 3.5 11.05 3.71 13.41.7 25.3-9.8 26.01-23.21.7-13.41-10.02-25.14-23.43-25.84z"/></svg></a>
          <a class="lsn-soc--vk" href="https://vk.com/lireate" target="_blank" rel="noopener noreferrer" aria-label="ВКонтакте"><svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12.785 16.241s.288-.032.436-.194c.136-.148.132-.427.132-.427s-.02-1.304.58-1.496c.591-.19 1.35.956 2.155 1.378.605.318 1.064.248 1.064.248l2.141-.03s1.117-.07.587-.95c-.043-.073-.308-.65-1.588-1.838-1.344-1.245-1.163-.522.454-1.598.983-.656 1.377-1.055 1.254-1.224-.116-.155-.833-.114-.833-.114l-2.375.015s-.176-.024-.306.053c-.127.075-.208.249-.208.249s-.374 1.001-.87 1.852c-1.05 1.508-1.47 1.587-1.641 1.493-.399-.214-.299-.86-.299-1.319 0-1.434.216-2.03-.422-2.186-.212-.051-.368-.085-.911-.09-.697-.007-1.286.002-1.619.166-.222.115-.393.372-.289.387.129.018.421.078.576.285.2.264.193.855.193.855s.116 1.72-.27 1.936c-.266.175-.631-.182-1.414-1.283-.4-.54-.702-1.137-.702-1.137s-.058-.142-.162-.218c-.126-.093-.302-.122-.302-.122l-2.256.014s-.338.01-.462.156c-.111.13-.008.4-.008.4s1.77 4.146 3.773 6.24c1.836 1.918 3.927 1.794 3.927 1.794h.947z"/></svg></a>
          <a class="lsn-soc--yt" href="https://www.youtube.com/channel/UCpg1LWotCQWwzviPDb_9Rew" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15V9l5.2 3L10 15z"/></svg></a>
        </div>
      </div>
    </nav>
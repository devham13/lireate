# SEO-аудит 09.12.2026 — рекомендации (таблица для PR)

**Статус PR #251:** доработка ревью, **без merge и без выкладки на прод** до «да» Юрия.  
**Скриншоты (1440 / 390):** `reports/seo-20261209/screenshots/` — пары `preview-*` (ветка) и `live-*` (prod) для главной и статьи компенсации.  
**Попиксельное сравнение:** `reports/seo-20261209/screenshots/pixel-compare.json` — home desktop **0,0637%**, mobile **0,0127%**, article desktop **0%** (порог pass &lt; 0,2%); diff-картинки `diff-home-desktop-1440.png`, `diff-home-mobile-390.png`, `diff-article-desktop-1440.png`. Высоты главной **7988 / 13744 px** (desktop/mobile), статьи **7525 px** — совпадают с live.  
**Превью главной:** live HTML с prod + `lireate_seo_apply_output_fixes` + невидимые правки PR (`data/lireate-seo-home-pr-preview.inc.php`) через `scripts/seo_audit_20261209_home_router.php` — **не** `pages/home/_preview/cms-shell`. Запуск: `PUBLIC_SITE_HOST=… bash scripts/run_seo_audit_20261209_preview.sh` (для live URL предпочитает `PUBLIC_SITE_HOST`).  
**Статья:** live HTML + output fixes; capture ждёт `#leftSideNav` на preview и live.  
**Краул sitemap:** `reports/seo-20261209/siteone-url-lists.ru.md` (463 URL); transfer с ресурсами — `node scripts/lireate_seo_audit_20261209_siteone_transfer.mjs` → сводка путей `siteone-transfer-summary-paths.json` (полный JSON локально, не в git).  
**leftSideNav:** файл **не** в репозитории; на хостинге in-place href (относительные **и** `https://HOST/findtz` без слэша) — `reports/seo-20261209/reference/leftSideNav-href-only.diff`; runtime — `lireate_seo_output_fix_absolute_site_hrefs()` в `data/lireate-seo-output-fixes.inc.php`; проверка: `python3 scripts/verify_seo_output_fixes_live_home.py` → **OK**.  
**Форма + defer:** `reports/seo-20261209/lead-form-defer-check.json` (intercept `mail.php`, без реальной заявки).

---

| Рекомендация | Источник | Сделано в PR #251 | Не сделано / почему | Нужно Юрию |
|--------------|----------|-------------------|---------------------|------------|
| 3×404 `url(template/…)` на статье компенсации | SiteOne | `data/lireate-seo-output-fixes.inc.php` (runtime); патч `main.php` и **in-place** `leftSideNav` на хостинге (`lireate_seo_audit_20261209_install.py`, без файла в git); fixture `live-assets/template/main.php` | Постоянная правка `full_story` в MySQL | data + hosting install после «да» |
| Опасная замена `leftSideNav.php` целиком | Ревью PR | **Удалён** `template/parts/leftSideNav.php` из PR; install читает **живой** файл и меняет только `/findtz` → `/findtz/`, `registraciya…` со слэшем, `url(template/` → `url(/template/` | Меню не в git по политике вёрстки | Применить diff `reference/leftSideNav-href-only.diff` на хостинге через install |
| Внутренние ссылки 301 | IndexLift | Главная, sidebar v7, footer, runtime href-fix | Slashless в старых статьях БД | Merge + cron |
| defer `lireate-lead-mail.js` на главной | Unlighthouse | `template/page/home/lireate-home-page.inc.php` | На проде отправка `#lh4-lead-form` идёт через **jQuery** `.ajax_form` в `main.js`, не через `lireateLeadMail` — проверено intercept | — |
| lazy team, schema FAQ/HowTo, aria на «Подробнее» | IndexLift | Главная Light V4 | Legacy-блок в `main.php` на проде | home install |
| Пропуски уровней заголовков (~30 стр.) | SiteOne | Не меняли теги (риск CSS/вида) | Краул: **101** URL с skip (эвристика HTML); типично CMS-статьи и legacy-шаблоны. Список — `siteone-url-lists.ru.md` | Отдельный проход по приоритетным URL или правка в БД |
| 41 форма без label | SiteOne | Label на полях формы **главной** Light V4 | Большинство URL — legacy `main.php`, модалки, старые формы (`data-lx-form`); в git не трогали | SiteOne CSV по формам или поэтапный a11y-PR |
| Безымянные кнопки/ссылки | SiteOne | aria на главной (blog + arrows) | Иконки соцсетей/стрелки без текста на **сотнях** CMS-страниц; правка без aria ломает дизайн иконок | aria-label точечно по списку SiteOne |
| Дубли id / ARIA | SiteOne | — | Stdlib-парсер на 463 URL **не воспроизвёл** дубли (верстка через JS/шаблоны); нужен отчёт SiteOne или Playwright | Экспорт SiteOne |
| Некликабельный телефон (1 стр.) | SiteOne | `tel:` на главной и в sidebar-шаблонах репо | Transfer 463 URL (Playwright): **0** стр. с текстом `+7 (…)` и без `a[href^="tel:"]` на странице — на всех типовых шаблонах tel в шапке/сайдбаре. Единичный URL из SiteOne, вероятно, вне sitemap или блок без общего tel | Экспорт 1 URL из SiteOne или повтор audit на сервере |
| 3 стр. без H1 | SiteOne | — | HTML-краул и transfer: **0** без `<h1>` на 463 URL. Расхождение с SiteOne (псевдо-H1 в CSS, URL не в sitemap, старый снимок) | 3 path из выгрузки SiteOne → точечная правка шаблона/БД |
| 2 title + 2 description вне длины | SiteOne | Meta в `data/lireate-seo-page-meta` для портфолио (после install) | Transfer: **13** title вне 30–60; **41** description вне 120–160. Пара, ближе к отчёту SiteOne «2+2»: title `/portfolio/bentax/` (73), `/portfolio/elisa-hotels/` (67); description `/partners` (95), `/portfolio/elisa-hotels/` (170). Короткие CMS `/28/`, `/offshoryi_i_nouxau/` (17) — legacy БД | `lireate_seo_data_hosting_install.py` + правки full_story |
| 2 стр. >2,5 МБ (с ресурсами) | SiteOne | — | Transfer: **440** URL &gt;2,5 МБ (общий вес шаблона + картинки). Топ-2 по байтам: `/34/` (~5,30 МБ), `/5/` (~5,19 МБ); также `/28/`, `/35/`, `/partners` | Оптимизация медиа на тяжёлых статьях; не в scope PR #251 |
| CSP / HSTS / Brotli / заголовки | SiteOne | Описано | Не в scope PHP-PR | REG.RU / nginx |

## Файлы для выкладки (после «да»)

1. `data/lireate-seo-output-fixes.inc.php`, `data/lireate-seo-runtime.php`  
2. `template/page/home/` (+ sync `_shared` home)  
3. **Не** выкладывать `leftSideNav.php` из git — только `lireate_seo_audit_20261209_install.py --apply` (in-place на хостинге)  
4. Патч `template/main.php` (`url(/template/…)`) через тот же install  
5. `template/lireate/lireate-sidebar-v7-content.inc.php`, `lireate-service-footer.inc.php`  
6. Скрипты: `lireate_seo_data_hosting_install.py`, `lireate_seo_audit_20261209_install.py`

## Проверки CI / локально

- `python3 scripts/test_lireate_seo_output_fixes.py`  
- `python3 scripts/test_lireate_seo_audit_20261209_install.py`  
- `bash scripts/run_seo_audit_20261209_preview.sh` (скриншоты + `network-check.json`, `lead-form-defer-check.json`)
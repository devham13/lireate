# SEO-аудит 09.12.2026 — рекомендации (таблица для PR)

**Статус PR:** подготовка, **без merge и без выкладки на прод** до «да» Юрия.  
**Скриншоты превью (1440 / 390):** `reports/seo-20261209/screenshots/preview-home-*.png`, `preview-article-compensation-*.png`.  
**Проверка в превью:** `url(template/` → `/template/` в HTML; ссылки главной на финальные URL; network-check — нет 404 на `template/img/li.svg` (см. `network-check.json`).

## Черновик вступительного абзаца (не в коде, для решения Юрия)

> Патентное бюро «Лирейт» в Казани сопровождает регистрацию и защиту товарных знаков, патентов и программ для ЭВМ: от первичной консультации и проверки обозначения до подачи в Роспатент и сопровождения заявки. На главной — кратко о направлениях работы, команде, этапах и способах связи; подробные разборы — в блоге и на страницах услуг.

(Без новых цифр и обещаний; можно вставить в hero/lead после согласования.)

## Юридические сигналы (Яндекс)

На главной Light V4 форма содержит ссылки на `/private_data` и `/politika_konfidencialnosti` (см. `lireate-home-lib.php`). Реквизиты ООО «ЛИРЕЙТ» — в JSON-LD `lireate-home-schema-live.inc.php` (ОГРН, ИНН, адрес). Подвал главной на проде — отдельная тема PR #249; в этом PR подвал не менялся.

---

| Рекомендация | Источник | Сделано в PR | Не сделано / почему | Нужно Юрию |
|--------------|----------|--------------|-------------------|------------|
| 3×404 `url(template/…)` на статье компенсации | SiteOne / curl | `data/lireate-seo-output-fixes.inc.php` (runtime), `template/parts/leftSideNav.php`, патч `main.php` (install), fixture `live-assets/template/main.php` | Постоянная правка `full_story` в MySQL — вне репо | Выкладка data + hosting install; опционально SQL по slug |
| Внутренние ссылки 301 (`/findtz`, `/news/`, статьи без `/`, `reg-tz-main`) | IndexLift / curl | Шаблоны главной, sidebar, footer, runtime href-fix | Все slashless URL в старых статьях БД | Merge + cron |
| Безопасная скорость: lazy team, defer lead-mail.js | Unlighthouse / IndexLift | `loading="lazy"` на фото команды; `defer` на `lireate-lead-mail.js` | Bundling CSS/JS в `main.php`, defer Метрики/чата | — |
| 15 пустых анкоров / «Подробнее»·«Читать» | IndexLift | `aria-label` на link-arrow и blog-карточках главной; `lireate-home-blog-teaser.inc.php` для legacy-блока | Дублирующий legacy-блог в `main.php` вне Light V4 — частично на проде | Выкладка `template/page/home/*` |
| 18 картинок без width/height (главная) | IndexLift | Hero уже с размерами; команда — `getimagesize` / fallback 350×525 | Остальные страницы сайта, картинки в CMS-статьях | Поэтапно по краулу |
| FAQPage / HowTo / WebPage JSON-LD | IndexLift | `lireate-home-faq-howto-schema.inc.php` (текст = видимый FAQ и 3 шага) | Service schema на каждую услугу — риск несоответствия | Проверить в Rich Results после выкладки |
| BreadcrumbList | IndexLift | Не добавляли на главную (нет видимых крошек) | Внутренние страницы с крошками — отдельный проход | — |
| Повторы H1 / пропуски уровней (30 стр.) | SiteOne | Не меняли иерархию на legacy CMS | Смена тегов затрагивает CSS/вид | Аудит по списку URL SiteOne |
| Много скриптов / inline CSS | IndexLift | Только defer одного некритичного скрипта формы | Inline CSS в `main.php`, аналитика | Отдельный perf-PR |
| Кодировка UTF-8 | IndexLift | — | Ложное срабатывание (meta charset на главной) | — |
| Мало текста / intro / доля контента | IndexLift | Черновик вступления выше (не в HTML) | Видимый текст не добавляли по ТЗ | Редактура hero/lead |
| 3 стр. без H1, title/description длина | SiteOne | Выборка 80 URL sitemap — H1 есть; meta главной в `data/lireate-seo-page-meta` | Полный список 3+2 стр. — только в отчёте SiteOne, нет в git | Передать экспорт SiteOne для точечных правок |
| 41 форма без label, безымянные кнопки | SiteOne | Главная: label есть на полях формы | Остальное — CMS `main.php`, модалки, услуги | По URL из SiteOne |
| Некликабельный телефон (1 стр.) | SiteOne | На главной — `tel:` в subnav и CTA | Конкретный URL без `tel:` — уточнить в SiteOne | — |
| CSP / HSTS / Brotli | SiteOne | — | `.htaccess` и nginx REG.RU не в scope PR | Настройки хостинга |
| 2 стр. >2,5 МБ | SiteOne | В выборке sitemap (80 URL) не найдено | Нужны точные URL из SiteOne | Сжатие изображений на этих URL |
| Защитные заголовки | SiteOne | Описано | Не в репо PHP | Хостинг |

## Файлы для выкладки (после «да»)

1. `data/lireate-seo-output-fixes.inc.php`, `data/lireate-seo-runtime.php`  
2. `template/page/home/` (в т.ч. `_shared` копии через home install)  
3. `template/parts/leftSideNav.php`  
4. Патч `template/main.php` (`url(/template/…)`)  
5. `template/lireate/lireate-sidebar-v7-content.inc.php`, `lireate-service-footer.inc.php`  
6. Скрипты: `lireate_seo_data_hosting_install.py`, `lireate_seo_audit_20261209_install.py --web-base=…`
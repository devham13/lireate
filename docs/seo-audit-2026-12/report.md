# SEO/GEO-аудит сайта LIREATE — декабрь 2026

Исходные данные: store `seo-audit-2026-12/` (см. `README.ru.md`), обход **695 URL** sitemap, Вебмастер/Метрика 90 дн., Wordstat. Выкладка на прод — **только после согласования с владельцем**.

## Вывод для владельца (один экран)

**Что мешало:** (1) на **8 региональных/ИП/ООО лендингах** канонический URL и связанные href были **битыми** (markdown внутри пути) → 8 внутренних 404 и риск `NOT_CANONICAL` в Вебмастере; (2) **битые внутренние ссылки** на статьи (опечатки slug, черновой slug картин); (3) **301-цепочки** (`/kontaktyi`, `prodlenie_registracii…`); (4) **404 реквизитов** на `/docs/`; (5) **дубль H1** физлицо (статья + NSP); (6) **слабые title** на URL с показами без кликов; (7) **неверная рубрика** статьи про курс в блоге; (8) **GPTBot/ClaudeBot** режет хостинг (не robots).

**Топ-5 действий:** исправить canonical NSP (PR lireate) → выкладка бандла new-service-pages → SQL/blog hrefs на хостинге → обновить `robots.txt` (https Sitemap) → triage LOW_QUALITY (117 URL) с юристом/редактором.

**Проверено в копии:** `lireate_new_services_check.py`, unit-тесты href/markdown, повторный анализ `internal_links_not_in_sitemap.csv` (ожидаемое исчезновение 8 markdown-href после деплоя).

## Первопричина canonical (SEO-001)

Поле `url` в `data/new-service-pages/content/<slug>.json` для 8 страниц содержало строку вида  
`[registraciya_tovarnogo_znaka](/registraciya_tovarnogo_znaka)_v_moskve/` — артефакт экспорта **markdown-ссылки** в поле пути (не в теле статьи). `render-page.php` собирал `rel=canonical` и `og:image` из этого поля.

**Исправление:** `url` → `/<slug>/`; рендер берёт canonical из **`slug`**; сборка перезаписывает `url`; CI (`validate_content` + `test_content_url_fields_no_markdown`).

## Внутренние ссылки (SEO-004–007)

| Было | Стало | Где |
|------|-------|-----|
| `/kartiny-russkih-hudozhnikov-kommerciya/` | `/chek_list_kartinyi_russkix_xudozhnikov_v_kommercii_sroki_i_isklyucheniya/` | lireate-news (52 файла) + `lireate_seo_p1_blog_hrefs_lib.py` |
| `/kompensaciya_ili_ubytki…` | `/kompensatsiya_ili_ubytki…` | L175 article + SQL-хелпер |
| `/kontaktyi` | `/contacts/` | avtor template |
| `/prodlenie_registracii_tovarnogo_znaka` | `/prodlenie_tovarnogo_znaka/` | SQL-хелпер (CMS full_story) |

На хостинге после merge: `python3 scripts/lireate_seo_p1_blog_hrefs.py --apply` (как в CI), переобход затронутых URL.

## Спрос и метаданные (SEO-011)

По `wm_queries_90d.csv` / `wordstat_groups.csv` (регистрация ТЗ, моб. приложение, возражения). Обновлены override в `data/lireate-seo-cms-overrides.json` для:

- `registraciya_mobilnogo_prilozheniya_v_rospatente`
- `vozrazhenie_protiv_registracii_tovarnogo_znaka` / `osparivanie_tovarnogo_znaka_v_rospatente_kak_podat_vozrazhenie`
- `chto_delat_esli_tovarnyiy_znak_zanyat`
- `registraciya_tovarnogo_znaka_na_fizicheskoe_lico` (title; H1 в CMS — см. ниже)

**Измерение:** CTR и клики по URL в GSC/Вебмастере, сопоставимые 28 дней после выкладки.

## H1 физлицо (SEO-009)

- **Статья** `/registraciya_tovarnogo_znaka_na_fizicheskoe_lico/` — информационный интент (override title).
- **Услуга NSP** `/tovarnyy_znak_na_fizicheskoe_lico/` — коммерческий: H1 «Товарный знак на физлицо: подача и передача прав бизнесу».

Полное разведение H1 статьи в HTML требует правки `full_story` в MySQL (или републикации из lireate-news, если есть источник).

## Вебмастер (из summary.md)

- SQI **50**, в поиске **564**, вне поиска **448** (REDIRECT 194, LOW_QUALITY 117, DUPLICATE 81, …).
- **robots.txt:** на проде в Sitemap указан **http** — эталон `shared/robots.txt.yandex-recommended` уже с **https**; выкладка отдельным согласованным PR.
- **TOO_MANY_DOMAINS / тестовый поддомен akslcvla** — 7 битых ссылок с поддомена: закрыть/редирект на основной домен на стороне DNS/хостинга (нет доступа из Cloud).
- **ERROR_IN_ROBOTS_TXT** — см. `scripts/lireate_seo_robots_yandex_check.py` и прошлый эталон; не дублировать Disallow `/*?`.

### LOW_QUALITY (117 URL) — очередь triage

Полный список: `wm_excluded_latest.csv` (фильтр `LOW_QUALITY`). **Автоматически не закрываем массово.** Группы для решения владельца:

1. **Тонкие/устаревшие статьи** (дата в URL, дубли интента) — дописать, 301 на актуальный материал или `noindex` после согласования.
2. **Служебные/дубли путей** — canonical уже есть; проверить Clean-param и дубли title (отчёт DUPLICATE_CONTENT_ATTRS).
3. **Страницы с низкой добавочной ценностью** — не удалять с главной; улучшить первый экран (правило 3–4 предложения ответа) или исключить из sitemap.

Для каждого кандидата на правку — строка в `changes.csv` (расширяется по мере triage).

## ИИ-роботы и GEO (SEO-014)

| User-Agent | robots.txt | HTTP |
|------------|------------|------|
| Googlebot, YandexBot, OAI-SearchBot, PerplexityBot | Allow | 200 |
| GPTBot, ClaudeBot | Allow (не закрываем) | **000 (обрыв)** |
| llms.txt | — | 200 |

**Вывод:** ограничение на стороне **хостинга/фильтра REG.RU**; в репозитории менять robots для блокировки не нужно. После allowlist на сервере — повторить `ai_robots.json` замер.

GEO-контент: усилены **answer-блоки** на коммерческих URL (NSP уже с `answer`); блог — правило первого экрана в задании; LLM видят `llms.txt` и JSON-LD на статьях.

## GPT / хостинг — зона владельца

- Allowlist GPTBot, ClaudeBot (и при необходимости ChatGPT-User отдельно от GPTBot).
- Закрытие/301 тестового поддомена akslcvla.
- Прогон `lireate_seo_p1_blog_hrefs.py --apply` и CRON new-service-pages.

## Pull request (все зелёные, php56 / news CI — 23.12.2026)

| # | Репозиторий | Ветка | Статус CI |
|---|-------------|-------|-----------|
| [#292](https://github.com/devham13/lireate/pull/292) | lireate | `cursor/seo-canonical-landing-60fa` | OK |
| [#293](https://github.com/devham13/lireate/pull/293) | lireate | `cursor/seo-links-meta-60fa` | OK |
| [#294](https://github.com/devham13/lireate/pull/294) | lireate | `cursor/seo-robots-cleanparam-60fa` | OK |
| [#295](https://github.com/devham13/lireate/pull/295) | lireate | `cursor/seo-wm-schema-geo-60fa` | OK |
| [#253](https://github.com/devham13/lireate-news/pull/253) | lireate-news | `cursor/blog-category-seo-60fa` | OK |
| [#254](https://github.com/devham13/lireate-news/pull/254) | lireate-news | `cursor/blog-geo-interlink-60fa` | OK |

**Таблица ДО/ПОСЛЕ:** `docs/seo-audit-2026-12/changes.csv`  
**WM triage (198 URL):** `docs/seo-audit-2026-12/wm-triage.csv`  
**Скриншоты:** `docs/seo-audit-2026-12/screenshots.ru.md` → `/opt/cursor/artifacts/seo-audit-2026-12/*.png`

## Порядок merge (рекомендуемый)

**lireate**

1. **#292** → `main` (canonical NSP; без зависимостей).
2. **#293** → `main` (после #292; retarget base с `cursor/seo-canonical-landing-60fa` на `main`, если нужно).
3. **#295** → `main` (после #293; содержит triage + schema/GEO + расширенный `changes.csv`).
4. **#294** → `main` (независимо от стека; только `shared/robots.txt.yandex-recommended` — **заливка на прод вручную**).

**lireate-news**

5. **#253** → `main`.
6. **#254** → `main` (можно поверх #253).

## Выкладка на хостинг (после merge в `main`)

Cloud Agent на прод **не ходит** — только вы (CRON / SSH по вашей процедуре).

### 1. New service pages (canonical SEO-001)

```bash
cd <репозиторий>/lireate
python3 scripts/lireate_new_services_check.py
python3 scripts/lireate_new_services_build.py
# далее ваш CRON: scripts/lireate_hosting_services_cron.sh
```

Затронуты минимум 8 slug: `registraciya_tovarnogo_znaka_dlya_{ip,ooo}`, `registraciya_tovarnogo_znaka_v_{moskve,sankt_peterburge,kazani,ekaterinburge,krasnoyarske,regionah_rossii}`.

### 2. SEO meta / шаблоны (#293)

- Файлы: `data/lireate-seo-cms-overrides.json`, `data/lireate-seo-page-meta.inc.php`, `data/lireate-seo-data-baseline.sha256` — деплой `data/` на хостинг по вашему pipeline.
- `template/page/avtor/*`, `pages/avtor/_shared/*` — `/contacts/` вместо `/kontaktyi`.
- `template/page/docs/documents/Реквизиты компании Лирейт 2023.doc` + `python3 scripts/lireate_docs_sync_template.py`.

### 3. CMS full_story (#293)

```bash
python3 scripts/lireate_seo_p1_blog_hrefs.py --apply
```

(на сервере с доступом к MySQL; dry-run сначала по вашей практике.)

### 4. Schema / GEO (#295)

- `/avtor/`: Person JSON-LD (`lireate_avtor_print_person_schema`).
- `/o_kompanii/`: блок «Краткие факты о бюро».
- `template/llms.txt` — в корень сайта вместе с остальным `template/`.

### 5. robots.txt (#294)

Скопировать `shared/robots.txt.yandex-recommended` → `robots.txt` в корень публичного сайта. Проверка:

```bash
python3 scripts/lireate_seo_robots_yandex_check.py
```

### 6. Блог (lireate-news #253 + #254)

Републикация изменённых статей в MySQL (L175/L170 meta, href, L163/L46 первые абзацы) — ваш news pipeline / CRON.

### 7. Переобход

Яндекс/Google: главная, 8 NSP URL, `/avtor/`, `/docs/`, `/o_kompanii/`, статьи из #253/#254.

## Скриншоты превью (артефакты агента)

8 PNG (1440 и 390): NSP Москва, NSP физлицо, avtor rendered-preview, docs live-cms-shell — каталог `/opt/cursor/artifacts/seo-audit-2026-12/`. См. `screenshots.ru.md`.

## Что осталось (вне scope merge)

| Задача | Ответственность |
|--------|------------------|
| Allowlist **GPTBot/ClaudeBot** на REG.RU | Владелец / хостинг |
| Закрыть **akslcvla** поддомен | DNS/хостинг |
| **117 LOW_QUALITY** — поштучные правки по `wm-triage.csv` | Редакция + отдельные PR |
| **H1** статьи физлицо в `full_story` MySQL | CMS |
| Повторный **crawl 695 URL** после деплоя | QA (ожидаем 0 markdown-canonical) |
| Метрика/WM **28 дней** после выкладки | Владелец |
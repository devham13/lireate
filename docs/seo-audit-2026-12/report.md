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

## PR и артефакты

| PR | Репозиторий | Содержание |
|----|-------------|------------|
| cursor/seo-canonical-landing-60fa | lireate | Canonical NSP, CI, render, 8 JSON |
| cursor/seo-links-meta-60fa | lireate | Meta, avtor, docs doc, portfolio title, audit data, blog href SQL lib |
| cursor/blog-category-seo-60fa | lireate-news | Рубрика L175/L170, массовая замена битых href |

**Таблица ДО/ПОСЛЕ:** `docs/seo-audit-2026-12/changes.csv`

## Что осталось / нужны данные владельца

- Выгрузки **Вебмастер/Метрика** уже в store; после выкладки — сравнение 28 дн.
- **LOW_QUALITY** — решения по списку (merge/noindex/редактура).
- **H1 статьи физлицо** в MySQL.
- **Скриншоты 1440/390** — после превью ветки (workflow/локальный preview).
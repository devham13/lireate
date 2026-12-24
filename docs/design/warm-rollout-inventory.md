# Warm rollout — инвентарь шаблонов (23.12.2026)

Тёплый стиль сайта: `template/css/lireate-site-warm-v1.css` + `lireate-home-font-v1.css`, подключается **последним** через `pages/_shared/lireate-site-warm-v1-lib.php` (`lireate-site-warm-v1-install:v1`).

## Исключения (явный список в коде)

| Причина | Механизм |
| --- | --- |
| Главная `/` | `lireate-home-warm-v1.css` (не `lireate_site_warm_v1_should_apply`) |
| 178 NSP (PR #291) | `data/lireate-warm-exclusions.generated.php` ← `data/new-service-pages/plan.json` |
| Каталог ТЗ | пути `/uslugi_po_tovarnym_znakam/` |
| Slopek NSP в браузере | slug в generated exclusions; `body.sk-page` без warm class |

## Страницы вне site-warm lib до подключения (донастройка)

| URL | Подключение |
| --- | --- |
| `/docs/` | `lireate-docs-page.inc.php` → warm head только (без `company-v5`; вёрстка `cms-light-v4`) |
| `/avtorskie_prava/` | standalone `assets/lireate-shared/lireate-service-warm-v1-head.inc.php` + bg-unify `sk-page` |

Регенерация slug-исключений: `python3 scripts/lireate_warm_exclusions_codegen.py`.

## Правило: одно полотно (company v5)

На страницах с `lireate-company-pages-v5.css` и warm: **hero и body на одном** `--lsw-page`; `lireate-*-wrap` — прозрачные (не белые плашки); hero без отдельного градиента/нижней линии и без узкой колонки 760px — ширина как у карточек (`min(1220px, calc(100% - 56px))`). Секции `lireate-team-about` / `lireate-about-about` не чередуют `--lsw-alt` через full-bleed. Реализация: блок «Company v5» в `template/css/lireate-site-warm-v1.css` (версия кэша `LIREATE_SITE_WARM_V1_VERSION`).

## Типы страниц и точки подключения

| Тип | Шаблон / путь | Подключение warm | Оценка URL |
| --- | --- | --- | --- |
| Главная | `template/page/home/lireate-home-page.inc.php` | **исключена** (home-warm) | 1 |
| CMS company | `template/page/team|kontaktyi|o_kompanii|avtor/*-page.inc.php` | `lireate-template-warm-v1-head.inc.php` | 4+ |
| Блог список | `template/page/news/lireate-blog-list.inc.php` | то же | 1 |
| Блог статья | `pages/blog/_shared/lireate-blog-layout.inc.php` | то же | ~сотни CMS |
| CMS portfolio / отзывы / услуги-хаб | `template/page/lireate-*-cms.inc.php` | `lireate_cms_light_v4_print_css()` | 3+ |
| Старые услуги (standalone) | `pages/services/<slug>/index.php` | `lireate-service-warm-v1-head.inc.php` перед `</head>` | **25** каталога в репо (вкл. `dogovory/`) |
| Патентные задачи / инструменты | те же + patent CSS | то же | входят в 24 |
| Юридические / docs / partners | `template/page/*-page.inc.php` | company или cms hook | по запросу |
| 404 и прочие CMS | `template/main.php` + вставки | cms hook при `lireate_cms_sitewide_footer_enqueue` | все прочие CMS-URL |
| **Новые услуги NSP** | `pages/services/_landing/` → `/<slug>/` | **не подключаем** | **178** |

## Файлы на хостинг (выложка)

- `template/css/lireate-site-warm-v1.css`
- `template/css/lireate-site-warm-v1-bg-unify.css`
- `template/css/lireate-home-font-v1.css` (если ещё не на проде)
- `template/fonts/inter-tight/*.woff2`, Manrope при локальном font CSS
- `pages/_shared/lireate-site-warm-v1-lib.php`
- `pages/_shared/lireate-template-warm-v1-head.inc.php`
- `pages/_shared/lireate-cms-light-v4-head.inc.php`
- `pages/services/_shared/lireate-service-warm-v1-head.inc.php`
- `data/lireate-warm-exclusions.generated.php`
- `template/page/**` и `pages/blog/_shared/lireate-blog-layout.inc.php` (хуки)
- `pages/services/*/index.php` (только строка warm head)

## Откат

1. Удалить/закомментировать вызовы `lireate_site_warm_v1_print_styles()` и `require` warm head inc.
2. Убрать `<link>` на `lireate-site-warm-v1.css` с хостинга (кеш `?v=20261223-warmv1`).
3. Класс `lireate-site-warm-v1` на `body` перестанет выставляться — вернётся прежний white/light-v4.

## QA

```bash
python3 -m unittest scripts.test_lireate_site_warm_v1 -q
LIREATE_PUBLIC_SITE_URL=$PUBLIC_SITE_HOST python3 scripts/capture_site_warm_rollout.py
```

Скриншоты: `/opt/cursor/artifacts/site-warm-before-*` и `site-warm-after-*` (1440 и 390).
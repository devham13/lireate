# Статьи блога LIREATE (шаблон 2026)

Референс по компоновке: mayai.ru (только стиль, без контента).

## Исходники

| Путь | Назначение |
|------|------------|
| `pages/blog/_shared/` | CSS, JS, layout, config, lib |
| `template/page/news/` | Копия для DOCROOT + `lireate-blog-cms.inc.php` |
| `data/blog-articles-index.json` | «Читайте также» (реальные URL с lireate.ru) |
| `pages/blog/_preview/` | Локальное превью |

## Типографика и отступы (статья, с 2026-12-22)

- **Шрифт заголовков и текста:** `Inter` (подключён в `lireate-blog-layout.inc.php`), запасной стек `Manrope, system-ui, sans-serif`. Один шрифт для `h1` (`.lireate-blog-h1`), `h2`–`h4`, вопросов FAQ (`h3` в `.lireate-blog-prose`), заголовка оглавления (`.lireate-blog-toc-card-head`, `.lireate-blog-toc-title`), основного текста и `strong`/`blockquote`; `letter-spacing: 0`.
- **Шкала (desktop, текст 17px):** `h1` — `clamp(1.75rem, 2.8vw, 2.25rem)` / 700; `h2` — `clamp(1.375rem, 2.1vw, 1.625rem)` / 700; `h3` (в т.ч. вопрос FAQ) — `clamp(1.125rem, 1.85vw, 1.375rem)` / 600, `margin-top: 1.75em`, `margin-bottom: 0.45em`; `h4` — ~17–19px / 600.
- **Отступы колонки статьи** (только light v4): desktop `#articleBox .lireate-blog-page` — `padding-left/right: clamp(44px, 3.6vw, 56px)`; mobile — не меньше `20px`. Заголовки, списки, таблицы (`.tableBox`), картинки — в той же сетке, `max-width: 100%`, без горизонтальной прокрутки страницы.
- **Оглавление:** `.lireate-blog-toc-list a` — цвет `#1f212c`, `font-weight: 600`, без синего в `:link`/`:visited`/`:hover`; активный `.is-active` — фон `#eef2f7`. Ссылки внутри `.lireate-blog-prose` — прежний цвет, только `font-family: inherit`.
- **CSS:** `pages/blog/_shared/lireate-blog-light-v4.css` (оверлей), база `lireate-blog-article.css`. Cache-bust: `LIREATE_BLOG_TEMPLATE_VERSION` в `lireate-blog-config.php`.
- **Без синего «мигания»:** inline `#lireate-blog-critical-ink` в `lireate-blog-layout.inc.php` (TOC + menu-01 visited); в `lireate-blog-light-v4.css` не красить `#leftSideBar.lr-menu01` в `#0f4db8`; у `.lireate-blog-toc-list a` нет `transition` по `color`.

## Левое меню на страницах с sidebar v7

- Единый тёмный цвет пунктов: `#1f212c` (`--lr01-ink`) для `.leftSideNaviButton`, `.leftSideNaviInSection`, телефона, `.lr-menu01-soc a`; белый фон сайдбара. Перебивка синих правил из `lireate-cms-pages-light-v4.css` / `lireate-blog-light-v4.css` — в конце `template/css/lireate-sidebar-menu-01.css`.
- Активный пункт: фон `#eef2f7`, `font-weight: 700`, без синего/красного текста. Посещённые и hover — тот же ink.
- Ассеты: `lireate-sitewide-sidebar-v7.css`, `lireate-sidebar-menu-01.css` (+ font/size v1). Версия `?v=` — `ASSET_QS` в `scripts/lireate_sitewide_sidebar_v7_install.py` (сейчас `20261222m04`).
- Пункты 1-го уровня: `font-weight: 600`, Inter; активный — фон `#eef2f7`, `font-weight: 700`, текст и иконки `#1f212c` / `#5d7087` (без красного/синего).
- Legacy `h2`/`h3` с текстом внутри: `lireate_blog_normalize_mixed_headings()` в `lireate-blog-lib.php` — в оглавление только первая строка заголовка, остальное `.lireate-blog-heading-lead`.

## Новые vs старые статьи

- **Оболочка** (двухколоночный layout, TOC, MAX, related, футер) подключается из CMS через `lireate-blog-cms.inc.php` — после выкладки шаблона на хостинг действует для всех статей.
- **`full_story` в MySQL** для уже опубликованных записей **не переписывается** репозиторием lireate. Повторная сборка HTML — только `lireate_hosting_publish.py --update` в **lireate-news** (явный флаг).
- Новые статьи: `article.html` как фрагмент; `h2` получают `id` на рендере (PHP) для якорей и scroll-spy.

## MAX

`LIREATE_BLOG_MAX_CHANNEL_URL` в `lireate-blog-config.php`.

## Хостинг

`git pull` в office-repo **не** кладёт файлы в `public_html` сам. После merge в `main` — один скрипт (проверка, затем выкладка):

```bash
export LIREATE_AUTOPUB_HOME=~/lireate-autopub LIREATE_ENV_FILE=~/lireate-autopub/.env
cd ~/lireate-autopub/office-repo && git fetch origin main && git checkout -B main FETCH_HEAD && "$(cat ~/lireate-autopub/.python-interpreter)" scripts/lireate_blog_install.py --check
export LIREATE_AUTOPUB_HOME=~/lireate-autopub LIREATE_ENV_FILE=~/lireate-autopub/.env
cd ~/lireate-autopub/office-repo && git fetch origin main && git checkout -B main FETCH_HEAD && "$(cat ~/lireate-autopub/.python-interpreter)" scripts/lireate_blog_install.py --apply
```

`--apply` делает бэкап в `~/lireate-autopub/backups/blog-install-<timestamp>/`, копирует шаблон, патчит CMS-файл одной новости (include + `body.lireate-blog-body`) и шаблон списка `/news` (`section#blog` → `lireate-blog-list-cms.inc.php`), проверяет HTTP `/news/` и одной статьи; при ошибке откатывает. Откат вручную: `scripts/lireate_blog_install.py --rollback <timestamp>`. Не трогает `data/db.php` и корневой `.htaccess`.

Превью списка локально: `bash scripts/lireate_blog_preview_server.sh` → `/blog_preview/list.php` (карточки из `data/blog-articles-index.json`, обложки с `LIREATE_BLOG_PUBLIC_ORIGIN`).

Перед копированием в `--apply` вызывается `lireate_blog_sync_template.py` в office-repo.

`lireate_hosting_publish.py` (lireate-news) пишет только в MySQL; шаблон `template/page/news` выкладывается отдельно.

На странице новости в CMS у `<body>` — класс `lireate-blog-body`.

Подключить include в шаблоне CMS одной новости (см. `template/page/news/README.md`).

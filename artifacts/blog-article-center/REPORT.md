# Blog article center layout — REPORT (draft, filled after artifact run)

## Задача
Юрий Горбачев, 02.12.2026: общий шаблон статьи блога — центр колонки текста, боковые блоки к краям, правый отступ меньше.

## Файлы
- `pages/blog/_shared/lireate-blog-article.css` — источник правды
- `template/page/news/lireate-blog-article.css` — синк через `scripts/lireate_blog_sync_template.py`
- Рендер: `pages/blog/_shared/lireate-blog-layout.inc.php` / `template/page/news/lireate-blog-cms.inc.php`

## Причина старой раскладки
`.lireate-blog-grid` имел `max-width: 1080px; margin: 0 auto` и две колонки (текст + aside). Блок центрировался в области контента справа от `#leftSideBar`, поэтому текст визуально смещён вправо относительно окна; aside шёл сразу за текстом, а не к правому краю viewport.

## Выбор центрирования
Сравнивались:
1. Центр между sidebar и aside — текст ближе к левому меню.
2. **Центр колонки текста на 50vw (геометрический центр окна)** — выбран этот вариант: aside закреплён у правого края (`padding-right` + колонка grid 3), слева — spacer `max(16px, calc(50vw - 320px - var(--lsv7-width, 270px)))`.

## Отступы (desktop ≥1024px)
| | Было | Стало |
|---|------|-------|
| `padding-right` у `#articleBox .lireate-blog-page` | `clamp(16px, 3vw, 28px)` → **28px** на 1440px | **12px** (`--lb-rail-pad-right`) |
| Центрирование текста (центр `.lireate-blog-prose`, 1440px) | **~836px** (ближе к aside) | **720px** (= 50vw) |
| Aside / MAX rail (правый край, 1440px) | ~**1152px** старт | **1403px** (≈ viewport − 12px pad) |

На 1024–1279px, когда rail упирается в `16px`, центр колонки слегка левее 50vw — без пересечений (см. json).

## Проверки Playwright
- `scripts/blog_article_center_artifacts.py before|after`
- Пересечения prose × sidebar/toc/max: **0** на after по всем ширинам 360…2560
- Горизонтальный scroll: **нет**

## Выкладка на хостинг (после merge и «да» Юрия)
```bash
export LIREATE_AUTOPUB_HOME=~/lireate-autopub LIREATE_ENV_FILE=~/lireate-autopub/.env
cd ~/lireate-autopub/office-repo && git fetch origin main && git checkout -B main FETCH_HEAD
"$(cat ~/lireate-autopub/.python-interpreter)" scripts/lireate_blog_install.py --check
"$(cat ~/lireate-autopub/.python-interpreter)" scripts/lireate_blog_install.py --apply
```
`--apply` делает бэкап в `~/lireate-autopub/backups/blog-install-<timestamp>/`, копирует `template/page/news/*`, не трогает `data/db.php` и корневой `.htaccess`.

## Артефакты
- `artifacts/blog-article-center/before/` — прод
- `artifacts/blog-article-center/after/` — прод HTML + CSS ветки (route override)
- `intersections-before.json` / `intersections-after.json`
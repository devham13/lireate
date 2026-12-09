# SEO-аудит 09.12.2026 — исправления в PR (без merge на прод)

Источники: SiteOne, IndexLift, Unlighthouse (главная performance ~0.71 / 67).

## 1. Битые картинки (404) на странице компенсации

| URL в HTML | Причина | Где правится |
|------------|---------|--------------|
| `url(template/img/li.svg)` (×2 в `<style>`) | Относительный путь от deep URL статьи | Контент статьи в **MySQL CMS** (`full_story`); **runtime** `data/lireate-seo-output-fixes.inc.php` → `url(/template/…)` на выводе |
| `url(template/images/icon/face.png)`, `ins.png` | Legacy sidebar в **HTML-комментарии** на проде | **In-place** патч живого `template/parts/leftSideNav.php` на хостинге (`url(/template/…)`); файл **не** в git — см. `reports/seo-20261209/reference/leftSideNav-href-only.diff` |
| Тот же `li.svg` в общем CSS услуг | Inline CSS в **`template/main.php` на хостинге** | Патч `url(/template/…)`: fixture `tests/fixtures/live-render/live-assets/template/main.php` + `lireate_seo_audit_20261209_install.py` для корня сайта |

**Выкладка:** `data/*` → `scripts/lireate_seo_data_hosting_install.py`; точечный патч **существующего** `leftSideNav.php` и `main.php` → `scripts/lireate_seo_audit_20261209_install.py --apply --web-base=$LIREATE_WEB_BASE`; `touch template/main.php` после правок (как в других hosting apply).

**Постоянно в БД (по желанию Юрия, вне этого PR):** UPDATE `full_story` для slug `kompensatsiya_za_narushenie_tovarnogo_znaka_raschet_i_dokazatelstva` — заменить `url(template/` → `url(/template/`, `href="/reg-tz-main"` → `href="/registraciya_tovarnogo_znaka/"`.

## 2. Внутренние ссылки с 301

| Было | Стало (финальный URL) |
|------|------------------------|
| `/findtz` | `/findtz/` |
| `/news/` | `/news` |
| `/registraciya_tovarnogo_znaka` | `/registraciya_tovarnogo_znaka/` |
| `/reg-tz-main` | `/registraciya_tovarnogo_znaka/` |
| Статьи без завершающего `/` (6 slug с главной и аудита) | С `/` |

**В репозитории:** `template/page/home/lireate-home-page.inc.php`, `pages/home/_shared/…`, `template/lireate/lireate-sidebar-v7-content.inc.php`, `pages/_shared/lireate-public-cms-sidebar.inc.php`, `template/lireate/lireate-service-footer.inc.php`. Ссылки `/findtz/` в **живом** leftSideNav — только через hosting install, не через файл в PR.

**На проде дополнительно:** блок «Последние статьи» (`lireate-home-blog-teaser.inc.php` на хостинге, **нет в git**) и ссылки внутри статей в **MySQL** — покрыты `lireate_seo_apply_output_fixes()` до правки БД.

**Не трогали:** произвольные старые статьи с slashless URL вне списка аудита (остаются 301 до отдельного SQL/краула).

## 3. Скорость (безопасное)

- `loading="lazy"` + `decoding="async"` на фото команды на главной (ниже первого экрана).
- Уже на проде: `lireate_hosting_performance_patch.py`, `lireate-blog-performance.inc.php` (LCP обложки статей).

**Не делали в PR:** defer для аналитики/чата, объединение CSS на главной, правки `main.php` performance bundle — риск регрессии форм/Метрики без отдельного QA.

## Файлы для выкладки на REG.RU (после «да» Юрия)

1. `data/lireate-seo-output-fixes.inc.php`, `data/lireate-seo-runtime.php`
2. `template/page/home/*` (home install / sync как обычно)
3. In-place патч `template/parts/leftSideNav.php` на сервере (не из git)
4. Патч `template/main.php` (только `url(/template/…)`)
5. `template/lireate/lireate-sidebar-v7-content.inc.php` (+ sitewide sidebar install при необходимости)
6. `template/lireate/lireate-service-footer.inc.php`
7. Sync `_shared` home: `pages/home/_shared` → корень сайта при home light install
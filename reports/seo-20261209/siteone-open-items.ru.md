# SiteOne — открытые пункты (краул 463 URL)

Источники: `siteone-sitemap-scan.json` (HTML), `siteone-transfer-summary-paths.json` (HTML + ресурсы, Playwright).

## Нет H1

- HTML-краул: **0** path
- Transfer (рендер): **0** path  
- SiteOne на сервере: **3** — path не воспроизведены на текущем sitemap; нужен экспорт из SiteOne.

## Некликабельный телефон

- Transfer: **0** (на всех 463 URL есть `tel:` в DOM, обычно шапка/сайдбар)
- SiteOne: **1** — уточнить path в выгрузке.

## Title вне 30–60 (13 path)

См. `siteone-transfer-summary-paths.json` → `title_outside_30_60_paths`.  
Вероятная пара SiteOne «2 title»: `/portfolio/bentax/`, `/portfolio/elisa-hotels/`.

## Description вне 120–160 (41 path в transfer)

Крайние примеры: `/partners` (95), `/portfolio/elisa-hotels/` (170). См. scan `description_length` в `siteone-open-summary.json`.

## Тяжелее 2,5 МБ с ресурсами

- Transfer: **440** URL (общий шаблон CMS + изображения в статьях)
- Топ по весу: `/34/` (~5,30 МБ), `/5/` (~5,19 МБ) — см. `heavy_top_2_paths_mb` в summary JSON
- HTML-only максимум: `/portfolio` (~452 КБ) — без subresources
# Sitemap index (план P1, без поломки news cron)

Cron и wave2 используют `lireate_fast_indexing.build_sitemap_xml` + `lireate_db_publish.php sitemap_urls` (**lireate-news**).

## Цель

- `sitemap.xml` — **sitemap index** с `lastmod` на дочерних картах.
- `sitemap-static.xml` — пути из `data/lireate-sitemap-static.json` **без** lastmod (кроме `/news` → `articles_max`).
- `sitemap-articles.xml` — статьи и `/news`, `lastmod` из `datetime` в БД.

## Инварианты

- Тот же набор URL, что сейчас (exclude/dedupe из JSON).
- `write_sitemap_atomic` для атомарной записи.
- Не трогать корневой `index.php`; генератор остаётся в cron/news-repo.

## Следующий шаг

- Библиотека: `scripts/lireate_sitemap_index_lib.py` (office-repo).
- Включение: `data/lireate-sitemap-static.json` → `"sitemap_index": {"enabled": true}` (child maps как на проде: `sitemap-articles.xml`, не `sitemap-blog.xml`).
- Cron **lireate-news**: `lireate_fast_indexing.py` + `lireate_sitemap_index_lib.py` из office-repo; на хостинге задать `LIREATE_OFFICE_REPO` (уже есть для services) или синхронизировать `shared/lireate-sitemap-static.json` с `enabled: true`. Deploy после smoke: дочерние карты 200, `url_count` ≥ baseline, cron `:00/:30` без ошибок.
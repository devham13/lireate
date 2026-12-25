# Выкладка: подвал главной (parity с услугами)

**PR:** ожидает merge после одобрения Юрия. **Не мержить и не выкладывать без явного «да».**

## Причина

На `/` подвал `lx-site-footer` рендерится через `lireate_cms_sitewide_footer_render()`, но:

1. В шаблоне главной (`main.php`, не в репозитории) **после** `</footer>` идут inline-блоки с глобальными `p { font: … Georgia; margin-top: 20px }` и устаревшими правилами для `a`.
2. CSS услуг (`lireate-service-dark.css`) на главную **не** подключается.
3. `lireate-blog-footer*.css` в `<head>` bundles недостаточен: часть правил слабее legacy или не доезжает; без позднего листа визуально «мелкие иконки без плашек», слепленные ссылки, Georgia у реквизитов, нулевые боковые отступы на 390.

**Исправление:** `template/css/lireate-home-footer-parity-v1.css` подключается **сразу после** разметки footer (`lireate_cms_sitewide_footer_post_render_link`), селектор `body.lireate-home-light-v4` и `!important` на типографику, nav flex, social-кнопки, padding.

## Файлы на хостинг (DOCROOT сайта)

| Репозиторий | Live |
|-------------|------|
| `pages/_shared/lireate-cms-sitewide-footer-lib.php` | `pages/_shared/lireate-cms-sitewide-footer-lib.php` |
| `template/css/lireate-home-footer-parity-v1.css` | `template/css/lireate-home-footer-parity-v1.css` |
| `pages/_shared/lireate-cms-light-v4-head.inc.php` | `pages/_shared/lireate-cms-light-v4-head.inc.php` (bump `?v=20261208-homefooter2`) |
| Остальные bump `20261208-homefooter2` из коммита | те же пути (конфиги CMS-страниц, не корневой `index.php` / `main.php`) |

`/findtz/` **не** трогать, если уже в порядке.

## Gate MD5 (локально, до выкладки)

После merge ветки:

```bash
md5sum pages/_shared/lireate-cms-sitewide-footer-lib.php \
  template/css/lireate-home-footer-parity-v1.css \
  pages/_shared/lireate-cms-light-v4-head.inc.php
```

Сверить с блоком в отчёте агента / PR.

## Проверка после выкладки

- `https://<host>/` — внизу страницы ссылка `lireate-home-footer-parity-v1.css?v=20261208-homefooter2` **после** `</footer>`.
- Playwright: `LIREATE_PUBLIC_SITE_URL=… node scripts/verify_home_footer_live_parity.mjs` (без `--patch-parity` после деплоя).
- Скриншоты QA: `fix2-home-footer-1440.png`, `fix2-home-footer-390.png`, `prodlenie-ref-390.png` в `/opt/cursor/artifacts/`.
# Preview full-page shots (PR review)

Снято локально: `node stitch_capture.mjs http://127.0.0.1:9888` (PHP preview router, без MySQL).

- Медленный скролл, `loading=eager` на `img`, `img.decode()`, CDP `captureBeyondViewport`.
- Портфолио (`#portfolio2`) в дефолтном превью пустое, как на `/` — нет JSON-fallback у main `portfolio2.php`.
- В отзывах на `/en/` в карточках — русские названия компаний из `preview/data/reviews-export.json` / прод `rewievs`.

Файлы:

| Файл | Страница |
|------|----------|
| `lireate-com-preview-en-home-full-1440.png` | `/en/` 1440 |
| `lireate-com-preview-en-home-full-390.png` | `/en/` 390 |
| `lireate-com-preview-ru-home-full-1440.png` | `/` 1440 |
| `lireate-com-preview-ru-home-full-390.png` | `/` 390 |
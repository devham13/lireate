# Выкладка `robots.txt` (Яндекс)

Канонический шаблон: `shared/robots.txt.yandex-recommended`.

## На REG.RU (docroot)

1. Скопировать файл в `public_html/robots.txt` (перезапись целиком, UTF-8 без BOM).
2. Проверка с машины владельца:
   - `python3 scripts/lireate_seo_robots_yandex_check.py`
   - `python3 scripts/lireate_seo_robots_check.py`
3. В Яндекс Вебмастере: «Проверка robots.txt» → перепроверка сайта.

**Не использовать** директивы `Disallow: /?…` и `Disallow: /*?…` — для UTM, `yclid`, `mode`, `view` применять `Clean-param` (см. шаблон).

`Host:` в robots для Яндекса не нужен (устарел); зеркало задаётся в интерфейсе Вебмастера.
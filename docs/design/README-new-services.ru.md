# Новые landing-страницы услуг (178)

**Дизайн:** эталон live `/avtorskie_prava/` (`pages/services/avtorskie-prava-design`, CSS `ap-design-slopek.css`). Движок шаблона — `pages/services/_landing/`. Тёплая палитра `docs/design/lireate-design-rules.md` относится к главной и отдельным warm-экспериментам, **не** к этим 178 страницам.

Каждая опубликованная страница на диске — **лёгкий каталог** (`index.php`, `.htaccess`, `content.json`, `assets/og-preview.jpg`). Общий движок, CSS/JS, фото команды и отзывов, блоки формы и подвала — в **`/_lireate_nsp_shared/`** (сборка: `pages/new-service-pages/built/_lireate_nsp_shared/`).

## Сборка

```bash
python3 scripts/lireate_new_services_check.py
python3 scripts/lireate_new_services_quality.py slug1 slug2   # тексты, пороги plan
python3 scripts/lireate_new_services_build.py --only slug1,slug2
```

Повторный прогон build пересоздаёт `built/_lireate_nsp_shared/` и `built/<slug>/` детерминированно.

## Общие файлы (бандл)

После build в `built/_lireate_nsp_shared/`:

- `render-page.php`, `render-catalog.php`, `lireate-landing-lib.php`, `blocks/*.inc.php`
- `assets/ap-design-slopek.css`, `assets/ap-design-page.js`, `assets/ap-design-blocks.js`
- `assets/lireate-shared/*` (форма, метрика, lx-nav, lead-mail, messenger)
- `assets/team/*`, `assets/ap-reviews/*`
- `engine/lireate-landing-prose.css`
- `lireate-lead-scripts.inc.php`, `lireate-service-footer.inc.php`, messenger includes
- `.lireate-new-service-shared.json` — манифест для установщика и отката

На странице услуги только: `index.php` (подключает бандл), `.htaccess` (закрывает `content.json`), `content.json`, `assets/og-preview.jpg`, `.lireate-new-service-managed.json`.

## Выкладка на REG.RU

Сначала общий бандл, затем страницы (установщик всегда кладёт shared, если его нет):

```bash
export LIREATE_WWW_PATH=/path/to/www
export LIREATE_ALLOW_HOSTING_INSTALL=yes
python3 scripts/lireate_new_services_build.py --only slug1,slug2
python3 scripts/lireate_new_services_hosting_install.py --install-dir "$LIREATE_WWW_PATH" --apply slug1
```

Корневые `index.php`, `.htaccess`, `mail.php`, `consent-gate.php` **не перезаписываются**. Каталоги без маркера `.lireate-new-service-managed.json` установщик не трогает.

Откат (stamp из строки `BACKUP_STAMP` в логе `--apply`):

```bash
python3 scripts/lireate_new_services_hosting_install.py --install-dir "$LIREATE_WWW_PATH" --rollback 20261222T153000Z slug1
python3 scripts/lireate_new_services_hosting_install.py --install-dir "$LIREATE_WWW_PATH" --rollback 20261222T153000Z _lireate_nsp_shared
```

## Вёрстка и UX (обязательно)

- **Мобиль (320–390):** у колонок `sk-detail-grid` — `min-width: 0`; таблица только в `.sk-detail-table-wrap` с горизонтальной прокруткой; перенос в ячейках; видимые `h1–h3`, `p`, `li`, кнопки не шире viewport.
- **Ссылки:** в светлых блоках — `var(--sk-red)` / hover `var(--sk-accent-2)` как на `/avtorskie_prava/`; не `rgb(0,0,238)`; кнопки `.sk-btn` не наследуют стиль ссылок.
- **Каталог:** карточки `sk-svc-card` — светлый текст на тёмном фоне.
- **Заголовки:** без склейки с `breadcrumb` (`Коротко о главном`, `Что на этой странице`, `Частые вопросы`); это услуги, не статьи; без формулировок про «план».
- **h1:** слова не рвутся (`overflow-wrap: normal` на hero); при необходимости `hero_h1_line` / `hero_h1_accent` в JSON.
- **Сетка содержания:** класс `sk-svc-grid--items-N` (4–7 карточек) — ровная сетка на 1440.
- **Фоновые цифры:** не под таблицами; на ≤900px скрыты.
- Доп. стили — `pages/services/_landing/lireate-landing-prose.css`.

## Browser QA (каждая партия slug)

```bash
python3 scripts/lireate_new_services_build.py --only slug1,slug2
python3 scripts/lireate_new_services_browser_qa.py --start-server
# или: php -S 127.0.0.1:8780 pages/new-service-pages/dev-router.php &
#      python3 scripts/lireate_new_services_browser_qa.py --base http://127.0.0.1:8780
```

Проверяет все собранные slug (и каталог): overflow видимого текста на 320/390/1024/1440; таблица шире экрана только внутри wrap; контраст ≥4.5:1 (крупный текст ≥3:1); нет `rgb(0,0,238)`; слова h1 не рвутся; нет битых `img`.

Скриншоты v3 (с прокруткой до конца и назад):

```bash
python3 scripts/capture_nsp_v3_screenshots.py http://127.0.0.1:8780
```

## Локальный превью

```bash
python3 scripts/lireate_new_services_build.py --only zapatentovat_nazvanie
php -S 127.0.0.1:8780 pages/new-service-pages/dev-router.php
```

## Sitemap

Готовые URL для ручного merge — `data/lireate-new-services-sitemap-pending.json`. Не включать в `sitemap_index` до smoke на хостинге (см. `docs/lireate-sitemap-index-plan.ru.md`).
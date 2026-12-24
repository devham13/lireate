# LIREATE — вёрстка страниц-инструментов «Патентные задачи»

Дата: 24.12.2026. Относится к standalone-маршрутам `/patentnye-zadachi/<slug>/` с классом `body.lx-patent-tool`.

## Цель

Инструменты (калькуляторы, редакторы, генераторы) выглядят как часть сайта LIREATE: **единый тёплый фон** Site Warm V1 (`20261223-warmv3`, `body.lireate-site-warm-v1`), без белых/голубых «стыков» legacy qa-v6, с одной сеткой контента справа от левого меню.

## Порядок подключения CSS (обязательный)

1. `assets/lireate-shared/lireate-service-dark.css` — базовая сетка lx-nav (legacy).
2. `assets/lireate-shared/lireate-patent-tools.css` — контролы инструмента (светлая тема при `lireate-site-warm-v1`).
3. `assets/lireate-shared/lireate-light-v4.css`
4. `/template/css/lireate-qa-v6.css`
5. `/template/css/lireate-patent-center-v1.css` — центрирование оси контента относительно sidebar 250px.
6. `_shared/lireate-service-warm-v1-head.inc.php` → warm overlay **последним в head до patent-tools-warm**.
7. `lireate-patent-tool-catalog-head.inc.php` — sidebar V7 (CSS/JS) + `/template/css/lireate-patent-tools-warm-v1.css`.

JS: `lireate-qa-v6.js` (класс `lxq-patent-tasks`, мобильное меню; не дублировать FAB).  
`lireate-sitewide-sidebar-v7.js` — с левого меню patent-tasks-sidebar-v6.

## Классы body (четыре каталожных инструмента)

```html
<body class="lireate-svc-body lx-patent-tool lx-patent-tool-no-topnav lireate-theme-light-v4 lxq-patent-tasks lsv7-managed lsv7-sidebar-present">
```

- **Без** `blocks/lireate-patent-header.inc.php` (горизонтальное якорное меню запрещено правилом 24.12).
- Крошки `blocks/lireate-patent-breadcrumbs.inc.php` **видимы** перед H1.
- Шрифт: Manrope (warm), без отдельного Inter.
- Левое меню: `template/lireate/lireate-patent-tasks-sidebar-v6.inc.php` — **не менять** markup/href в задачах вёрстки.

## Сетка

- Desktop (≥961px): `patent-center-v1` — контент max **1100px**, gutter `clamp(20px, 2.2vw, 28px)`, отступ слева 250px под sidebar.
- Инструмент: `.lx-tool-grid` — одна колонка &lt;900px, две колонки `minmax(0,1fr) minmax(min(100%,520px),1fr)` на desktop.
- Hero: **без** карточки/рамки; только типографика на `--lsw-page`.
- Подвал `.lx-patent-footer-bar`: разделитель `--lsw-line`, фон страницы, не голубая плашка.

## Запреты

- Не менять тексты, суммы пошлин, формулы и JS-логику ядер (`lireate-patent-*-core.js`).
- Не трогать корневые `index.php`, `.htaccess`, `mail.php`, формы заявок.
- PHP 5.6: без `??`, без `catch (Error)`.

## Эталонные slug (каталог инструментов 24.12.2026)

| URL | Каталог репозитория |
|-----|---------------------|
| `/patentnye-zadachi/poshliny-registraciya/` | `pages/services/patentnye-zadachi-poshliny-registraciya/` |
| `/patentnye-zadachi/redaktor-mktu/` | `pages/services/patentnye-zadachi-redaktor-mktu/` |
| `/patentnye-zadachi/adres-zayavitelya/` | `pages/services/patentnye-zadachi-adres-zayavitelya/` |
| `/patentnye-zadachi/fail-slovesnogo-znaka/` | `pages/services/patentnye-zadachi-fail-slovesnogo-znaka/` |

После правки `_shared/lireate-patent-tools.css`:  
`python3 scripts/lireate_service_sync_shared.py --slug <slug>` для затронутых услуг.

## Проверка

- Viewport **1440** и **390**: нет горизонтального скролла, hero не обрезан под фикс-шапкой, один FAB «Меню».
- Инструмент: расчёт/копирование/скачивание работает в браузере.
- `python3 scripts/lireate_service_lint.py --slug <slug>`
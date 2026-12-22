# LIREATE — правила дизайна (Warm главная)

**Одобрено Юрием 22.12.2026:** только тёплый фон и шрифты Manrope + Inter Tight на продакшен-главной `/`. Разметка, тексты, меню, кнопки, формы и скрипты — **как на live** (см. `LIREATE_PUBLIC_SITE_URL` / `PUBLIC_SITE_HOST`).

Дополняет `docs/lireate-design-system-v4.ru.md`.

---

## Принцип внедрения

- **База:** HTML/CSS/JS живой главной без изменений символов.
- **Надстройка:** `template/css/lireate-home-warm-v1.css` подключается **последним** на home (маркер `lireate-home-warm-v1-install:v1` в head snippet) + `template/css/lireate-home-font-v1.css`.
- **Не перекрашивать:** `#leftSideBar`, подвал (`footer.lx-site-footer`, `.footer-ap`).

---

## Палитра

| Токен | HEX |
| --- | --- |
| page | `#F8F6F2` |
| page-alt | `#F0ECE4` |
| card | `#FFFFFF` |
| ink | `#1F212C` |
| muted | `#4A5C72` |
| line | `#D8E2EE` |
| red (primary CTA) | `#E32020` |
| link | `#0F4DB8` |

Чередование фона — **на всю ширину** области контента справа от меню (`box-shadow: 0 0 0 100vmax` + `clip-path`), не только внутри `.wrap`.

---

## Типографика

- **Manrope** 400–800 — `p`, `li`, `strong`, кнопки, UI (woff2 с кириллицей в `template/fonts/manrope/`).
- **Inter Tight** 500–800 — `h1`–`h3`, цифры (`template/fonts/inter-tight/`).
- Текст и заголовки секций — **влево**, без `justify` от legacy CMS.
- Заголовки карточек: `letter-spacing` не уже **-0.02em**.

---

## Отступы и UX

- Верх секций (desktop): **72–96px**; mobile: **48–64px** — заголовок не прилипает к кромке полосы.
- `label.lx-consent`: одна строка рядом с чекбоксом (flex row), не столбик по словам.
- Mobile `#topBar`: логотип, бургер и телефон **контрастны** на `#F8F6F2`.
- `#floatingBlock` не перекрывает hero-текст и CTA (сдвиг/отступы в warm-v1).
- **Не задавать `overflow: hidden` / `overflow-x: hidden` на `html` или `body`.** Это ломает `position: sticky` у `#lh4Subnav` и `#ln3AnchorBar`. Для защиты от горизонтальной прокрутки — только `overflow-x: clip` (и при необходимости `overflow-y: visible`, как на live).

---

## QA-скриншоты

`scripts/capture_home_warm_live.py` — Playwright на live URL, инъекция font+warm CSS, без POST на `mail.php`.

Артефакты: `home-warm4-*` (с warm) и `live4-*` (без); отличия только цвета, шрифты, отступы.

---

## Файлы PR (минимум)

1. `template/css/lireate-home-warm-v1.css`
2. `template/css/lireate-home-font-v1.css` + `template/fonts/inter-tight/*.woff2` (+ manrope при необходимости на хостинге)
3. Подключение в `pages/home/_shared/lireate-home-page.inc.php` и зеркале `template/page/home/lireate-home-page.inc.php` (после Google Fonts, перед `#lireate-home-light-v4`)

Не трогать: корневой `index.php`, `.htaccess`, `mail.php`, контент блоков главной на live.
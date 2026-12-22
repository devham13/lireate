# LIREATE — правила дизайна (Warm V5 главная)

**Одобрено Юрием 22.12.2026** (образец ds3): тёплый фон и шрифты Manrope + Inter Tight для продакшен-главной `/`.

Дополняет `docs/lireate-design-system-v4.ru.md`. На главной применяется только scope `body.lireate-home-light-v4`; остальные страницы не меняются этим PR.

---

## Палитра (главная)

| Токен | HEX | Применение |
| --- | --- | --- |
| `page` | `#F8F6F2` | Фон страницы справа от меню до края |
| `page-alt` | `#F0ECE4` | Чередование секций, motion-strip |
| `card` | `#FFFFFF` | Карточки услуг, CTA, форма |
| `ink` | `#1F212C` | Заголовки, основной текст |
| `ink-secondary` | `#4A5C72` | Второстепенный текст |
| `line` | `#D8E2EE` | Рамки |
| `red` | `#E32020` | Primary CTA |
| `blue-link` | `#0F4DB8` | Ссылки в тексте |
| `blue-focus` | `#3A86FF` | Focus outline (не основной текст ссылки) |

Без голубого градиента в hero и без `radial-gradient` на карточках услуг. Фон секций на всю ширину колонки контента; внутренние `.wrap` прозрачные.

---

## Типографика (главная)

- **Manrope** 400–800 — body, UI, абзацы и списки hero (локальные woff2, `font-display: swap`).
- **Inter Tight** 500–800 — H1–H3, цифры статистики (локальные woff2 в `template/fonts/inter-tight/`).
- Подключение: `template/css/lireate-home-font-v1.css` в head snippet главной (`lireate-home-light-v4-install-head:v1`).
- **Выравнивание:** внутри `#lireate-home-light-v4` весь текст и заголовки секций — **влево** (`text-align: left`). Не наследовать из legacy CMS shell глобальные `justify` / Georgia для `p` и `h2`.
- Заголовки вроде «Кейсы и экспертный опыт», «Люди, которые защищают» — без растягивания по ширине (`word-spacing: normal`).

---

## Мобильное меню (≤1150px)

- Компактная шапка **`#topBar`**: логотип (`/template/images/logo/logo.svg`), иконка телефона, кнопка бургера — открывает `#leftSideBar` (`lsv7-open`).
- Скрыты: `#lsv7-mobile-toggle` (красная плавающая «Меню» sitewide v7), дубли `.lh4-home-header-menu`, `.ln3-anchor-mobile-bar`, legacy `.hamburger`.
- На десктопе (>1150px): якорная полоса `lh4-subnav`; опциональная кнопка «☰ Меню» только в subnav (не на мобильной).
- Без горизонтальной прокрутки (`overflow-x: hidden` на `body.lireate-home-light-v4`).

### Плавающие виджеты

- `#floatingBlock` (мессенджеры) **не перекрывает** hero-текст («Через 15 минут…» и др.): на главной ≤1150px сдвиг вверх (`bottom: ~88px`) и отступ у `.hero-note`; битые декоративные иконки менеджера скрыты.
- Любые fixed-кнопки не должны закрывать читаемый первый экран; при конфликте — уменьшить overlap (padding контента или позиция виджета), а не обрезать текст.

---

## Левое меню

Menu-01 (`template/parts/leftSideNav.php`, PR #283): **Направления / Бюро / Полезное**, без фото в меню.

На главной сохраняются отступы шапки menu-01 (логотип не вплотную к краю; стрелки аккордеона выровнены как на live). Глобальный `lireate-sidebar-menu-01.css` не ослаблять ради home — точечные overrides только в `lireate-home-light-v4.css`.

---

## Фото команды

- В превью и QA — **реальные** `template/images/team/*` с хостинга, не заглушки с наложенным «LIREATE / Команда Лирейт» на hero.
- JS `portrait-fallback` только при ошибке загрузки; не срабатывать до события `load`.

---

## Файлы выкладки (порядок)

1. `template/fonts/inter-tight/*.woff2`
2. `template/fonts/manrope/*.woff2` (уже на хостинге; проверить наличие)
3. `template/css/lireate-home-font-v1.css`
4. `template/css/lireate-home-light-v4.css`
5. `template/js/lireate-home-light-v4.js`
6. `template/page/home/*` и `pages/home/_shared/*` (копирует `lireate_home_light_v4_install.py`)
7. Обновление `template/main.php` head snippet (маркер `lireate-home-light-v4-install-head:v1`, версия `HOME_CSS_VERSION` из `scripts/lireate_light_v4_asset_version.py`)
8. Пересборка CSS-бандлов performance (`lireate_home_light_v4_install.py --apply` → `rebuild_performance_bundles`)

Не трогать: корневой `index.php`, `.htaccess`, `mail.php`, `consent-gate.php`, `inc/lireate-amo-lead.php`.

---

## Скриншоты QA (Warm V5)

`scripts/capture_home_warm_prod.py` — fixture `tests/fixtures/live-render/after/home.html` + CSS/JS ветки; изображения `/template/images/*` проксируются с live при `LIREATE_PUBLIC_SITE_URL`. Артефакты: `home-warm3-top/full-1440`, `home-warm3-top/full-390`.
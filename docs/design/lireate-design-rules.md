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

- **Manrope** 400–800 — body, UI (локальные woff2, `font-display: swap`).
- **Inter Tight** 500–800 — H1–H3, цифры статистики (локальные woff2 в `template/fonts/inter-tight/`).
- Подключение: `template/css/lireate-home-font-v1.css` в head snippet главной (`lireate-home-light-v4-install-head:v1`).

---

## Мобильное меню (≤1150px)

- Одна кнопка **«☰ Меню»** в `lh4-subnav` (класс `.lh4-home-header-menu`), открывает `#leftSideBar` через `lsv7-open`.
- Скрыты: `#lsv7-mobile-toggle`, `.ln3-anchor-mobile-bar` («Разделы»), legacy бургер и `#topBar`.
- Без горизонтальной прокрутки (`overflow-x: hidden` на `body.lireate-home-light-v4`).

---

## Левое меню

Menu-01 (`template/parts/leftSideNav.php`, PR #283): **Направления / Бюро / Полезное**, без фото в меню.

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

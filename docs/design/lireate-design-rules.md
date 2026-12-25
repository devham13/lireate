# LIREATE — правила дизайна (согласование Warm V5)

Дата: 22.12.2026. Основано на аудите публичного сайта (декабрь 2026) и референсах юридических сайтов с off-white фоном. Дополняет `docs/lireate-design-system-v4.ru.md`; при внедрении в прод эти значения **заменяют** чисто белый `--lh4-bg: #ffffff` там, где согласовано.

**Одобрено Юрием 22.12.2026 (тёплая главная `/`):** Manrope + Inter Tight, фон `page` `#F8F6F2` — через `template/css/lireate-home-warm-v1.css` поверх live-разметки главной.

Фирменный красный **#E32020** сохраняется. Для **текста и ссылок** — **#0F4DB8** (на `page` **7.0:1**). **#3A86FF** — только focus-кольца и декоративные акценты (на `page` для текста **3.22:1**, AA не проходит).

---

## 1. Палитра (HEX, контраст WCAG 2.1 AA на указанной паре)

| Токен | HEX | Применение | Контраст с основным текстом |
| --- | --- | --- | --- |
| `page` | `#F8F6F2` | Фон страницы (тёплый off-white, не #FFF) | — |
| `page-alt` | `#F0ECE4` | Чередование секций, полоса статистики | — |
| `panel` | `#F4F8FC` | Hero-подложка, раскрытые шаги, hover меню | — |
| `card` | `#FFFFFF` | Карточки услуг, CTA, форма | — |
| `ink` | `#1F212C` | Заголовки, основной текст | **15.8:1** на `page` |
| `ink-secondary` | `#4A5C72` | Второстепенный текст ≥14px | **6.4:1** на `page` |
| `ink-caption` | `#5B6E84` | Подписи, eyebrow, метки ≥12px | **4.6:1** на `page` |
| `line` | `#D8E2EE` | Рамки, разделители | — |
| `red` | `#E32020` | Бренд, основной CTA, активная линия | Белый текст на кнопке **4.67:1** |
| `red-hover` | `#C71313` | Hover основной кнопки | — |
| `blue-link` | `#0F4DB8` | Ссылки и интерактивный текст на светлом фоне | На `page` для 16px **7.0:1** |
| `blue-focus` | `#3A86FF` | Focus outline, иконки, декор (не основной текст ссылки) | На `page` для текста **3.22:1** — только не текст |
| `blue-soft` | `#EEF4FA` | Подложки иконок, мягкий фон | — |
| `footer` | `#0B0B1F` | Подвал (без изменений) | `#F8FAFC` **18.5:1** |
| `footer-muted` | `#94A3B8` | Текст в подвале | **7.6:1** на `footer` |

**Запрещено:** сплошные тёмные секции на светлых страницах (кроме подвала), серые «пласты» #EEE без смысла, фиолетовые градиенты, чистый `#FFFFFF` как единственный фон экрана, текст `#7A8CA3` и светлее для подписей 11–12px (на live — FAIL AA).

---

## 2. Типографика

**Шрифты (Google Fonts, кириллица, OFL):**

- Текст: **Manrope** 400, 500, 600, 700.
- Заголовки: **Inter Tight** 700, 800.

**Запрещено на публичных страницах LIREATE:** Open Sans, Rubik, Unbounded, Marmelad, Inter 300 для H1/H2, смешение >2 гарнитур на одной странице.

| Элемент | Desktop | Mobile | Начертание | Межстрочный |
| --- | --- | --- | --- | --- |
| H1 | `clamp(36px, 4.2vw, 60px)` | `clamp(32px, 8vw, 42px)` | 800 | 1.05–1.1 |
| H2 секции | `clamp(30px, 3.4vw, 50px)` | `clamp(26px, 6vw, 34px)` | 800 | 1.08 |
| H3 карточки | 24–28px | 22–24px | 800 | 1.12 |
| Body | 16px | 16px | **400** (не 300) | **1.65** |
| Lead | 17–18px | 16–17px | **500** | 1.7 |
| Eyebrow / kicker | 11px | 11px | **700**, UPPERCASE | 1.35, цвет `ink-caption` |
| Кнопка | 13–14px | 13px | 700–800 | 1.3 |
| Ссылка в тексте | наследует body | — | 600–700, цвет `blue` | — |
| Верхняя строка `.lh4-subnav` (пункты) | `clamp(13px, 1.05vw, 18px)` | скрыта ≤1150px | **600** (активный **700**), Inter, `#1f212c` | 1.35 |
| Телефон в `.lh4-subnav` | `clamp(15px, 1.05vw, 18px)` | ln3 mobile bar | **650**, Inter, `#1f212c` | 1.35 |

**Важно:** якорная шапка `.lh4-subnav` визуально совпадает с левым меню menu-01 (`template/css/lireate-sidebar-menu-01.css`), не с Manrope/blue-link тела страницы.

**Страницы услуг (24.12.2026):** верхняя шапка `lx-nav-pill` **центрируется** в колонке справа от меню (desktop: ссылки по центру пилюли); **видимой** полосы крошек **нет**; зазор hero под пилюлей — нормальный (особенно mobile 390). `BreadcrumbList` — JSON-LD. Исключение без верхних якорей: zashchita (`lireate-svc-no-anchor-nav`).

---

## 3. Сетка и отступы

- Контент: `max-width: 1280px`, боковые поля `clamp(16px, 3vw, 24px)`.
- Секция: вертикальный padding `clamp(56px, 8vw, 100px)`; при чередовании фона — без лишних «белых дыр».
- Desktop с левым меню 270px: контент в полосе справа; на ≤1150px — одна колонка.
- Минимальная зона нажатия: **44×44px**.

### Первый экран и фон (Warm V5, образец)

- Справа от меню до правого края viewport — **ровный** `page` (`#F8F6F2`), без голубого градиента в hero и без белых полос по бокам узкого контейнера (фон задаётся на `body`, `.lireate-public-cms-content`, обёртках CMS и `#lireate-home-light-v4`).
- Фон секций главной — на всю ширину колонки контента; внутренние `.wrap` / сетки **прозрачные**, чтобы не было «стыков» между заголовком секции и карточками.
- Карточки услуг в блоке «Направления» — **белые** (`card`), без голубого `radial-gradient` в углу.

---

## 4. Радиусы и тени

- Карточка: `border-radius: 24px`, `border: 1px solid line`, тень `0 12px 32px rgba(31, 33, 44, 0.06)`.
- Кнопка: `14px` (pill для вторичных — `999px` только для чипов).
- Hover карточки: `translateY(-4px)` max, красная линия 2px сверху или слева.

---

## 5. Компоненты

### Кнопки

- **Primary:** фон `red`, текст `#FFF`, hover `red-hover`.
- **Secondary:** белая карточка, border `ink`, hover border `blue`.
- На главной и услугах **один** стиль primary (красный), не чёрные кнопки на одних страницах и красные на других.

### Company-страницы (warm + `lireate-company-pages-v5`)

Страницы: `/team`, `/o_kompanii`, `/contacts`, `/partners`, `/docs`.

- **Бейджи** над заголовками карточек (`.lireate-*-badge`, в т.ч. `--green`): фон **`red` `#E32020`** (`var(--lsw-red)` / `--lsv7-red` у «Оставить заявку»), текст **`#FFFFFF`** (контраст **4.67:1**). **Не** зелёный `#047857` / `#059669`.
- **Hero-пилюли** (Max, Telegram, WhatsApp, телефоны): все **белые** (`card` + `line`), текст `ink` — один стиль; pill `--solid` **не** красный и **не** зелёный.
- Реализация: блок Company v5 в `template/css/lireate-site-warm-v1.css` (после `lireate-site-warm-v1-bg-unify.css`).

### Карточки услуг

- Белые на `page` / `page-alt`, водяной знак 8–12% opacity, текст не перекрыт.

### Формы

- Поля: фон `#FFF`, border `line`, focus `outline 3px #3A86FF`.
- Согласия: ссылки только `/private_data` и `/politika_konfidencialnosti`.

### Хлебные крошки (UI)

- Под верхним меню **нет** видимой полосы «Главная / Услуги / …» и **нет** дропдауна «Услуги ▾» в крошках (24.12.2026, Ю. Горбачев).
- **BreadcrumbList JSON-LD** остаётся в `<head>` / JSON-LD блоках страницы.
- CSS: `template/css/lireate-no-visible-breadcrumbs-v1.css` (+ дубли в `pages/services/_shared/lireate-light-v4.css`).

### Верхнее меню `lx-nav-pill` (центрирование, 24.12.2026)

- Плашка **по центру** колонки контента (справа от sidebar на desktop): логотип слева, **группа якорей по центру плашки**, кнопка «Оставить заявку» справа.
- Подключение на standalone-услугах: `lireate-service-warm-v1-head.inc.php` → `lireate-svc-topnav-center-head.inc.php` → `lireate-svc-topnav-center.css` (селектор `body.lireate-svc-body…:has(.lx-nav-pill)`; класс `lireate-svc-topnav-center` — опциональный алиас).
- **Исключение:** `/dogovory/` — без `lx-nav-pill` с якорями (PR #307); warm-head для dogovory **не** тянет topnav-center.
- CMS-страницы с `.lh4-subnav`: полоса якорей уже с `margin: 0 auto` (`lireate-global-subnav-light-v4.css`).
- Standalone `/dogovory/` — отдельная вёрстка (см. PR #307), в общий rollout не смешивать.

### Левое меню

- Разметка и группы — **menu-01** (`template/parts/leftSideNav.php`, секции **Направления / Бюро / Полезное**), стили `lireate-sidebar-menu-01.css` + `lireate-sitewide-sidebar-v7.css` (эталон — PR #283 / ветка `cursor/sidebar-menu-article-v2-c394`). Не использовать legacy `lireate-public-cms-sidebar.inc.php` на новых образцах.
- Фон `#FFFFFF` или `#FBFAF7`, без фото в меню.
- Заголовки групп: `ink-caption`, **не** `#7A8CA3`.
- Иконка «свернуть» и подпись «Документы» не обрезаются; размеры клика ≥44px.
- CTA «Обратный звонок»: белый текст на `red` — контраст OK; не дублировать тёмный текст на красном.

### Фото

- `object-fit: cover`, фиксированные aspect-ratio; не растягивать.
- Hero-эксперт: только подтверждённые файлы из репозитория.

---

## 6. Мобильная кнопка «Меню» (обязательное правило)

**Проблема на live:** `#lsv7-mobile-toggle` fixed `left:14px; bottom:18px` (на услугах `bottom:88px`) перекрывает подписи под фото и списки.

**Правило:**

1. На ширине ≤1150px — **одна** кнопка открытия меню в sticky **subnav** (шапке контента). Не показывать одновременно `#lsv7-mobile-toggle`, бургер legacy CMS и кнопку «Разделы» (`.ln3-anchor-mobile-bar`).
2. FAB «Меню» **не** ставить в левый нижний угол поверх контента (не перекрывать hero, в т.ч. строку про финансовую гарантию).
3. Допустимые позиции, если subnav нет на типе страницы:
   - **A:** `right: 14px; top: calc(env(safe-area-inset-top) + 12px); bottom: auto`.
   - **B:** встроить в sticky subnav (образец Warm V5 preview).
4. Нижняя панель `.lx-mobile-bar` (Позвонить / Telegram / Max / Заявка) остаётся; контент и подвал получают `padding-bottom` не меньше высоты панели + 16px.
5. Блок команды на образцах: фото сотрудников не оставлять пустыми кругами — `loading="eager"` или дождаться загрузки перед скриншотом QA.

---

## 7. Запрещено

- Копировать чужие тексты, фото, логотипы, код референсов.
- Вымышленные кейсы, отзывы, цифры, лица.
- `meta robots noindex` на прод-страницах.
- Публикация превью на прод без отдельного PR и QA.
- Снижение контраста ради «воздуха» ниже AA для рабочего текста.

---

## 8. Превью и внедрение

- Образец: `design-proposals/lireate-warm-v5-preview/` — `noindex`, форма не отправляет заявки.
- Локально: `php -S 127.0.0.1:19180 design-proposals/lireate-warm-v5-preview/router.php`
- После согласования: отдельная ветка, токены в `lireate-light-v4.css` / `lireate-home-light-v4.css`, унификация шрифтов на `/news` и legacy `/avtorskie_prava/`.

---

## 9. Новые страницы услуг (178-plan)

План `data/new-service-pages/` (`pages/services/_landing/`) — отдельный Slopek-стиль; site-warm на NSP **не** навешиваем (slug-исключения). Live `/avtorskie_prava/` (`avtorskie-prava-design`) с **24.12** входит в общее молочное полотно через site-warm + блок `sk-page` в `lireate-site-warm-v1-bg-unify.css`.

## 10. Site-wide warm (legacy + CMS)

**Правило Юрия (24.12.2026, warmv7):** на **всех** публичных страницах одно молочное полотно **`#F8F6F2`** (`--lsw-page` / `--lhw-page`), как `/news/`, без белых/серых подложек секций и без «двойного молока»; **белым** (`#FFFFFF`) остаются только карточки, формы и явные UI-панели. Тёмные сметы/hero-блоки (где согласовано в макете) не перекрашиваем. Исключения: главная (отдельный `lireate-home-warm-v1.css`), NSP `_landing/` (`body.sk-page` в плане 178), каталог `/uslugi_po_tovarnym_znakam/`, `/dogovory/` — отдельные ветки.

- CSS: `template/css/lireate-site-warm-v1.css` + `lireate-site-warm-v1-bg-unify.css` + `lireate-home-font-v1.css`, версия `LIREATE_SITE_WARM_V1_VERSION`.
- PHP: `pages/_shared/lireate-site-warm-v1-lib.php` — проверка URL и slug-исключений (см. `docs/design/warm-rollout-inventory.md`).
- Подключение: `lireate-template-warm-v1-head.inc.php` (CMS `/docs`, company), локальный warm head в `avtorskie_prava/assets` (standalone), `lireate-service-warm-v1-head.inc.php` (услуги в `pages/services/*/`) — **после** тематических CSS.
- **Не** `overflow-x: hidden` на `html`/`body` — только `overflow-x: clip`.
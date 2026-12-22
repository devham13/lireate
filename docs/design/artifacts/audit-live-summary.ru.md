# Аудит публичного сайта — краткая сводка (22.12.2026)

Полные скриншоты: `docs/design/artifacts/audit-live-*.png` (копии с `/opt/cursor/artifacts/`).

## Разнобой шрифтов

| URL | body | H1 |
| --- | --- | --- |
| `/` | Open Sans 16px/400 | Open Sans 800 |
| `/registraciya_tovarnogo_znaka/` | Manrope 16px | Inter Tight 800 |
| `/registraciya_programm_evm/` | Manrope 16px | Inter Tight 800 |
| `/avtorskie_prava/` | Inter 16px | Inter **300** |
| `/news` | Rubik 16px | Unbounded 64px (внутри span) |

## Фон и «белоснежность»

На главной и услугах Light V4: фон `#FFFFFF`, hero-подложка `#F7FBFF`. Долгие страницы без чередования тона — эффект «слепящего» экрана.

## WCAG FAIL (измерено)

| Место | Цвета | Ratio |
| --- | --- | --- |
| Главная: подпись этапа «ПОДРОБНО ОБ ЭТАПЕ» | `#62809c` на `#fff` | 4.13 |
| Главная: process caption | `#6d88a3` на `#fff` | 3.68 |
| Sidebar: «НАПРАВЛЕНИЯ» и др. | `#7a8ca3` на `#fff` | 3.44 |
| `/news`: рубрика карточки | `#a7b0c8` на `#fff` | 2.17 |
| `/news`: CTA в sidebar | `#1f212c` на `#e32020` | 3.42 |

## Мобильная кнопка «Меню»

На `/registraciya_programm_evm/` при 390px FAB `#lsv7-mobile-toggle` (fixed left 14px, bottom ~709px) перекрывает ФИО и описание под фото эксперта. См. `audit-live-evm-390-menu-overlap-*.png`.

## Сверка с репозиторием

- `template/css/lireate-home-light-v4.css` — `--lh4-bg:#ffffff`, Manrope в scope, но live главная отдаёт **Open Sans** (legacy CMS слой).
- `template/css/lireate-sitewide-sidebar-v7.css` — мобильный toggle bottom-left, строки 74–77.
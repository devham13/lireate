# Отчёт: согласование Warm V5 (22.12.2026)

Этап согласования. Прод не менялся.

## PR и CI

См. ссылку в комментарии агента после push (ветка `cursor/home-warm-design-preview-5768`).

## Главные проблемы текущего дизайна (live)

1. **Фон `#FFFFFF`** на главной и услугах — длинный «белоснежный» экран без тёплого тона секций.
2. **Четыре системы шрифтов:** Open Sans (главная), Manrope+Inter Tight (услуги), Inter 300 (авторские права), Rubik+Unbounded (блог).
3. **Слабый контраст подписей:** sidebar `#7A8CA3` (3.44:1), подписи этапов на главной 3.68–4.13:1, блог `#A7B0C8` (2.17:1).
4. **Lead 300 weight** на главной (`#50617C`, 18px) — визуально бледно.
5. **FAB «Меню»** fixed слева снизу на 390px перекрывает текст под фото на `/registraciya_programm_evm/`.
6. **Кнопки primary:** красные на главной/блоге, **чёрные** на страницах услуг Light V4.

Детали: `docs/design/artifacts/audit-live-summary.ru.md`.

## Референсы (принципы, не копипаст)

| URL | Принцип |
| --- | --- |
| https://www.freshfields.com/ | Тёплый крем `#F9F8ED`, чёрный текст, крупный serif в hero |
| https://www.nortonrosefulbright.com/ | Тёплый серый фон, body 19px, serif display, красный только на акцентах |
| https://www.stevens-bolton.com/ | Крем + navy текст вместо чистого чёрного |
| https://www.sullcrom.com/ | Крем + панели `#EFECE6` для ритма |
| https://www.sidley.com/ | Нейтральный off-white `#F9F9F9`, serif/sans пара |
| https://www.hlk-ip.com/ | IP-фирма: холодный off-white, лёгкий геометрический заголовок |

Скриншоты: `docs/design/artifacts/references/`.  
**Не найдено:** доступных российских юрфирм с off-white фоном (проверены tovarnyj-znak.ru, gorodissky, pgplaw, oblon, knm-group, sabaev и др.).

## Итоговые палитра и шрифты

- Палитра: `docs/design/lireate-design-rules.md` (page `#F8F6F2`, alt `#F0ECE4`, ink `#1F212C`, red `#E32020`).
- Шрифты: **Manrope** (текст) + **Inter Tight** (заголовки), body 16px/400, lead 17px/500.

Лист: `docs/design/artifacts/palette-type-spec.png`.

## Артефакты (пути)

| Файл | Описание |
| --- | --- |
| `design-proposals/lireate-warm-v5-preview/` | Превью-страница (noindex) |
| `docs/design/lireate-design-rules.md` | Правила |
| `docs/design/artifacts/warm-preview-home-fold-1440.png` | Образец, первый экран 1440 |
| `docs/design/artifacts/warm-preview-home-fold-390.png` | Образец, первый экран 390 |
| `docs/design/artifacts/warm-preview-home-full-1440.png` | Образец, полная страница 1440 |
| `docs/design/artifacts/warm-preview-home-full-390.png` | Образец, полная страница 390 |
| `docs/design/artifacts/compare-home-fold-1440.png` | Сейчас / предлагается 1440 |
| `docs/design/artifacts/compare-home-fold-390.png` | Сейчас / предлагается 390 |
| `docs/design/artifacts/audit-live-home-1440-fold.png` | Live главная 1440 |
| `docs/design/artifacts/references/ref-*.png` | Референсы |

## Ограничения

- PHP на VM установлен для съёмки (8.3); код превью совместим с PHP 5.6 (без `??`, без `catch (Error)`).
- Российские off-white референсы не открылись или имеют белый фон — подставлены международные юрфирмы.
- Визуальная проверка превью — локальная съёмка; после согласования нужен отдельный PR на прод-токены.
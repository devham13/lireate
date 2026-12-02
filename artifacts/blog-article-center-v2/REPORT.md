# Blog article center — v2 QA (для Юрия)

## Исправления после ревью #219

1. **Правая колонка (TOC + MAX):** grid из 4 треков — spacer | текст | `1fr` | aside. На 1024–2560 `asideRightGapPx` = **12px** (viewport − aside.right).
2. **Скрины:** основной набор — **viewport/** (не fullPage). `fullpage/kompensatsiya-1440x900-fullpage.png` только как пояснение артефакта fixed-sidebar.
3. **Плавающий виджет:** на ≥1024px ` #floatingBlock` сдвинут влево от aside; пересечений toc/max/aside × widget в **after** нет.

## Центр текста (50vw)

| Ширина | `proseCenterDeltaPx` (after) | Комментарий |
|--------|------------------------------|-------------|
| 1440 | ~0 | центр на 50vw |
| 1920 / 2560 | 0 | центр на 50vw |
| 1280 | ~−24px | лёгкий сдвиг из-за rail min 16px |
| 1024 | ~−159px | 50vw + aside 300px не помещаются — сдвиг влево, пересечений **0** |

## Отступ справа

| | Было (прод, 1440) | Стало (after) |
|---|-------------------|---------------|
| aside gap | ~**28px** (и **158–478px** пустоты на 1920–2560) | **12px** у края |
| padding-right page | до **28px** | **12px** |

## Левое меню на скринах

На **fullPage** fixed `#leftSideBar` виден только полосой у верхнего края — артефакт съёмки (см. `NOTES.md`). На **viewport/** высота сайдбара = высота вьюпорта (900/1080/…), ширина **270px** — как на проде.

## Файлы CSS

- `pages/blog/_shared/lireate-blog-article.css`
- `template/page/news/lireate-blog-article.css` (sync)

## Выкладка (после «да»)

`scripts/lireate_blog_install.py --check` → `--apply` (бэкап `~/lireate-autopub/backups/blog-install-<timestamp>/`).
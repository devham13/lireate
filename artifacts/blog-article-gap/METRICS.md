# Blog article — симметрия зазоров (меню↔статья = статья↔оглавление)

PR #219: **closed**, не смержен (`mergedAt: null`).

Метод: Playwright на проде (before) и с подменой `lireate-blog-article.css` из ветки (after).  
Зазоры: `leftGapPx` = правый край сайдбара → левый край `#blog-article`; `rightGapPx` = правый край `.lireate-blog-main` → левый край карточки TOC; `gapDeltaPx` = left − right (цель |Δ| ≤ 8px).

## До (prod, gaps-before.json)

| Статья | 1280 L/R/Δ | 1440 L/R/Δ | 1920 L/R/Δ | 2560 L/R/Δ |
|--------|------------|------------|------------|------------|
| promyshlennyy | 38.4 / 38.4 / **0** | 43.2 / 43.2 / **0** | 48 / 234 / **−186** | 48 / 874 / **−826** |
| kompensatsiya | 38.4 / 38.4 / **0** | 43.2 / 43.2 / **0** | 48 / 234 / **−186** | 48 / 874 / **−826** |
| proverka | 38.4 / 38.4 / **0** | 43.2 / 43.2 / **0** | 48 / 234 / **−186** | 48 / 874 / **−826** |

На 1920+ прод даёт большой правый зазор (TOC не у правого края колонки).

## После (ветка, gaps-after.json)

| Статья | 1280 L/R/Δ | 1440 L/R/Δ | 1920 L/R/Δ | 2560 L/R/Δ |
|--------|------------|------------|------------|------------|
| promyshlennyy | 28.2 / 28.2 / **0** | 31.7 / 31.7 / **0** | 40 / 40 / **0** | 40 / 40 / **0** |
| kompensatsiya | 28.2 / 28.2 / **0** | 31.7 / 31.7 / **0** | 40 / 40 / **0** | 40 / 40 / **0** |
| proverka | 28.2 / 28.2 / **0** | 31.7 / 31.7 / **0** | 40 / 40 / **0** | 40 / 40 / **0** |

Все замеры: `horizontalScroll: false`.

## Скриншоты (ветка / after)

| Viewport | Файл |
|----------|------|
| 1440 | `artifacts/blog-article-gap/after/viewport/promyshlennyy-1440.png` |
| 1920 | `artifacts/blog-article-gap/after/viewport/promyshlennyy-1920.png` |
| 390 | `artifacts/blog-article-gap/after/viewport/promyshlennyy-390.png` |

Референс до (prod): `artifacts/blog-article-gap/before/viewport/promyshlennyy-{1440,1920,390}.png`.

Скрипт: `python3 scripts/blog_article_gap_artifacts.py before|after`
# PR: SEO главной только через output-filter (без шаблонов home)

## Scope

- **ITEM 1:** trailing slash для 3 статей блога + `https://HOST/news/` → `…/news` (curl: без слэша 301, со слэшем 200; `/news` 200, `/news/` 301).
- **ITEM 2:** aria-label на карточках, `loading="lazy"` + 350×525 на `team-card`, FAQPage + HowTo из DOM `#faq` / `.process-card`, `defer` на `lireate-lead-mail.js`.
- **Шаблоны home не менялись** — превью = fetch prod `/` + `lireate_seo_apply_output_fixes()`.

## Маркеры (live HTML → после фильтра, PHP)

| Маркер | До | После |
|--------|-----|--------|
| bytes | 174460 | ~178854 |
| team-card | 15 | 15 |
| expert-card / expert-photo | да | да |
| team img `loading="lazy"` | 1 | 15 |
| blog-more `aria-label` | 0 | 3 |
| link-arrow без aria | 12 | 2* |
| FAQPage JSON-LD | нет | да (4 Q&A) |
| HowTo JSON-LD | нет | да |
| lead-mail `defer` | нет | да |
| href из списка 301 на `/` | 4 | **0** |

\*Два `link-arrow` вне блоков service/case/blog-card (другая разметка) — не трогали, чтобы не поломать вёрстку.

Полный JSON: `reports/seo-20261209/home-filter-markers.json`.

## Скриншоты (live + filter, hero + team + blog + footer)

- `reports/seo-20261209/screenshots/filteronly-preview-home-desktop-1440.png`
- `reports/seo-20261209/screenshots/filteronly-preview-home-mobile-390.png`

(Для сравнения с prod без фильтра: `filteronly-live-home-*`; pixel diff &lt; 0.2% — ожидаемо из-за lazy/aria/schema.)

## Выкладка после approve

См. `reports/seo-20261209/HOME_FILTER_ONLY_DEPLOY.ru.md` — **один файл:** `data/lireate-seo-output-fixes.inc.php`.
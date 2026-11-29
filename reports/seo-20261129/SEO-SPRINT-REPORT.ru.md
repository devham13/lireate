# SEO-спринт 29.11.2026 — отчёт (Grok)

Ветка: `cursor/grok-seo-sprint-20261129-728c`. **Merge и выкладка запрещены** до отдельного «да» владельца.

Артефакты UI/Lighthouse: `/cursor/stores/self/seo-sprint/` (не в git).

## Crawl sitemap

| Фаза | Файл | URL | HTTP 200 | Замечания (derived) |
| --- | --- | ---: | ---: | --- |
| baseline (этап 1) | `seo-audit-baseline.csv` | 120 | 120 | выборка PR #202 |
| **before (полный)** | `seo-sprint/seo-audit-before.csv` (store) | 429 | 429 | `title_long` 1, `title_short` 1; redirect/canonical mismatch **0** |

Повторный crawl `after` на live **не выполнялся**: кодовые фиксы (#202) на проде отсутствуют; lab «after» Lighthouse — второй прогон того же live (шум ± perf).

## Lighthouse (lab, lighthouse@12, headless)

Мобильный = default; desktop = `--preset=desktop`. Perf 0 при SEO 100 — чаще сбой метрики LCP в лаборатории, не падение SEO-категории.

### Mobile

| URL | Perf before | Perf after | SEO | Примечание |
| --- | ---: | ---: | ---: | --- |
| `/` | 59 | 58 | 100 | LCP ~7.8s → ~9.4s |
| `/registraciya_tovarnogo_znaka/` | 98 | 0 | 100 | after: нет LCP в отчёте |
| `/news` | 65 | 60 | 100 | |
| `/findtz/` | 0 | 0 | 100 | тяжёлая страница / timeout LCP |
| `/contacts/` | 63 | 62 | 100 | |
| `/dogovory/` | — | 99 | 100 | dogovory только во 2-м mobile-прогоне |

### Desktop

| URL | Perf before | Perf after | SEO |
| --- | ---: | ---: | ---: |
| `/` | 77 | 63 | 100 |
| `/registraciya_tovarnogo_znaka/` | 91 | 0 | 100 |
| `/news` | 64 | 63 | 100 |
| `/findtz/` | 0 | 0 | 100 |
| `/contacts/` | 72 | 80 | 100 |
| `/dogovory/` | 76 | 81 | 100 |

## P1 (спринт)

| Тема | Статус | Почему |
| --- | --- | --- |
| `/contacts/` «обратиться» | **В PR, live нет** | Фикс в `lireate-contacts-page.inc.php` (#202 / cherry-pick); cron/install **не запускали** |
| `/findtz/` заявители + самоотсылка | **В PR, live нет** | `proverka-tovarnogo-znaka/index.php`; services cron **не запускали** |
| `/contacts/` robots | **Закрыто (проверка)** | `/contacts/` не в Disallow; в sitemap |
| `/dogovory/` лицензия | **Заблокировано** | CMS + юрист; черновик `seo-sprint/DOGOVORY-CMS.md`, скрин `dogovory-ui/` |
| Главная `#lireate-home` | **Открыто (низкий риск SEO)** | `display:none`, H1 один в live; вырезание legacy — install, не спринт-код |
| Дубли URL / масштаб canonical | **Частично** | 429 URL без mismatch; глубокий GSC — нет доступа |
| CWV / perf шаблонов | **Измерено** | таблицы LH; оптимизация — отдельные задачи |
| 99 статей (news) | **Заблокировано** | контент в `lireate-news`, массовые правки вне scope |

## UI

- `/findtz/`: скрины `findtz-ui/`, меню `findtz-menu-1440.png`, `findtz-menu-390.png`; Inter на live, политики `/private_data` и `/politika_konfidencialnosti`.
- `/dogovory/`: `dogovory-ui/dogovory-1440.png`.

## Публикация (Юра)

```
=== ЮРА (ПУБЛИКАЦИЯ) ===
deployment: blocked — merge/cron запрещены владельцем (29.11.2026)
expected: после merge #202 + contacts install + services cron для /findtz/
dogovory: только CMS после юриста
```
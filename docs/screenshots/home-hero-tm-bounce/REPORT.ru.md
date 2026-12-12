# Hero главной — фокус «ТЗ под ключ»

Скриншоты (артефакты агента):

- `/opt/cursor/artifacts/home-hero-tm-bounce/before-first-screen-1440.png`
- `/opt/cursor/artifacts/home-hero-tm-bounce/before-first-screen-390.png`
- `/opt/cursor/artifacts/home-hero-tm-bounce/after-first-screen-1440.png`
- `/opt/cursor/artifacts/home-hero-tm-bounce/after-first-screen-390.png`
- `/opt/cursor/artifacts/home-hero-tm-bounce/capture-report.json` — клик по CTA, модалка открылась, заявку не отправляли.

Варианты: `docs/design-proposals/home-hero-tm-bounce-variants.ru.md`.

## Сверка с live (SSH read-only, 2026-12-07)

| Файл на REG.RU | MD5 до PR |
|----------------|-----------|
| `template/page/home/lireate-home-hero.inc.php` | `5e93052fc635764ae1a7124bdcd04b6b` |
| `template/page/home/lireate-home-page.inc.php` | `5f079d9b2fffeec7c89c0bb16123ee88` (= repo) |
| `template/css/lireate-home-hero.css` | `f2e6c764b8871a8d7ac31fd2dcff996c` |
| `template/css/lireate-home-light-v4.css` | `ea88d643c93c5e2dc78a451cbebdc549` |
| HTML главной (curl) | `adcf859c6f61334746dc0746689c53d0` |

`lireate-home-hero.inc.php` в office-repo **не было** — снят с сервера; `lireate-home-page.inc.php` совпадал с live.
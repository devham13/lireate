# Аудит: одна галочка ПДн (consent-all-v1)

Задача: везде оставить только `consent_request`; рекламная галочка скрыта, `consent_marketing_data` / `consent_ads` — disabled off.

## Источники (до правок PR site-wide)

| Канал | Где была 2-я галочка |
| --- | --- |
| Legacy `.modal-mail` / формы | `template/js/main.js` (прод), патч `main.js.consent.patch` |
| Услуги V4 | `pages/services/_shared/lireate-lead-consent-fields.inc.php` + копии в `assets/lireate-shared/` |
| Главная | `pages/home/_shared/lireate-home-lib.php`, инлайн в `lireate-home-page.inc.php` |
| Patent modal | `main.js` + гонка в `lireate-patent-light-v4.js` (исправлено: strip после inject) |

## Скриншоты (фикстуры, post-fix)

Каталог: `consent-all-v1/` — registraciya, home-lead, patent-modal, patent-v4 @ 1440 и 390 px.

Генерация: `node scripts/capture_consent_all_v1.mjs`

## Деплой main.js (отдельно от merge PR)

На хостинге: `patch -p0 < deploy-patches/forms-consent-2026-11-20/template/js/main.js.consent-pd-only.patch` (если уже applied combined), иначе `main.js.consent.patch` + skip-managed + submit-unstick.
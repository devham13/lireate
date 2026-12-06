# lireate.com — снимки для PR-пайплайна

## Live (актуально)

| Параметр | Значение |
|----------|----------|
| **Хостинг** | REG.RU, отдельный аккаунт (server176) |
| **Docroot** | `hosting-snapshots/lireate-com-live/` (копия `~/www/lireate.com`) |
| **PHP на проде** | **8.2.36** (alt) FastCGI (Apache) |
| **DNS lireate.com** | указывает на **live**-сервер (не server324 / everest) |

Доступ Cloud Agent: `LIREATE_COM_LIVE_SSH_USER` + `LIREATE_COM_LIVE_SSH_HOST` (рекомендуется) или отдельный ключ; текущий `LIREATE_SSH_*` — **другой** аккаунт (everest на server324).

## Архив: everest (server324)

`hosting-snapshots/lireate-com/everest/` — снимок с **неиспользуемого** docroot `public_html/everest` (PHP 5.6, битый SSL). **Не** отдаёт публичный lireate.com. Оставлен для истории сравнения.

## Превью

`preview/router.php` → `lireate-com-live`, недостающие `/template/` и portfolio-картинки — proxy с `https://lireate.com`.

## Секреты в git

БД/пароли в `function/sql.php` — заглушки через env. `controllers/amo/` не входит в снимок.

## Пункт 1 (цена)

Live на диске: `от 30000р.` в `pages/main/services.php` (MD5 совпадает с `curl` по URL). PR1 меняет отображение на **15 000 ₽**; после выкладки на server176 — `PR1-live-deploy.ru.md`.

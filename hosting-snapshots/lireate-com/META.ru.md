# lireate.com — снимок главной (Everest)

Снят **2026-12-06** по SSH (`LIREATE_SSH_*`, каталог `~/lireate-autopub`). На сервере **ничего не менялось**.

## Docroot и движок

| Параметр | Значение |
|----------|----------|
| **Прод docroot** | `$LIREATE_DOCROOT/everest` (в `.env` autopub: `LIREATE_DOCROOT` → `…/www/public_html`) |
| **Домен** | `lireate.com` → тот же VPS REG.RU, что и основной сайт LIREATE |
| **Движок** | Отдельный PHP-лендинг **Everest** (не CMS ``). Роутер: `everest/index.php` |
| **Главная** | `everest/pages/main/index.php` + include-блоки (`face2.php`, `services.php`, `rewievs2.php`, …) |
| **PHP** | На хостинге используется legacy-стек (ориентир PHP 5.6): без `??`, без `catch (Error)` |

## Пути на хостинге (относительно docroot `everest/`)

- Форма первого экрана: `pages/main/face2.php`
- Всплывающая форма: `pages/main/appearForm.php` (+ `pages/main/formHandler.php` — **не трогать** без отдельного ТЗ)
- Стоимость: `pages/main/services.php`
- Видеоотзывы: `pages/main/rewievs2.php` (данные: таблица `reviews` в MySQL)
- Мессенджеры (константы): `utils/links_store.php`
- Ссылки отзывов (экспорт для разработки): `data/reviews-export.json`

## Безопасность снимка

- Из репозитория **удалены** секреты (amoCRM, пароли БД в `function/sql.php` заменены на env-stub).
- Каталоги `controllers/amo`, тяжёлые `docs/` и дубли policy-страниц в снимок **не входят**.

## Расхождение CDN и файла на диске (цена «под ключ»)

По состоянию на 2026-12-06:

- Файл на origin: `everest/pages/main/services.php` → **«от 15000р.»**
- Публичный `https://lireate.com/` и кэш edge → **«от 30000р.»**

Перед выкладкой правок имеет смысл **сбросить кэш** DDoS-Guard / nginx у домена `lireate.com`. Эталон старого зеркала: `~/tmp_lcom_mirror_20261030/lireate.com/` (на сервере, не в git).

## Выкладка / откат (после approve Юрия)

```bash
AUTOPUB=~/lireate-autopub
source "$AUTOPUB/.env"
DOCROOT="$LIREATE_DOCROOT/everest"
BK="$AUTOPUB/backups/lireate-com-$(date -u +%Y%m%dT%H%M%SZ)"
mkdir -p "$BK"
cp -a "$DOCROOT/pages/main" "$BK/"   # или точечно изменённые файлы + assets/blocks
# scp/rsync из артефакта PR в "$DOCROOT/..."
# откат: cp -a "$BK/pages/main/…" "$DOCROOT/pages/main/"
```

Не менять: `.htaccess`, `formHandler.php`, `controllers/sendAmo.php`, согласия, счётчики Метрики/GTM.
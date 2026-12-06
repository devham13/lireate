# lireate.com — снимок главной (Everest)

Снят **2026-12-06** по SSH (`LIREATE_SSH_*`, каталог `~/lireate-autopub`). На сервере **ничего не менялось**.

## Docroot и движок

| Параметр | Значение |
|----------|----------|
| **Снимок в git** | `$LIREATE_DOCROOT/everest` (каталог Everest внутри `public_html`) |
| **Фактический контент lireate.com (2026-12-06)** | совпадает с `~/tmp_lcom_mirror_20261030/lireate.com`, **не** с `public_html/everest` по `services.php` (см. `PR1-price-audit.md`, MD5) |
| **Домен** | `lireate.com` → тот же VPS REG.RU, что и основной сайт LIREATE |
| **Движок** | Отдельный PHP-лендинг **Everest** (не PHP-CMS офиса). Роутер: `everest/index.php` |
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

## Цена «под ключ» на проде

См. **PR1-price-audit.md**: live **30 000**, зеркало `tmp_lcom_mirror` **30 000**, `public_html/everest` на диске **15 000**. После выкладки — сброс **OPcache** (`opcache.revalidate_freq = 0` у lireate.com).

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
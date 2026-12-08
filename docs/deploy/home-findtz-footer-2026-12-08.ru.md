# Выкладка: подвал главной и /findtz/ (2026-12-08)

**PR:** после merge — выложить файлы ниже на DOCROOT публичного CMS-сайта. Корневой `index.php`, `.htaccess`, `/mail.php`, `consent-gate.php`, `inc/lireate-amo-lead.php` **не менять**.

## Что меняется

| Путь на сервере | Назначение |
|-----------------|------------|
| `pages/_shared/lireate-cms-sitewide-footer-lib.php` | При рендере подвала на главной подключает CSS `lireate-blog-footer*.css` + fullbleed |
| `pages/_shared/lireate-cms-light-v4-head.inc.php` | Bump версии кэша overlay |
| `pages/services/proverka-tovarnogo-znaka/index.php` | Bump `findtz-topnav-center.css` |
| `pages/services/proverka-tovarnogo-znaka/assets/findtz-topnav-center.css` | Убран белый оверрайд подвала |
| `template/page/news/lireate-blog-footer.css` | Без изменений в PR (должен уже быть на хостинге) |
| `template/page/news/lireate-blog-footer-light-v4.css` | то же |
| `template/css/lireate-site-footer-fullbleed-v1.css` | то же (overlay) |

Опционально при следующем прогоне home-install: патч `template/main.php` из `scripts/lireate_home_light_v4_install_lib.py` (добавлены `lireate-blog-footer.css` и fullbleed в `<head>`). Текущий PR **работает без правки main.php** за счёт позднего подключения CSS в `lireate_cms_sitewide_footer_render()`.

## Gate: MD5 live до выкладки

На сервере (DOCROOT):

```bash
md5sum \
  pages/_shared/lireate-cms-sitewide-footer-lib.php \
  pages/_shared/lireate-cms-light-v4-head.inc.php \
  pages/services/proverka-tovarnogo-znaka/index.php \
  pages/services/proverka-tovarnogo-znaka/assets/findtz-topnav-center.css
```

Сверить с MD5 в момент approve PR (записать в карточку задачи). После выкладки — повторить и убедиться, что хеши совпали с артефактами ветки.

## Бэкап

```bash
STAMP=$(date -u +%Y%m%d-%H%M%S)
BK=~/lireate-autopub/backups/home-findtz-footer-${STAMP}
mkdir -p "$BK"
cp -a pages/_shared/lireate-cms-sitewide-footer-lib.php \
      pages/_shared/lireate-cms-light-v4-head.inc.php \
      pages/services/proverka-tovarnogo-znaka/index.php \
      pages/services/proverka-tovarnogo-znaka/assets/findtz-topnav-center.css \
      "$BK"/
echo "$BK" > ~/lireate-autopub/backups/home-findtz-footer-LAST.txt
```

## Выкладка (пример)

Из git checkout merge-коммита, в DOCROOT:

```bash
install -D -m 0644 pages/_shared/lireate-cms-sitewide-footer-lib.php pages/_shared/lireate-cms-sitewide-footer-lib.php
install -D -m 0644 pages/_shared/lireate-cms-light-v4-head.inc.php pages/_shared/lireate-cms-light-v4-head.inc.php
install -D -m 0644 pages/services/proverka-tovarnogo-znaka/index.php pages/services/proverka-tovarnogo-znaka/index.php
install -D -m 0644 pages/services/proverka-tovarnogo-znaka/assets/findtz-topnav-center.css pages/services/proverka-tovarnogo-znaka/assets/findtz-topnav-center.css
```

Для `/findtz/` маршрут на хостинге должен указывать на каталог `pages/services/proverka-tovarnogo-znaka/` (как сейчас для live).

## Откат одной строкой

```bash
BK=$(cat ~/lireate-autopub/backups/home-findtz-footer-LAST.txt) && cp -a "$BK"/* ./ && echo "rolled back from $BK"
```

(выполнять из DOCROOT; при необходимости поправить пути в `$BK` на сохранённые копии файлов.)

## Проверка после выкладки

- `/` — тёмный подвал, точки в строке контактов, цветные кнопки мессенджеров, ссылки с отступами.
- `/findtz/` — подвал визуально как `/prodlenie_tovarnogo_znaka/`.
- Формы, Метрика, список `<script src>` на страницах без изменений.
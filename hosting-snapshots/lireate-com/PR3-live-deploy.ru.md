# Выкладка п.3 на server176 (после approve Юрия)

**Docroot:** `~/www/lireate.com/`

## Файл (только один)

| Путь на сервере |
|-----------------|
| `pages/main/appearForm.php` |

`utils/links_store.php` уже обновлён в п.2 (`$MAX = https://max.ru/channel_lireate`) — **не трогать**.

## 1. Сверка до бэкапа

```bash
md5sum ~/www/lireate.com/pages/main/appearForm.php
# должен совпадать с hosting-snapshots/lireate-com-live/pages/main/appearForm.php на origin/main
```

## 2. Бэкап

```bash
TS=$(TZ=Europe/Moscow date +%Y%m%dT%H%M%S-msk)
BK=~/lireate-com-backups/pr03/$TS
mkdir -p "$BK/pages/main"
cp -a ~/www/lireate.com/pages/main/appearForm.php "$BK/pages/main/"
md5sum "$BK/pages/main/appearForm.php" > "$BK/md5-before.txt"
```

## 3. Замена и проверка

```bash
/opt/php/8.2/bin/php -l ~/www/lireate.com/pages/main/appearForm.php
curl -sS -o /dev/null -w '%{http_code}\n' https://lireate.com/
# открыть попап (js-open-appearForm): 3 иконки WA/TG/MAX, href max.ru/channel_lireate
```

## 4. Откат

```bash
cp -a "$BK/pages/main/appearForm.php" ~/www/lireate.com/pages/main/
```

**Не трогать:** `formHandler.php`, amo, `.htaccess`, `librand.ru`, остальные partials.
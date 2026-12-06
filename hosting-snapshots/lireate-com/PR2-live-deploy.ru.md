# Выкладка п.2 на server176 (после approve Юрия)

**Docroot:** `~/www/lireate.com/`

## Файлы (только эти)

| Путь на сервере |
|-----------------|
| `pages/main/css/lcom-lx-msg.css` |
| `pages/main/partials/lcom-hero-messengers.php` |
| `pages/main/face2.php` |
| `pages/main/index.php` (подключение CSS) |
| `pages/main/online-consul.php` |
| `utils/links_store.php` |

Ссылки в `links_store.php`: `https://t.me/lireate_patent`, `https://wa.me/79600484957`, `https://max.ru/channel_lireate`.

## 1. Бэкап

```bash
TS=$(TZ=Europe/Moscow date +%Y%m%dT%H%M%S-msk)
BK=~/lireate-com-backups/pr02/$TS
mkdir -p "$BK/pages/main/css" "$BK/pages/main/partials" "$BK/utils"
cp -a ~/www/lireate.com/pages/main/css/lcom-lx-msg.css "$BK/pages/main/css/" 2>/dev/null || true
cp -a ~/www/lireate.com/pages/main/partials/lcom-hero-messengers.php "$BK/pages/main/partials/" 2>/dev/null || true
cp -a ~/www/lireate.com/pages/main/{face2.php,index.php,online-consul.php} "$BK/pages/main/"
cp -a ~/www/lireate.com/utils/links_store.php "$BK/utils/"
```

## 2. Замена

Скопировать из артефакта PR #236 (`hosting-snapshots/lireate-com-live/...`) в зеркальные пути под `~/www/lireate.com/`.

## 3. Проверка

```bash
/opt/php/8.2/bin/php -l ~/www/lireate.com/pages/main/face2.php
/opt/php/8.2/bin/php -l ~/www/lireate.com/pages/main/online-consul.php
curl -sS -o /dev/null -w '%{http_code}\n' https://lireate.com/
# в HTML: href на t.me/lireate_patent, wa.me/79600484957, max.ru/channel_lireate
```

При расхождении disk↔HTTP — сброс OPcache для lireate.com.

## 4. Откат

```bash
cp -a "$BK/pages/main/"* ~/www/lireate.com/pages/main/
cp -a "$BK/utils/links_store.php" ~/www/lireate.com/utils/
rm -f ~/www/lireate.com/pages/main/css/lcom-lx-msg.css ~/www/lireate.com/pages/main/partials/lcom-hero-messengers.php
```

**Не трогать:** `librand.ru`, `formHandler.php`, amo, `.htaccess`, `appearForm.php` (это п.3).
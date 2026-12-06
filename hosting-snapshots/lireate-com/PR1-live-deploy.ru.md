# Выкладка п.1 на server176 (только после «да» Юрия)

**Файл:** `~/www/lireate.com/pages/main/services.php`  
**Цель:** карточка «под ключ» — `от 15&nbsp;000&nbsp;р.` (как в PR #235).

## 1. Бэкап (SSH, read/write по согласованию)

```bash
TS=$(date -u +%Y%m%dT%H%M%SZ)
BK=~/lireate-com-backups/$TS
mkdir -p "$BK"
cp -a ~/www/lireate.com/pages/main/services.php "$BK/"
```

## 2. Замена

Из артефакта PR скопировать `hosting-snapshots/lireate-com-live/pages/main/services.php` в  
`~/www/lireate.com/pages/main/services.php` (rsync/scp/sftp).

## 3. Проверка и кэш (PHP 8.2 OPcache)

```bash
md5sum ~/www/lireate.com/pages/main/services.php
curl -sS https://lireate.com/pages/main/services.php | md5sum
# должны совпасть; в HTML — 15 000 ₽
```

При расхождении disk↔HTTP без смены файла: сброс **OPcache** в ISPmanager для lireate.com или краткий reload PHP-FPM (как в панели REG.RU).

## 4. Откат

```bash
cp -a "$BK/services.php" ~/www/lireate.com/pages/main/services.php
# при необходимости снова сброс OPcache
```

**Не трогать:** `~/www/librand.ru`, формы/`formHandler.php`, amo-контроллеры, `.htaccess`.

# HERO + шапка + попап иконок — выкладка на lireate.com

**Docroot:** `~/www/lireate.com/`  
**SSH:** `u3249004@server176.hosting.reg.ru` (только чтение до выкладки владельцем)

## Файлы PR

| Путь на хостинге |
|------------------|
| `pages/main/topBar.php` |
| `pages/main/css/lcom-lx-msg.css` |
| `pages/main/face2.php` |
| `pages/main/appearForm.php` |
| `pages/main/partials/lcom-hero-messengers.php` |

## MD5 перед выкладкой (disk live = снимок в PR)

```bash
md5sum \
  ~/www/lireate.com/pages/main/topBar.php \
  ~/www/lireate.com/pages/main/css/lcom-lx-msg.css \
  ~/www/lireate.com/pages/main/face2.php \
  ~/www/lireate.com/pages/main/appearForm.php \
  ~/www/lireate.com/pages/main/partials/lcom-hero-messengers.php
```

Ожидаемые на момент PR (live до деплоя):  
`appearForm.php` → `7563829ce26c119c0418155f5dc21a0f`  
После выкладки PR (новый md5): `4146acdafaa1b636bc9cc47a6aa37895`

## Бэкап

```bash
TS="$(TZ=Europe/Moscow date +%Y%m%d-%H%M%S)"
BK=~/lireate-com-backups/hero/"$TS"
mkdir -p "$BK/pages/main/css" "$BK/pages/main/partials"
cp -a ~/www/lireate.com/pages/main/topBar.php "$BK/pages/main/"
cp -a ~/www/lireate.com/pages/main/face2.php "$BK/pages/main/"
cp -a ~/www/lireate.com/pages/main/appearForm.php "$BK/pages/main/"
cp -a ~/www/lireate.com/pages/main/css/lcom-lx-msg.css "$BK/pages/main/css/" 2>/dev/null || true
cp -a ~/www/lireate.com/pages/main/partials/lcom-hero-messengers.php "$BK/pages/main/partials/" 2>/dev/null || true
echo "Backup: $BK"
```

## Выкладка

Скопировать из репозитория (ветка после merge) в `~/www/lireate.com/` те же пути.  
Проверка:

```bash
/opt/php/8.2/bin/php -l ~/www/lireate.com/pages/main/appearForm.php
curl -sS -o /dev/null -w '%{http_code}\n' https://lireate.com/
```

При расхождении disk↔HTTP без смены файла — сброс OPcache в ISPmanager для lireate.com.

## Откат одной строкой

Подставить `$BK` из шага бэкапа:

```bash
cp -a "$BK/pages/main/topBar.php" "$BK/pages/main/face2.php" "$BK/pages/main/appearForm.php" ~/www/lireate.com/pages/main/ && cp -a "$BK/pages/main/css/." ~/www/lireate.com/pages/main/css/ && cp -a "$BK/pages/main/partials/lcom-hero-messengers.php" ~/www/lireate.com/pages/main/partials/
```
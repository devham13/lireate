# lireate.com — снимок главной (Everest)

Снят **2026-12-06** по SSH. На сервере **ничего не менялось** (аудит — только чтение).

## Docroot (ISPmanager + SSH)

| Параметр | Значение |
|----------|----------|
| **lireate.com (панель)** | каталог **everest** (не корень зеркала mirror) |
| **На диске** | `$LIREATE_DOCROOT/everest` |
| **PHP** | 5.6.40 (alt) FastCGI (Apache) |
| **Снимок в git** | `hosting-snapshots/lireate-com/everest/` |

`tmp_lcom_mirror` — копия для сравнения, **не** document root.

## HTTP vs диск (цена)

Файл на диске: **15 000 ₽** (MD5 `26ecdc5f…`).  
`curl` по URL `services.php`: **30 000 ₽** (MD5 `397a96cc…`) — см. **`PR0-opcache-http-audit.md`** и **`PR1-price-audit.md`**.

## Превью

`preview/router.php`, `preview/capture.mjs` — локальный `php -S`, стили через `readfile` + fallback `https://lireate.com` для `/template/`.

## Выкладка / откат

```bash
AUTOPUB=~/lireate-autopub
source "$AUTOPUB/.env"
DOCROOT="$LIREATE_DOCROOT/everest"
BK="$AUTOPUB/backups/lireate-com-$(date -u +%Y%m%dT%H%M%SZ)"
mkdir -p "$BK"
cp -a "$DOCROOT/pages/main/services.php" "$BK/"
# rsync/scp из PR → "$DOCROOT/..."
# сброс OPcache, curl md5 = php md5
# откат: cp -a "$BK/services.php" "$DOCROOT/pages/main/" + OPcache
```

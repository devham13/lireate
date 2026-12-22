# Выкладка п.7 на server176 (после approve)

**Docroot:** `~/www/lireate.com/`

## Файлы

| Путь на сервере |
|-----------------|
| `pages/main/index.php` |
| `pages/main/lcom-pricing-brief.php` |
| `pages/main/css/lcom-pricing-brief.css` |

**Не менять:** корневой `index.php`, формы, Метрика, UTM, `appearForm.php`, `topBar.php`, `face2.php` (после #247).

## 1. Сверка md5 до бэкапа

```bash
md5sum ~/www/lireate.com/pages/main/index.php
# эталон live после п.6: md5 с одним include lcom-expertise-remarks.php (сверка по SSH read-only)
# после выкладки п.7: новый md5 (+ include lcom-pricing-brief.php)
```

## 2. Бэкап

```bash
TS=$(TZ=Europe/Moscow date +%Y%m%dT%H%M%S-msk)
BK=~/lireate-com-backups/pr07/$TS
mkdir -p "$BK/pages/main" "$BK/pages/main/css"
cp -a ~/www/lireate.com/pages/main/index.php "$BK/pages/main/"
cp -a ~/www/lireate.com/pages/main/lcom-pricing-brief.php "$BK/pages/main/" 2>/dev/null || true
cp -a ~/www/lireate.com/pages/main/css/lcom-pricing-brief.css "$BK/pages/main/css/" 2>/dev/null || true
md5sum "$BK/pages/main/index.php" > "$BK/md5-before.txt"
```

## 3. Замена и проверка

```bash
/opt/php/8.2/bin/php -l ~/www/lireate.com/pages/main/lcom-pricing-brief.php
curl -sS -o /dev/null -w '%{http_code}\n' https://lireate.com/
# главная: #lcom-pricing-brief после lcom-expertise-remarks, до online-consul
```

## 4. Откат

```bash
cp -a "$BK/pages/main/index.php" ~/www/lireate.com/pages/main/ && rm -f ~/www/lireate.com/pages/main/lcom-pricing-brief.php ~/www/lireate.com/pages/main/css/lcom-pricing-brief.css
```
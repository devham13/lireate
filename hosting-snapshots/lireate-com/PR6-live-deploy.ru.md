# Выкладка п.6 на server176 (после approve)

**Docroot:** `~/www/lireate.com/`

## Файлы

| Путь на сервере |
|-----------------|
| `pages/main/index.php` |
| `pages/main/lcom-expertise-remarks.php` |
| `pages/main/css/lcom-expertise-remarks.css` |

**Не менять:** корневой `index.php`, формы, Метрика, UTM-скрипты, `appearForm.php`, `formHandler.php`, блок отзывов (если не в scope PR).

## 1. Сверка md5 до бэкапа

```bash
md5sum ~/www/lireate.com/pages/main/index.php
# эталон live на момент PR6 (read-only SSH): 837379887e560111dc369dc50d99d637
# после выкладки: новый md5 (одна строка include lcom-expertise-remarks.php)
```

## 2. Бэкап

```bash
TS=$(TZ=Europe/Moscow date +%Y%m%dT%H%M%S-msk)
BK=~/lireate-com-backups/pr06/$TS
mkdir -p "$BK/pages/main" "$BK/pages/main/css"
cp -a ~/www/lireate.com/pages/main/index.php "$BK/pages/main/"
cp -a ~/www/lireate.com/pages/main/lcom-expertise-remarks.php "$BK/pages/main/" 2>/dev/null || true
cp -a ~/www/lireate.com/pages/main/css/lcom-expertise-remarks.css "$BK/pages/main/css/" 2>/dev/null || true
md5sum "$BK/pages/main/index.php" > "$BK/md5-before.txt"
```

## 3. Замена и проверка

```bash
/opt/php/8.2/bin/php -l ~/www/lireate.com/pages/main/lcom-expertise-remarks.php
curl -sS -o /dev/null -w '%{http_code}\n' https://lireate.com/
# главная: #lcom-expertise-remarks после advantages, до online-consul; кнопка «Обсудить ситуацию» → #appearBox
```

## 4. Откат

```bash
cp -a "$BK/pages/main/index.php" ~/www/lireate.com/pages/main/ && rm -f ~/www/lireate.com/pages/main/lcom-expertise-remarks.php ~/www/lireate.com/pages/main/css/lcom-expertise-remarks.css
```
# Выкладка п.5 на server176 (после approve)

**Docroot:** `~/www/lireate.com/`

## Файлы

| Путь на сервере |
|-----------------|
| `pages/main/index.php` |
| `pages/main/lcom-vk-cases.php` |
| `pages/main/data/vk-cases-data.php` |
| `pages/main/css/lcom-cases.css` |
| `pages/main/img/cases/vk-4105.webp` |
| `pages/main/img/cases/vk-4110.webp` |
| `pages/main/img/cases/vk-4134.webp` |
| `pages/main/img/cases/vk-4151.webp` |
| `pages/main/img/cases/vk-4187.webp` |
| `pages/main/img/cases/vk-4198.webp` |

**Не менять:** корневой `index.php`, `rewievs2.php`, формы, Метрика, UTM-скрипты, `appearForm.php`, `formHandler.php`.

## 1. Сверка md5 до бэкапа

```bash
md5sum ~/www/lireate.com/pages/main/index.php
# эталон live на момент PR5 (read-only SSH): 082cadb8721ebefd03f0a95fac549fb6
# после мержа в снимке будет новый md5 (одна строка include lcom-vk-cases.php)
```

## 2. Бэкап

```bash
TS=$(TZ=Europe/Moscow date +%Y%m%dT%H%M%S-msk)
BK=~/lireate-com-backups/pr05/$TS
mkdir -p "$BK/pages/main" "$BK/pages/main/css" "$BK/pages/main/data" "$BK/pages/main/img/cases"
cp -a ~/www/lireate.com/pages/main/index.php "$BK/pages/main/" 2>/dev/null || true
md5sum "$BK/pages/main/index.php" > "$BK/md5-before.txt" 2>/dev/null || true
```

## 3. Замена и проверка

```bash
/opt/php/8.2/bin/php -l ~/www/lireate.com/pages/main/lcom-vk-cases.php
curl -sS -o /dev/null -w '%{http_code}\n' https://lireate.com/
# главная: блок #lcom-cases после отзывов, 6 картинок cases, ссылка vk.com/lireate
```

## 4. Откат

```bash
cp -a "$BK/pages/main/index.php" ~/www/lireate.com/pages/main/
rm -f ~/www/lireate.com/pages/main/lcom-vk-cases.php
rm -f ~/www/lireate.com/pages/main/css/lcom-cases.css
rm -f ~/www/lireate.com/pages/main/data/vk-cases-data.php
rm -rf ~/www/lireate.com/pages/main/img/cases
```
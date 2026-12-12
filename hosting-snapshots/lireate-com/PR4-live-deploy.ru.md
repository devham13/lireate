# Выкладка п.4 на server176 (после approve Юрия)

**Docroot:** `~/www/lireate.com/`

## Файлы

| Путь | Действие |
|------|----------|
| `pages/main/rewievs2.php` | замена |
| `~/lireate-com/data/review-platform-map.json` | **новый** (вне docroot; читает `rewievs2.php`) |

`index.php`, формы, Метрика, UTM — **не трогать**.

## 1. Сверка до бэкапа

```bash
md5sum ~/www/lireate.com/pages/main/rewievs2.php
test ! -f ~/lireate-com/data/review-platform-map.json && echo 'map absent OK' || echo 'map exists — backup too'
```

## 2. Бэкап

```bash
TS=$(TZ=Europe/Moscow date +%Y%m%dT%H%M%S-msk)
BK=~/lireate-com-backups/pr04/$TS
mkdir -p "$BK/pages/main" "$BK/lireate-com/data"
cp -a ~/www/lireate.com/pages/main/rewievs2.php "$BK/pages/main/"
test -f ~/lireate-com/data/review-platform-map.json && cp -a ~/lireate-com/data/review-platform-map.json "$BK/lireate-com/data/" || true
md5sum "$BK/pages/main/rewievs2.php" > "$BK/md5-before.txt"
```

## 3. Замена

```bash
/opt/php/8.2/bin/php -l ~/www/lireate.com/pages/main/rewievs2.php
mkdir -p ~/lireate-com/data
# map + rewievs2 из артефакта PR #238
```

## 4. Проверка

- curl главной 200, блок «Реальные видео отзывы»
- клик по отзыву с бейджем VK/Rutube — iframe открывается
- попап «Заказать услугу» без регрессии

## 5. Откат

```bash
cp -a "$BK/pages/main/rewievs2.php" ~/www/lireate.com/pages/main/
rm -f ~/lireate-com/data/review-platform-map.json
# если был старый map — восстановить из BK
```
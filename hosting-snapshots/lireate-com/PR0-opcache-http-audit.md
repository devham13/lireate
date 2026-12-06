# Аудит: диск 15 000 ₽, HTTP 30 000 ₽ (только чтение)

## ISPmanager (скрин Юрия)

- **lireate.com** → docroot **everest**, PHP **5.6.40 (alt) FastCGI (Apache)**

## (a) Одно дерево everest

Симлинки `~/www` и `$LIREATE_DOCROOT` ведут в одно дерево; `services.php` в everest — один файл (`cmp` — **IDENTICAL**).  
`tmp_lcom_mirror` — другой файл (30 000 ₽).

## (b) Файл на диске

`pages/main/services.php`: mtime **2024-06-21**, MD5 **`26ecdc5f…`**, текст **`от 15000р.`**  
Бэкапов `services.php` в `~/lireate-autopub/backups` не найдено.

## (c) HTTP vs PHP CLI

| | MD5 |
|--|-----|
| `curl https://lireate.com/pages/main/services.php` | **397a96cc…** (как mirror, 30 000 ₽) |
| `/opt/php/5.6/bin/php services.php` на диске everest | **26ecdc5f…** (15 000 ₽) |

`~/php-bin/lireate.com/php.ini`: `opcache.revalidate_freq = 0`.  
Сервер **не** сбрасывали.

**Вывод:** расхождение без подмены docroot в include — типично **застывший OPcache FastCGI** (старый байткод с 30 000 при уже изменённом файле на диске).

## (d) Include / кэш HTML

`index.php` → `include 'pages/main/services.php'` (без mirror). File-cache в everest не найден.

## План выкладки п.1

1. `BK=~/lireate-autopub/backups/lireate-com-<ts>`; `cp -a …/everest/pages/main/services.php "$BK/"`.
2. Выложить PR-файл в **`$LIREATE_DOCROOT/everest/pages/main/services.php`**.
3. **Сброс OPcache** / перезапуск PHP для lireate.com (ISPmanager / support).
4. Проверка: `curl …/services.php | md5sum` = `php …/services.php | md5sum`, в HTML **15 000 ₽**.
5. Откат: `cp -a` из `$BK` + снова OPcache reset.

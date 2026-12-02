# Выкладка: consent form visibility fix

## Затронутые URL

- `/registraciya_tovarnogo_znaka/` — обновление slug `registraciya-tovarnogo-znaka` на хостинге (см. `docs/lireate-services-hosting.ru.md`)
- `/patent`, `/patent_prom_obr` — `lireate_patent_light_v4_install.py --apply` (CSS+JS) + `touch template/main.php`

## Не трогаем

`mail.php`, `consent-gate.php`, `inc/lireate-amo-lead.php`, корневой `index.php`, `.htaccess`.

## Бэкап (хостинг)

```bash
BK="$HOME/lireate-autopub/backups/consent-form-visibility-$(date -u +%Y%m%dT%H%M%SZ)"
mkdir -p "$BK"
cp -a "$DOCROOT/registraciya_tovarnogo_znaka/index.php" "$BK/" 2>/dev/null || true
cp -a "$DOCROOT/registraciya_tovarnogo_znaka/blocks" "$BK/" 2>/dev/null || true
cp -a "$DOCROOT/template/js/lireate-patent-light-v4.js" "$DOCROOT/template/css/lireate-patent-light-v4.css" "$BK/" 2>/dev/null || true
```

## Команды

См. `docs/lireate-services-hosting.ru.md` (выкладка slug `registraciya-tovarnogo-znaka` + post-overlay), затем:

```bash
cd "$OFFICE" && git pull origin main
"$PY" scripts/lireate_patent_light_v4_install.py --docroot "$DOCROOT" --backup-root "$BK/patent-v4" --apply --php-bin "$PHP_BIN"
touch "$DOCROOT/template/main.php"
```

## Проверка live

- `/registraciya_tovarnogo_znaka/`: две галочки с `/private_data` и `/politika_konfidencialnosti`; mock submit без галочек — ошибка, с галочками — payload с `consent_request=1`.
- `/patent/`: в `form.ajax_form` внутри `#lireate-patent-v4` появляются те же галочки (JS-fallback после legacy main.js).
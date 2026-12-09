# Выкладка: только output-filter главной (без шаблонов home)

**После approve PR.** Не трогать `pages/home/_shared/`, `template/page/home/*` — на проде живые файлы из бэкапа `seo-audit-20261209-20261209-201423-msk`.

## Файлы на сервер

| Залить | Не перезаписывать |
|--------|-------------------|
| `data/lireate-seo-output-fixes.inc.php` | любые home-шаблоны |
| *(опционально, если ещё не с прода 09.12)* `data/lireate-seo-runtime.php` — уже на проде после SEO deploy | `index.php`, `.htaccess`, `mail.php`, `consent-gate.php`, `inc/lireate-amo-lead.php` |

## Шаги (на хостинге, через существующий autopub/SSH-процесс владельца)

1. Бэкап текущего `data/lireate-seo-output-fixes.inc.php` в `~/lireate-autopub/backups/home-filter-only-<ts>/`
2. Залить новый `data/lireate-seo-output-fixes.inc.php` в каталог `data/` на проде
3. `php -l` для загруженного файла
4. **Только** `touch template/main.php` (не `index.php`)
5. При необходимости сброса OPcache: повторный `touch` на `data/lireate-seo-output-fixes.inc.php`

## Проверка

- `python3 scripts/verify_seo_home_filter_markers.py` (на CI или с `PUBLIC_SITE_HOST`)
- Главная ~174 460 байт, 15 `team-card`, `expert-card`, без href из списка 301 на `/`

## Откат

Восстановить один файл из бэкапа, `touch template/main.php`.
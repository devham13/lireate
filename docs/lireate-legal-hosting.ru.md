# Деплой redesign юридических страниц

Страницы **не** standalone: патчится `template/main.php` (ветка `apsw`) и копируются ассеты в `pages/legal/_shared/` + `template/page/legal/`. Тексты остаются в БД CMS; `data/db.php` не трогаем.

## Подтверждённая правка текста (владелец)

При выводе HTML из CMS функция `lireate_legal_apply_owner_approved_text_fixes()` заменяет **info@librend.ru** на корпоративный ящик ЛИРЕЙТ (политика; в согласии при наличии). Опционально синхронизировать ту же замену в админке CMS на REG.RU.

## Подготовка (office-repo)

```bash
python3 scripts/lireate_legal_sync_template.py
python3 scripts/lireate_legal_install.py --check --docroot "$LIREATE_DOCROOT"
```

## Деплой на REG.RU (не из Cloud Agent)

```bash
export LIREATE_DOCROOT=/path/to/site/docroot
python3 scripts/lireate_legal_sync_template.py
python3 scripts/lireate_legal_install.py --apply --docroot "$LIREATE_DOCROOT"
```

Скрипт копирует ассеты, вставляет hook в `template/main.php`, добавляет `lireate-legal-body lireate-theme-light-v4` на body.

## Откат

ID бэкапа печатается при `--apply`. Восстановить файлы из `~/lireate-autopub/backups/legal-install/<id>/`.

## Локальное превью

```bash
bash scripts/lireate_legal_preview_server.sh
# http://127.0.0.1:8893/legal_preview/live-cms-shell-politika.php
# http://127.0.0.1:8893/legal_preview/live-cms-shell-private.php
```
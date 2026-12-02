# Юридические страницы CMS (apsw)

- `/politika_konfidencialnosti/` — политика конфиденциальности
- `/private_data/` — согласие на обработку ПДн

Контент из `$temp['db_page'][0]['text']`; оболочка — `lireate-legal-page.inc.php`.

**Текст документа (2026-12-02, Юрий):** источник — файл `lireate-legal-maket-content.php` (`LIREATE_LEGAL_USE_MAKET_TEXT`), синхронизация `scripts/lireate_legal_sync_maket_from_gist.py`. Без `data/db.php`; CMS — fallback. Замена почты librend→lireate при рендере. Notice из демо-макета не выводится.

Деплой: `docs/lireate-legal-hosting.ru.md`.
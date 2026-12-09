# Превью lireate.com — откуда данные блоков

## Прод (live `/` и будущий `/en/`)

| Блок | Источник на server176 |
|------|------------------------|
| **Видеоотзывы** (`rewievs2.php`) | MySQL `rewievs` через `connectDBOptional()` в `function/sql.php` |
| **Портфолио** (`portfolio2.php`) | MySQL `trademarks` |
| **RUTUBE** (`youtube.php`) | Статические `<iframe src="https://rutube.ru/play/embed/...">` в PHP (без БД) |

`/en/` после выкладки: тот же `function/sql.php` (подключается в `en/bootstrap.php`), те же таблицы и пути к картинкам `/pages/main/...`.

## Локальный `preview/router.php` (без MySQL)

Если `LIREATE_COM_DB_*` не заданы:

| Блок | Превью |
|------|--------|
| Отзывы | `hosting-snapshots/lireate-com/data/reviews-export.json` (`lcom_load_review_rows()`) |
| Портфолио | `hosting-snapshots/lireate-com/data/trademarks-export.json` (`lcom_load_trademark_rows()`, срез с live HTML) |
| RUTUBE | HTML с iframe есть; в headless-скриншотах плеер может выглядеть пустым без сети/до загрузки embed |

## Баг PR #253 (исправлен)

В `en/pages/main/rewievs2.php` путь `dirname(__DIR__, 3)` указывал на `lireate-com-live/lireate-com/...` вместо `hosting-snapshots/lireate-com/data/`, поэтому на `/en/` карточки не появлялись, а на `/` — появлялись.
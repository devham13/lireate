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

| Блок | Превью `/` | Превью `/en/` |
|------|------------|----------------|
| Отзывы | `hosting-snapshots/lireate-com/data/reviews-export.json` (как в `rewievs2.php`) | `en/inc/lcom-en-data.php` → `preview/data/reviews-export.json` |
| Портфолио | только при MySQL в превью или пусто | `preview/data/trademarks-export.json` через `en/pages/main/portfolio2.php` |
| RUTUBE | HTML с iframe есть; в headless-скриншотах плеер может выглядеть пустым без сети/до загрузки embed |

## Live `connectDBOptional`

Снимок `hosting-snapshots/lireate-com-live/function/sql.php` (как на main) содержит `connectDBOptional()` / `connectDB()`. Read-only SSH с облака на server176 в этом прогоне **недоступен** (нет `LIREATE_COM_LIVE_SSH_*` в env); перед выкладкой `/en/` владелец может проверить: `grep connectDBOptional ~/www/lireate.com/function/sql.php`.

## `/en/` изолирован от правок `/`

Загрузчики данных только в `en/inc/lcom-en-data.php`; корневые `pages/main/*.php` и `function/sql.php` не меняются.
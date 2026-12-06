# Снимки шаблонов с прод-хостинга REG.RU

Каталог **не деплоится автоматически**. Это эталон для сравнения и ручной/скриптовой синхронизации с `DOCROOT/template/parts/`.

| Файл | Назначение |
|------|------------|
| `template/parts/leftSideNav.php` | Левое меню CMS (в т.ч. пути к логотипу в сайдбаре) |
| `template/parts/topBar.php` | Верхняя панель (`/template/images/logo/logo.svg`) |

| `lireate-com/` | Лендинг **lireate.com** (Everest), см. `lireate-com/META.ru.md` |

Снимок снят **2026-12-02** после инцидента с пропаданием меню на standalone-услугах. Правки от **28.10** на хостинге могут отличаться от этой копии — перед выкладкой сравните `diff` с живым `DOCROOT`.

Установка на хостинг (только после явного разрешения записи в `.env` на сервере, с бэкапом):

```bash
cp hosting-snapshots/template/parts/leftSideNav.php "$DOCROOT/template/parts/leftSideNav.php"
cp hosting-snapshots/template/parts/topBar.php "$DOCROOT/template/parts/topBar.php"
```
# lireate.com `/en/` — английская главная (PREPARE ONLY)

**Каталог на хостинге:** см. `META.ru.md` (`~/www/lireate.com/` на server176).  
**Аккаунт:** REG.RU server176 (логин — см. `META.ru.md`, не коммитить в репозиторий).

## Выбор реализации

Каталог `en/index.php` подключает **те же** CSS/JS/изображения, что и `/`, через `en/.htaccess` (проксирование `pages/`, `inc/`, `template/` на основной каталог сайта). Тексты — отдельные partials в `en/pages/main/`, русская главная `/` **не меняется**.

Формы POST на `/function/ajax.php` (как на `/`); URL страницы уходит в `url` и `pageName` с пометкой `/en/`.

Данные блоков на проде и в превью: `PREVIEW-DATA.ru.md` (MySQL на server176; JSON-фикстуры в репозитории — только для превью без БД).

## Файлы для загрузки (точный список)

Из репозитория `hosting-snapshots/lireate-com-live/` → зеркально под `~/www/lireate.com/`:

```
en/index.php
en/bootstrap.php
en/.htaccess
en/pages/main/topBar.php
en/pages/main/face2.php
en/pages/main/portfolio.php
en/pages/main/shortServices.php
en/pages/main/services.php
en/pages/main/rewievs2.php
en/pages/main/lcom-vk-cases.php
en/pages/main/advantages.php
en/pages/main/lcom-expertise-remarks.php
en/pages/main/online-consul.php
en/pages/main/team.php
en/pages/main/portfolio2.php
en/pages/main/youtube.php
en/pages/main/about.php
en/pages/main/footer.php
en/pages/main/whatsapptwo.php
en/pages/main/appearForm.php
en/pages/main/formHandler.php
en/pages/main/politics.php
en/pages/main/partials/lcom-hero-messengers.php
en/pages/main/data/vk-cases-data-en.php
en/inc/lcom-en-data.php
```

**Не заливать на прод:** `hosting-snapshots/lireate-com/preview/data/*` (только локальное превью).

**Не трогать:** `index.php`, `.htaccess` (корень), `mail.php`, обработчики amo/lead.

Корневой `.htaccess` уже отдаёт существующие каталоги как есть (`RewriteCond %{REQUEST_FILENAME} -d`); `en/` как папка с `index.php` должен открываться без правок. Если на проде другие правила — проверить до выкладки.

## Бэкап перед выкладкой

```bash
TS=$(TZ=Europe/Moscow date +%Y%m%d-%H%M%S-msk)
BK=~/lireate-com-backups/en/"$TS"
mkdir -p "$BK"
# если повторная выкладка:
cp -a ~/www/lireate.com/en "$BK/" 2>/dev/null || true
```

## Надёжная загрузка (FTP data-channel timeouts)

Предпочтительно **SSH + rsync** (тот же путь, что в `LIREATE_COM_LIVE_SSH_*`):

```bash
RSYNC_RSH='ssh -o ServerAliveInterval=30 -o ServerAliveCountMax=6'
rsync -avz --timeout=120 --partial --info=progress2 \
  hosting-snapshots/lireate-com-live/en/ \
  USER@HOST:~/www/lireate.com/en/
```

Альтернатива: **sftp** в пакетном режиме (`sftp -b batch.txt`) или **ISPmanager** «Файловый менеджер» для мелких правок.

После загрузки — проверка **размера и MD5** на сервере против локального артефакта PR:

```bash
cd ~/www/lireate.com
find en -type f | sort | while read -r f; do
  printf '%s  %s\n' "$(md5sum "$f" | awk '{print $1}')" "$f"
done > /tmp/en-deploy.md5.remote
# локально из клона репозитория:
find hosting-snapshots/lireate-com-live/en -type f | sort | while read -r f; do
  printf '%s  %s\n' "$(md5sum "$f" | awk '{print $1}')" "${f#hosting-snapshots/lireate-com-live/}"
done > /tmp/en-deploy.md5.local
diff -u /tmp/en-deploy.md5.local /tmp/en-deploy.md5.remote
```

Smoke:

```bash
/opt/php/8.2/bin/php -l ~/www/lireate.com/en/index.php
curl -sS -o /dev/null -w '%{http_code} %{size_download}\n' https://lireate.com/en/
curl -sS https://lireate.com/en/ | grep -E 'lang="en"|canonical|hreflang'
```

## SEO (только `/en/`)

- `canonical`: `https://lireate.com/en/`
- `hreflang`: `ru` → `/`, `en` → `/en/`, `x-default` → `/`
- Добавить зеркальные `hreflang` на русскую `/` — **отдельный шаг** (корневую страницу в этом PR не меняли).

## Откат

```bash
rm -rf ~/www/lireate.com/en
# или:
cp -a "$BK/en" ~/www/lireate.com/
```
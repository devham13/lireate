# Выкладка: убрать серую полосу подвала на статьях блога

<!-- pragma: allowlist secret -->

**Ждём «да» Юрия.** Не мержить без одобрения.

## Суть

На статьях (`body.lireate-legacy-article-lu`) после тёмного `lx-site-footer` CMS всё ещё подключает `template/parts/footer.php` — серая полоса `topLine` + две ссылки. Тёмный подвал уже содержит те же ссылки в `.lx-site-footer-nav`.

**Исправление:** `lireate_seo_output_fix_blog_article_strip_legacy_footer()` в `data/lireate-seo-output-fixes.inc.php` (runtime через `data/lireate-seo-runtime.php`, output buffer). Без правки `template/main.php` и статей в MySQL.

## Файлы на хостинг

- `data/lireate-seo-output-fixes.inc.php` → тот же путь в каталоге `data/` на хостинге
- `template/css/lireate-cms-pages-light-v4.css` → тот же путь (подстраховка: `lireate-legacy-article-lu` не попадал под hide для `lireate-blog-body`)

Зависимость: на проде уже должен подключаться `data/lireate-seo-runtime.php` (как для SEO-фильтра главной). Основное исправление — вырезание legacy footer в output filter; CSS скрывает полосу, если filter ещё не задеплоен.

## Gate MD5

```bash
md5sum data/lireate-seo-output-fixes.inc.php
```

Сверить с отчётом PR.

## Бэкап / откат

```bash
TS=$(date +%Y%m%d-%H%M%S)
BK=~/lireate-autopub/backups/blog-legacy-footer-strip-$TS
mkdir -p "$BK"
cp -a data/lireate-seo-output-fixes.inc.php "$BK/"
echo "$BK" > ~/lireate-autopub/backups/LAST-blog-legacy-footer-strip.txt
```

Откат: вернуть файл из `$BK`, `touch data/lireate-seo-output-fixes.inc.php` (OPcache).

## Проверка после выкладки

1. Статья-пример: `/chuzhoy_tovarnyiy_znak_v_reklame_i_na_vyiveske_riski_spora/` — один `</footer>`, нет `topLine` внизу.
2. `node scripts/audit_blog_legacy_footer_live.mjs` — `problematicCount: 0` для статей.
3. Формы заявок на статье не трогались; ссылки `/private_data` и `/politika_konfidencialnosti` остаются в тёмном подвале.

## Скриншоты QA (ветка, до выкладки)

`/opt/cursor/artifacts/blog-footer-before-*` и `blog-footer-after-*` (3 статьи × 1440/390).
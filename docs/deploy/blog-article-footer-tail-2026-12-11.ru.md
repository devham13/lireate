# Выкладка: убрать хвост под подвалом на статьях блога

**Ждём «да» Юрия.** Не мержить без одобрения.

## Суть

После #254 серая полоса `topLine` ушла, но под `lx-site-footer` остаётся ~135px:
- **~48px белого** — `padding-bottom` у `#articleBox` (футер внутри секции);
- **~88–96px тёмного** — `padding-bottom` у `body` из `lireate-ux-fixes.css` (safe-area под чат; чат остаётся `position:fixed`).

## Файлы

- `data/lireate-seo-output-fixes.inc.php` — `lireate_seo_output_fix_blog_article_trim_footer_tail()` (поздний `<style>` перед `</body>`, только `body.lireate-legacy-article-lu`)
- `template/css/lireate-cms-pages-light-v4.css` — те же правила (источник)

## Gate MD5 (от текущего live после #254)

```text
bb5f5f2abcbda8f8f53cbdcf198c9f6a  data/lireate-seo-output-fixes.inc.php
5b3689643032582a2dafe7bb8d0f6287  template/css/lireate-cms-pages-light-v4.css
```

## Бэкап / откат

Как в `blog-legacy-footer-strip-2026-12-11.ru.md` — каталог `~/lireate-autopub/backups/blog-article-footer-tail-<ts>/`, те же 2 файла.

Откат + `touch data/lireate-seo-output-fixes.inc.php` и `template/main.php`.

## Проверка

1. `/chuzhoy_tovarnyiy_znak_v_reklame_i_na_vyiveske_riski_spora/` — скролл до конца: под тёмным подвалом нет белой/тёмной полосы (1440 и 390).
2. Ещё одна статья + smoke `/`, `/news` — 200, без Fatal.
3. `node scripts/audit_blog_legacy_footer_live.mjs` — `problematicCount: 0`.
# Новые landing-страницы услуг (178)

**Дизайн:** эталон live `/avtorskie_prava/` (`pages/services/avtorskie-prava-design`, CSS `ap-design-slopek.css`). Движок шаблона — `pages/services/_landing/`. Тёплая палитра `docs/design/lireate-design-rules.md` относится к главной и отдельным warm-экспериментам, **не** к этим 178 страницам.

## Сборка

```bash
python3 scripts/lireate_new_services_check.py
python3 scripts/lireate_new_services_build.py --only slug1,slug2
```

Повторный прогон build пересоздаёт каталоги в `pages/new-service-pages/built/<slug>/` детерминированно.

## Выкладка на REG.RU

```bash
export LIREATE_WWW_PATH=/path/to/www
export LIREATE_ALLOW_HOSTING_INSTALL=yes
python3 scripts/lireate_new_services_hosting_install.py --install-dir "$LIREATE_WWW_PATH" --apply zapatentovat_nazvanie
```

Откат:

```bash
python3 scripts/lireate_new_services_hosting_install.py --rollback 20261222T120000Z slug
```

## Sitemap

Готовые URL для ручного merge — `data/lireate-new-services-sitemap-pending.json`. Не включать в `sitemap_index` до smoke на хостинге (см. `docs/lireate-sitemap-index-plan.ru.md`).
# Снимок live lireate.ru (только чтение, SSH)

Дата: 2026-12-07. Docroot: `public_html` на REG.RU (SSH только read-only, ключи в окружении агента).

## Главная: какой файл за что отвечает

| Зона | Файл на сервере | В office-repo до PR |
|------|-----------------|---------------------|
| Первый экран (legacy `lireate-hero-v4` в HTML) | `template/page/home/lireate-home-hero.inc.php` | **не было** (только снимок ниже) |
| Видимый hero Light V4 (`section.hero`) | `pages/home/_shared/lireate-home-page.inc.php` → `template/page/home/` | было, MD5 = live |
| Подключение | `template/main.php` include hero + `lireate-home-cms.inc.php` | main.php в repo нет |

## MD5 (диск сервера = этот снимок)

| Файл | MD5 |
|------|-----|
| `template/page/home/lireate-home-hero.inc.php` | `5e93052fc635764ae1a7124bdcd04b6b` |
| `template/page/home/lireate-home-page.inc.php` | `5f079d9b2fffeec7c89c0bb16123ee88` |
| `template/css/lireate-home-hero.css` | `f2e6c764b8871a8d7ac31fd2dcff996c` |
| `template/css/lireate-home-light-v4.css` (до PR) | `ea88d643c93c5e2dc78a451cbebdc549` |

Live HTML главной (curl `/` канонического хоста): `adcf859c6f61334746dc0746689c53d0`.

**Не коммитить** изменения на сервере; снимок — для сверки и отката PR.
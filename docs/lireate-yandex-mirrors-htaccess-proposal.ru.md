# Предложение: 301 и зеркала для Яндекс Webmaster (ТОЛЬКО после «да» владельца)

**Статус:** документ для ревью. **Не применять** из Cloud Agent: правки затрагивают `public_html/.htaccess` и/или корневой `index.php` (запрет без отдельного разрешения).

Дата обследования live: **2026-12-07**.

## Наблюдения (факты curl)

| URL / хост | Поведение | Риск для Яндекса |
| --- | --- | --- |
| apex и `www` канонического хоста | **301** → `https://${PUBLIC_SITE_HOST}/` | ок |
| `/contacts` без завершающего `/` | **200**, финал `…/contacts/?view=contacts` | DUPLICATE_PAGES с `…/contacts/` |
| `/uslugi/?yclid=1` | **200**, canonical на `…/uslugi/` | Clean-param на проде (после PR robots) |
| legacy-поддомен `sam.*` на REG.RU | **301** на канон | ок |
| `lireate.com` / `www.lireate.com` | **200**, тот же HTML (другой vhost) | TOO_MANY_DOMAINS_ON_SEARCH |
| `lireate.online` | **200** (отдельный VPS) | TOO_MANY_DOMAINS_ON_SEARCH |
| IP `31.31.197.117` без Host | **200** HTML (дефолтный vhost) | дубль по IP |
| `/everest/` на каноническом хосте | **200** (legacy в docroot) | дубль контента |

Data-layer (PR #242): `noindex` при `?view=`, canonical `/contacts/` — смягчает, но **301 предпочтительнее**.

---

## 1. `public_html/.htaccess` — предлагаемый diff

Вставить **после** правил HTTPS/www для `${PUBLIC_SITE_HOST}` и **до** fallback на `index.php` (сверить с файлом на REG.RU).

```diff
+    # --- Yandex: канон URL контактов (без ?view=contacts) ---
+    RewriteRule ^contacts$ /contacts/ [R=301,L]
+
+    # --- Зеркала .com / .online → канон (если vhost общий docroot) ---
+    RewriteCond %{HTTP_HOST} ^(?:www\.)?lireate\.com$ [NC]
+    RewriteRule ^ https://%{ENV:PUBLIC_SITE_CANON}%{REQUEST_URI} [R=301,L,NE]
+
+    RewriteCond %{HTTP_HOST} ^(?:www\.)?lireate\.online$ [NC]
+    RewriteRule ^ https://%{ENV:PUBLIC_SITE_CANON}%{REQUEST_URI} [R=301,L,NE]
+
+    # --- Legacy everest в docroot ---
+    RewriteRule ^everest(/.*)?$ - [G,L]
```

Перед этими правилами в `.htaccess` или vhost: `SetEnv PUBLIC_SITE_CANON lireate…` (полное имя хоста задаёт владелец на сервере).

---

## 2. Nginx / IP (вне `.htaccess`)

- default server по IP: `return 444` или 301 только при корректном `Host`;
- индексацию «голого» IP закрыть редиректом.

---

## 3. Корневой `index.php` (альтернатива `/contacts`)

```diff
+if (preg_match('#^/contacts$#', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
+    header('Location: /contacts/', true, 301);
+    exit;
+}
```

---

## 4. Только Яндекс Вебмастер

- Главное зеркало: канон без `www`.
- После выкладки robots + data-layer — «Перепроверить» диагностики.

---

## 5. Связанные PR

| PR | Содержание |
| --- | --- |
| #242 | meta/canonical/noindex `?view=`, og для `/uslugi/` |
| #243 | robots (`Clean-param: view /`), sitemap static `/contacts/` |
| этот файл | `.htaccess` / nginx — **ждёт «да»** |

## Файлы для выкладки (без .htaccess)

- `shared/robots.txt.yandex-recommended` → `public_html/robots.txt`
- `data/lireate-seo-*` через `scripts/lireate_seo_data_hosting_install.py` (после merge #242)
# Закрыто: расхождение 15k (everest) vs 30k (HTTP)

**Итог (2026-12-06):** публичный lireate.com обслуживается **другим** аккаунтом REG.RU (`~/www/lireate.com`, PHP 8.2). DNS → этот сервер.  
Аккаунт server324 / `everest` **не** в цепочке DNS; гипотеза OPcache на everest для live **не применима**.

Доказательство live docroot: MD5 `services.php` на server176 = MD5 `curl https://lireate.com/pages/main/services.php` (**397a96cc…**, текст `от 30000р.`).

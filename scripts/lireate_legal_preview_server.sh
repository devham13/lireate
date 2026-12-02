#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
DOCROOT="$ROOT/.dev-docroot-legal"
PORT="${LIREATE_LEGAL_PREVIEW_PORT:-8893}"
rm -rf "$DOCROOT"
mkdir -p "$DOCROOT/template/page" "$DOCROOT/pages/legal/_shared" "$DOCROOT/pages/blog/_shared" "$DOCROOT/pages/services/_shared" "$DOCROOT/template/css" "$DOCROOT/template/js"
python3 "$ROOT/scripts/lireate_legal_fetch_live_snapshot.py"
python3 "$ROOT/scripts/lireate_legal_sync_template.py"
ln -sfn "$ROOT/pages/legal/_preview" "$DOCROOT/legal_preview"
ln -sfn "$ROOT/template/page/legal" "$DOCROOT/template/page/legal"
ln -sfn "$ROOT/pages/legal/_shared" "$DOCROOT/pages/legal/_shared"
ln -sfn "$ROOT/template/css/lireate-light-v4.css" "$DOCROOT/template/css/lireate-light-v4.css"
ln -sfn "$ROOT/template/css/lireate-cms-pages-light-v4.css" "$DOCROOT/template/css/lireate-cms-pages-light-v4.css"
ln -sfn "$ROOT/template/js/lireate-light-v4.js" "$DOCROOT/template/js/lireate-light-v4.js"
ln -sfn "$ROOT/template/page/news" "$DOCROOT/template/page/news"
for f in lireate-blog-load.php lireate-blog-lib.php lireate-blog-site-footer.inc.php lireate-blog-footer.css lireate-blog-footer-light-v4.css; do
  ln -sfn "$ROOT/pages/blog/_shared/$f" "$DOCROOT/pages/blog/_shared/$f" 2>/dev/null || true
done
ln -sfn "$ROOT/pages/services/_shared/lireate-service-footer.inc.php" "$DOCROOT/pages/services/_shared/lireate-service-footer.inc.php" 2>/dev/null || true
echo "Politika preview: http://127.0.0.1:${PORT}/legal_preview/live-cms-shell-politika.php"
echo "Private preview:  http://127.0.0.1:${PORT}/legal_preview/live-cms-shell-private.php"
exec php -S "127.0.0.1:${PORT}" -t "$DOCROOT"
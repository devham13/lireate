#!/usr/bin/env bash
# Fixture preview with SEO output fixes (for PR screenshots + network check).
set -euo pipefail
REPO_TOP="$(cd "$(dirname "$0")/.." && pwd)"
cd "$REPO_TOP"
export LIREATE_SKIP_FIXTURE_MYSQL="${LIREATE_SKIP_FIXTURE_MYSQL:-1}"
WEB_BASE="$(python3 scripts/prepare_light_v4_fixture_screenshots.py 2>&1 | tail -1)"
if [[ ! -d "$WEB_BASE" ]]; then
  echo "BLOCKER: fixture web base missing: $WEB_BASE" >&2
  exit 1
fi
mkdir -p "$WEB_BASE/data"
for f in lireate-seo-runtime.php lireate-seo-output-fixes.inc.php lireate-seo-head.inc.php lireate-seo-pre-template.inc.php; do
  cp "$REPO_TOP/data/$f" "$WEB_BASE/data/$f"
done
MAIN="$WEB_BASE/template/main.php"
if ! grep -q 'lireate-seo-pre-template' "$MAIN"; then
  python3 - "$MAIN" <<'PY'
import sys
from pathlib import Path
main = Path(sys.argv[1])
text = main.read_text(encoding="utf-8")
boot = (
    '<?php $__seo_boot = dirname(__FILE__) . "/../data/lireate-seo-pre-template.inc.php"; '
    'if (is_file($__seo_boot)) { require_once $__seo_boot; } ?>\n'
)
if text.startswith("<?php"):
    rest = text.split("?>", 1)
    if len(rest) == 2:
        text = rest[0] + "?>\n" + boot + rest[1]
    else:
        text = boot + text
else:
    text = boot + text
main.write_text(text, encoding="utf-8")
PY
fi
python3 scripts/lireate_seo_audit_20261209_install.py --web-base="$WEB_BASE" --apply
export LIREATE_FIXTURE_DOCREPO_TOP="$WEB_BASE"
export LIREATE_PREVIEW_BASE="http://127.0.0.1:19081"
ROUTER="$REPO_TOP/scripts/light_v4_main_render_router.php"
pkill -f 'php -S 127.0.0.1:19081' 2>/dev/null || true
sleep 0.3
if command -v php >/dev/null 2>&1; then
  php -S 127.0.0.1:19081 -t "$WEB_BASE" "$ROUTER" &
  SRV_PID=$!
  trap 'kill "$SRV_PID" 2>/dev/null || true' EXIT
  sleep 1
  node scripts/capture_seo_audit_20261209_screenshots.mjs
else
  echo "WARN: php missing — skip local preview server; run screenshots on PR preview host" >&2
fi
echo "WEB_BASE=$WEB_BASE"
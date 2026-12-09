#!/usr/bin/env bash
# SEO audit preview: home (repo + live assets) + article (live HTML + output fixes) + live comparison shots.
set -euo pipefail
REPO_TOP="$(cd "$(dirname "$0")/.." && pwd)"
cd "$REPO_TOP"
SHOT_DIR="$REPO_TOP/reports/seo-20261209/screenshots"
mkdir -p "$SHOT_DIR"

export LIREATE_SEO_AUDIT_LIVE_ASSETS=1
# Prod host для live URL и fetch главной (cloud preview-host даёт укороченный sitemap и другой рендер).
export LIREATE_PUBLIC_SITE_HOST="${PUBLIC_SITE_HOST:-${LIREATE_PUBLIC_SITE_HOST:-}}"
if [[ -z "${LIREATE_PUBLIC_SITE_URL:-}" && -n "${LIREATE_PUBLIC_SITE_HOST}" ]]; then
  _h="${LIREATE_PUBLIC_SITE_HOST#https://}"
  _h="${_h#http://}"
  export LIREATE_PUBLIC_SITE_URL="https://${_h}"
fi
export LIREATE_PREVIEW_BASE_HOME="http://127.0.0.1:19080/home-preview"
export LIREATE_PREVIEW_BASE_ARTICLE="http://127.0.0.1:19082/article"
if [[ -n "${LIREATE_PUBLIC_SITE_URL:-}" ]]; then
  export LIREATE_LIVE_HOME="${LIREATE_PUBLIC_SITE_URL%/}/"
  export LIREATE_LIVE_ARTICLE="${LIREATE_PUBLIC_SITE_URL%/}/kompensatsiya_za_narushenie_tovarnogo_znaka_raschet_i_dokazatelstva/"
fi

pkill -f 'php -S 127.0.0.1:19080' 2>/dev/null || true
pkill -f 'php -S 127.0.0.1:19082' 2>/dev/null || true
sleep 0.3

if ! command -v php >/dev/null 2>&1; then
  echo "BLOCKER: php missing" >&2
  exit 1
fi

php -S 127.0.0.1:19080 -t "$REPO_TOP" "$REPO_TOP/scripts/seo_audit_20261209_home_router.php" &
HPID=$!
php -S 127.0.0.1:19082 -t "$REPO_TOP" "$REPO_TOP/scripts/seo_audit_20261209_article_router.php" &
APID=$!
trap 'kill "$HPID" "$APID" 2>/dev/null || true' EXIT
sleep 1

export LIREATE_SCREENSHOT_PREFIX="${LIREATE_SCREENSHOT_PREFIX:-}"
export LIREATE_PIXEL_COMPARE_JSON="${LIREATE_PIXEL_COMPARE_JSON:-pixel-compare.json}"
node scripts/capture_seo_audit_20261209_screenshots.mjs
node scripts/compare_seo_audit_screenshots.mjs || true
node scripts/test_lireate_home_lead_defer.mjs || true

echo "screenshots in $SHOT_DIR"
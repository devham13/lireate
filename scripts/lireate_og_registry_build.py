#!/usr/bin/env python3
"""Write data/lireate-og-pages.json from live audit CSV + repo meta."""
from __future__ import annotations

import argparse
import json
import sys
from pathlib import Path

SCRIPTS = Path(__file__).resolve().parent
if str(SCRIPTS) not in sys.path:
    sys.path.insert(0, str(SCRIPTS))

from lireate_og_registry_lib import (  # noqa: E402
    REPO,
    article_cover_stats,
    build_registry_entries,
    collect_slug_keys,
    prefetch_article_covers,
    validate_registry_photos,
)

DEFAULT_AUDIT = Path("/opt/cursor/artifacts/og-audit-before.csv")
REGISTRY_PATH = REPO / "data" / "lireate-og-pages.json"


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument(
        "--audit-csv",
        type=Path,
        default=DEFAULT_AUDIT,
        help="og-audit-before.csv from lireate_og_live_audit.py",
    )
    parser.add_argument(
        "--output",
        type=Path,
        default=REGISTRY_PATH,
    )
    parser.add_argument(
        "--skip-fetch",
        action="store_true",
        help="Do not download missing article covers from the public site",
    )
    args = parser.parse_args()
    slugs = collect_slug_keys(args.audit_csv if args.audit_csv.is_file() else None)
    if not args.skip_fetch and args.audit_csv.is_file():
        prefetch_article_covers(slugs)
        with_cov, without = article_cover_stats(slugs)
        print("article_covers:", with_cov, "article_text_og:", without)
    registry = build_registry_entries(slugs)
    errs = validate_registry_photos(registry.get("pages") or {})
    if errs:
        print("BLOCKER:", errs[0])
        return 1
    args.output.write_text(
        json.dumps(registry, ensure_ascii=False, indent=2) + "\n",
        encoding="utf-8",
    )
    print("pages:", len(registry["pages"]))
    print("written:", args.output)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
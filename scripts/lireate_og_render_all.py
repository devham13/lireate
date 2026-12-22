#!/usr/bin/env python3
"""Render JPEG OG cards for every entry in lireate-seo-og-registry.json."""
from __future__ import annotations

import argparse
import json
import sys
from pathlib import Path

SCRIPTS = Path(__file__).resolve().parent
if str(SCRIPTS) not in sys.path:
    sys.path.insert(0, str(SCRIPTS))

from lireate_og_compose_light_v4 import compose  # noqa: E402
from lireate_og_registry_lib import REPO, OG_DIR  # noqa: E402

REGISTRY_PATH = REPO / "data" / "lireate-seo-og-registry.json"


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("--registry", type=Path, default=REGISTRY_PATH)
    parser.add_argument("--limit", type=int, default=0)
    parser.add_argument("--slug", type=str, default="", help="Render one slug key only")
    args = parser.parse_args()
    data = json.loads(args.registry.read_text(encoding="utf-8"))
    pages = data.get("pages") or {}
    keys = sorted(pages.keys())
    if args.slug:
        keys = [k for k in keys if k == args.slug]
    if args.limit > 0:
        keys = keys[: args.limit]
    done = 0
    for key in keys:
        row = pages[key]
        out = OG_DIR / Path(row["image"]).name
        photo_rel = (row.get("photo") or "").strip()
        photo = REPO / photo_rel if photo_rel else None
        compose(
            photo if photo and photo.is_file() else None,
            row.get("title") or key,
            row.get("subtitle") or row.get("description") or "",
            out,
        )
        done += 1
    print("rendered:", done)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
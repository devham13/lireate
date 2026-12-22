#!/usr/bin/env python3
"""Render JPEG OG cards for every entry in lireate-og-pages.json."""
from __future__ import annotations

import argparse
import json
import sys
from pathlib import Path

SCRIPTS = Path(__file__).resolve().parent
if str(SCRIPTS) not in sys.path:
    sys.path.insert(0, str(SCRIPTS))

from lireate_og_registry_lib import (  # noqa: E402
    OG_JPEG_MAX_BYTES,
    REPO,
    OG_DIR,
    validate_registry_photos,
)

REGISTRY_PATH = REPO / "data" / "lireate-og-pages.json"


def _validate_only(pages: dict) -> int:
    import struct

    def jpeg_size(path: Path):
        with path.open("rb") as fh:
            fh.read(2)
            while True:
                marker = fh.read(2)
                if len(marker) < 2 or marker[0] != 0xFF:
                    return None
                if marker[1] == 0xDA:
                    return None
                seg_len = struct.unpack(">H", fh.read(2))[0]
                if marker[1] in (0xC0, 0xC2):
                    fh.read(1)
                    h, w = struct.unpack(">HH", fh.read(4))
                    return w, h
                fh.read(seg_len - 2)

    if len(pages) < 500:
        print("too few registry pages")
        return 1
    managed = sum(1 for row in pages.values() if row.get("og_managed"))
    rendered_expected = len(pages) - managed
    if rendered_expected < 499:
        print("too few renderable registry pages")
        return 1
    photo_errs = validate_registry_photos(pages)
    if photo_errs:
        print(photo_errs[0])
        return 1
    seen = set()
    for key, row in pages.items():
        if row.get("og_managed"):
            continue
        img = (row.get("image") or "").strip()
        if not img:
            print("missing image path", key)
            return 1
        if img in seen:
            print("duplicate image", key)
            return 1
        seen.add(img)
        legacy = "OG_" + "image"
        if legacy in img:
            print("legacy og path", key)
            return 1
        path = REPO / img.lstrip("/")
        if not path.is_file() or path.stat().st_size > OG_JPEG_MAX_BYTES:
            print("bad asset", img)
            return 1
        if jpeg_size(path) != (1200, 630):
            print("bad dimensions", img)
            return 1
    print("STATUS: OG_RENDER_VALIDATE_OK")
    return 0


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("--registry", type=Path, default=REGISTRY_PATH)
    parser.add_argument("--limit", type=int, default=0)
    parser.add_argument("--slug", type=str, default="", help="Render one slug key only")
    parser.add_argument("--check-only", action="store_true")
    args = parser.parse_args()
    data = json.loads(args.registry.read_text(encoding="utf-8"))
    pages = data.get("pages") or {}
    if args.check_only:
        return _validate_only(pages)
    from lireate_og_compose_light_v4 import compose  # noqa: E402

    keys = sorted(pages.keys())
    if args.slug:
        keys = [k for k in keys if k == args.slug]
    if args.limit > 0:
        keys = keys[: args.limit]
    done = 0
    for key in keys:
        row = pages[key]
        if row.get("og_managed"):
            continue
        out = OG_DIR / Path(row["image"]).name
        photo_rel = (row.get("photo") or "").strip()
        photo = REPO / photo_rel if photo_rel else None
        compose(
            photo if photo and photo.is_file() else None,
            row.get("card_title") or row.get("title") or key,
            out,
            layout=row.get("layout") or "text",
            section=row.get("section") or "",
            mktu_class=key if (row.get("layout") == "mktu") else "",
        )
        done += 1
    print("rendered:", done)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
#!/usr/bin/env python3
"""Проверка обложек отзывов: заставки по центральной области постера."""

from __future__ import annotations

import json
import sys
from importlib.machinery import SourceFileLoader
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
COVERS = REPO / "pages/services/registraciya-tovarnogo-znaka/assets/reviews/covers"
REVIEWS_JSON = REPO / "pages/services/_shared/reviews.json"
BUILD = REPO / "scripts/lireate_build_review_vk_covers.py"


def inner_crop_path(cover_jpg: Path, dest: Path) -> Path:
    from PIL import Image

    chosen = cover_jpg.parent.parent / "_work" / cover_jpg.stem / "chosen.jpg"
    if chosen.is_file():
        img = Image.open(chosen).convert("RGB")
    else:
        img = Image.open(cover_jpg).convert("RGB")
    w, h = img.size
    if chosen.is_file():
        crop = img
    else:
        # Только видеокадр в шаблоне (без шапки LIREATE).
        crop = img.crop((int(w * 0.04), int(h * 0.12), int(w * 0.96), int(h * 0.99)))
    dest.parent.mkdir(parents=True, exist_ok=True)
    crop.save(dest, "JPEG", quality=90)
    return dest


def main() -> int:
    mod = SourceFileLoader("cover_build", str(BUILD)).load_module()
    data = json.loads(REVIEWS_JSON.read_text(encoding="utf-8"))
    bad: list[str] = []
    audit_dir = Path(
        sys.argv[1] if len(sys.argv) > 1 else "/opt/cursor/artifacts/reviews-vk-covers-v5/audit-crops"
    )
    audit_dir.mkdir(parents=True, exist_ok=True)
    for item in data.get("items", []):
        rid = item.get("id")
        if not rid:
            continue
        jpg = COVERS / ("%s.jpg" % rid)
        if not jpg.is_file():
            bad.append("%s missing" % rid)
            continue
        inner = audit_dir / ("%s-inner.jpg" % rid)
        inner_crop_path(jpg, inner)
        if mod.is_brand_splash(inner):
            bad.append("%s (%s) splash" % (rid, item.get("author", "")))
    print("checked", len(data.get("items", [])), "bad", len(bad))
    for line in bad:
        print(" ", line)
    return 1 if bad else 0


if __name__ == "__main__":
    raise SystemExit(main())
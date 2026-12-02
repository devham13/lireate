#!/usr/bin/env python3
"""Крупные PNG четырёх исправленных обложек для артефактов v5."""

from __future__ import annotations

import shutil
from pathlib import Path

from PIL import Image

REPO = Path(__file__).resolve().parents[1]
COVERS = REPO / "pages/services/registraciya-tovarnogo-znaka/assets/reviews/covers"
OUT = Path("/opt/cursor/artifacts/reviews-vk-covers-v5")
FIXED = (
    ("video-3m7YixLDClE", "01-extrem-club"),
    ("video-I2zm71InlQk", "02-avilon"),
    ("video-eHprFWz2mTA", "03-kurortnye-oteli-eliza"),
    ("video-OCnSq2DWU-4", "04-ivleva"),
)


def main() -> None:
    OUT.mkdir(parents=True, exist_ok=True)
    for rid, slug in FIXED:
        src = COVERS / ("%s.jpg" % rid)
        if not src.is_file():
            src = COVERS / ("%s.webp" % rid)
        img = Image.open(src).convert("RGB")
        w = 420
        h = int(w * img.height / img.width)
        img = img.resize((w, h), Image.Resampling.LANCZOS)
        out = OUT / ("cover-fixed-%s.png" % slug)
        img.save(out, "PNG", optimize=True)
        print("saved", out)


if __name__ == "__main__":
    main()
#!/usr/bin/env python3
"""Stitch viewport frames by pasting each at its document scrollY (no overlap crop)."""
from __future__ import annotations

import json
import sys
from pathlib import Path

from PIL import Image


def stitch(frames_meta: list[dict], out_path: Path) -> tuple[int, int]:
    if not frames_meta:
        raise SystemExit("no frames")
    frames_meta = sorted(frames_meta, key=lambda x: x["scrollY"])
    doc_h = int(frames_meta[-1].get("scrollHeight") or 0)
    width = Image.open(frames_meta[0]["path"]).width
    if doc_h <= 0:
        doc_h = frames_meta[-1]["scrollY"] + Image.open(frames_meta[-1]["path"]).height

    canvas = Image.new("RGB", (width, doc_h), (255, 255, 255))
    for meta in frames_meta:
        img = Image.open(meta["path"]).convert("RGB")
        y = int(meta["scrollY"])
        # Last frame may extend past document bottom — crop.
        paste_h = min(img.height, doc_h - y)
        if paste_h <= 0:
            continue
        if paste_h < img.height:
            img = img.crop((0, 0, width, paste_h))
        canvas.paste(img, (0, y))

    out_path.parent.mkdir(parents=True, exist_ok=True)
    canvas.save(out_path, optimize=True)
    return width, doc_h


def main() -> None:
    meta_file = Path(sys.argv[1])
    out_file = Path(sys.argv[2])
    data = json.loads(meta_file.read_text(encoding="utf-8"))
    w, h = stitch(data["frames"], out_file)
    print(json.dumps({"out": str(out_file), "width": w, "height": h}))


if __name__ == "__main__":
    main()
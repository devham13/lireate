#!/usr/bin/env python3
"""Сетка 5×5 обложек отзывов (PIL), без file:// в браузере."""

from __future__ import annotations

import json
import os
import sys
from pathlib import Path

from PIL import Image

REPO = Path(__file__).resolve().parents[1]
COVERS = REPO / "pages/services/registraciya-tovarnogo-znaka/assets/reviews/covers"
REVIEWS_JSON = REPO / "pages/services/_shared/reviews.json"
DEFAULT_OUT = Path("/opt/cursor/artifacts/reviews-vk-covers-v6/covers-contact-sheet.png")

COLS = 5
CELL_W = 180
CELL_H = 320
PAD = 12
LABEL_H = 40
BG = (20, 26, 46)
LABEL_MAX_W = CELL_W - 4
MAX_LABEL_LINES = 2


def wrap_label(draw, text: str, font, max_w: int, max_lines: int) -> list[str]:
    words = text.replace("\n", " ").split()
    lines: list[str] = []
    cur = ""
    for w in words:
        trial = (cur + " " + w).strip()
        if draw.textlength(trial, font=font) <= max_w:
            cur = trial
        else:
            if cur:
                lines.append(cur)
            cur = w
        if len(lines) >= max_lines:
            break
    if cur and len(lines) < max_lines:
        lines.append(cur)
    if len(lines) > max_lines:
        lines = lines[:max_lines]
    if len(lines) == max_lines and len(words) > len(" ".join(lines).split()):
        last = lines[-1]
        while last and draw.textlength(last + "…", font=font) > max_w:
            last = last[:-1]
        lines[-1] = (last + "…") if last else "…"
    return lines or [text[:18] + "…"]


def main() -> int:
    out = Path(os.environ.get("LIREATE_CONTACT_SHEET_OUT", str(DEFAULT_OUT)))
    out.parent.mkdir(parents=True, exist_ok=True)
    data = json.loads(REVIEWS_JSON.read_text(encoding="utf-8"))
    ids = [it["id"] for it in data.get("items", []) if it.get("id")]

    rows = (len(ids) + COLS - 1) // COLS
    sheet_w = COLS * (CELL_W + PAD) + PAD
    sheet_h = rows * (CELL_H + LABEL_H + PAD) + PAD
    sheet = Image.new("RGB", (sheet_w, sheet_h), BG)

    try:
        from PIL import ImageDraw, ImageFont

        font = ImageFont.truetype("/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf", 14)
        draw = ImageDraw.Draw(sheet)
    except Exception:
        draw = None
        font = None

    missing: list[str] = []
    for i, rid in enumerate(ids):
        col = i % COLS
        row = i // COLS
        x0 = PAD + col * (CELL_W + PAD)
        y0 = PAD + row * (CELL_H + LABEL_H + PAD)

        src = COVERS / ("%s.webp" % rid)
        if not src.is_file():
            src = COVERS / ("%s.jpg" % rid)
        if not src.is_file():
            missing.append(rid)
            continue

        img = Image.open(src).convert("RGB")
        thumb = ImageOps_fit(img, CELL_W, CELL_H)
        sheet.paste(thumb, (x0, y0))

        if draw and font:
            author = next(
                (it.get("author", rid) for it in data["items"] if it.get("id") == rid),
                rid,
            )
            for li, line in enumerate(wrap_label(draw, author, font, LABEL_MAX_W, MAX_LABEL_LINES)):
                draw.text((x0, y0 + CELL_H + 4 + li * 16), line, fill=(243, 248, 255), font=font)

    sheet.save(out, "PNG", optimize=True)
    print("saved", out, "cells", len(ids) - len(missing), "missing", len(missing))
    if missing:
        print("missing:", ", ".join(missing), file=sys.stderr)
        return 1
    return 0


def ImageOps_fit(img: Image.Image, w: int, h: int) -> Image.Image:
    from PIL import ImageOps

    return ImageOps.fit(img, (w, h), method=Image.Resampling.LANCZOS, centering=(0.5, 0.5))


if __name__ == "__main__":
    raise SystemExit(main())
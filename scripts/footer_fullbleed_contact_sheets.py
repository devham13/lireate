#!/usr/bin/env python3
"""Contact sheets for capture_footer_fullbleed.mjs outputs."""

from __future__ import annotations

import argparse
from pathlib import Path

from PIL import Image, ImageDraw, ImageFont


def load_thumb(path: Path, max_w: int) -> Image.Image:
    im = Image.open(path).convert("RGB")
    w, h = im.size
    if w > max_w:
        nh = int(h * max_w / w)
        im = im.resize((max_w, nh), Image.Resampling.LANCZOS)
    return im


def font(size: int = 14):
    try:
        return ImageFont.truetype("/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf", size)
    except OSError:
        return ImageFont.load_default()


def sheet_for_width(after_dir: Path, out: Path, vw: int, thumb_w: int = 420, cols: int = 4) -> None:
    patterns = sorted(after_dir.glob(f"*-footer-{vw}-after.png"))
    if not patterns:
        raise SystemExit(f"BLOCKER: no PNG for width {vw} in {after_dir}")
    thumbs = [load_thumb(p, thumb_w) for p in patterns]
    pad, gap, label_h = 12, 10, 26
    row_heights = []
    for i in range(0, len(thumbs), cols):
        row = thumbs[i : i + cols]
        row_heights.append(max(t.size[1] for t in row) + label_h)
    total_w = pad * 2 + cols * thumb_w + (cols - 1) * gap
    total_h = pad * 2 + sum(row_heights) + max(0, len(row_heights) - 1) * gap
    canvas = Image.new("RGB", (total_w, total_h), (12, 12, 20))
    draw = ImageDraw.Draw(canvas)
    fnt = font()
    y = pad
    for i in range(0, len(thumbs), cols):
        row_paths = patterns[i : i + cols]
        row_imgs = thumbs[i : i + cols]
        x = pad
        rh = row_heights[i // cols] - label_h
        for p, im in zip(row_paths, row_imgs):
            slug = p.name.replace(f"-footer-{vw}-after.png", "")
            draw.text((x, y), f"{slug} · {vw}", fill=(235, 235, 240), font=fnt)
            canvas.paste(im, (x, y + label_h))
            x += thumb_w + gap
        y += rh + label_h + gap
    out.parent.mkdir(parents=True, exist_ok=True)
    canvas.save(out, optimize=True)
    print("wrote", out, out.stat().st_size)


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("after_dir", type=Path)
    ap.add_argument("--out-dir", type=Path, default=None)
    ap.add_argument(
        "--widths",
        default="1920,390",
        help="Comma-separated viewport widths for contact sheets (default: 1920,390)",
    )
    args = ap.parse_args()
    out_dir = args.out_dir or args.after_dir.parent
    widths = [int(w.strip()) for w in args.widths.split(",") if w.strip()]
    for vw in widths:
        sheet_for_width(args.after_dir, out_dir / f"contact-sheet-footer-{vw}.png", vw)


if __name__ == "__main__":
    raise SystemExit(main())
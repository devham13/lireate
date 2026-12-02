#!/usr/bin/env python3
"""Compose footer/article contact sheets from PNG files (PIL, no file:// HTML)."""

import argparse
import sys
from pathlib import Path

try:
    from PIL import Image, ImageDraw, ImageFont
except ImportError:
    raise SystemExit("BLOCKER: pip install Pillow")


def load_thumb(path, max_w):
    im = Image.open(path).convert("RGB")
    w, h = im.size
    if w > max_w:
        nh = int(h * max_w / w)
        im = im.resize((max_w, nh), Image.Resampling.LANCZOS)
    return im


def label(draw, x, y, text, font):
    draw.text((x, y), text, fill=(240, 240, 240), font=font)


def build_footer_sheet(root, out_path, thumb_w=480, cols=3):
    after = sorted(root.joinpath("after").glob("*-1920-after.png"))
    after = [p for p in after if "hero" not in p.name and not p.name.startswith("article-")]
    if not after:
        raise SystemExit("BLOCKER: no footer after PNGs")
    thumbs = [load_thumb(p, thumb_w) for p in after]
    pad, gap, label_h = 12, 12, 28
    row_heights = []
    for i in range(0, len(thumbs), cols):
        row = thumbs[i : i + cols]
        row_heights.append(max(t.size[1] for t in row) + label_h)
    total_w = pad * 2 + cols * thumb_w + (cols - 1) * gap
    total_h = pad * 2 + sum(row_heights) + (len(row_heights) - 1) * gap
    canvas = Image.new("RGB", (total_w, total_h), (17, 17, 17))
    draw = ImageDraw.Draw(canvas)
    try:
        font = ImageFont.truetype("/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf", 14)
    except OSError:
        font = ImageFont.load_default()
    y = pad
    for i in range(0, len(thumbs), cols):
        row_paths = after[i : i + cols]
        row_imgs = thumbs[i : i + cols]
        x = pad
        rh = row_heights[i // cols] - label_h
        for p, im in zip(row_paths, row_imgs):
            slug = p.name.replace("-1920-after.png", "")
            label(draw, x, y, f"{slug} · 1920 after", font)
            canvas.paste(im, (x, y + label_h))
            x += thumb_w + gap
        y += row_heights[i // cols] + gap
    out_path.parent.mkdir(parents=True, exist_ok=True)
    canvas.save(out_path, optimize=True)
    print("wrote", out_path, out_path.stat().st_size)


def build_article_sheet(root, out_path, thumb_w=640):
    articles = ["article-1", "article-2", "article-3"]
    before_dir, after_dir = root / "before", root / "after"
    pad, gap, label_w = 12, 8, 140
    rows = []
    for art in articles:
        bf = before_dir / f"{art}-hero-1440-before.png"
        af = after_dir / f"{art}-hero-1440-after.png"
        if not bf.is_file() or not af.is_file():
            raise SystemExit("BLOCKER: missing {0} or {1}".format(bf, af))
        b, a = load_thumb(bf, thumb_w), load_thumb(af, thumb_w)
        rows.append((art, b, a))
    row_h = max(max(b.size[1], a.size[1]) for _, b, a in rows) + 32
    total_w = pad * 2 + label_w + thumb_w * 2 + gap
    total_h = pad * 2 + len(rows) * row_h + (len(rows) - 1) * gap
    canvas = Image.new("RGB", (total_w, total_h), (17, 17, 17))
    draw = ImageDraw.Draw(canvas)
    try:
        font = ImageFont.truetype("/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf", 14)
    except OSError:
        font = ImageFont.load_default()
    y = pad
    for art, b, a in rows:
        label(draw, pad, y + 8, f"{art}\n1440\nbefore|after", font)
        canvas.paste(b, (pad + label_w, y))
        canvas.paste(a, (pad + label_w + thumb_w + gap, y))
        y += row_h + gap
    canvas.save(out_path, optimize=True)
    print("wrote", out_path, out_path.stat().st_size)


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("audit_root", type=Path)
    args = parser.parse_args()
    root = args.audit_root.resolve()
    build_footer_sheet(root, root / "sheet-footer-1920.png")
    build_article_sheet(root, root / "sheet-articles.png")
    for name in ("sheet-footer-1920.png", "sheet-articles.png"):
        p = root / name
        if p.stat().st_size < 50_000:
            print("WARN: small sheet {0} ({1} bytes)".format(name, p.stat().st_size), file=sys.stderr)
            return 1
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
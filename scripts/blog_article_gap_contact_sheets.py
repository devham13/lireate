#!/usr/bin/env python3
"""Before|after contact sheets per viewport width for blog-article-gap artifacts."""

import sys
from pathlib import Path

try:
    from PIL import Image, ImageDraw, ImageFont
except ImportError:
    raise SystemExit("BLOCKER: pip install Pillow")

REPO = Path(__file__).resolve().parents[1]
OUT = REPO / "artifacts" / "blog-article-gap"
STORE = Path("/cursor/stores/self/artifacts/blog-article-gap")
WIDTHS = (1440, 1920, 2560, 390, 360)
HEIGHTS = {1440: 900, 1920: 1080, 2560: 1440, 390: 844, 360: 800}
ARTICLES = ("promyshlennyy", "kompensatsiya", "proverka")


def load_thumb(path, max_w):
    im = Image.open(path).convert("RGB")
    w, h = im.size
    if w > max_w:
        nh = int(h * max_w / w)
        im = im.resize((max_w, nh), Image.Resampling.LANCZOS)
    return im


def sheet_for_width(root: Path, out_path: Path, width: int, thumb_w: int):
    before_dir = root / "before" / "viewport"
    after_dir = root / "after" / "viewport"
    tag = str(width)
    pad, gap, label_w = 16, 10, 118
    try:
        font = ImageFont.truetype("/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf", 13)
        font_sm = ImageFont.truetype("/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf", 11)
    except OSError:
        font = font_sm = ImageFont.load_default()

    rows = []
    for art in ARTICLES:
        bf = before_dir / f"{art}-{tag}.png"
        af = after_dir / f"{art}-{tag}.png"
        if not bf.is_file() or not af.is_file():
            print("WARN: skip", width, art, bf.is_file(), af.is_file())
            continue
        rows.append((art, load_thumb(bf, thumb_w), load_thumb(af, thumb_w)))

    if not rows:
        print("BLOCKER: no pairs for", width)
        return 1

    row_h = max(max(b.size[1], a.size[1]) for _, b, a in rows) + 36
    total_w = pad * 2 + label_w + thumb_w * 2 + gap
    total_h = pad * 2 + len(rows) * row_h + (len(rows) - 1) * gap
    canvas = Image.new("RGB", (total_w, total_h), (20, 22, 28))
    draw = ImageDraw.Draw(canvas)
    title = f"{width}×{HEIGHTS.get(width, '?')} — before | after"
    draw.text((pad, 4), title, fill=(227, 32, 32), font=font)

    y = pad + 22
    for art, bim, aim in rows:
        draw.text((pad, y + 8), art, fill=(220, 220, 220), font=font_sm)
        draw.text((pad + label_w, y), "before", fill=(160, 160, 160), font=font_sm)
        draw.text((pad + label_w + thumb_w + gap, y), "after", fill=(58, 134, 255), font=font_sm)
        canvas.paste(bim, (pad + label_w, y + 18))
        canvas.paste(aim, (pad + label_w + thumb_w + gap, y + 18))
        y += row_h + gap

    out_path.parent.mkdir(parents=True, exist_ok=True)
    canvas.save(out_path, optimize=True)
    print("sheet", out_path, out_path.stat().st_size)
    return 0


def main():
    root = OUT
    if len(sys.argv) > 1 and sys.argv[1] == "--store":
        root = STORE
    sheets = root / "contact-sheets"
    sheets.mkdir(parents=True, exist_ok=True)
    thumb = {1440: 520, 1920: 520, 2560: 480, 390: 170, 360: 160}
    rc = 0
    for w in WIDTHS:
        rc |= sheet_for_width(root, sheets / f"contact-{w}.png", w, thumb.get(w, 400))
    return rc


if __name__ == "__main__":
    raise SystemExit(main())
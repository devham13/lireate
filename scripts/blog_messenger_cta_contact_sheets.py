#!/usr/bin/env python3
"""Before/after contact sheets for blog-messenger-cta artifacts."""

import sys
from pathlib import Path

try:
    from PIL import Image, ImageDraw, ImageFont
except ImportError:
    raise SystemExit("BLOCKER: pip install Pillow")

DEFAULT_STORE = Path("/cursor/stores/self/artifacts/blog-messenger-cta")
WIDTHS = (1440, 390)
ARTICLES = ("slogan", "promyshlennyy", "proverka")
BLOCKS = ("messenger", "hub")


def load_thumb(path, max_w):
    im = Image.open(path).convert("RGB")
    w, h = im.size
    if w > max_w:
        nh = max(1, int(h * max_w / w))
        im = im.resize((max_w, nh), Image.Resampling.LANCZOS)
    return im


def sheet(root: Path, width: int, thumb_w: int) -> int:
    try:
        font = ImageFont.truetype("/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf", 13)
        font_sm = ImageFont.truetype("/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf", 11)
    except OSError:
        font = font_sm = ImageFont.load_default()

    rows = []
    for art in ARTICLES:
        for block in BLOCKS:
            bf = root / f"before-{art}-{block}-{width}.png"
            af = root / f"after-{art}-{block}-{width}.png"
            if bf.is_file() and af.is_file():
                rows.append((f"{art}-{block}", load_thumb(bf, thumb_w), load_thumb(af, thumb_w)))

    ref_b = root / f"before-ref-msgs-{width}.png"
    ref_a = root / f"after-ref-msgs-{width}.png"
    if ref_b.is_file() and ref_a.is_file():
        rows.append(("service-lx-msg", load_thumb(ref_b, thumb_w), load_thumb(ref_a, thumb_w)))

    if not rows:
        print("WARN: no pairs", width)
        return 1

    pad, gap, label_w = 16, 10, 150
    row_h = max(max(b.size[1], a.size[1]) for _, b, a in rows) + 36
    total_w = pad * 2 + label_w + thumb_w * 2 + gap
    total_h = pad * 2 + len(rows) * row_h + (len(rows) - 1) * gap
    canvas = Image.new("RGB", (total_w, total_h), (20, 22, 28))
    draw = ImageDraw.Draw(canvas)
    draw.text((pad, 4), f"{width}px — before | after", fill=(227, 32, 32), font=font)
    y = pad + 22
    for label, bim, aim in rows:
        draw.text((pad, y + 8), label, fill=(220, 220, 220), font=font_sm)
        canvas.paste(bim, (pad + label_w, y + 18))
        canvas.paste(aim, (pad + label_w + thumb_w + gap, y + 18))
        y += row_h + gap
    out = root / f"contact-sheet-{width}.png"
    canvas.save(out, optimize=True)
    print("sheet", out)
    return 0


def main() -> int:
    root = Path(sys.argv[1]) if len(sys.argv) > 1 else DEFAULT_STORE
    thumb = 520
    rc = 0
    for w in WIDTHS:
        tw = min(thumb, w - 80) if w > 390 else min(170, w - 40)
        rc |= sheet(root, w, tw)
    return rc


if __name__ == "__main__":
    raise SystemExit(main())
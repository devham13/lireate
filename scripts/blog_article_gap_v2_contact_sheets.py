#!/usr/bin/env python3
import sys
from pathlib import Path
from PIL import Image, ImageDraw, ImageFont

STORE = Path("/cursor/stores/self/artifacts/blog-article-gap-v2")
WIDTHS = (1440, 1920, 2560, 390)
ARTS = ("slogan", "promyshlennyy", "proverka")

def thumb(p, mw):
    im = Image.open(p).convert("RGB")
    if im.size[0] > mw:
        im = im.resize((mw, max(1, int(im.size[1] * mw / im.size[0]))), Image.Resampling.LANCZOS)
    return im

def one(root, w, tw):
    rows = []
    for a in ARTS:
        b, af = root / "viewport/before" / f"{a}-{w}.png", root / "viewport/after" / f"{a}-{w}.png"
        if b.is_file() and af.is_file():
            rows.append((a, thumb(b, tw), thumb(af, tw)))
    if not rows:
        return 1
    font = ImageFont.load_default()
    pad, gap, lw = 16, 10, 90
    rh = max(max(b.size[1], a.size[1]) for _, b, a in rows) + 30
    cw = pad * 2 + lw + tw * 2 + gap
    ch = pad * 2 + len(rows) * rh
    c = Image.new("RGB", (cw, ch), (20, 22, 28))
    d = ImageDraw.Draw(c)
    y = pad
    for lab, b, a in rows:
        d.text((pad, y), lab, fill=(220, 220, 220), font=font)
        c.paste(b, (pad + lw, y))
        c.paste(a, (pad + lw + tw + gap, y))
        y += rh
    c.save(root / f"contact-sheet-{w}.png")
    return 0

if __name__ == "__main__":
    root = Path(sys.argv[1]) if len(sys.argv) > 1 else STORE
    sys.exit(sum(one(root, w, min(620, w - 60) if w > 700 else 165) for w in WIDTHS))

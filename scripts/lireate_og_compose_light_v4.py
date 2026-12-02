#!/usr/bin/env python3
"""Compose 1200×630 OG JPG from a repo hero photo + Light V4 typography (no generated faces)."""
from __future__ import annotations

import argparse
import os
import sys
from pathlib import Path

from PIL import Image, ImageDraw, ImageFont

ROOT = Path(__file__).resolve().parents[1]
W, H = 1200, 630
RED = (227, 32, 32)
INK = (31, 33, 44)
MUTED = (82, 99, 123)
SOFT = (243, 248, 255)
WHITE = (255, 255, 255)


def _fonts():
    inter_bold = "/usr/share/fonts/truetype/macos/Inter-Bold.ttf"
    inter_med = "/usr/share/fonts/truetype/macos/Inter-Medium.ttf"
    if not os.path.isfile(inter_bold):
        inter_bold = "/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf"
    if not os.path.isfile(inter_med):
        inter_med = "/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf"
    return (
        ImageFont.truetype(inter_bold, 52),
        ImageFont.truetype(inter_bold, 30),
        ImageFont.truetype(inter_med, 22),
        ImageFont.truetype(inter_bold, 28),
    )


def _logo(draw: ImageDraw.ImageDraw, x: int, y: int, font: ImageFont.FreeTypeFont) -> None:
    draw.text((x, y), "LI", font=font, fill=RED)
    bbox = draw.textbbox((x, y), "LI", font=font)
    draw.text((bbox[2] + 2, y), "REATE", font=font, fill=INK)


def _wrap(draw, text: str, font, max_w: int) -> list[str]:
    words = text.split()
    lines: list[str] = []
    cur: list[str] = []
    for word in words:
        trial = " ".join(cur + [word])
        if draw.textlength(trial, font=font) <= max_w:
            cur.append(word)
        else:
            if cur:
                lines.append(" ".join(cur))
            cur = [word]
    if cur:
        lines.append(" ".join(cur))
    return lines[:3]


def compose(photo: Path, title: str, subtitle: str, out: Path, quality: int = 88) -> None:
    title_font, logo_font, sub_font, badge_font = _fonts()
    canvas = Image.new("RGB", (W, H), WHITE)
    draw = ImageDraw.Draw(canvas)

    draw.rectangle((0, 0, 520, H), fill=SOFT)
    draw.rectangle((0, 0, 8, H), fill=RED)

    _logo(draw, 56, 48, logo_font)
    draw.line((56, 100, 220, 100), fill=RED, width=3)

    y = 130
    for line in _wrap(draw, title, title_font, 460):
        draw.text((56, y), line, font=title_font, fill=INK)
        y += 58

    y += 8
    for line in _wrap(draw, subtitle, sub_font, 440):
        draw.text((56, y), line, font=sub_font, fill=MUTED)
        y += 30

    draw.rounded_rectangle((56, H - 72, 320, H - 32), radius=8, fill=WHITE, outline=(218, 230, 246))
    draw.text((72, H - 62), "LIREATE", font=badge_font, fill=INK)

    photo_img = Image.open(photo)
    if photo_img.mode not in ("RGB", "RGBA"):
        photo_img = photo_img.convert("RGB")
    elif photo_img.mode == "RGBA":
        bg = Image.new("RGB", photo_img.size, (21, 24, 30))
        bg.paste(photo_img, mask=photo_img.split()[3])
        photo_img = bg
    else:
        photo_img = photo_img.convert("RGB")

    target_w = W - 520
    target_h = H
    scale = max(target_w / photo_img.width, target_h / photo_img.height)
    nw = int(photo_img.width * scale)
    nh = int(photo_img.height * scale)
    resized = photo_img.resize((nw, nh), Image.Resampling.LANCZOS)
    left = 520 + (target_w - nw) // 2
    top = (target_h - nh) // 2
    canvas.paste(resized, (left, top))

    overlay = Image.new("RGBA", (target_w, H), (255, 255, 255, 0))
    odraw = ImageDraw.Draw(overlay)
    for i in range(80):
        alpha = int(140 * (1 - i / 80))
        odraw.line((i, 0, i, H), fill=(255, 255, 255, alpha))
    canvas.paste(overlay, (520, 0), overlay)

    out.parent.mkdir(parents=True, exist_ok=True)
    q = quality
    while q >= 72:
        canvas.save(out, "JPEG", quality=q, optimize=True, progressive=True)
        if out.stat().st_size <= 300 * 1024:
            break
        q -= 4
    print(f"{out}: {out.stat().st_size // 1024} KB q={q}")


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("photo", type=Path)
    parser.add_argument("title")
    parser.add_argument("subtitle")
    parser.add_argument("output", type=Path)
    args = parser.parse_args()
    if not args.photo.is_file():
        print(f"Missing photo: {args.photo}", file=sys.stderr)
        return 1
    compose(args.photo.resolve(), args.title, args.subtitle, args.output.resolve())
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
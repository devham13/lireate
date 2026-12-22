#!/usr/bin/env python3
"""Compose 1200×630 OG JPG from a repo hero photo + Light V4 typography (no generated faces)."""
from __future__ import annotations

import argparse
import os
import sys
from pathlib import Path

from PIL import Image, ImageDraw, ImageFont

W, H = 1200, 630
RED = (227, 32, 32)
INK = (31, 33, 44)
MUTED = (82, 99, 123)
GRAY_SITE = (122, 138, 158)
SOFT = (243, 248, 255)
WHITE = (255, 255, 255)

PAD_LEFT = 52
TEXT_COL_W = 488
GAP_PHOTO = 40
PHOTO_X = TEXT_COL_W + GAP_PHOTO
PHOTO_W = W - PHOTO_X
TEXT_INNER_W = TEXT_COL_W - PAD_LEFT - GAP_PHOTO

DOMAIN_BADGE = "lireate" + "." + "ru"


def _fonts():
    inter_bold = "/usr/share/fonts/truetype/macos/Inter-Bold.ttf"
    inter_med = "/usr/share/fonts/truetype/macos/Inter-Medium.ttf"
    inter_reg = "/usr/share/fonts/truetype/macos/Inter-Regular.ttf"
    if not os.path.isfile(inter_bold):
        inter_bold = "/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf"
    if not os.path.isfile(inter_med):
        inter_med = "/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf"
    if not os.path.isfile(inter_reg):
        inter_reg = inter_med
    return (
        ImageFont.truetype(inter_bold, 38),
        ImageFont.truetype(inter_bold, 26),
        ImageFont.truetype(inter_med, 19),
        ImageFont.truetype(inter_reg, 15),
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
        chunks = [word]
        if draw.textlength(word, font=font) > max_w:
            chunks = []
            buf = ""
            for ch in word:
                if draw.textlength(buf + ch, font=font) <= max_w:
                    buf += ch
                else:
                    if buf:
                        chunks.append(buf)
                    buf = ch
            if buf:
                chunks.append(buf)
        for piece in chunks:
            trial = " ".join(cur + [piece]) if cur else piece
            if draw.textlength(trial, font=font) <= max_w:
                if cur:
                    cur.append(piece)
                else:
                    cur = [piece]
            else:
                if cur:
                    lines.append(" ".join(cur))
                cur = [piece]
    if cur:
        lines.append(" ".join(cur))
    return lines[:4]


def _paste_cover(canvas: Image.Image, photo: Image.Image) -> None:
    """Fill photo band with cover crop — no letterboxing or source background strips."""
    iw, ih = photo.size
    scale = max(PHOTO_W / iw, H / ih)
    nw = max(PHOTO_W, int(iw * scale))
    nh = max(H, int(ih * scale))
    resized = photo.resize((nw, nh), Image.Resampling.LANCZOS)
    # Bias crop slightly right so portrait subjects stay visible; no empty strip on the left edge.
    cx = max(0, min(nw - PHOTO_W, int(nw * 0.52) - PHOTO_W // 2))
    cy = max(0, (nh - H) // 2)
    crop = resized.crop((cx, cy, cx + PHOTO_W, cy + H))
    canvas.paste(crop, (PHOTO_X, 0))


def _draw_text_column(draw, title: str, subtitle: str, col_w: int = TEXT_COL_W, inner_w: int = TEXT_INNER_W) -> None:
    title_font, logo_font, sub_font, site_font = _fonts()
    draw.rectangle((0, 0, col_w, H), fill=SOFT)
    draw.rectangle((0, 0, 6, H), fill=RED)
    _logo(draw, PAD_LEFT, 44, logo_font)
    draw.line((PAD_LEFT, 92, PAD_LEFT + 168, 92), fill=RED, width=3)
    y = 118
    for line in _wrap(draw, title, title_font, inner_w):
        draw.text((PAD_LEFT, y), line, font=title_font, fill=INK)
        y += 46
    y += 10
    for line in _wrap(draw, subtitle, sub_font, inner_w):
        draw.text((PAD_LEFT, y), line, font=sub_font, fill=MUTED)
        y += 26
    draw.text((PAD_LEFT, H - 36), DOMAIN_BADGE, font=site_font, fill=GRAY_SITE)


def compose_text_only(title: str, subtitle: str, out: Path, quality: int = 88) -> None:
    canvas = Image.new("RGB", (W, H), WHITE)
    draw = ImageDraw.Draw(canvas)
    _draw_text_column(draw, title, subtitle, col_w=W, inner_w=W - PAD_LEFT - GAP_PHOTO)
    out.parent.mkdir(parents=True, exist_ok=True)
    q = quality
    while q >= 72:
        canvas.save(out, "JPEG", quality=q, optimize=True, progressive=True)
        if out.stat().st_size <= 300 * 1024:
            break
        q -= 4
    print(f"{out}: {out.stat().st_size // 1024} KB q={q} (text-only)")


def compose(photo: Path | None, title: str, subtitle: str, out: Path, quality: int = 88) -> None:
    if photo is None or not photo.is_file():
        compose_text_only(title, subtitle, out, quality=quality)
        return
    title_font, logo_font, sub_font, site_font = _fonts()
    canvas = Image.new("RGB", (W, H), WHITE)
    draw = ImageDraw.Draw(canvas)
    _draw_text_column(draw, title, subtitle)

    photo_img = Image.open(photo)
    if photo_img.mode == "RGBA":
        bg = Image.new("RGB", photo_img.size, (21, 24, 30))
        bg.paste(photo_img, mask=photo_img.split()[3])
        photo_img = bg
    elif photo_img.mode != "RGB":
        photo_img = photo_img.convert("RGB")

    _paste_cover(canvas, photo_img)

    soft_fade = Image.new("RGBA", (48, H), (255, 255, 255, 0))
    fdraw = ImageDraw.Draw(soft_fade)
    for i in range(48):
        alpha = int(200 * (1 - i / 48))
        fdraw.line((i, 0, i, H), fill=(243, 248, 255, alpha))
    canvas.paste(soft_fade, (PHOTO_X - 48, 0), soft_fade)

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
    parser.add_argument("photo", type=Path, nargs="?", default=None)
    parser.add_argument("title", nargs="?")
    parser.add_argument("subtitle", nargs="?")
    parser.add_argument("output", type=Path, nargs="?")
    parser.add_argument("--text-only", action="store_true")
    args = parser.parse_args()
    if args.text_only:
        if not args.title or not args.output:
            parser.error("--text-only requires title and --output")
        compose_text_only(args.title, args.subtitle or "", args.output.resolve())
        return 0
    if not args.photo or not args.title or not args.output:
        parser.error("photo title subtitle output required unless --text-only")
    compose(args.photo.resolve() if args.photo else None, args.title, args.subtitle or "", args.output.resolve())
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
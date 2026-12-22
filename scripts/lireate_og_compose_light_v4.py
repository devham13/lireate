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
TEXT_COL_W = 500
PHOTO_X = TEXT_COL_W
PHOTO_W = W - PHOTO_X
TEXT_INNER_W = TEXT_COL_W - PAD_LEFT - 24
JPEG_MAX_BYTES = 200 * 1024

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
        ImageFont.truetype(inter_bold, 44),
        ImageFont.truetype(inter_bold, 28),
        ImageFont.truetype(inter_med, 21),
        ImageFont.truetype(inter_reg, 15),
        ImageFont.truetype(inter_bold, 160),
    )


def _logo(draw: ImageDraw.ImageDraw, x: int, y: int, font: ImageFont.FreeTypeFont) -> None:
    draw.text((x, y), "LI", font=font, fill=RED)
    bbox = draw.textbbox((x, y), "LI", font=font)
    draw.text((bbox[2] + 2, y), "REATE", font=font, fill=INK)


def _wrap(draw, text: str, font, max_w: int, max_lines: int = 4) -> list[str]:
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
    return lines[:max_lines]


def _paste_cover(canvas: Image.Image, photo: Image.Image) -> None:
    iw, ih = photo.size
    scale = max(PHOTO_W / iw, H / ih)
    nw = max(PHOTO_W, int(iw * scale))
    nh = max(H, int(ih * scale))
    resized = photo.resize((nw, nh), Image.Resampling.LANCZOS)
    cx = max(0, (nw - PHOTO_W) // 2)
    cy = max(0, (nh - H) // 2)
    crop = resized.crop((cx, cy, cx + PHOTO_W, cy + H))
    canvas.paste(crop, (PHOTO_X, 0))


def _draw_text_column(
    draw,
    title: str,
    subtitle: str,
    col_w: int = TEXT_COL_W,
    inner_w: int = TEXT_INNER_W,
) -> None:
    title_font, logo_font, sub_font, site_font, _ = _fonts()
    draw.rectangle((0, 0, col_w, H), fill=SOFT)
    draw.rectangle((0, 0, 6, H), fill=RED)
    _logo(draw, PAD_LEFT, 40, logo_font)
    draw.line((PAD_LEFT, 88, PAD_LEFT + 168, 88), fill=RED, width=3)
    y = 108
    line_h = 52
    for line in _wrap(draw, title, title_font, inner_w, max_lines=3):
        draw.text((PAD_LEFT, y), line, font=title_font, fill=INK)
        y += line_h
    if subtitle:
        y += 8
        for line in _wrap(draw, subtitle, sub_font, inner_w, max_lines=2):
            draw.text((PAD_LEFT, y), line, font=sub_font, fill=MUTED)
            y += 28
    draw.text((PAD_LEFT, H - 36), DOMAIN_BADGE, font=site_font, fill=GRAY_SITE)


def _save_jpeg(canvas: Image.Image, out: Path) -> None:
    out.parent.mkdir(parents=True, exist_ok=True)
    q = 88
    while q >= 68:
        canvas.save(out, "JPEG", quality=q, optimize=True, progressive=True)
        if out.stat().st_size <= JPEG_MAX_BYTES:
            break
        q -= 4
    print(f"{out}: {out.stat().st_size // 1024} KB q={q}")


def compose_text_only(title: str, subtitle: str, out: Path) -> None:
    canvas = Image.new("RGB", (W, H), WHITE)
    draw = ImageDraw.Draw(canvas)
    _draw_text_column(draw, title, subtitle, col_w=W, inner_w=W - PAD_LEFT - 40)
    _save_jpeg(canvas, out)


def compose_mktu(class_num: str, title: str, subtitle: str, out: Path) -> None:
    canvas = Image.new("RGB", (W, H), WHITE)
    draw = ImageDraw.Draw(canvas)
    _draw_text_column(draw, title, subtitle)
    _, _, _, _, num_font = _fonts()
    label = str(class_num).strip()
    num_bbox = draw.textbbox((0, 0), label, font=num_font)
    nw = num_bbox[2] - num_bbox[0]
    nh = num_bbox[3] - num_bbox[1]
    nx = PHOTO_X + (PHOTO_W - nw) // 2
    ny = (H - nh) // 2 - 20
    draw.text((nx, ny), label, font=num_font, fill=INK)
    cap = "МКТУ"
    cap_font = _fonts()[2]
    cb = draw.textbbox((0, 0), cap, font=cap_font)
    cw = cb[2] - cb[0]
    draw.text((PHOTO_X + (PHOTO_W - cw) // 2, ny + nh + 8), cap, font=cap_font, fill=MUTED)
    _save_jpeg(canvas, out)


def compose(
    photo: Path | None,
    title: str,
    subtitle: str,
    out: Path,
    *,
    layout: str = "auto",
    mktu_class: str = "",
) -> None:
    if layout == "mktu":
        compose_mktu(mktu_class or "?", title, subtitle, out)
        return
    if layout == "text" or photo is None or not photo.is_file():
        compose_text_only(title, subtitle or "", out)
        return
    canvas = Image.new("RGB", (W, H), WHITE)
    draw = ImageDraw.Draw(canvas)
    _draw_text_column(draw, title, subtitle)

    photo_img = Image.open(photo)
    if photo_img.mode == "RGBA":
        bg = Image.new("RGB", photo_img.size, (243, 248, 255))
        bg.paste(photo_img, mask=photo_img.split()[3])
        photo_img = bg
    elif photo_img.mode != "RGB":
        photo_img = photo_img.convert("RGB")

    _paste_cover(canvas, photo_img)

    soft_fade = Image.new("RGBA", (32, H), (255, 255, 255, 0))
    fdraw = ImageDraw.Draw(soft_fade)
    for i in range(32):
        alpha = int(180 * (1 - i / 32))
        fdraw.line((i, 0, i, H), fill=(243, 248, 255, alpha))
    canvas.paste(soft_fade, (PHOTO_X - 32, 0), soft_fade)

    _save_jpeg(canvas, out)


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("photo", type=Path, nargs="?", default=None)
    parser.add_argument("title", nargs="?")
    parser.add_argument("subtitle", nargs="?")
    parser.add_argument("output", type=Path, nargs="?")
    parser.add_argument("--text-only", action="store_true")
    parser.add_argument("--mktu", default="")
    args = parser.parse_args()
    if args.text_only:
        if not args.title or not args.output:
            parser.error("--text-only requires title and --output")
        compose_text_only(args.title, args.subtitle or "", args.output.resolve())
        return 0
    if not args.title or not args.output:
        parser.error("title and output required")
    layout = "mktu" if args.mktu else "auto"
    compose(
        args.photo.resolve() if args.photo else None,
        args.title,
        args.subtitle or "",
        args.output.resolve(),
        layout=layout,
        mktu_class=args.mktu,
    )
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
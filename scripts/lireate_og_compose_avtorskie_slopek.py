#!/usr/bin/env python3
"""1200×630 OG для avtorskie-prava-design (тёмный Slopek, Inter с кириллицей)."""
from __future__ import annotations

import argparse
import sys
from pathlib import Path

from PIL import Image, ImageDraw, ImageFont

W, H = 1200, 630
BG = (9, 7, 5)
WHITE = (255, 255, 255)
MUTED = (198, 198, 196)
RED = (227, 32, 32)
ORANGE = (236, 98, 25)
PAD_X = 56
TEXT_PHOTO_GAP = 40
MIN_PHOTO_W = 430
TITLE_PX = 62
SUB_PX = 32


def _inter(size: int, bold: bool = False) -> ImageFont.FreeTypeFont:
    font_dir = Path("/usr/share/fonts/truetype/macos")
    path = font_dir / ("Inter-Bold.ttf" if bold else "Inter-Regular.ttf")
    if not path.is_file():
        path = Path(
            "/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf"
            if bold
            else "/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf"
        )
    return ImageFont.truetype(str(path), size)


def _logo(draw: ImageDraw.ImageDraw, x: int, y: int, font: ImageFont.FreeTypeFont) -> None:
    draw.text((x, y), "LI", font=font, fill=RED)
    bbox = draw.textbbox((x, y), "LI", font=font)
    draw.text((bbox[2] + 2, y), "REATE", font=font, fill=WHITE)


def _text_w(draw: ImageDraw.ImageDraw, text: str, font: ImageFont.FreeTypeFont) -> float:
    return draw.textlength(text, font=font)


def _gradient_text(canvas: Image.Image, xy: tuple[int, int], text: str, font: ImageFont.FreeTypeFont) -> tuple[int, int, int, int]:
    probe = ImageDraw.Draw(canvas)
    bbox = probe.textbbox((0, 0), text, font=font)
    tw = max(1, bbox[2] - bbox[0])
    th = max(1, bbox[3] - bbox[1])
    grad = Image.new("RGB", (tw, th))
    for x in range(tw):
        t = x / max(tw - 1, 1)
        col = (
            int(RED[0] * (1 - t) + ORANGE[0] * t),
            int(RED[1] * (1 - t) + ORANGE[1] * t),
            int(RED[2] * (1 - t) + ORANGE[2] * t),
        )
        for y in range(th):
            grad.putpixel((x, y), col)
    mask = Image.new("L", (tw, th), 0)
    ImageDraw.Draw(mask).text((-bbox[0], -bbox[1]), text, font=font, fill=255)
    px = xy[0] + bbox[0]
    py = xy[1] + bbox[1]
    canvas.paste(grad, (px, py), mask)
    return (px, py, px + tw, py + th)


def _paste_photo_right(canvas: Image.Image, photo_path: Path, photo_min_x: int) -> None:
    photo = Image.open(photo_path)
    if photo.mode == "RGBA":
        bg = Image.new("RGB", photo.size, BG)
        bg.paste(photo, mask=photo.split()[3])
        photo = bg
    elif photo.mode != "RGB":
        photo = photo.convert("RGB")
    iw, ih = photo.size
    band_w = W - photo_min_x
    scale = max(band_w / iw, H / ih)
    nw, nh = int(iw * scale), int(ih * scale)
    resized = photo.resize((nw, nh), Image.Resampling.LANCZOS)
    cx = max(0, nw - band_w)
    cy = max(0, (nh - H) // 2)
    crop = resized.crop((cx, cy, cx + band_w, cy + H))
    if crop.size[0] < band_w:
        crop = crop.resize((band_w, H), Image.Resampling.LANCZOS)
    canvas.paste(crop, (photo_min_x, 0))
    fade_w = 36
    fade = Image.new("RGBA", (fade_w, H), (0, 0, 0, 0))
    fdraw = ImageDraw.Draw(fade)
    for x in range(fade_w):
        a = int(220 * (1 - x / fade_w))
        fdraw.line([(x, 0), (x, H)], fill=(9, 7, 5, a))
    canvas.paste(fade, (photo_min_x, 0), fade)


def compose(photo: Path, out: Path, quality: int = 88) -> None:
    title_font = _inter(TITLE_PX)
    sub_font = _inter(SUB_PX)
    logo_font = _inter(22, bold=True)
    line1 = "Ваше бюро по"
    line2 = "авторским правам"
    subtitle = "Фото, тексты, дизайн, программы"

    probe_img = Image.new("RGB", (10, 10))
    probe = ImageDraw.Draw(probe_img)
    w1 = _text_w(probe, line1, title_font)
    b2 = probe.textbbox((0, 0), line2, font=title_font)
    w2 = b2[2] - b2[0]
    ws = _text_w(probe, subtitle, sub_font)
    text_block_w = max(w1, w2, ws)
    photo_min_x = int(PAD_X + text_block_w + TEXT_PHOTO_GAP)
    if photo_min_x > W - MIN_PHOTO_W:
        photo_min_x = W - MIN_PHOTO_W
    text_right_limit = photo_min_x - TEXT_PHOTO_GAP
    if PAD_X + text_block_w > text_right_limit + 0.5:
        print(
            "BLOCKER: text too wide",
            PAD_X + text_block_w,
            "limit",
            text_right_limit,
            file=sys.stderr,
        )
        sys.exit(2)

    line1_h = probe.textbbox((0, 0), line1, font=title_font)[3]
    line2_h = b2[3] - b2[1]
    sub_h = probe.textbbox((0, 0), subtitle, font=sub_font)[3]
    gap1 = int(TITLE_PX * 0.12)
    gap2 = 14
    block_h = line1_h + gap1 + line2_h + gap2 + sub_h
    block_y = (H - block_h) // 2

    canvas = Image.new("RGB", (W, H), BG)
    draw = ImageDraw.Draw(canvas)
    _logo(draw, PAD_X, 44, logo_font)

    _paste_photo_right(canvas, photo, photo_min_x)

    y = block_y
    draw.text((PAD_X, y), line1, font=title_font, fill=WHITE)
    y += line1_h + gap1
    gbox = _gradient_text(canvas, (PAD_X, y), line2, title_font)
    y = gbox[3] + gap2
    draw.text((PAD_X, y), subtitle, font=sub_font, fill=MUTED)

    final_draw = ImageDraw.Draw(canvas)
    assert final_draw.textlength(line1, font=title_font) <= text_right_limit - PAD_X
    assert gbox[2] <= text_right_limit, (gbox[2], text_right_limit)

    out.parent.mkdir(parents=True, exist_ok=True)
    canvas.save(out, "JPEG", quality=quality, optimize=True, progressive=True)
    print(
        "wrote",
        out,
        "photo_min_x",
        photo_min_x,
        "text_right_limit",
        text_right_limit,
        "gbox_right",
        gbox[2],
    )


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument(
        "--photo",
        type=Path,
        default=Path("pages/services/avtorskie-prava-design/assets/team/hero-gabdrakhmanova-elvira-2026-11.jpg"),
    )
    parser.add_argument(
        "--out",
        type=Path,
        default=Path("pages/services/avtorskie-prava-design/assets/og-avtorskie-prava-1200-v4.jpg"),
    )
    args = parser.parse_args()
    compose(args.photo.resolve(), args.out.resolve())
    print("size", args.out.stat().st_size)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
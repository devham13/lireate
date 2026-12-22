#!/usr/bin/env python3
"""1200×630 OG для avtorskie-prava-design (тёмный Slopek, Inter с кириллицей)."""
from __future__ import annotations

import argparse
from pathlib import Path

from PIL import Image, ImageDraw, ImageFont

W, H = 1200, 630
BG = (9, 7, 5)
WHITE = (255, 255, 255)
MUTED = (198, 198, 196)
RED = (227, 32, 32)
ORANGE = (236, 98, 25)
PAD_X = 56
PHOTO_MIN_X = 710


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


def _gradient_text(canvas: Image.Image, xy: tuple[int, int], text: str, font: ImageFont.FreeTypeFont) -> None:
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
    canvas.paste(grad, (xy[0] + bbox[0], xy[1] + bbox[1]), mask)


def _paste_photo_right(canvas: Image.Image, photo_path: Path) -> None:
    photo = Image.open(photo_path)
    if photo.mode == "RGBA":
        bg = Image.new("RGB", photo.size, BG)
        bg.paste(photo, mask=photo.split()[3])
        photo = bg
    elif photo.mode != "RGB":
        photo = photo.convert("RGB")
    iw, ih = photo.size
    band_w = W - PHOTO_MIN_X
    scale = max(band_w / iw, H / ih)
    nw, nh = int(iw * scale), int(ih * scale)
    resized = photo.resize((nw, nh), Image.Resampling.LANCZOS)
    # прижать к правому краю
    cx = max(0, nw - band_w)
    cy = max(0, (nh - H) // 2)
    crop = resized.crop((cx, cy, cx + band_w, cy + H))
    if crop.size[0] < band_w:
        crop = crop.resize((band_w, H), Image.Resampling.LANCZOS)
    canvas.paste(crop, (PHOTO_MIN_X, 0))


def compose(photo: Path, out: Path, quality: int = 88) -> None:
    title_font = _inter(72)
    sub_font = _inter(32)
    logo_font = _inter(22, bold=True)

    canvas = Image.new("RGB", (W, H), BG)
    draw = ImageDraw.Draw(canvas)

    _logo(draw, PAD_X, 44, logo_font)

    y = 128
    line1 = "Ваше бюро по"
    draw.text((PAD_X, y), line1, font=title_font, fill=WHITE)
    y += int(title_font.size * 1.05)
    _gradient_text(canvas, (PAD_X, y), "авторским правам", title_font)
    y += int(title_font.size * 1.15) + 12
    draw.text((PAD_X, y), "Фото, тексты, дизайн, программы", font=sub_font, fill=MUTED)

    _paste_photo_right(canvas, photo)

    fade_w = 72
    fade = Image.new("RGBA", (fade_w, H), (0, 0, 0, 0))
    fdraw = ImageDraw.Draw(fade)
    for x in range(fade_w):
        a = int(200 * (1 - x / fade_w))
        fdraw.line([(x, 0), (x, H)], fill=(9, 7, 5, a))
    canvas.paste(fade, (PHOTO_MIN_X - fade_w, 0), fade)

    out.parent.mkdir(parents=True, exist_ok=True)
    canvas.save(out, "JPEG", quality=quality, optimize=True, progressive=True)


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
        default=Path("pages/services/avtorskie-prava-design/assets/og-avtorskie-prava-1200-v3.jpg"),
    )
    args = parser.parse_args()
    compose(args.photo.resolve(), args.out.resolve())
    print("wrote", args.out, "size", args.out.stat().st_size)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
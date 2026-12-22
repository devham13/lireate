#!/usr/bin/env python3
"""Compose 1200×630 OG JPG — Light V4 (dark cards, cover mode for articles/cases)."""
from __future__ import annotations

import argparse
import os
from pathlib import Path

from PIL import Image, ImageDraw, ImageEnhance, ImageFilter, ImageFont

W, H = 1200, 630
RED = (227, 32, 32)
RED_LABEL = (255, 110, 110)
INK = (31, 33, 44)
WHITE = (255, 255, 255)
MUTED = (180, 190, 205)

PAD = 56
TEXT_COL_W = 520
PHOTO_X = TEXT_COL_W
PHOTO_W = W - PHOTO_X
JPEG_MAX_BYTES = 200 * 1024


def _font_bold(size: int):
    path = "/usr/share/fonts/truetype/macos/Inter-Bold.ttf"
    if not os.path.isfile(path):
        path = "/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf"
    return ImageFont.truetype(path, size)


def _font_med(size: int):
    path = "/usr/share/fonts/truetype/macos/Inter-Medium.ttf"
    if not os.path.isfile(path):
        path = "/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf"
    return ImageFont.truetype(path, size)


def _save_jpeg(canvas: Image.Image, out: Path) -> None:
    out.parent.mkdir(parents=True, exist_ok=True)
    q = 88
    while q >= 68:
        canvas.save(out, "JPEG", quality=q, optimize=True, progressive=True)
        if out.stat().st_size <= JPEG_MAX_BYTES:
            break
        q -= 4
    print(f"{out}: {out.stat().st_size // 1024} KB q={q}")


def _wrap_lines(draw: ImageDraw.ImageDraw, text: str, font, max_w: int, max_lines: int) -> list[str]:
    words = text.split()
    lines: list[str] = []
    cur: list[str] = []
    for word in words:
        trial = (" ".join(cur + [word])).strip() if cur else word
        if draw.textlength(trial, font=font) <= max_w:
            cur.append(word)
        else:
            if cur:
                lines.append(" ".join(cur))
            cur = [word]
            if len(lines) >= max_lines:
                break
    if cur and len(lines) < max_lines:
        lines.append(" ".join(cur))
    return lines[:max_lines]


def _lines_fit(draw: ImageDraw.ImageDraw, lines: list[str], font, max_w: int) -> bool:
    return all(draw.textlength(line, font=font) <= max_w for line in lines)


def _fit_title_font(draw, title: str, max_w: int, with_photo: bool, max_lines: int = 3):
    lo = 44 if with_photo else 52
    hi = 72 if with_photo else 84
    max_block_h = H - (120 if with_photo else 100)
    best = _font_bold(lo)
    best_lines: list[str] = []
    for size in range(hi, lo - 1, -2):
        font = _font_bold(size)
        lines = _wrap_lines(draw, title, font, max_w, max_lines)
        if not lines or not _lines_fit(draw, lines, font, max_w):
            continue
        line_h = int(size * 1.12)
        block_h = len(lines) * line_h
        if block_h <= max_block_h:
            return font, lines, line_h
        best = font
        best_lines = lines
    if not best_lines:
        best_lines = _wrap_lines(draw, title, best, max_w, max_lines)
    return best, best_lines, int(best.size * 1.12)


def _logo_small(draw: ImageDraw.ImageDraw, x: int, y: int) -> None:
    f = _font_bold(34)
    draw.text((x, y), "LI", font=f, fill=RED_LABEL)
    bb = draw.textbbox((x, y), "LI", font=f)
    draw.text((bb[2] + 2, y), "REATE", font=f, fill=WHITE)


def _draw_dark_card(
    draw: ImageDraw.ImageDraw,
    x0: int,
    y0: int,
    w: int,
    h: int,
    section: str,
    title: str,
    with_photo: bool,
) -> None:
    draw.rectangle((x0, y0, x0 + w, y0 + h), fill=INK)
    draw.rectangle((x0, y0, x0 + 5, y0 + h), fill=RED)
    inner_w = w - PAD * 2
    section_font = _font_med(26)
    sec = (section or "Страница").strip()
    title_font, title_lines, line_h = _fit_title_font(draw, title, inner_w, with_photo)

    sec_h = 28
    logo_h = 34
    title_block = len(title_lines) * line_h
    total = sec_h + 12 + logo_h + 20 + title_block
    start_y = y0 + max(PAD, (h - total) // 2)

    draw.text((x0 + PAD, start_y), sec.upper(), font=section_font, fill=RED_LABEL)
    _logo_small(draw, x0 + PAD, start_y + sec_h + 12)
    ty = start_y + sec_h + 12 + logo_h + 16
    for line in title_lines:
        draw.text((x0 + PAD, ty), line, font=title_font, fill=WHITE)
        ty += line_h


def _paste_cover(canvas: Image.Image, photo: Image.Image, x: int, w: int, portrait_headroom: bool) -> None:
    iw, ih = photo.size
    scale = max(w / iw, H / ih)
    nw = max(w, int(iw * scale))
    nh = max(H, int(ih * scale))
    resized = photo.resize((nw, nh), Image.Resampling.LANCZOS)
    cx = max(0, (nw - w) // 2)
    if portrait_headroom or ih > iw * 1.05:
        cy = max(0, int(nh * 0.06))
    else:
        cy = max(0, (nh - H) // 2)
    crop = resized.crop((cx, cy, cx + w, cy + H))
    canvas.paste(crop, (x, 0))


def _load_rgb(path: Path) -> Image.Image:
    img = Image.open(path)
    if img.mode == "RGBA":
        bg = Image.new("RGB", img.size, INK)
        bg.paste(img, mask=img.split()[3])
        return bg
    if img.mode != "RGB":
        return img.convert("RGB")
    return img


def _paste_contain(
    canvas: Image.Image,
    photo: Image.Image,
    x: int,
    y: int,
    w: int,
    h: int,
    *,
    blurred_backdrop: bool,
) -> None:
    iw, ih = photo.size
    scale = min(w / iw, h / ih)
    nw = max(1, int(iw * scale))
    nh = max(1, int(ih * scale))
    fitted = photo.resize((nw, nh), Image.Resampling.LANCZOS)
    if blurred_backdrop:
        bg_scale = max(w / iw, h / ih)
        bg = photo.resize(
            (max(w, int(iw * bg_scale)), max(h, int(ih * bg_scale))),
            Image.Resampling.LANCZOS,
        )
        cx = max(0, (bg.width - w) // 2)
        cy = max(0, (bg.height - h) // 2)
        backdrop = bg.crop((cx, cy, cx + w, cy + h))
        backdrop = backdrop.filter(ImageFilter.GaussianBlur(22))
        backdrop = ImageEnhance.Brightness(backdrop).enhance(0.32)
        canvas.paste(backdrop, (x, y))
    else:
        drawer = ImageDraw.Draw(canvas)
        drawer.rectangle((x, y, x + w, y + h), fill=INK)
    px = x + (w - nw) // 2
    py = y + (h - nh) // 2
    canvas.paste(fitted, (px, py))


def compose_cover(photo: Path, out: Path) -> None:
    img = _load_rgb(photo)
    canvas = Image.new("RGB", (W, H), INK)
    _paste_contain(canvas, img, 0, 0, W, H, blurred_backdrop=True)
    _save_jpeg(canvas, out)


def compose_text_card(title: str, section: str, out: Path) -> None:
    canvas = Image.new("RGB", (W, H), INK)
    draw = ImageDraw.Draw(canvas)
    _draw_dark_card(draw, 0, 0, W, H, section, title, with_photo=False)
    _save_jpeg(canvas, out)


def compose_split_card(title: str, section: str, photo: Path, out: Path) -> None:
    canvas = Image.new("RGB", (W, H), INK)
    draw = ImageDraw.Draw(canvas)
    _draw_dark_card(draw, 0, 0, TEXT_COL_W, H, section, title, with_photo=True)
    img = _load_rgb(photo)
    headroom = "findtz" in str(photo).lower() or "hero" in str(photo).lower()
    _paste_cover(canvas, img, PHOTO_X, PHOTO_W, portrait_headroom=headroom)
    _save_jpeg(canvas, out)


def compose_mktu(class_num: str, title: str, section: str, out: Path) -> None:
    canvas = Image.new("RGB", (W, H), INK)
    draw = ImageDraw.Draw(canvas)
    _draw_dark_card(draw, 0, 0, TEXT_COL_W, H, section or "Класс МКТУ", title, with_photo=True)
    num = str(class_num).strip()
    num_font = _font_bold(min(220, 160 + len(num) * 8))
    cap_font = _font_med(40)
    right_x = PHOTO_X + PHOTO_W // 2
    nb = draw.textbbox((0, 0), num, font=num_font)
    nw, nh = nb[2] - nb[0], nb[3] - nb[1]
    cb = draw.textbbox((0, 0), "МКТУ", font=cap_font)
    cw = cb[2] - cb[0]
    ch = cb[3] - cb[1]
    gap = 48
    block = nh + gap + ch
    ny = (H - block) // 2
    nx = right_x - nw // 2
    draw.text((nx, ny), num, font=num_font, fill=WHITE)
    draw.text((right_x - cw // 2, ny + nh + gap), "МКТУ", font=cap_font, fill=RED)
    _save_jpeg(canvas, out)


def compose(
    photo: Path | None,
    title: str,
    out: Path,
    *,
    layout: str = "text",
    section: str = "",
    mktu_class: str = "",
    **_kwargs,
) -> None:
    title = (title or "").strip()
    layout = layout or "text"
    if layout == "cover" and photo and photo.is_file():
        compose_cover(photo, out)
        return
    if layout == "mktu":
        compose_mktu(mktu_class or "?", title, section, out)
        return
    if layout == "card" and photo and photo.is_file():
        compose_split_card(title, section, photo, out)
        return
    compose_text_card(title, section, out)


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("photo", type=Path, nargs="?", default=None)
    parser.add_argument("title", nargs="?")
    parser.add_argument("subtitle", nargs="?", default="")
    parser.add_argument("output", type=Path, nargs="?")
    parser.add_argument("--layout", default="text")
    parser.add_argument("--section", default="")
    parser.add_argument("--mktu", default="")
    args = parser.parse_args()
    if not args.title or not args.output:
        parser.error("title and output required")
    layout = args.layout
    if args.mktu:
        layout = "mktu"
    compose(
        args.photo.resolve() if args.photo else None,
        args.title,
        args.output.resolve(),
        layout=layout,
        section=args.section,
        mktu_class=args.mktu,
    )
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
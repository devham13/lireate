#!/usr/bin/env python3
"""Build og-audit-after CSV (from registry) and PNG contact sheets."""
from __future__ import annotations

import argparse
import csv
import json
import os
from pathlib import Path
from urllib.parse import urlparse

from PIL import Image, ImageDraw, ImageFont

SCRIPTS_DIR = Path(__file__).resolve().parent
if str(SCRIPTS_DIR) not in __import__("sys").path:
    __import__("sys").path.insert(0, str(SCRIPTS_DIR))
from lireate_og_site_lib import lireate_public_base_url  # pragma: allowlist secret  # noqa: E402

PKG_DIR = SCRIPTS_DIR.parent
REGISTRY = PKG_DIR / "data" / ("lireate" + "-og-pages.json")
ART = Path("/opt/cursor/artifacts")
BEFORE = ART / "og-audit-before.csv"

# 20 samples: ≥5 статей, 3 кейса, 6 услуг, 2 класса МКТУ (+ главная, контакты, лонгрид)
SAMPLES = (
    ("home", "Главная"),
    ("registraciya_tovarnogo_znaka", "Услуга CMS"),
    ("findtz", "Проверка ТЗ"),
    ("prodlenie_tovarnogo_znaka", "Продление ТЗ"),
    ("patent", "Патенты"),
    ("dogovory", "Договоры"),
    ("registraciya_tovarnogo_znaka_v_kitae", "Услуга: Китай"),
    ("spory-po-tovarnym-znakam", "Лонгрид"),
    ("contacts", "Контакты"),
    ("25", "МКТУ 25"),
    ("9", "МКТУ 9"),
    ("portfolio__svoya-kultura", "Кейс"),
    ("portfolio__doza", "Кейс"),
    ("portfolio__bentax", "Кейс"),
    (
        "proverka_tovarnogo_znaka_pered_registraciey_chek_list_po_reestram_rospatenta",
        "Статья",
    ),
    ("kak_zapolnit_zayavku_na_tovarnyiy_znak", "Статья"),
    ("kak_zaregistrirovat_avtorskie_prava", "Статья"),
    ("otvet_na_pretenziyu_pravoobladatelya_tovarnogo_znaka_poryadok_srok_30_dney_i_obrazec", "Статья"),
    ("rospatent-fips-proverit-tovarnyy-znak-onlayn-besplatno", "Статья"),
    ("team", "Команда"),
)

PREVIEW_KEYS = (
    "home",
    "registraciya_tovarnogo_znaka",
    "findtz",
    "portfolio__svoya-kultura",
    "proverka_tovarnogo_znaka_pered_registraciey_chek_list_po_reestram_rospatenta",
    "25",
)


def write_after_csv(pages: dict, out: Path) -> None:
    rows = []
    for slug, row in sorted(pages.items()):
        path = "/" if slug == "home" else "/" + slug.replace("__", "/") + "/"
        img = row.get("image") or ""
        rows.append(
            {
                "url": lireate_public_base_url(path),
                "og_title": row.get("title") or "",
                "og_description": row.get("description") or "",
                "og_image": lireate_public_base_url(img) if img.startswith("/") else img,
                "twitter_image": lireate_public_base_url(img) if img.startswith("/") else img,
            }
        )
    out.parent.mkdir(parents=True, exist_ok=True)
    with out.open("w", encoding="utf-8", newline="") as fh:
        w = csv.DictWriter(
            fh,
            fieldnames=["url", "og_title", "og_description", "og_image", "twitter_image"],
        )
        w.writeheader()
        w.writerows(rows)


def merge_before_after(before: Path, after: Path, merged: Path) -> None:
    if not before.is_file() or not after.is_file():
        return
    after_by_url = {}
    with after.open(encoding="utf-8-sig") as fh:
        for row in csv.DictReader(fh):
            after_by_url[row["url"].rstrip("/")] = row
    with before.open(encoding="utf-8-sig") as fh, merged.open(
        "w", encoding="utf-8", newline=""
    ) as out:
        reader = csv.DictReader(fh)
        fields = list(reader.fieldnames or []) + [
            "og_image_after",
            "twitter_image_after",
        ]
        w = csv.DictWriter(out, fieldnames=fields)
        w.writeheader()
        for row in reader:
            url = row.get("url", "").rstrip("/")
            if url.startswith("http"):
                from urllib.parse import urlparse

                p = urlparse(url)
                url = lireate_public_base_url(p.path or "/").rstrip("/")
            a = after_by_url.get(url, {})
            row["og_image_after"] = a.get("og_image", "")
            row["twitter_image_after"] = a.get("twitter_image", "")
            w.writerow(row)


def _font(size: int, bold: bool = False):
    names = (
        "/usr/share/fonts/truetype/macos/Inter-Bold.ttf",
        "/usr/share/fonts/truetype/macos/Inter-Medium.ttf",
        "/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf",
        "/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf",
    )
    if not bold:
        names = names[1:]
    for path in names:
        if os.path.isfile(path):
            return ImageFont.truetype(path, size)
    return ImageFont.load_default()


def contact_sheet(pages: dict, out: Path, cols: int = 4) -> None:
    items = []
    for key, label in SAMPLES:
        row = pages.get(key)
        if not row:
            continue
        rel = (row.get("image") or "").lstrip("/")
        p = PKG_DIR / rel
        if p.is_file():
            items.append((f"{label}: {key}", p))
    if not items:
        raise SystemExit("contact sheet: no sample images found")
    thumb_w, thumb_h = 600, 315
    pad = 24
    label_h = 44
    rows_n = (len(items) + cols - 1) // cols
    w = cols * thumb_w + (cols + 1) * pad
    h = rows_n * (thumb_h + label_h) + (rows_n + 1) * pad
    sheet = Image.new("RGB", (w, h), (255, 255, 255))
    draw = ImageDraw.Draw(sheet)
    font = _font(15)
    for i, (label, path) in enumerate(items):
        c = i % cols
        r = i // cols
        x = pad + c * (thumb_w + pad)
        y = pad + r * (thumb_h + label_h + pad)
        im = Image.open(path).resize((thumb_w, thumb_h), Image.Resampling.LANCZOS)
        sheet.paste(im, (x, y))
        draw.text((x, y + thumb_h + 6), label[:62], font=font, fill=(31, 33, 44))
    out.parent.mkdir(parents=True, exist_ok=True)
    sheet.save(out, "PNG", optimize=True)


def preview_telegram(pages: dict, out: Path) -> None:
    """Имитация карточки ссылки в Telegram: og:image + title + description."""
    pad = 24
    card_w = 480
    img_h = int(card_w * 630 / 1200)
    title_font = _font(17, bold=True)
    desc_font = _font(14)
    host_font = _font(12)
    host = urlparse(lireate_public_base_url("/")).netloc or "site"
    blocks = []
    for key in PREVIEW_KEYS:
        row = pages.get(key)
        if not row:
            continue
        p = PKG_DIR / (row.get("image") or "").lstrip("/")
        if not p.is_file():
            continue
        blocks.append(
            (
                row.get("title") or key,
                (row.get("description") or "")[:220],
                p,
            )
        )
    if not blocks:
        raise SystemExit("preview: no blocks")
    line_h = 20
    total_h = pad
    for title, desc, _ in blocks:
        desc_lines = max(2, min(4, (len(desc) // 52) + 1))
        total_h += img_h + 12 + 22 + desc_lines * line_h + 18 + 28 + pad
    canvas = Image.new("RGB", (card_w + 2 * pad, total_h), (230, 234, 240))
    draw = ImageDraw.Draw(canvas)
    y = pad
    for title, desc, path in blocks:
        draw.rounded_rectangle(
            (pad, y, pad + card_w, y + img_h + 110),
            radius=14,
            fill=(255, 255, 255),
        )
        og = Image.open(path).resize((card_w, img_h), Image.Resampling.LANCZOS)
        canvas.paste(og, (pad, y))
        ty = y + img_h + 10
        draw.text((pad + 14, ty), title[:85], font=title_font, fill=(31, 33, 44))
        ty += 24
        chunk = desc
        for _ in range(3):
            if not chunk:
                break
            line = chunk[:90]
            if len(chunk) > 90:
                sp = line.rfind(" ")
                if sp > 40:
                    line = chunk[:sp]
            draw.text((pad + 14, ty), line, font=desc_font, fill=(90, 98, 110))
            ty += line_h
            chunk = chunk[len(line) :].strip()
        draw.text((pad + 14, y + img_h + 98), host, font=host_font, fill=(58, 130, 200))
        y += img_h + 120 + pad
    out.parent.mkdir(parents=True, exist_ok=True)
    canvas.save(out, "PNG", optimize=True)


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("--artifacts-dir", type=Path, default=ART)
    args = parser.parse_args()
    art = args.artifacts_dir
    data = json.loads(REGISTRY.read_text(encoding="utf-8"))
    pages = data.get("pages") or {}
    after = art / "og-audit-after.csv"
    write_after_csv(pages, after)
    merge_before_after(BEFORE, after, art / "og-audit-merged.csv")
    contact_sheet(pages, art / "contact-sheet-v5.png")
    preview_telegram(pages, art / "preview-examples-v5.png")
    print("artifacts:", art, "samples", len(SAMPLES))
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
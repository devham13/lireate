#!/usr/bin/env python3
"""Собрать $ap_sk_video_reviews для avtorskie-prava-design (reviews.json + extra catalog)."""
from __future__ import annotations

import csv
import json
import re
import shutil
import urllib.request
from io import BytesIO
from pathlib import Path

from PIL import Image, ImageOps

REPO = Path(__file__).resolve().parents[1]
SHARED_JSON = REPO / "pages/services/_shared/reviews.json"
EXTRA_JSON = REPO / "pages/services/avtorskie-prava-design/ap-design-reviews-extra-catalog.json"
COVERS_SRC = REPO / "pages/services/registraciya-tovarnogo-znaka/assets/reviews/covers"
COVERS_DST = REPO / "pages/services/avtorskie-prava-design/assets/ap-reviews/covers"
OUT_PHP = REPO / "pages/services/avtorskie-prava-design/ap-design-video-reviews-data.php"
OUT_CSV = Path("/tmp/ap19-reviews.csv")
STORE_CSV = Path("/tmp/ap19-reviews-copy.csv")

EXTRA_RUTUBE_BY_ITEM_ID = {
    "video-AEzy1-l7Ca8": "2a658ad74c576c81d6c9847ebfc5e85c",
    "video-t1AKrBHElww": "a45d6c478caa37b131a1cb6e2f233141",
    "video-lI5alWawyRo": "af26269502368a9d12a723806879f9d7",
}

RUTUBE_CACHE: dict[str, dict] = {}
UA = "Mozilla/5.0 (compatible; LireateReviewsBuild/1.0)"
VK_POSTER_MISSING: list[str] = []


def fetch_rutube_meta(rid: str) -> dict:
    if rid in RUTUBE_CACHE:
        return RUTUBE_CACHE[rid]
    url = f"https://rutube.ru/api/video/{rid}/"
    req = urllib.request.Request(url, headers={"User-Agent": UA, "Accept": "application/json"})
    with urllib.request.urlopen(req, timeout=45) as resp:
        data = json.load(resp)
    RUTUBE_CACHE[rid] = data
    return data


def rutube_watch(rid: str) -> str:
    return f"https://rutube.ru/video/{rid}/"


def rutube_embed(rid: str) -> str:
    return f"https://rutube.ru/play/embed/{rid}"


def vk_embed(vk_id: str) -> str:
    return f"https://vk.com/video_ext.php?oid=-134889129&id={vk_id}&hd=2"


def vk_watch(vk_id: str) -> str:
    return f"https://vk.com/video-134889129_{vk_id}"


def extract_city(case_line: str) -> str:
    if not case_line:
        return ""
    m = re.search(r"LIREATE,\s*(.+?)\s*\(", case_line)
    if not m:
        return ""
    return format_city(m.group(1).strip())


def format_city(city: str) -> str:
    if not city:
        return ""
    city = re.sub(r"\s+", " ", city.strip())
    city = re.sub(r"г\.(?=\S)", "г. ", city)
    city = city.replace("г. Набережные челны", "г. Набережные Челны")
    city = re.sub(r"Михайслович", "Михайлович", city)
    return city.strip()


def format_author(author: str) -> str:
    if author.startswith("Ип "):
        author = "ИП " + author[3:]
    author = re.sub(r'ООО\s+"([^"]+)"', r"ООО «\1»", author)
    author = re.sub(r"Михайслович", "Михайлович", author)
    return author


def clean_rutube_title(title: str) -> str:
    t = title.strip()
    patterns = [
        r"(?i)^Отзыв клиента\s+",
        r"(?i)^Отзыв\s+",
        r"(?i)^Видео отзыв\s+",
        r"(?i)\s+о регистрации товарного знака\s*",
        r"(?i)\s+в компании Лирейт\s*$",
        r"(?i)\s+в патентном бюро Лирейт\s*$",
        r"(?i):?\s*«я всё получила»\s*$",
    ]
    for p in patterns:
        t = re.sub(p, " ", t).strip()
    t = re.sub(r"\s+", " ", t).strip(" :")
    return t


def php_str(s: str) -> str:
    return "'" + s.replace("\\", "\\\\").replace("'", "\\'") + "'"


def image_is_dark(path: Path) -> bool:
    if not path.is_file() or path.stat().st_size < 200:
        return True
    try:
        im = Image.open(path).convert("L")
        return sum(im.resize((32, 32)).getdata()) / (32 * 32) < 12
    except OSError:
        return True


def ready_cover(tile_id: str) -> str:
    """Готовая обложка 16:9 с ручным кадрированием по лицу: не перезаписывать."""
    jpg = COVERS_DST / f"{tile_id}.jpg"
    if not jpg.is_file() or image_is_dark(jpg):
        return ""
    w, h = Image.open(jpg).size
    return f"assets/ap-reviews/covers/{tile_id}.jpg" if abs(w / h - 16 / 9) < 0.02 else ""


def save_cover_pair(im: Image.Image, base: Path) -> None:
    im = ImageOps.fit(im.convert("RGB"), (480, 270), method=Image.Resampling.LANCZOS, centering=(0.5, 0.5))
    jpg = base.with_suffix(".jpg")
    im.save(jpg, "JPEG", quality=86, optimize=True)


def download_url_bytes(url: str) -> bytes:
    req = urllib.request.Request(url, headers={"User-Agent": UA})
    with urllib.request.urlopen(req, timeout=60) as resp:
        return resp.read()


def ensure_rutube_poster(tile_id: str, rutube_id: str) -> str:
    if ready_cover(tile_id):
        return ready_cover(tile_id)
    base = COVERS_DST / tile_id
    jpg = base.with_suffix(".jpg")
    if jpg.is_file() and not image_is_dark(jpg):
        return f"assets/ap-reviews/covers/{tile_id}.jpg"
    meta = fetch_rutube_meta(rutube_id)
    thumb = meta.get("thumbnail_url") or ""
    if not thumb:
        return ""
    raw = download_url_bytes(thumb)
    im = Image.open(BytesIO(raw))
    COVERS_DST.mkdir(parents=True, exist_ok=True)
    save_cover_pair(im, base)
    return f"assets/ap-reviews/covers/{tile_id}.jpg"


def ensure_youtube_poster(tile_id: str, youtube_id: str) -> str:
    if ready_cover(tile_id):
        return ready_cover(tile_id)
    base = COVERS_DST / tile_id
    jpg = base.with_suffix(".jpg")
    src_jpg = COVERS_SRC / f"{tile_id}.jpg"
    src_webp = COVERS_SRC / f"{tile_id}.webp"
    if src_jpg.is_file() and not image_is_dark(src_jpg):
        shutil.copy2(src_jpg, jpg)
        if src_webp.is_file():
            shutil.copy2(src_webp, base.with_suffix(".webp"))
        return f"assets/ap-reviews/covers/{tile_id}.jpg"
    if jpg.is_file() and not image_is_dark(jpg):
        return f"assets/ap-reviews/covers/{tile_id}.jpg"
    url = f"https://i.ytimg.com/vi/{youtube_id}/hqdefault.jpg"
    try:
        raw = download_url_bytes(url)
        im = Image.open(BytesIO(raw))
        COVERS_DST.mkdir(parents=True, exist_ok=True)
        save_cover_pair(im, base)
        return f"assets/ap-reviews/covers/{tile_id}.jpg"
    except OSError:
        return ""


def copy_legacy_poster(tile_id: str) -> str:
    if ready_cover(tile_id):
        return ready_cover(tile_id)
    base = COVERS_DST / tile_id
    jpg = COVERS_SRC / f"{tile_id}.jpg"
    webp = COVERS_SRC / f"{tile_id}.webp"
    COVERS_DST.mkdir(parents=True, exist_ok=True)
    if jpg.is_file():
        shutil.copy2(jpg, base.with_suffix(".jpg"))
    if webp.is_file():
        shutil.copy2(webp, base.with_suffix(".webp"))
    if base.with_suffix(".jpg").is_file():
        return f"assets/ap-reviews/covers/{tile_id}.jpg"
    if base.with_suffix(".webp").is_file():
        return f"assets/ap-reviews/covers/{tile_id}.webp"
    return ""


def pick_embed(vk: str, rutube_id: str, youtube: str) -> str:
    if vk:
        m = re.search(r"id=(\d+)", vk) or re.search(r"_(\d+)$", vk)
        if m:
            return vk_embed(m.group(1))
    if rutube_id:
        return rutube_embed(rutube_id)
    if youtube:
        m = re.search(r"v=([\w-]+)", youtube)
        if m:
            return f"https://www.youtube.com/embed/{m.group(1)}"
    return ""


def tile_from_json_item(item: dict, order: int) -> dict:
    vid = item["id"]
    author = format_author(item.get("author", "").strip())
    city = extract_city(item.get("case_line", ""))
    watch = item.get("watch_url", "")
    vk = ""
    vk_ref = item.get("vk_video_id", "")
    if vk_ref or "vk.com/video" in watch or "vk.com/clip" in watch:
        if "vk.com" in watch:
            vk = watch
        elif vk_ref:
            vk = vk_watch(vk_ref.split("_", 1)[-1])
    rutube_id = item.get("rutube_id", "") or ""
    rutube = rutube_watch(rutube_id) if rutube_id else ""
    if EXTRA_RUTUBE_BY_ITEM_ID.get(vid) and not rutube_id:
        rutube_id = EXTRA_RUTUBE_BY_ITEM_ID[vid]
        rutube = rutube_watch(rutube_id)
    youtube = ""
    yid = item.get("youtube_id", "")
    if yid and not vk and not rutube_id:
        youtube = watch if "youtube" in watch else f"https://www.youtube.com/watch?v={yid}"
    embed = item.get("embed_url", "")
    if vk and "video_ext" in embed:
        pass
    elif rutube_id:
        embed = rutube_embed(rutube_id)
    elif vk:
        m = re.search(r"_(\d+)$", item.get("vk_video_id", "") or "")
        if m:
            embed = vk_embed(m.group(1))
    poster = ""
    if rutube_id:
        poster = ensure_rutube_poster(vid, rutube_id)
    elif yid:
        poster = ensure_youtube_poster(vid, yid)
    else:
        poster = copy_legacy_poster(vid)
        if image_is_dark(COVERS_DST / f"{vid}.jpg"):
            VK_POSTER_MISSING.append(f"{author} ({vid}, VK)")
    return {
        "id": vid,
        "title": author,
        "city": city,
        "poster": poster,
        "embed": embed,
        "watch_vk": vk,
        "watch_rutube": rutube,
        "watch_youtube": youtube,
        "_order": order,
        "_rutube_id": rutube_id,
    }


def tile_from_extra(entry: dict, order: int) -> dict:
    tid = entry["id"]
    title = entry.get("title") or "Видеоотзыв клиента"
    city = format_city(entry.get("city", ""))
    vk_id = entry.get("vk_id", "")
    rutube_id = entry.get("rutube_id", "")
    vk = vk_watch(vk_id) if vk_id else ""
    rutube = rutube_watch(rutube_id) if rutube_id else ""
    youtube = ""
    embed = pick_embed(vk, rutube_id, youtube)
    poster = ready_cover(tid)
    if rutube_id and not poster:
        poster = ensure_rutube_poster(tid, rutube_id)
    if vk_id and not poster:
        VK_POSTER_MISSING.append(f"{title} ({tid}, VK {vk_id})")
    return {
        "id": tid,
        "title": title,
        "city": city,
        "poster": poster,
        "embed": embed,
        "watch_vk": vk,
        "watch_rutube": rutube,
        "watch_youtube": youtube,
        "_order": order,
        "_rutube_id": rutube_id,
    }


def apply_merge_rutube(tiles: dict[str, dict], json_id: str, rutube_id: str, item: dict) -> None:
    t = tiles.get(json_id)
    if not t:
        return
    if not t.get("watch_rutube"):
        t["watch_rutube"] = rutube_watch(rutube_id)
        t["_rutube_id"] = rutube_id
        if not t.get("poster") or image_is_dark(COVERS_DST / f"{t['id']}.jpg"):
            t["poster"] = ensure_rutube_poster(t["id"], rutube_id)
        if t.get("watch_vk"):
            m = re.search(r"_(\d+)$", t["watch_vk"])
            if m:
                t["embed"] = vk_embed(m.group(1))
        else:
            t["embed"] = rutube_embed(rutube_id)
    yid = item.get("youtube_id")
    if yid:
        t["watch_youtube"] = f"https://www.youtube.com/watch?v={yid}"
    if t.get("watch_vk") and not t.get("watch_rutube"):
        m = re.search(r"_(\d+)$", t["watch_vk"])
        if m:
            t["embed"] = vk_embed(m.group(1))


def main() -> int:
    data = json.loads(SHARED_JSON.read_text(encoding="utf-8"))
    extra = json.loads(EXTRA_JSON.read_text(encoding="utf-8"))
    videos = [i for i in data.get("items", []) if i.get("type") == "video"]

    tiles: dict[str, dict] = {}
    for idx, item in enumerate(videos):
        tiles[item["id"]] = tile_from_json_item(item, idx)

    items_by_id = {i["id"]: i for i in videos}
    for json_id, rt in extra.get("merge_rutube_into_reviews_json_id", {}).items():
        apply_merge_rutube(tiles, json_id, rt, items_by_id[json_id])

    for json_id, vk_id in extra.get("merge_vk_into_reviews_json_id", {}).items():
        t = tiles[json_id]
        t["watch_vk"] = vk_watch(vk_id)
        t["embed"] = vk_embed(vk_id)

    base_len = len(videos)
    for j, entry in enumerate(extra.get("extra_tiles", [])):
        tiles[entry["id"]] = tile_from_extra(entry, base_len + j)

    ordered = sorted(tiles.values(), key=lambda t: (
        1 if (t["watch_youtube"] and not t["watch_vk"] and not t["watch_rutube"]) else 0,
        t["_order"],
    ))

    stats = {"vk": 0, "rutube": 0, "youtube_only": 0, "total": len(ordered)}
    rows_csv = []
    php_rows = []
    for t in ordered:
        has_vk = bool(t["watch_vk"])
        has_rt = bool(t["watch_rutube"])
        has_yt = bool(t["watch_youtube"])
        if has_vk:
            stats["vk"] += 1
        if has_rt:
            stats["rutube"] += 1
        if has_yt and not has_vk and not has_rt:
            stats["youtube_only"] += 1
        elif has_yt and (has_vk or has_rt):
            stats.setdefault("youtube_plus_mirror", 0)
            stats["youtube_plus_mirror"] += 1

        rows_csv.append(
            {
                "client": t["title"],
                "city": t["city"],
                "vk": t["watch_vk"],
                "rutube": t["watch_rutube"],
                "youtube": t["watch_youtube"],
                "poster": t["poster"],
                "embed": t["embed"],
                "source": t["id"],
            }
        )
        fields = [
            f"'id' => {php_str(t['id'])}",
            f"'title' => {php_str(t['title'])}",
            f"'city' => {php_str(t['city'])}",
            f"'poster' => {php_str(t['poster'])}",
            f"'embed' => {php_str(t['embed'])}",
            f"'watch_vk' => {php_str(t['watch_vk'])}",
            f"'watch_rutube' => {php_str(t['watch_rutube'])}",
            f"'watch_youtube' => {php_str(t['watch_youtube'])}",
        ]
        php_rows.append("  array(\n    " + ",\n    ".join(fields) + ",\n  )")

    OUT_PHP.write_text(
        "<?php\n"
        "/** Видеоотзывы avtorskie-prava-design — reviews.json + ap-design-reviews-extra-catalog.json */\n"
        "$ap_sk_video_reviews = array(\n"
        + ",\n".join(php_rows)
        + ",\n);\n",
        encoding="utf-8",
    )

    OUT_CSV.parent.mkdir(parents=True, exist_ok=True)
    with OUT_CSV.open("w", encoding="utf-8", newline="") as fh:
        w = csv.DictWriter(
            fh,
            fieldnames=["client", "city", "vk", "rutube", "youtube", "poster", "embed", "source"],
        )
        w.writeheader()
        w.writerows(rows_csv)
    shutil.copy2(OUT_CSV, STORE_CSV)

    print("stats", stats)
    if VK_POSTER_MISSING:
        print("VK_POSTER_MISSING")
        for line in VK_POSTER_MISSING:
            print(" ", line)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
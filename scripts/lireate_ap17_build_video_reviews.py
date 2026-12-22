#!/usr/bin/env python3
"""Собрать $ap_sk_video_reviews для avtorskie-prava-design из pages/services/_shared/reviews.json."""
from __future__ import annotations

import csv
import json
import re
import shutil
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
SHARED_JSON = REPO / "pages/services/_shared/reviews.json"
COVERS_SRC = REPO / "pages/services/registraciya-tovarnogo-znaka/assets/reviews/covers"
COVERS_DST = REPO / "pages/services/avtorskie-prava-design/assets/ap-reviews/covers"
OUT_PHP = REPO / "pages/services/avtorskie-prava-design/ap-design-video-reviews-data.php"
OUT_CSV = Path("/opt/cursor/artifacts/ap17-reviews.csv")

# Доп. зеркала Rutube (канал person/33001464), проверены по заголовку ролика; один клиент — одна плитка.
EXTRA_RUTUBE_BY_ITEM_ID = {
    "video-AEzy1-l7Ca8": "2a658ad74c576c81d6c9847ebfc5e85c",  # Нерудгрупп / Матвеев
    "video-t1AKrBHElww": "a45d6c478caa37b131a1cb6e2f233141",  # BENTAX STAINBERG SHEMI
    "video-lI5alWawyRo": "af26269502368a9d12a723806879f9d7",  # Abadec / Колтунов
}


def extract_city(case_line: str) -> str:
    if not case_line:
        return ""
    m = re.search(r"LIREATE,\s*(.+?)\s*\(", case_line)
    if not m:
        return ""
    city = m.group(1).strip()
    city = re.sub(r"\s+", " ", city)
    return format_city(city)


def format_city(city: str) -> str:
    city = re.sub(r"г\.(?=\S)", "г. ", city)
    city = re.sub(r"обл\.(?=\S)", "обл. ", city)
    city = re.sub(r"г\.\s+", "г. ", city)
    return city.strip()


def format_author(author: str) -> str:
    if author.startswith("Ип "):
        author = "ИП " + author[3:]
    author = re.sub(r'ООО\s+"([^"]+)"', r"ООО «\1»", author)
    return author


def php_str(s: str) -> str:
    return "'" + s.replace("\\", "\\\\").replace("'", "\\'") + "'"


def rutube_watch(rid: str) -> str:
    return f"https://rutube.ru/video/{rid}/"


def main() -> int:
    data = json.loads(SHARED_JSON.read_text(encoding="utf-8"))
    videos = [i for i in data.get("items", []) if i.get("type") == "video"]
    COVERS_DST.mkdir(parents=True, exist_ok=True)

    rows_csv = []
    php_rows = []
    youtube_only = []
    stats = {"vk_link": 0, "rutube_link": 0, "youtube_link": 0}

    for item in videos:
        vid = item.get("id", "")
        author = format_author(item.get("author", "").strip())
        case_line = item.get("case_line", "")
        city = extract_city(case_line)
        embed = item.get("embed_url", "")
        watch = item.get("watch_url", "")

        vk = ""
        if item.get("vk_video_id") or "vk.com/video" in watch or "vk.com/clip" in watch:
            vk = watch if "vk.com" in watch else ""

        rutube = ""
        if item.get("rutube_id"):
            rutube = watch if "rutube.ru" in watch else rutube_watch(item["rutube_id"])
        extra_rt = EXTRA_RUTUBE_BY_ITEM_ID.get(vid)
        if extra_rt and not rutube:
            rutube = rutube_watch(extra_rt)

        youtube = ""
        yid = item.get("youtube_id", "")
        if yid and not vk and not rutube:
            youtube = watch if "youtube" in watch else f"https://www.youtube.com/watch?v={yid}"
            youtube_only.append(author or vid)

        if vk:
            stats["vk_link"] += 1
        if rutube:
            stats["rutube_link"] += 1
        if youtube:
            stats["youtube_link"] += 1

        poster_jpg = f"assets/ap-reviews/covers/{vid}.jpg"
        src_jpg = COVERS_SRC / f"{vid}.jpg"
        src_webp = COVERS_SRC / f"{vid}.webp"
        if src_webp.exists():
            shutil.copy2(src_webp, COVERS_DST / f"{vid}.webp")
        if src_jpg.exists():
            shutil.copy2(src_jpg, COVERS_DST / f"{vid}.jpg")
        else:
            poster_jpg = (
                f"assets/ap-reviews/covers/{vid}.webp"
                if (COVERS_DST / f"{vid}.webp").exists()
                else ""
            )

        source_bits = ["reviews.json"]
        if extra_rt:
            source_bits.append("Rutube-mirror API person/33001464")
        if vk:
            source_bits.append("VK")
        if rutube:
            source_bits.append("Rutube")
        if youtube:
            source_bits.append("YouTube-only")

        rows_csv.append(
            {
                "client": author,
                "city": city,
                "vk": vk,
                "rutube": rutube,
                "youtube": youtube,
                "poster": poster_jpg,
                "source": "; ".join(source_bits),
                "embed": embed,
            }
        )

        fields = [
            f"'id' => {php_str(vid)}",
            f"'title' => {php_str(author)}",
            f"'city' => {php_str(city)}",
            f"'poster' => {php_str(poster_jpg)}",
            f"'embed' => {php_str(embed)}",
            f"'watch_vk' => {php_str(vk)}",
            f"'watch_rutube' => {php_str(rutube)}",
            f"'watch_youtube' => {php_str(youtube)}",
        ]
        php_rows.append("  array(\n    " + ",\n    ".join(fields) + ",\n  )")

    OUT_PHP.write_text(
        "<?php\n"
        "/** Видеоотзывы для avtorskie-prava-design — из pages/services/_shared/reviews.json */\n"
        "$ap_sk_video_reviews = array(\n"
        + ",\n".join(php_rows)
        + ",\n);\n",
        encoding="utf-8",
    )

    OUT_CSV.parent.mkdir(parents=True, exist_ok=True)
    with OUT_CSV.open("w", encoding="utf-8", newline="") as fh:
        w = csv.DictWriter(
            fh,
            fieldnames=["client", "city", "vk", "rutube", "youtube", "poster", "source", "embed"],
        )
        w.writeheader()
        w.writerows(rows_csv)
    shutil.copy2(OUT_CSV, Path("/cursor/stores/self/ap17-reviews.csv"))

    print("videos", len(videos), "stats", stats, "youtube_only", len(youtube_only))
    for name in youtube_only:
        print("  YT-only:", name)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
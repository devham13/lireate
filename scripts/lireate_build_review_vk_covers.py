#!/usr/bin/env python3
"""Build 9:16 review posters and patch pages/services/_shared/reviews.json (VK embeds)."""

from __future__ import annotations

import json
import re
import subprocess
import urllib.request
from datetime import datetime, timezone
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
REVIEWS_JSON = REPO / "pages" / "services" / "_shared" / "reviews.json"
COVERS_DIR = REPO / "pages" / "services" / "registraciya-tovarnogo-znaka" / "assets" / "reviews" / "covers"
ARTIFACT = Path("/opt/cursor/artifacts/reviews-vk-covers/vk-videos-full.json")
PUBLIC_PREFIX = "/registraciya_tovarnogo_znaka/assets/reviews/covers"

VK_VIDEO_MAP = {
    "video-t1AKrBHElww": "-134889129_456239031",
    "video-lI5alWawyRo": "-134889129_456239030",
    "video-I2zm71InlQk": "-134889129_456239026",
    "video-i53xiPiTHeU": "-134889129_456239025",
    "video-AEzy1-l7Ca8": "-134889129_456239024",
    "video-3m7YixLDClE": "-134889129_456239023",
    "video-wzqLQ31iwvs": "-134889129_456239022",
    "video-Px12egVRVeY": "-134889129_456239021",
    "video-wK96gzXOToA": "-134889129_456239020",
    "video-MWi7g1sklS8": "-134889129_456239019",
}

VK_CLIP_OVERRIDE = {
    "video-lI5alWawyRo": "-134889129_456240010",  # Abadec vertical clip
    "video-OCnSq2DWU-4": "-134889129_456240011",  # Balabuy
    "video-t1AKrBHElww": "-134889129_456240012",  # BENTAX clip (vertical)
}

THUMB_BY_VK = {}
if ARTIFACT.is_file():
    data = json.loads(ARTIFACT.read_text(encoding="utf-8"))
    for row in data.get("items", []):
        vid = row.get("vk_id") or ""
        if vid and row.get("thumb"):
            THUMB_BY_VK[vid] = row["thumb"]


def norm(s: str) -> str:
    s = s.lower().replace("«", '"').replace("»", '"')
    s = re.sub(r"^(отзыв клиента|отзыв компании|компания)\s+", "", s)
    s = re.sub(r"[^a-zа-яё0-9&]+", " ", s, flags=re.I)
    return re.sub(r"\s+", " ", s).strip()


def vk_urls(vk_ref: str) -> dict[str, str]:
    m = re.match(r"(-?\d+)_(\d+)", vk_ref)
    if not m:
        return {}
    oid, vid = m.group(1), m.group(2)
    return {
        "embed_url": "https://vk.com/video_ext.php?oid=%s&id=%s&hd=2" % (oid, vid),
        "watch_url": "https://vk.com/video%s_%s" % (oid, vid),
        "source_url": "https://vk.com/video%s_%s" % (oid, vid),
        "source_label": "ВКонтакте",
        "vk_video_id": vk_ref,
    }


def download(url: str, dest: Path) -> bool:
    try:
        req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0"})
        with urllib.request.urlopen(req, timeout=60) as resp:
            dest.write_bytes(resp.read())
        return True
    except Exception:
        return False


def yt_thumb(youtube_id: str, dest: Path) -> bool:
    for url in (
        "https://i.ytimg.com/vi/%s/maxresdefault.jpg" % youtube_id,
        "https://i.ytimg.com/vi/%s/hqdefault.jpg" % youtube_id,
    ):
        if download(url, dest):
            return True
    return False


def vk_thumb_ytdlp(vk_ref: str, dest: Path) -> bool:
    m = re.match(r"(-?\d+)_(\d+)", vk_ref)
    if not m:
        return False
    url = "https://vk.com/clip%s_%s" % (m.group(1), m.group(2))
    try:
        out = subprocess.check_output(
            [str(Path.home() / ".local/bin/yt-dlp"), "-J", "--skip-download", url],
            stderr=subprocess.DEVNULL,
            timeout=120,
        )
        meta = json.loads(out.decode("utf-8"))
        thumb = meta.get("thumbnail")
        if thumb:
            return download(thumb, dest)
    except Exception:
        pass
    url = "https://vk.com/video%s_%s" % (m.group(1), m.group(2))
    try:
        out = subprocess.check_output(
            [str(Path.home() / ".local/bin/yt-dlp"), "-J", "--skip-download", url],
            stderr=subprocess.DEVNULL,
            timeout=120,
        )
        meta = json.loads(out.decode("utf-8"))
        thumb = meta.get("thumbnail")
        if thumb:
            return download(thumb, dest)
    except Exception:
        pass
    return False


def make_vertical(src: Path, webp: Path, jpg: Path, brand: str) -> None:
    _ = brand
    vf = (
        "scale=720:1280:force_original_aspect_ratio=increase,"
        "crop=720:1280,"
        "drawbox=x=24:y=28:w=132:h=36:color=0xe32020@0.92:t=fill,"
        "drawtext=fontfile=/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf:"
        "text=Отзыв:fontsize=18:fontcolor=white:x=36:y=36"
    )
    subprocess.check_call(
        ["ffmpeg", "-y", "-i", str(src), "-vf", vf, "-q:v", "4", str(jpg)],
        stdout=subprocess.DEVNULL,
        stderr=subprocess.DEVNULL,
    )
    subprocess.check_call(
        [
            "ffmpeg",
            "-y",
            "-i",
            str(jpg),
            "-c:v",
            "libwebp",
            "-quality",
            "82",
            str(webp),
        ],
        stdout=subprocess.DEVNULL,
        stderr=subprocess.DEVNULL,
    )


def main() -> int:
    reviews = json.loads(REVIEWS_JSON.read_text(encoding="utf-8"))
    COVERS_DIR.mkdir(parents=True, exist_ok=True)
    tmp = COVERS_DIR / "_src"
    tmp.mkdir(exist_ok=True)

    for item in reviews.get("items", []):
        rid = item.get("id", "")
        author = item.get("author", "Клиент")
        src = tmp / ("%s-src.jpg" % rid)
        vk_ref = VK_CLIP_OVERRIDE.get(rid) or VK_VIDEO_MAP.get(rid)

        if vk_ref:
            thumb = THUMB_BY_VK.get(vk_ref)
            ok = thumb and download(thumb, src)
            if not ok:
                ok = vk_thumb_ytdlp(vk_ref, src)
            item.update(vk_urls(vk_ref))
            item.pop("youtube_id", None)
        else:
            yid = item.get("youtube_id")
            ok = yid and yt_thumb(yid, src)

        if not ok or not src.is_file():
            print("skip cover", rid)
            continue

        webp = COVERS_DIR / ("%s.webp" % rid)
        jpg = COVERS_DIR / ("%s.jpg" % rid)
        make_vertical(src, webp, jpg, author)
        item["poster_url"] = "%s/%s.webp" % (PUBLIC_PREFIX, rid)
        item["poster_url_jpg"] = "%s/%s.jpg" % (PUBLIC_PREFIX, rid)
        if vk_ref and item.get("date") in (None, ""):
            item["date"] = "2020-02-01"

    reviews["updated"] = datetime.now(timezone.utc).strftime("%Y-%m-%d")
    reviews["notes"] = (
        "Видеоотзывы: VK (video_ext) + локальные вертикальные обложки 720×1280 на registraciya_tovarnogo_znaka. "
        "YouTube — только если нет пары во ВКонтакте."
    )
    REVIEWS_JSON.write_text(json.dumps(reviews, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
    print("updated", REVIEWS_JSON)
    print("covers in", COVERS_DIR)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
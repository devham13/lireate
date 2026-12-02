#!/usr/bin/env python3
"""Вертикальные обложки 720×1280 для видеоотзывов (шаблон LIREATE + кадр из ролика)."""

from __future__ import annotations

import json
import re
import shutil
import subprocess
import urllib.request
from datetime import datetime, timezone
from pathlib import Path

from PIL import Image, ImageDraw, ImageFilter, ImageFont, ImageOps

REPO = Path(__file__).resolve().parents[1]
REVIEWS_JSON = REPO / "pages" / "services" / "_shared" / "reviews.json"
COVERS_DIR = REPO / "pages" / "services" / "registraciya-tovarnogo-znaka" / "assets" / "reviews" / "covers"
WORK = COVERS_DIR / "_work"
PUBLIC_PREFIX = "/registraciya_tovarnogo_znaka/assets/reviews/covers"
W, H = 720, 1280
YTDLP = Path.home() / ".local/bin/yt-dlp"
FONT_BOLD = "/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf"
FONT_REG = "/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf"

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
    "video-lI5alWawyRo": "-134889129_456240010",
    "video-OCnSq2DWU-4": "-134889129_456240011",
    "video-t1AKrBHElww": "-134889129_456240012",
}

import cv2  # noqa: E402
import numpy as np  # noqa: E402


def vk_watch(vk_ref: str) -> str:
    oid, vid = vk_ref.split("_", 1)
    if vk_ref in VK_CLIP_OVERRIDE.values():
        return "https://vk.com/clip%s_%s" % (oid, vid)
    return "https://vk.com/video%s_%s" % (oid, vid)


def media_url(item: dict) -> str | None:
    rid = item.get("id", "")
    vk_ref = VK_CLIP_OVERRIDE.get(rid) or VK_VIDEO_MAP.get(rid)
    if vk_ref:
        return vk_watch(vk_ref)
    rutube_id = item.get("rutube_id")
    if rutube_id:
        return "https://rutube.ru/video/%s/" % rutube_id
    watch = item.get("watch_url") or ""
    if "rutube.ru/video/" in watch:
        return watch
    yid = item.get("youtube_id")
    if yid:
        return "https://www.youtube.com/watch?v=%s" % yid
    watch = item.get("watch_url")
    if watch:
        return watch
    return None


def vk_urls(vk_ref: str) -> dict[str, str]:
    oid, vid = vk_ref.split("_", 1)
    return {
        "embed_url": "https://vk.com/video_ext.php?oid=%s&id=%s&hd=2" % (oid, vid),
        "watch_url": "https://vk.com/video%s_%s" % (oid, vid),
        "source_url": "https://vk.com/video%s_%s" % (oid, vid),
        "source_label": "ВКонтакте",
        "vk_video_id": vk_ref,
    }


def download_video(url: str, dest: Path) -> bool:
    try:
        subprocess.check_call(
            [
                str(YTDLP),
                "-f",
                "best[height<=720]/best",
                "--no-playlist",
                "-o",
                str(dest),
                url,
            ],
            stdout=subprocess.DEVNULL,
            stderr=subprocess.DEVNULL,
            timeout=600,
        )
        return dest.is_file() and dest.stat().st_size > 5000
    except Exception:
        return False


def extract_frame_jpegs(video: Path, out_dir: Path, n: int = 12) -> list[Path]:
    out_dir.mkdir(parents=True, exist_ok=True)
    pattern = str(out_dir / "f_%03d.jpg")
    subprocess.check_call(
        [
            "ffmpeg",
            "-y",
            "-i",
            str(video),
            "-vf",
            "fps=%f" % max(0.15, n / 120.0),
            "-frames:v",
            str(n),
            "-q:v",
            "3",
            pattern,
        ],
        stdout=subprocess.DEVNULL,
        stderr=subprocess.DEVNULL,
    )
    return sorted(out_dir.glob("f_*.jpg"))


def load_gray(path: Path):
    data = np.fromfile(str(path), dtype=np.uint8)
    img = cv2.imdecode(data, cv2.IMREAD_GRAYSCALE)
    return img


def frame_score(path: Path) -> float:
    img = load_gray(path)
    if img is None:
        return -1e9
    h, w = img.shape
    score = float(cv2.Laplacian(img, cv2.CV_64F).var())
    white = float((img > 225).mean())
    score -= white * 800.0
    cascade_path = Path(cv2.data.haarcascades) / "haarcascade_frontalface_default.xml"
    if cascade_path.is_file():
        cascade = cv2.CascadeClassifier(str(cascade_path))
        faces = cascade.detectMultiScale(img, 1.2, 4, minSize=(40, 40))
        score += len(faces) * 2500.0
    # штраф за «лист бумаги» — много белого по центру
    cy0, cy1 = int(h * 0.2), int(h * 0.85)
    cx0, cx1 = int(w * 0.15), int(w * 0.85)
    crop = img[cy0:cy1, cx0:cx1]
    if crop.size:
        score -= float((crop > 235).mean()) * 1200.0
    return score


def pick_best_frame(frames: list[Path]) -> Path:
    if not frames:
        raise RuntimeError("no frames")
    scored = sorted(((frame_score(p), p) for p in frames), reverse=True)
    return scored[0][1]


def rounded_rect_mask(size: tuple[int, int], radius: int) -> Image.Image:
    m = Image.new("L", size, 0)
    d = ImageDraw.Draw(m)
    d.rounded_rectangle((0, 0, size[0], size[1]), radius=radius, fill=255)
    return m


def draw_brand_header(draw: ImageDraw.ImageDraw, y: int) -> None:
    f_logo = ImageFont.truetype(FONT_BOLD, 46)
    f_sub = ImageFont.truetype(FONT_BOLD, 22)
    x = 48
    draw.text((x, y), "L", font=f_logo, fill="#E32020")
    bbox = draw.textbbox((x, y), "L", font=f_logo)
    draw.text((bbox[2] - 6, y), "IREATE", font=f_logo, fill="#FFFFFF")
    draw.text((x, y + 58), "ОТЗЫВ КЛИЕНТА", font=f_sub, fill="#F3F8FF")


def wrap_text(draw: ImageDraw.ImageDraw, text: str, font: ImageFont.FreeTypeFont, max_w: int) -> list[str]:
    words = text.split()
    lines: list[str] = []
    cur = ""
    for w in words:
        trial = (cur + " " + w).strip()
        if draw.textlength(trial, font=font) <= max_w:
            cur = trial
        else:
            if cur:
                lines.append(cur)
            cur = w
    if cur:
        lines.append(cur)
    return lines[:3]


def compose_horizontal(frame_path: Path, client: str) -> Image.Image:
    frame = Image.open(frame_path).convert("RGB")
    fw, fh = frame.size

    bg = ImageOps.fit(frame, (W, H), method=Image.Resampling.LANCZOS)
    bg = bg.filter(ImageFilter.GaussianBlur(28))
    overlay = Image.new("RGBA", (W, H))
    ov_draw = ImageDraw.Draw(overlay)
    for row in range(H):
        t = row / float(H)
        r = int(31 + (227 - 31) * (1 - t) * 0.35)
        g = int(33 + (32 - 33) * (1 - t) * 0.35)
        b = int(44 + (32 - 44) * (1 - t) * 0.35)
        a = int(140 + 90 * t)
        ov_draw.line([(0, row), (W, row)], fill=(r, g, b, a))
    bg = Image.alpha_composite(bg.convert("RGBA"), overlay).convert("RGB")

    draw = ImageDraw.Draw(bg)
    draw_brand_header(draw, 56)

    box_w = 632
    box_h = int(box_w * fh / max(fw, 1))
    box_h = min(box_h, 420)
    if box_h < 200:
        box_h = 220
    fitted = ImageOps.contain(frame, (box_w, box_h), Image.Resampling.LANCZOS)
    px = (W - fitted.width) // 2
    py = 200 + (420 - fitted.height) // 2
    mask = rounded_rect_mask(fitted.size, 18)
    bg.paste(fitted, (px, py), mask)

    f_client = ImageFont.truetype(FONT_REG, 26)
    lines = wrap_text(draw, client, f_client, W - 96)
    ty = 680
    for line in lines:
        draw.text((48, ty), line, font=f_client, fill="#FFFFFF")
        ty += 34
    return bg


def compose_vertical_native(frame_path: Path) -> Image.Image:
    frame = Image.open(frame_path).convert("RGB")
    fw, fh = frame.size
    if fh >= fw:
        return ImageOps.fit(frame, (W, H), method=Image.Resampling.LANCZOS, centering=(0.5, 0.5))
    return compose_horizontal(frame_path, "")


def save_pair(img: Image.Image, webp: Path, jpg: Path) -> None:
    img.save(jpg, "JPEG", quality=84, optimize=True)
    img.save(webp, "WEBP", quality=82, method=6)


def main() -> int:
    reviews = json.loads(REVIEWS_JSON.read_text(encoding="utf-8"))
    COVERS_DIR.mkdir(parents=True, exist_ok=True)
    if WORK.exists():
        shutil.rmtree(WORK)
    WORK.mkdir(parents=True, exist_ok=True)

    for item in reviews.get("items", []):
        rid = item.get("id", "")
        author = item.get("author", "Клиент")
        url = media_url(item)
        if not url:
            print("skip no url", rid)
            continue

        vk_ref = VK_CLIP_OVERRIDE.get(rid) or VK_VIDEO_MAP.get(rid)
        if vk_ref:
            item.update(vk_urls(vk_ref))
            item.pop("youtube_id", None)

        item_dir = WORK / rid
        item_dir.mkdir(parents=True, exist_ok=True)
        video = item_dir / "video.mp4"
        if not download_video(url, video):
            print("fail download", rid)
            continue

        frames = extract_frame_jpegs(video, item_dir / "frames")
        if not frames:
            print("fail frames", rid)
            continue
        best = pick_best_frame(frames)
        is_clip = rid in VK_CLIP_OVERRIDE
        probe = Image.open(best)
        vertical_native = is_clip or probe.height > probe.width * 1.05

        if vertical_native:
            out = compose_vertical_native(best)
        else:
            out = compose_horizontal(best, author)

        webp = COVERS_DIR / ("%s.webp" % rid)
        jpg = COVERS_DIR / ("%s.jpg" % rid)
        save_pair(out, webp, jpg)
        item["poster_url"] = "%s/%s.webp" % (PUBLIC_PREFIX, rid)
        item["poster_url_jpg"] = "%s/%s.jpg" % (PUBLIC_PREFIX, rid)
        if vk_ref and not item.get("date"):
            item["date"] = "2020-02-01"
        print("ok", rid, "clip" if is_clip else "tpl")

    reviews["updated"] = datetime.now(timezone.utc).strftime("%Y-%m-%d")
    reviews["notes"] = (
        "Видеоотзывы: VK (video_ext), Rutube (play/embed) при точном совпадении на канале Лирейт; "
        "обложки 720×1280. YouTube — если нет пары VK/Rutube."
    )
    REVIEWS_JSON.write_text(json.dumps(reviews, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
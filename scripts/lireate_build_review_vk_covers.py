#!/usr/bin/env python3
"""Вертикальные обложки 720×1280 для видеоотзывов (шаблон LIREATE + кадр из ролика)."""

from __future__ import annotations

import json
import os
import re
import shutil
import subprocess
import urllib.request
from datetime import datetime, timezone
from pathlib import Path

from PIL import Image, ImageDraw, ImageEnhance, ImageFilter, ImageFont, ImageOps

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

# Кадры только между 12% и 88% длительности (без интро/аутро).
FRAME_PERCENTS = tuple(0.12 + i * (0.76 / 11) for i in range(12))
# Если весь ролик в начале — заставка, добираем кадры из середины (50–72%).
MID_FRAME_PERCENTS = (
    0.42,
    0.45,
    0.48,
    0.50,
    0.52,
    0.54,
    0.56,
    0.58,
    0.60,
    0.62,
    0.64,
    0.66,
    0.68,
    0.70,
    0.72,
)


def vk_watch(vk_ref: str) -> str:
    oid, vid = vk_ref.split("_", 1)
    if vk_ref in VK_CLIP_OVERRIDE.values():
        return "https://vk.com/clip%s_%s" % (oid, vid)
    return "https://vk.com/video%s_%s" % (oid, vid)


def youtube_id_for_item(item: dict) -> str | None:
    yid = item.get("youtube_id")
    if yid:
        return str(yid)
    rid = item.get("id", "")
    if rid.startswith("video-"):
        tail = rid[len("video-") :]
        if re.match(r"^[\w-]{10,13}$", tail):
            return tail
    return None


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


def probe_duration(video: Path) -> float:
    try:
        out = subprocess.check_output(
            [
                "ffprobe",
                "-v",
                "error",
                "-show_entries",
                "format=duration",
                "-of",
                "default=noprint_wrappers=1:nokey=1",
                str(video),
            ],
            stderr=subprocess.DEVNULL,
            timeout=30,
        )
        return max(3.0, float(out.decode().strip()))
    except Exception:
        return 60.0


def download_video(url: str, dest: Path) -> bool:
    cmd = [
        str(YTDLP),
        "-f",
        "best[height<=720]/best",
        "--no-playlist",
        "-o",
        str(dest),
        url,
    ]
    if "youtube.com" in url or "youtu.be" in url:
        cmd[1:1] = ["--extractor-args", "youtube:player_client=android,web"]
    try:
        subprocess.check_call(
            cmd,
            stdout=subprocess.DEVNULL,
            stderr=subprocess.DEVNULL,
            timeout=600,
        )
        return dest.is_file() and dest.stat().st_size > 5000
    except Exception:
        return False


def download_url_to_file(url: str, dest: Path, min_size: int = 3000) -> bool:
    try:
        req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0"})
        with urllib.request.urlopen(req, timeout=45) as resp:
            data = resp.read()
        dest.write_bytes(data)
        return dest.is_file() and dest.stat().st_size > min_size
    except Exception:
        return False


def download_yt_dlp_thumbnail(url: str, dest: Path) -> bool:
    try:
        thumb_url = (
            subprocess.check_output(
                [str(YTDLP), "--print", "thumbnail", "--no-playlist", url],
                stderr=subprocess.DEVNULL,
                timeout=90,
            )
            .decode()
            .strip()
            .splitlines()[0]
        )
        if thumb_url:
            return download_url_to_file(thumb_url, dest)
    except Exception:
        pass
    return False


def download_youtube_thumb(yid: str, dest: Path) -> bool:
    for url in (
        "https://i.ytimg.com/vi/%s/maxresdefault.jpg" % yid,
        "https://i.ytimg.com/vi/%s/hqdefault.jpg" % yid,
        "https://i.ytimg.com/vi/%s/mqdefault.jpg" % yid,
    ):
        if download_url_to_file(url, dest):
            return True
    return False


def extract_frames_at_percents(
    video: Path,
    out_dir: Path,
    percents: tuple[float, ...] = FRAME_PERCENTS,
    tag: str = "p",
) -> list[Path]:
    out_dir.mkdir(parents=True, exist_ok=True)
    dur = probe_duration(video)
    paths: list[Path] = []
    for i, pct in enumerate(percents):
        t = max(0.3, min(dur - 0.2, dur * pct))
        dest = out_dir / ("%s_%02d.jpg" % (tag, i))
        subprocess.check_call(
            [
                "ffmpeg",
                "-y",
                "-ss",
                "%.3f" % t,
                "-i",
                str(video),
                "-frames:v",
                "1",
                "-q:v",
                "2",
                str(dest),
            ],
            stdout=subprocess.DEVNULL,
            stderr=subprocess.DEVNULL,
        )
        if dest.is_file() and dest.stat().st_size > 800:
            paths.append(dest)
    return paths


def load_bgr(path: Path):
    data = np.fromfile(str(path), dtype=np.uint8)
    return cv2.imdecode(data, cv2.IMREAD_COLOR)


def load_gray(path: Path):
    data = np.fromfile(str(path), dtype=np.uint8)
    return cv2.imdecode(data, cv2.IMREAD_GRAYSCALE)


def content_crop_bgr(bgr):
    gray = cv2.cvtColor(bgr, cv2.COLOR_BGR2GRAY)
    mask = gray > 28
    if float(mask.mean()) < 0.02:
        return bgr
    ys, xs = np.where(mask)
    h, w = bgr.shape[:2]
    pad = 6
    y0 = max(0, int(ys.min()) - pad)
    y1 = min(h, int(ys.max()) + pad)
    x0 = max(0, int(xs.min()) - pad)
    x1 = min(w, int(xs.max()) + pad)
    if y1 <= y0 or x1 <= x0:
        return bgr
    return bgr[y0:y1, x0:x1]


def is_lr_circle_splash(bgr) -> bool:
    """Интро VK-клипа: красные углы + тёмный круг с LR в центре."""
    h, w = bgr.shape[:2]
    hsv = cv2.cvtColor(bgr, cv2.COLOR_BGR2HSV)
    red = cv2.inRange(hsv, (0, 110, 70), (12, 255, 255)) | cv2.inRange(hsv, (165, 110, 70), (180, 255, 255))

    def corner_ratio(y0: int, y1: int, x0: int, x1: int) -> float:
        return float(red[y0:y1, x0:x1].mean() / 255.0)

    corners = [
        corner_ratio(0, h // 3, 0, w // 3),
        corner_ratio(0, h // 3, 2 * w // 3, w),
        corner_ratio(2 * h // 3, h, 0, w // 3),
        corner_ratio(2 * h // 3, h, 2 * w // 3, w),
    ]
    if max(corners) < 0.10:
        return False
    gray = cv2.cvtColor(bgr[h // 5 : 4 * h // 5, w // 5 : 4 * w // 5], cv2.COLOR_BGR2GRAY)
    if gray.size and float((gray < 75).mean()) > 0.38:
        return True
    return False


def frame_dark_ratio(path: Path) -> float:
    gray = load_gray(path)
    if gray is None:
        return 1.0
    return float((gray < 55).mean())


def is_reject_frame(path: Path) -> bool:
    """Интро/заставка: splash LIREATE или >60% тёмных пикселей."""
    if is_brand_splash(path):
        return True
    if frame_dark_ratio(path) > 0.60:
        return True
    return False


def is_reject_youtube_still(path: Path) -> bool:
    """Авто-кадры i.ytimg: без OCR; отбраковываем почти чёрные hq1/sd1."""
    return frame_dark_ratio(path) > 0.93


def is_brand_splash(path: Path) -> bool:
    """Заставка LIREATE / титул с крупным текстом — не кадр клиента."""
    bgr = load_bgr(path)
    if bgr is None:
        return False
    bgr = content_crop_bgr(bgr)
    h, w = bgr.shape[:2]
    gray = cv2.cvtColor(bgr, cv2.COLOR_BGR2GRAY)
    dark_ratio = float((gray < 55).mean())
    cy0, cy1 = int(h * 0.2), int(h * 0.8)
    cx0, cx1 = int(w * 0.15), int(w * 0.85)
    center_white = float((gray[cy0:cy1, cx0:cx1] > 200).mean())
    lap = float(cv2.Laplacian(gray, cv2.CV_64F).var())
    # Тёмный фон + белый титул «LIREATE / На защите…»
    if dark_ratio > 0.88 and 0.008 <= center_white <= 0.18 and lap > 100:
        return True
    top = bgr[int(h * 0.05) : int(h * 0.62), int(w * 0.06) : int(w * 0.94)]
    gray_top = cv2.cvtColor(top, cv2.COLOR_BGR2GRAY)
    white = float((gray_top > 210).mean())
    hsv = cv2.cvtColor(top, cv2.COLOR_BGR2HSV)
    red = cv2.inRange(hsv, (0, 90, 90), (12, 255, 255)) | cv2.inRange(hsv, (165, 90, 90), (180, 255, 255))
    red_ratio = float(red.mean() / 255.0)
    blue = cv2.inRange(hsv, (95, 35, 25), (135, 255, 220))
    blue_ratio = float(blue.mean() / 255.0)
    # Типичная заставка: тёмно-синий фон + красная L + много белого текста
    if dark_ratio > 0.28 and red_ratio > 0.06 and blue_ratio > 0.22:
        return True
    if dark_ratio > 0.35 and white > 0.22 and red_ratio > 0.04:
        return True
    edges = cv2.Canny(gray, 60, 180)
    edge_dense = float(edges.mean() / 255.0)
    if dark_ratio > 0.35 and edge_dense > 0.14 and white > 0.18 and red_ratio > 0.03:
        return True
    if is_lr_circle_splash(bgr):
        return True
    # Почти чёрный кадр с малым количеством белого текста по центру
    if dark_ratio > 0.90 and 0.008 <= center_white <= 0.22:
        return True
    return False


def pink_ratio(bgr) -> float:
    if bgr is None:
        return 0.0
    hsv = cv2.cvtColor(bgr, cv2.COLOR_BGR2HSV)
    # Розовый фон слайда (не кожа/одежда в кадре)
    mask1 = cv2.inRange(hsv, (145, 70, 140), (175, 255, 255))
    mask2 = cv2.inRange(hsv, (0, 70, 140), (10, 255, 255))
    return float((mask1 | mask2).mean() / 255.0)


def frame_score(path: Path) -> float:
    img = load_gray(path)
    bgr = load_bgr(path)
    if img is None:
        return -1e9
    h, w = img.shape
    score = float(cv2.Laplacian(img, cv2.CV_64F).var())
    white = float((img > 225).mean())
    score -= white * 700.0
    score -= pink_ratio(bgr) * 1200.0
    cy0, cy1 = int(h * 0.15), int(h * 0.88)
    cx0, cx1 = int(w * 0.12), int(w * 0.88)
    crop = img[cy0:cy1, cx0:cx1]
    if crop.size:
        score -= float((crop > 235).mean()) * 1000.0
    cascade_path = Path(cv2.data.haarcascades) / "haarcascade_frontalface_default.xml"
    if cascade_path.is_file():
        cascade = cv2.CascadeClassifier(str(cascade_path))
        faces = cascade.detectMultiScale(img, 1.15, 5, minSize=(48, 48))
        score += len(faces) * 2000.0
    # горизонтальный кадр с логотипом / лицом предпочтительнее «титула»
    if w > h * 1.12:
        score += 150.0
    if is_reject_frame(path):
        score -= 25000.0
    return score


def pick_best_frame(frames: list[Path], *, youtube_still: bool = False) -> Path | None:
    if not frames:
        return None
    reject = is_reject_youtube_still if youtube_still else is_reject_frame
    good = [p for p in frames if not reject(p)]
    if youtube_still and good:
        non_splash = [p for p in good if not is_brand_splash(p)]
        if non_splash:
            good = non_splash
    if not good and youtube_still:
        ranked = sorted(((frame_dark_ratio(p), -frame_score(p), p) for p in frames))
        good = [ranked[0][2]] if ranked else []
    if not good:
        return None
    prefer = {"maxres2": 0, "maxres3": 0, "hq2": 1, "hq3": 2, "maxres1": 3, "maxresdefault": 4, "hqdefault": 5}

    def sort_key(p: Path) -> tuple:
        name = p.stem
        pref = next((v for k, v in prefer.items() if name == k or name.startswith(k)), 9)
        return (frame_dark_ratio(p), pref, -frame_score(p))

    good.sort(key=sort_key)
    best = good[0]
    if reject(best) and not youtube_still:
        return None
    if not youtube_still and frame_score(best) < -800:
        return None
    return best


def extract_frames_at_times(video: Path, out_dir: Path, times_sec: tuple[float, ...], tag: str = "t") -> list[Path]:
    out_dir.mkdir(parents=True, exist_ok=True)
    dur = probe_duration(video)
    paths: list[Path] = []
    for i, t in enumerate(times_sec):
        if t >= dur - 0.15:
            continue
        dest = out_dir / ("%s_%02d.jpg" % (tag, i))
        subprocess.check_call(
            [
                "ffmpeg",
                "-y",
                "-ss",
                "%.3f" % max(0.5, t),
                "-i",
                str(video),
                "-frames:v",
                "1",
                "-q:v",
                "2",
                str(dest),
            ],
            stdout=subprocess.DEVNULL,
            stderr=subprocess.DEVNULL,
        )
        if dest.is_file() and dest.stat().st_size > 800:
            paths.append(dest)
    return paths


def timeline_seconds(dur: float) -> tuple[float, ...]:
    times: set[float] = set()
    for t in (5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 18, 20, 22, 25, 28, 32, 38, 45, 55, 65, 75):
        if t < dur - 0.2:
            times.add(float(t))
    for t in range(16, int(min(dur, 120)), 4):
        times.add(float(t))
    return tuple(sorted(times))


def pick_frame_from_video(video: Path, item_dir: Path) -> Path | None:
    dur = probe_duration(video)
    d0 = item_dir / "frames_time"
    time_frames = extract_frames_at_times(video, d0, timeline_seconds(dur), "t")
    chosen = pick_best_frame(time_frames)
    if chosen:
        return chosen
    d1 = item_dir / "frames"
    frames = extract_frames_at_percents(video, d1, FRAME_PERCENTS, "p")
    chosen = pick_best_frame(frames)
    if chosen:
        return chosen
    d2 = item_dir / "frames_mid"
    mid = extract_frames_at_percents(video, d2, MID_FRAME_PERCENTS, "m")
    all_frames = [p for p in (time_frames + frames + mid) if p.is_file()]
    return pick_best_frame(all_frames)


YOUTUBE_STILL_SUFFIXES = (
    "maxresdefault",
    "hqdefault",
    "mqdefault",
    "sddefault",
    "hq1",
    "hq2",
    "hq3",
    "sd1",
    "sd2",
    "sd3",
    "maxres1",
    "maxres2",
    "maxres3",
)


def download_youtube_stills(yid: str, out_dir: Path) -> list[Path]:
    out_dir.mkdir(parents=True, exist_ok=True)
    paths: list[Path] = []
    for suffix in YOUTUBE_STILL_SUFFIXES:
        url = "https://i.ytimg.com/vi/%s/%s.jpg" % (yid, suffix)
        dest = out_dir / ("%s.jpg" % suffix)
        if download_url_to_file(url, dest, min_size=1800):
            paths.append(dest)
    return paths


def focal_portrait_crop(frame: Image.Image, out_w: int, out_h: int) -> Image.Image:
    """Вертикальный 9:16: центр на лице или по середине кадра."""
    frame = frame.convert("RGB")
    fw, fh = frame.size
    arr = np.array(frame)
    gray = cv2.cvtColor(arr, cv2.COLOR_RGB2GRAY)
    cx, cy = fw // 2, fh // 2
    cascade_path = Path(cv2.data.haarcascades) / "haarcascade_frontalface_default.xml"
    if cascade_path.is_file():
        cascade = cv2.CascadeClassifier(str(cascade_path))
        faces = cascade.detectMultiScale(gray, 1.12, 5, minSize=(36, 36))
        if len(faces):
            x, y, w, h = max(faces, key=lambda f: f[2] * f[3])
            cx = x + w // 2
            cy = y + h // 2 - int(h * 0.12)
    target_ar = out_w / float(out_h)
    if fw / float(fh) > target_ar:
        crop_h = fh
        crop_w = int(min(fw, crop_h * target_ar))
    else:
        crop_w = fw
        crop_h = int(min(fh, crop_w / target_ar))
    left = max(0, min(fw - crop_w, cx - crop_w // 2))
    top = max(0, min(fh - crop_h, cy - crop_h // 2))
    cropped = frame.crop((left, top, left + crop_w, top + crop_h))
    return ImageOps.fit(cropped, (out_w, out_h), method=Image.Resampling.LANCZOS)


def rounded_rect_mask(size: tuple[int, int], radius: int) -> Image.Image:
    m = Image.new("L", size, 0)
    d = ImageDraw.Draw(m)
    d.rounded_rectangle((0, 0, size[0], size[1]), radius=radius, fill=255)
    return m


def brand_background() -> Image.Image:
    bg = Image.new("RGB", (W, H), "#141a2e")
    overlay = Image.new("RGBA", (W, H))
    ov_draw = ImageDraw.Draw(overlay)
    for row in range(H):
        t = row / float(H)
        r = int(20 + 12 * (1 - t))
        g = int(24 + 10 * (1 - t))
        b = int(44 + 18 * (1 - t))
        a = 255
        if row < int(H * 0.35):
            r = min(255, r + int(35 * (1 - t)))
        ov_draw.line([(0, row), (W, row)], fill=(r, g, b, a))
    accent = Image.new("RGBA", (W, H), (227, 32, 32, 0))
    ad = ImageDraw.Draw(accent)
    ad.ellipse((W - 280, -80, W + 120, 320), fill=(227, 32, 32, 42))
    ad.ellipse((-120, H - 320, 200, H + 80), fill=(58, 134, 255, 36))
    base = Image.alpha_composite(bg.convert("RGBA"), overlay)
    base = Image.alpha_composite(base, accent)
    return base.convert("RGB")


def draw_brand_header(draw: ImageDraw.ImageDraw, y: int) -> None:
    f_logo = ImageFont.truetype(FONT_BOLD, 40)
    f_sub = ImageFont.truetype(FONT_BOLD, 32)
    x = 36
    draw.text((x, y), "L", font=f_logo, fill="#E32020")
    bbox = draw.textbbox((x, y), "L", font=f_logo)
    draw.text((bbox[2] - 4, y), "IREATE", font=f_logo, fill="#FFFFFF")
    draw.text((x, y + 50), "ОТЗЫВ КЛИЕНТА", font=f_sub, fill="#F3F8FF")


def build_content_tile(frame: Image.Image, box_w: int, box_h: int) -> Image.Image:
    """Полная высота: портрет — cover; горизонталь — лицо 9:16 + размытый фон."""
    frame = frame.convert("RGB")
    fw, fh = frame.size
    tile = Image.new("RGB", (box_w, box_h), "#0b1220")
    bg = ImageOps.fit(frame, (box_w, box_h), method=Image.Resampling.LANCZOS)
    bg = bg.filter(ImageFilter.GaussianBlur(28))
    bg = ImageEnhance.Brightness(bg).enhance(0.45)
    tile.paste(bg, (0, 0))
    if fw > fh * 1.05:
        fg = focal_portrait_crop(frame, box_w, box_h)
    else:
        fg = ImageOps.fit(frame, (box_w, box_h), method=Image.Resampling.LANCZOS)
    tile.paste(fg, (0, 0))
    return tile


def draw_header_gradient(base: Image.Image) -> Image.Image:
    overlay = Image.new("RGBA", base.size, (0, 0, 0, 0))
    draw = ImageDraw.Draw(overlay)
    header_h = 116
    for row in range(header_h):
        a = int(215 - row * 1.45)
        draw.line([(0, row), (W, row)], fill=(12, 18, 32, max(0, min(255, a))))
    return Image.alpha_composite(base.convert("RGBA"), overlay).convert("RGB")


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
    return lines[:4]


def paste_with_shadow(base: Image.Image, fitted: Image.Image, px: int, py: int, radius: int = 20) -> None:
    shadow = Image.new("RGBA", fitted.size, (0, 0, 0, 0))
    sd = ImageDraw.Draw(shadow)
    sd.rounded_rectangle((0, 0, fitted.width, fitted.height), radius=radius, fill=(0, 0, 0, 160))
    shadow = shadow.filter(ImageFilter.GaussianBlur(10))
    base.paste(shadow, (px + 6, py + 8), shadow)
    mask = rounded_rect_mask(fitted.size, radius)
    base.paste(fitted, (px, py), mask)


def compose_horizontal(frame_path: Path) -> Image.Image:
    frame = Image.open(frame_path).convert("RGB")
    tile = build_content_tile(frame, W, H)
    bg = draw_header_gradient(tile)
    draw = ImageDraw.Draw(bg)
    draw_brand_header(draw, 12)
    return bg


def compose_vertical_clip(frame_path: Path) -> Image.Image:
    frame = Image.open(frame_path).convert("RGB")
    if is_reject_frame_from_image(frame):
        return compose_horizontal(frame_path)
    fw, fh = frame.size
    if fh >= fw * 0.95:
        tile = ImageOps.fit(frame, (W, H), method=Image.Resampling.LANCZOS, centering=(0.5, 0.5))
        bg = draw_header_gradient(tile)
        draw = ImageDraw.Draw(bg)
        draw_brand_header(draw, 12)
        return bg
    return compose_horizontal(frame_path)


def is_reject_frame_from_image(frame: Image.Image) -> bool:
    tmp = WORK / "_tmp_reject.jpg"
    tmp.parent.mkdir(parents=True, exist_ok=True)
    frame.save(tmp, "JPEG", quality=90)
    return is_reject_frame(tmp)


def uses_youtube_stills(item: dict) -> bool:
    yid = item.get("youtube_id")
    if not yid:
        return False
    rid = item.get("id", "")
    if rid in VK_VIDEO_MAP or rid in VK_CLIP_OVERRIDE:
        return False
    if item.get("rutube_id"):
        return False
    return True


def pick_frame_from_cached_video(video: Path, item_dir: Path) -> tuple[Path | None, str]:
    if not video.is_file() or video.stat().st_size < 5000:
        return None, ""
    chosen = pick_frame_from_video(video, item_dir)
    if chosen and not is_reject_frame(chosen):
        return chosen, "video"
    return None, "video-no-good-frame"


def pick_frame_for_item(item: dict, item_dir: Path, url: str | None) -> tuple[Path | None, str]:
    video = item_dir / "video.mp4"
    yid = youtube_id_for_item(item)

    def try_stills(tag: str) -> tuple[Path | None, str]:
        if not yid:
            return None, ""
        stills = download_youtube_stills(yid, item_dir / "yt_stills")
        chosen = pick_best_frame(stills, youtube_still=True)
        if chosen:
            return chosen, tag
        return None, "youtube-stills-unusable"

    if uses_youtube_stills(item):
        got = try_stills("yt-stills")
        if got[0]:
            return got
        return None, got[1] or "youtube-stills-unusable"

    chosen, src = pick_frame_from_cached_video(video, item_dir)
    if chosen:
        return chosen, src + "-cache"

    if url and download_video(url, video):
        chosen, src = pick_frame_from_cached_video(video, item_dir)
        if chosen:
            return chosen, src
        got = try_stills("yt-stills-after-bad-video")
        if got[0]:
            return got
        return None, src or "video-no-good-frame"

    chosen, src = pick_frame_from_cached_video(video, item_dir)
    if chosen:
        return chosen, src + "-cache"

    got = try_stills("yt-stills-fallback")
    if got[0]:
        return got
    if url:
        return None, "download-failed"
    return None, "no-media"


def save_pair(img: Image.Image, webp: Path, jpg: Path) -> None:
    img.save(jpg, "JPEG", quality=86, optimize=True)
    img.save(webp, "WEBP", quality=84, method=6)


def write_failures_report(failures: list[dict[str, str]]) -> None:
    out_dir = Path("/opt/cursor/artifacts/reviews-vk-covers-v6")
    out_dir.mkdir(parents=True, exist_ok=True)
    md_path = out_dir / "cover-failures.md"
    lines = ["# Обложки: не удалось собрать\n", ""]
    if not failures:
        lines.append("Все 25 обложек собраны.\n")
    else:
        for row in failures:
            lines.append("- **%s** (%s): %s\n" % (row.get("id"), row.get("author", ""), row.get("reason", "")))
    md_path.write_text("".join(lines), encoding="utf-8")


def main() -> int:
    reviews = json.loads(REVIEWS_JSON.read_text(encoding="utf-8"))
    failures: list[dict[str, str]] = []
    COVERS_DIR.mkdir(parents=True, exist_ok=True)
    if os.environ.get("LIREATE_COVERS_KEEP_WORK") != "1" and WORK.exists():
        shutil.rmtree(WORK)
    WORK.mkdir(parents=True, exist_ok=True)
    only = os.environ.get("LIREATE_COVERS_ONLY", "").strip()
    only_set = {s.strip() for s in only.split(",") if s.strip()}

    for item in reviews.get("items", []):
        rid = item.get("id", "")
        if only_set and rid not in only_set:
            continue
        author = item.get("author", "Клиент")
        url = media_url(item)
        if not url:
            print("skip no url", rid)
            continue

        is_native_clip = rid in VK_CLIP_OVERRIDE
        webp = COVERS_DIR / ("%s.webp" % rid)
        force_clip = rid in VK_CLIP_OVERRIDE and (
            os.environ.get("LIREATE_COVERS_FORCE_CLIPS") == "1"
            or rid in {s.strip() for s in os.environ.get("LIREATE_COVERS_FORCE_CLIP_IDS", "").split(",") if s.strip()}
        )
        force_all = os.environ.get("LIREATE_COVERS_FORCE_ALL") == "1"
        if is_native_clip and webp.is_file() and not force_clip and not force_all:
            print("skip native clip", rid)
            continue

        item_dir = WORK / rid
        item_dir.mkdir(parents=True, exist_ok=True)
        frame_path, src = pick_frame_for_item(item, item_dir, url)

        still_src = src.startswith("yt-stills")
        bad = frame_path is None or (
            is_reject_youtube_still(frame_path) if still_src else is_reject_frame(frame_path)
        )
        if bad:
            failures.append({"id": rid, "author": author, "reason": src if frame_path else "no-frame"})
            print("fail", rid, src)
            continue

        shutil.copy2(frame_path, item_dir / "chosen.jpg")

        if is_native_clip:
            out = compose_vertical_clip(frame_path)
            mode = "clip"
        else:
            out = compose_horizontal(frame_path)
            mode = "tpl"

        jpg = COVERS_DIR / ("%s.jpg" % rid)
        save_pair(out, webp, jpg)
        item["poster_url"] = "%s/%s.webp" % (PUBLIC_PREFIX, rid)
        item["poster_url_jpg"] = "%s/%s.jpg" % (PUBLIC_PREFIX, rid)
        print("ok", rid, mode, src)

    write_failures_report(failures)
    reviews["updated"] = datetime.now(timezone.utc).strftime("%Y-%m-%d")
    reviews["notes"] = (
        "Видеоотзывы: VK (video_ext), Rutube (play/embed) при точном совпадении на канале Лирейт; "
        "обложки 720×1280 (шаблон LIREATE + contain-кадр). YouTube — если нет пары VK/Rutube."
    )
    REVIEWS_JSON.write_text(json.dumps(reviews, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
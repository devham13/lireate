#!/usr/bin/env python3
"""Обновить hash в embed_url VK (video_ext.php) через al_video.php."""
from __future__ import print_function

import json
import re
import ssl
import urllib.request
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
MAP = ROOT / "hosting-snapshots/lireate-com/data/review-platform-map.json"
CTX = ssl.create_default_context()


def fetch_mv(watch_url):
    m = re.search(r"video(-?\d+)_(\d+)", watch_url or "")
    if not m:
        return None
    vk_raw = "%s_%s" % (m.group(1), m.group(2))
    url = "https://vk.com/al_video.php?act=video_box&al=1&video=%s" % vk_raw
    req = urllib.request.Request(
        url,
        headers={
            "User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0.0.0",
            "X-Requested-With": "XMLHttpRequest",
        },
    )
    raw = urllib.request.urlopen(req, context=CTX, timeout=30).read().decode("utf-8", "replace")
    data = json.loads(raw)
    block = data["payload"][1]
    if isinstance(block, list) and len(block) > 3 and isinstance(block[3], dict):
        return block[3].get("mvData")
    return None


def main():
    mp = json.loads(MAP.read_text(encoding="utf-8"))
    n = 0
    for entry in mp.get("by_youtube_id", {}).values():
        if entry.get("platform") != "vk":
            continue
        watch = entry.get("watch_url") or ""
        mv = fetch_mv(watch)
        if not mv or not mv.get("hash"):
            print("skip_no_hash", entry.get("company"))
            continue
        embed = "https://vk.com/video_ext.php?oid=%s&id=%s&hash=%s&hd=2" % (
            mv["oid"],
            mv["vid"],
            mv["hash"],
        )
        entry["embed_url"] = embed
        entry["vk_short_video"] = bool(mv.get("shortVideo"))
        n += 1
    MAP.write_text(json.dumps(mp, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
    print("updated", n)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
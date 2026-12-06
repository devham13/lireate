#!/usr/bin/env python3
"""Собрать review-platform-map.json для lireate.com из reviews-export и _shared/reviews.json."""
from __future__ import print_function

import json
import re
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
EXPORT = ROOT / "hosting-snapshots/lireate-com/data/reviews-export.json"
SHARED = ROOT / "pages/services/_shared/reviews.json"
OUT = ROOT / "hosting-snapshots/lireate-com/data/review-platform-map.json"


def main():
    rows = json.loads(EXPORT.read_text(encoding="utf-8"))
    shared = json.loads(SHARED.read_text(encoding="utf-8"))
    by_yt = {}
    for item in shared.get("items", []):
        iid = item.get("id") or ""
        if iid.startswith("video-"):
            by_yt[iid[6:]] = item

    mapping = {}
    missing = []
    for row in rows:
        url = row.get("videoUrl") or ""
        m = re.search(r"/embed/([A-Za-z0-9_-]+)", url)
        if not m:
            continue
        ytid = m.group(1)
        item = by_yt.get(ytid)
        entry = {
            "youtube_id": ytid,
            "company": row.get("company"),
            "city": row.get("city"),
        }
        if not item:
            entry["platform"] = "youtube"
            entry["embed_url"] = url
            entry["watch_url"] = url.replace("/embed/", "/watch?v=").replace("youtube.com", "www.youtube.com")
            missing.append({"youtube_id": ytid, "reason": "no entry in reviews.json", "label": row.get("company") or row.get("city")})
        elif item.get("vk_video_id") or item.get("source_label") == "ВКонтакте":
            entry["platform"] = "vk"
            entry["embed_url"] = item.get("embed_url") or item.get("watch_url")
            entry["watch_url"] = item.get("watch_url") or item.get("source_url")
        elif item.get("rutube_id"):
            entry["platform"] = "rutube"
            entry["embed_url"] = item.get("embed_url") or ""
            entry["watch_url"] = item.get("watch_url") or item.get("source_url")
        elif item.get("youtube_id"):
            entry["platform"] = "youtube"
            entry["embed_url"] = item.get("embed_url") or url
            entry["watch_url"] = item.get("watch_url") or url
            missing.append({"youtube_id": ytid, "reason": "only YouTube in reviews.json", "label": row.get("company") or row.get("city")})
        else:
            entry["platform"] = "youtube"
            entry["embed_url"] = url
            missing.append({"youtube_id": ytid, "reason": "unknown", "label": row.get("company") or row.get("city")})
        mapping[ytid] = entry

    OUT.write_text(
        json.dumps({"updated": "auto", "by_youtube_id": mapping, "missing_vk_rutube": missing}, ensure_ascii=False, indent=2),
        encoding="utf-8",
    )
    print("mapped", len(mapping), "missing_youtube_only", len(missing))
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
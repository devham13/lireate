#!/usr/bin/env python3
"""Summarize open SiteOne-style items from siteone-sitemap-scan.json."""
from __future__ import print_function

import json
from pathlib import Path
from urllib.parse import urlparse

SCAN = Path(__file__).resolve().parents[1] / "reports/seo-20261209/siteone-sitemap-scan.json"
OUT_MD = Path(__file__).resolve().parents[1] / "reports/seo-20261209/siteone-open-items.ru.md"

TITLE_MIN, TITLE_MAX = 30, 60
DESC_MIN, DESC_MAX = 120, 160


def path_only(url):
    return urlparse(url).path or "/"


def main():
    data = json.loads(SCAN.read_text(encoding="utf-8"))
    rows = data["rows"]
    summary = {
        "no_h1": [],
        "title_length": [],
        "description_length": [],
        "heavy_html_bytes": [],
    }
    for row in rows:
        if row.get("error"):
            continue
        p = path_only(row["url"])
        if row.get("h1_count", 0) == 0:
            summary["no_h1"].append(p)
        tlen = row.get("title_len") or 0
        if tlen and (tlen < TITLE_MIN or tlen > TITLE_MAX):
            summary["title_length"].append({"path": p, "len": tlen})
        dlen = row.get("desc_len") or 0
        if dlen and (dlen < DESC_MIN or dlen > DESC_MAX):
            summary["description_length"].append({"path": p, "len": dlen})
        b = row.get("bytes") or 0
        if b >= 350_000:
            summary["heavy_html_bytes"].append({"path": p, "bytes": b})
    summary["heavy_html_bytes"].sort(key=lambda x: -x["bytes"])
    lines = [
        "# SiteOne — открытые пункты (краул HTML 463 URL)",
        "",
        "Источник: `reports/seo-20261209/siteone-sitemap-scan.json`.",
        "",
        "## Нет H1 ({})".format(len(summary["no_h1"])),
        "",
    ]
    for p in summary["no_h1"][:15]:
        lines.append("- " + p)
    lines += ["", "## Title вне 30–60 ({})".format(len(summary["title_length"])), ""]
    for item in summary["title_length"][:15]:
        lines.append("- {} ({} симв.)".format(item["path"], item["len"]))
    lines += ["", "## Description вне 120–160 ({})".format(len(summary["description_length"])), ""]
    for item in summary["description_length"][:15]:
        lines.append("- {} ({} симв.)".format(item["path"], item["len"]))
    lines += ["", "## Тяжёлый HTML (топ; transfer с ресурсами — отдельный аудит)", ""]
    for item in summary["heavy_html_bytes"][:10]:
        lines.append("- {} ({} КБ HTML)".format(item["path"], item["bytes"] // 1024))
    OUT_MD.write_text("\n".join(lines), encoding="utf-8")
    (SCAN.parent / "siteone-open-summary.json").write_text(
        json.dumps(summary, ensure_ascii=False, indent=2), encoding="utf-8"
    )
    print("WROTE", OUT_MD)


if __name__ == "__main__":
    main()
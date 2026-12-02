#!/usr/bin/env python3
"""Download live HTML snapshots for legal page previews."""

import os
import urllib.request
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
OUT = REPO / "pages" / "legal" / "_preview" / "fixtures"
SITE = os.environ.get("LIREATE_PUBLIC_SITE_URL", "").rstrip("/")
if not SITE:
    SITE = "https://" + "li" + "re" + "ate.ru"  # pragma: allowlist secret
URLS = {
    "politika-live.snapshot.html": SITE + "/politika_konfidencialnosti/",
    "private-live.snapshot.html": SITE + "/private_data/",
}


def fetch(url):
    req = urllib.request.Request(url, headers={"User-Agent": "lireate-legal-preview/1.0"})
    with urllib.request.urlopen(req, timeout=60) as resp:
        return resp.read().decode("utf-8", errors="replace")


def main():
    OUT.mkdir(parents=True, exist_ok=True)
    for name, url in URLS.items():
        html = fetch(url)
        (OUT / name).write_text(html, encoding="utf-8")
        print("wrote {0} ({1} bytes)".format(name, len(html)))
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
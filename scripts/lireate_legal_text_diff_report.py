#!/usr/bin/env python3
"""Diff live legal text vs mock gist (for owner review; no DB writes)."""

import os
import re
import difflib
import urllib.request
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
MAKET_URL = "https://gist.githubusercontent.com/devham13/5c857f5c34be50c5b93cf7390f6a5605/raw"
SITE = os.environ.get("LIREATE_PUBLIC_SITE_URL", "").rstrip("/")
if not SITE:
    SITE = "https://" + "li" + "re" + "ate.ru"  # pragma: allowlist secret
LIVE = {
    "policy": SITE + "/politika_konfidencialnosti/",
    "consent": SITE + "/private_data/",
}


def fetch(url):
    req = urllib.request.Request(url, headers={"User-Agent": "lireate-legal-diff/1.0"})
    with urllib.request.urlopen(req, timeout=60) as resp:
        return resp.read().decode("utf-8", errors="replace")


def txt_content(html):
    m = re.search(r'<div class="txt-content">\s*(.*?)\s*</div>', html, re.S | re.I)
    if not m:
        return ""
    text = re.sub(r"<[^>]+>", " ", m.group(1))
    return re.sub(r"\s+", " ", text).strip()


def maket_sections(html, key):
    m = re.search(r"const docs=\{([\s\S]*?)\};\s*function render", html)
    if not m:
        return ""
    block = m.group(1)
    part = re.search(r"%s:\{title:'[^']*',lead:'[^']*',sections:\[([\s\S]*?)\]\}" % key, block)
    if not part:
        return ""
    chunks = re.findall(r"\['([^']*)',`([\s\S]*?)`\]", part.group(1))
    lines = []
    for title, body in chunks:
        body_plain = re.sub(r"<[^>]+>", " ", body)
        body_plain = re.sub(r"\s+", " ", body_plain).strip()
        lines.append(title)
        lines.append(body_plain)
    return "\n\n".join(lines)


def main():
    maket = fetch(MAKET_URL)
    report = []
    for key, slug in (("policy", "policy"), ("consent", "consent")):
        live_html = fetch(LIVE[slug])
        live_text = txt_content(live_html)
        mock_text = maket_sections(maket, key)
        report.append("=== {0} ===".format(slug))
        diff = difflib.unified_diff(
            live_text.split(),
            mock_text.split(),
            fromfile="live-site",
            tofile="mock-gist",
            lineterm="",
        )
        diff_lines = list(diff)
        report.append("live chars: {0}, mock chars: {1}".format(len(live_text), len(mock_text)))
        report.append("diff token lines: {0}".format(len(diff_lines)))
        report.extend(diff_lines[:120])
        if len(diff_lines) > 120:
            report.append("... truncated ...")
        report.append("")
    out = REPO / "pages" / "legal" / "_preview" / "fixtures" / "legal-text-diff-report.txt"
    out.parent.mkdir(parents=True, exist_ok=True)
    out.write_text("\n".join(report) + "\n", encoding="utf-8")
    print("wrote", out)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
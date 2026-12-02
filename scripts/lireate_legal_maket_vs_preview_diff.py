#!/usr/bin/env python3
"""1:1 plain-text: lireate_legal_render_maket_document vs HTML превью (docbody)."""

import re
import subprocess
import sys
import urllib.request
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
LIB = REPO / "pages" / "legal" / "_shared" / "lireate-legal-lib.php"
PREVIEW = {
    "policy": "http://127.0.0.1:8893/legal_preview/live-cms-shell-politika.php",
    "consent": "http://127.0.0.1:8893/legal_preview/live-cms-shell-private.php",
}


def plain(html: str) -> str:
    html = re.sub(r"<br\s*/?>", "\n", html, flags=re.I)
    text = re.sub(r"<[^>]+>", " ", html)
    text = re.sub(r"\s+", " ", text)
    return text.strip()


def php_render_plain(slug: str) -> str:
    runner = REPO / "scripts" / "_lireate_legal_render_slug.php"
    runner.write_text(
        "<?php\n"
        "require_once " + repr(str(LIB)) + ";\n"
        "$slug = isset($argv[1]) ? $argv[1] : '';\n"
        "echo lireate_legal_render_maket_document($slug);\n",
        encoding="utf-8",
    )
    proc = subprocess.run(
        ["php", str(runner), slug],
        stdout=subprocess.PIPE,
        stderr=subprocess.PIPE,
        cwd=str(REPO),
    )
    if proc.returncode != 0:
        raise RuntimeError(proc.stderr.decode("utf-8", errors="replace"))
    return plain(proc.stdout.decode("utf-8", errors="replace"))


def preview_docbody_plain(url: str) -> str:
    req = urllib.request.Request(url, headers={"User-Agent": "lireate-legal-diff/1.0"})
    with urllib.request.urlopen(req, timeout=60) as resp:
        html = resp.read().decode("utf-8", errors="replace")
    m = re.search(
        r'<div class="lireate-legal-docbody">\s*(.*?)\s*</div>\s*<section class="lireate-legal-contact"',
        html,
        re.S | re.I,
    )
    if not m:
        raise RuntimeError("docbody not found in preview")
    return plain(m.group(1))


def main():
    pairs = (
        ("politika_konfidencialnosti", "policy", PREVIEW["policy"]),
        ("private_data", "consent", PREVIEW["consent"]),
    )
    ok = True
    report = []
    for slug, label, url in pairs:
        try:
            a = php_render_plain(slug)
            b = preview_docbody_plain(url)
        except Exception as exc:
            ok = False
            report.append(f"=== {label} === FAIL: {exc}")
            continue
        if a == b:
            report.append(f"=== {label} === OK: макет 1:1 с превью ({len(a)} chars)")
        else:
            ok = False
            report.append(f"=== {label} === FAIL ({len(a)} vs {len(b)} chars)")
    out = REPO / "pages" / "legal" / "_preview" / "fixtures" / "legal-maket-vs-preview-diff.txt"
    out.write_text("\n".join(report) + "\n", encoding="utf-8")
    print("wrote", out)
    for line in report:
        print(line)
    return 0 if ok else 2


if __name__ == "__main__":
    sys.exit(main())
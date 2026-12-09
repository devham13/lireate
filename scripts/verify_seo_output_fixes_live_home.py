#!/usr/bin/env python3
"""Verify live home HTML after apply_output_fixes: policy hrefs + findtz/reg."""
from __future__ import print_function

import os
import re
import sys
from urllib.request import Request, urlopen

sys.path.insert(0, os.path.dirname(__file__))
from lireate_seo_output_fixes_lib import apply_output_fixes  # noqa: E402

SLASHLESS_PATTERNS = (
    (r'href="https?://[^"/]+/findtz"', "absolute findtz without slash"),
    (r"href='https?://[^'/]+/findtz'", "absolute findtz without slash (single quote)"),
    (r'href="/findtz"', "relative findtz without slash"),
    (r"href='/findtz'", "relative findtz without slash (single quote)"),
    (
        r'href="https?://[^"/]+/registraciya_tovarnogo_znaka"',
        "absolute registraciya without slash",
    ),
    (
        r'href="https?://[^"/]+/politika_konfidencialnosti"',
        "absolute politika without slash",
    ),
    (r'href="/politika_konfidencialnosti"', "relative politika without slash"),
    (r"href='/politika_konfidencialnosti'", "relative politika without slash (single quote)"),
    (r'href="https?://[^"/]+/private_data"', "absolute private_data without slash"),
    (r'href="/private_data"', "relative private_data without slash"),
    (r"href='/private_data'", "relative private_data without slash (single quote)"),
)

# Точное совпадение href; с query/якорем — не трогаем (для отчёта).
QUERY_ANCHOR_RE = re.compile(
    r'href=(["\'])/(politika_konfidencialnosti|private_data)([?#])',
    re.IGNORECASE,
)


def main():
    host = os.environ.get("PUBLIC_SITE_HOST") or os.environ.get("LIREATE_PUBLIC_SITE_HOST")
    if not host:
        print("SKIP: no PUBLIC_SITE_HOST")
        return 0
    host = host.replace("https://", "").replace("http://", "").split("/")[0]
    url = "https://{0}/".format(host)
    req = Request(url, headers={"User-Agent": "LIREATE-SEO-Verify/2"})
    html = urlopen(req, timeout=60).read().decode("utf-8", errors="replace")
    out = apply_output_fixes(html)
    bad = []
    for pat, label in SLASHLESS_PATTERNS:
        if re.search(pat, out):
            bad.append(label)
    if bad:
        print("FAIL:", ", ".join(bad))
        return 1
    qa = QUERY_ANCHOR_RE.findall(out)
    if qa:
        print(
            "NOTE: politika/private_data href with query/anchor left unchanged (by design):",
            len(qa),
        )
    else:
        print("NOTE: no politika/private_data href with ? or # on filtered home")
    print("OK: no slashless findtz/registraciya/politika/private_data href in filtered live home")
    return 0


if __name__ == "__main__":
    sys.exit(main() or 0)
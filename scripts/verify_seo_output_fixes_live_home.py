#!/usr/bin/env python3
"""Verify live home HTML has no slashless findtz/reg href after apply_output_fixes."""
from __future__ import print_function

import os
import re
import sys
from urllib.request import Request, urlopen

sys.path.insert(0, os.path.dirname(__file__))
from lireate_seo_output_fixes_lib import apply_output_fixes  # noqa: E402


def main():
    host = os.environ.get("LIREATE_PUBLIC_SITE_HOST") or os.environ.get("PUBLIC_SITE_HOST")
    if not host:
        print("SKIP: no PUBLIC_SITE_HOST")
        return 0
    host = host.replace("https://", "").replace("http://", "")
    url = "https://{0}/".format(host)
    req = Request(url, headers={"User-Agent": "LIREATE-SEO-Verify/1"})
    html = urlopen(req, timeout=60).read().decode("utf-8", errors="replace")
    out = apply_output_fixes(html)
    bad = []
    if re.search(r'href="https?://[^"/]+/findtz"', out):
        bad.append("absolute findtz without slash")
    if re.search(r'href="/findtz"', out):
        bad.append("relative findtz without slash")
    if re.search(r'href="https?://[^"/]+/registraciya_tovarnogo_znaka"', out):
        bad.append("absolute registraciya without slash")
    if bad:
        print("FAIL:", ", ".join(bad))
        return 1
    print("OK: no slashless findtz/registraciya href in filtered live home")
    return 0


if __name__ == "__main__":
    sys.exit(main() or 0)
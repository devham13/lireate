#!/usr/bin/env python3
"""Marker counts on live home HTML before/after apply_output_fixes."""
from __future__ import print_function

import json
import os
import re
import sys
import time
from urllib.request import Request, urlopen

sys.path.insert(0, os.path.dirname(__file__))
from lireate_seo_output_fixes_lib import apply_output_fixes  # noqa: E402

HOST_PLACEHOLDER = "HOST"

# href на главной, дающие 301 без правки (проверено curl 09.12.2026)
HREF_301_PATTERNS = (
    r'href="https?://[^"/]+/neskolko_obektov_i_publikatsiy_kak_proveryat_raschet_trebovaniy"',
    r"href='https?://[^'/]+/neskolko_obektov_i_publikatsiy_kak_proveryat_raschet_trebovaniy'",
    r'href="https?://[^"/]+/kompensatsiya_za_narushenie_prav_chto_proverit_po_deystvuyushchey_redaktsii_zakona"',
    r"href='https?://[^'/]+/kompensatsiya_za_narushenie_prav_chto_proverit_po_deystvuyushchey_redaktsii_zakona'",
    r'href="https?://[^"/]+/pretenziya_zhaloba_platforme_ili_isk_kakoy_put_vybrat"',
    r"href='https?://[^'/]+/pretenziya_zhaloba_platforme_ili_isk_kakoy_put_vybrat'",
    r'href="https?://[^"/]+/news/"',
    r"href='https?://[^'/]+/news/'",
)


def fetch_home():
    host = os.environ.get("PUBLIC_SITE_HOST") or os.environ.get("LIREATE_PUBLIC_SITE_HOST")
    if not host:
        return None
    host = host.replace("https://", "").replace("http://", "").split("/")[0]
    url = "https://{0}/?_={1}".format(host, time.time())
    req = Request(url, headers={"Cache-Control": "no-cache", "User-Agent": "LIREATE-Home-Markers/1"})
    return urlopen(req, timeout=90).read().decode("utf-8", errors="replace")


def markers(html):
    m = {
        "bytes": len(html.encode("utf-8")),
        "team_card": len(re.findall(r'class="team-card"', html)),
        "expert_card": "expert-card" in html,
        "expert_photo": "expert-photo" in html,
        "loading_lazy_team": len(
            re.findall(r'<article class="team-card"[\s\S]*?<img[^>]*loading="lazy"', html)
        ),
        "aria_blog_more": len(
            re.findall(r'lireate-home-blog-card-more[^>]*aria-label=', html)
        ),
        "link_arrow_no_aria": sum(
            1
            for match in re.finditer(r'<a class="link-arrow"([^>]*)>', html)
            if "aria-label" not in match.group(1)
        ),
        "faq_page_ld": "FAQPage" in html,
        "howto_ld": '"@type":"HowTo"' in html or '"@type": "HowTo"' in html,
        "lead_mail_defer": bool(
            re.search(
                r'<script[^>]*defer[^>]*lireate-lead-mail\.js',
                html,
                re.I,
            )
        ),
        "href_301_remaining": [],
    }
    for pat in HREF_301_PATTERNS:
        if re.search(pat, html):
            m["href_301_remaining"].append(pat)
    return m


def main():
    raw = fetch_home()
    if raw is None:
        print("SKIP: no PUBLIC_SITE_HOST")
        return 0
    fixed = apply_output_fixes(raw)
    report = {
        "checked_at": time.strftime("%Y-%m-%dT%H:%M:%SZ", time.gmtime()),
        "before": markers(raw),
        "after": markers(fixed),
        "curl_note": "Slugs without slash -> 301; with slash -> 200; /news 200, /news/ -> 301",
    }
    out = os.path.join(
        os.path.dirname(__file__),
        "..",
        "reports",
        "seo-20261209",
        "home-filter-markers.json",
    )
    out = os.path.normpath(out)
    os.makedirs(os.path.dirname(out), exist_ok=True)
    with open(out, "w", encoding="utf-8") as fh:
        json.dump(report, fh, indent=2, ensure_ascii=False)
    print(json.dumps(report, indent=2, ensure_ascii=False))
    if report["after"]["href_301_remaining"]:
        print("FAIL: 301 href remain after filter", report["after"]["href_301_remaining"])
        return 1
    if report["after"]["team_card"] < 15:
        print("WARN: team-card count after", report["after"]["team_card"])
    return 0


if __name__ == "__main__":
    sys.exit(main() or 0)
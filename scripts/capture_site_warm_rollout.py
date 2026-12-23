#!/usr/bin/env python3
# pragma: allowlist secret
"""Before/after screenshots: live vs +injected site-warm CSS (no POST mail.php)."""

from __future__ import annotations

import json
import os
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

REPO = Path(__file__).resolve().parents[1]
OUT = Path(os.environ.get("LIREATE_CAPTURE_OUT", "/opt/cursor/artifacts"))
FONT_CSS = REPO / "template/css/lireate-home-font-v1.css"
SITE_WARM = REPO / "template/css/lireate-site-warm-v1.css"
EXCLUDE_PATHS = (
    "/zapatentovat_nazvanie/",
    "/avtorskie_prava/",
)

PAGES = (
    ("team", "/team/"),
    ("contacts", "/contacts/"),
    ("o_kompanii", "/o_kompanii/"),
    ("news", "/news/"),
    (
        "blog_article",
        "/patentnaya_ekspertiza_v_sude_voprosy_i_materialy/",
    ),
    ("reg_tz", "/registraciya_tovarnogo_znaka/"),
    ("reg_evm", "/registraciya_programm_evm/"),
    ("vozrazhenie", "/vozrazhenie_protiv_registracii_tovarnogo_znaka/"),
    ("nsp_control", "/zapatentovat_nazvanie/"),
    ("avtorskie_prava_control", "/avtorskie_prava/"),
)


def _live_url() -> str:
    explicit = os.environ.get("LIREATE_PUBLIC_SITE_URL", "").strip().rstrip("/")
    if explicit:
        return explicit
    return ""


def _block_forms(route):
    if route.request.method == "POST" and "mail.php" in route.request.url:
        return route.abort()
    return route.continue_()


def _inject(page, origin: str):
    font = FONT_CSS.read_text(encoding="utf-8").replace(
        "url('/template/", "url('{0}/template/".format(origin)
    )
    warm = SITE_WARM.read_text(encoding="utf-8")
    page.add_style_tag(content=font + "\n" + warm)
    page.evaluate(
        "document.body && document.body.classList.add('lireate-site-warm-v1','lireate-theme-light-v4')"
    )


HSCROLL_JS = """
() => {
  const sw = Math.max(document.documentElement.scrollWidth, document.body.scrollWidth);
  const cw = document.documentElement.clientWidth;
  return { scrollWidth: sw, clientWidth: cw, ok: sw <= cw + 1 };
}
"""


def capture(browser, report: dict):
    live = _live_url()
    if not live:
        raise SystemExit("Set LIREATE_PUBLIC_SITE_URL for capture")
    report["liveUrl"] = live
    hscroll = {}
    skip_warm_tags = {"nsp_control", "avtorskie_prava_control"}
    for tag, path in PAGES:
        modes = ((False, "site-warm-before"),)
        if tag not in skip_warm_tags:
            modes = modes + ((True, "site-warm-after"),)
        for warm, prefix in modes:
            for vp_name, width in (("1440", 1440), ("390", 390)):
                height = 900 if width > 400 else 844
                page = browser.new_page(viewport={"width": width, "height": height})
                page.route("**/*", _block_forms)
                page.goto(live + path, wait_until="domcontentloaded", timeout=120000)
                page.wait_for_timeout(2200)
                if warm:
                    _inject(page, live)
                    page.wait_for_timeout(700)
                fname = "{0}-{1}-{2}.png".format(prefix, tag, vp_name)
                page.screenshot(path=str(OUT / fname), full_page=False)
                if warm and vp_name == "390" and tag == "team":
                    hscroll["team390"] = page.evaluate(HSCROLL_JS)
                page.close()
        report.setdefault("paths", []).append(path)

    report["horizontalOverflowTeam390"] = hscroll.get("team390")
    if hscroll.get("team390") and not hscroll["team390"].get("ok"):
        report["errors"] = ["horizontal overflow on /team/ @390"]


def main():
    OUT.mkdir(parents=True, exist_ok=True)
    report = {}
    with sync_playwright() as p:
        browser = p.chromium.launch(args=["--no-sandbox"])
        capture(browser, report)
        browser.close()
    out = OUT / "site-warm-rollout-capture.json"
    out.write_text(json.dumps(report, ensure_ascii=False, indent=2), encoding="utf-8")
    print("saved", OUT)
    print("report", out)
    if report.get("errors"):
        for e in report["errors"]:
            print("FAIL", e, file=sys.stderr)
        sys.exit(1)


if __name__ == "__main__":
    main()
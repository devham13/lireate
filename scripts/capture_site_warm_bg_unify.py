#!/usr/bin/env python3
# pragma: allowlist secret
"""Before/after screenshots: milk bg unify (warm + bg-unify CSS injected on live)."""

from __future__ import annotations

import json
import os
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

REPO = Path(__file__).resolve().parents[1]
DEFAULT_OUT = "/opt/cursor/artifacts/site-warm-bg-unify"
OUT = Path(os.environ.get("LIREATE_CAPTURE_OUT", DEFAULT_OUT))
FONT_CSS = REPO / "template/css/lireate-home-font-v1.css"
SITE_WARM = REPO / "template/css/lireate-site-warm-v1.css"
BG_UNIFY = REPO / "template/css/lireate-site-warm-v1-bg-unify.css"

PAGES = (
    ("reg-tz", "/registraciya_tovarnogo_znaka/"),
    ("avtorskie-prava", "/avtorskie_prava/"),
    ("reg-evm", "/registraciya_programm_evm/"),
    ("team", "/team/"),
    ("contacts", "/contacts/"),
    ("news", "/news/"),
    ("home", "/"),
)

SECTION_SCROLLS = (
    ("reg-tz-included", "/registraciya_tovarnogo_znaka/", "#included"),
    ("reg-tz-pricing", "/registraciya_tovarnogo_znaka/", "#pricing-brief"),
    ("reg-tz-faq", "/registraciya_tovarnogo_znaka/", "#faq"),
    ("reg-tz-related", "/registraciya_tovarnogo_znaka/", "#related"),
)

REG_FULL_V2 = ("/registraciya_tovarnogo_znaka/",)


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
    bg = BG_UNIFY.read_text(encoding="utf-8")
    page.add_style_tag(content=font + "\n" + warm + "\n" + bg)
    page.evaluate(
        "document.body && document.body.classList.add('lireate-site-warm-v1','lireate-theme-light-v4')"
    )


def _close_sidebar(page):
    page.evaluate(
        """
        () => {
          const sb = document.getElementById('leftSideBar');
          if (sb && sb.classList.contains('is-open')) sb.classList.remove('is-open');
          document.body && document.body.classList.remove('lsv7-sidebar-open');
          const o = document.querySelector('.lsv7-sidebar-overlay');
          if (o) o.setAttribute('hidden', 'hidden');
        }
        """
    )


def capture(browser, report: dict):
    live = _live_url()
    if not live:
        raise SystemExit("Set LIREATE_PUBLIC_SITE_URL for capture")
    report["liveUrl"] = live
    report["outputDir"] = str(OUT)
    report["pageBackground"] = "#f8f6f2"
    report["files"] = []
    OUT.mkdir(parents=True, exist_ok=True)

    for tag, path in PAGES:
        for phase, inject in (("before", False), ("after", True)):
            for vp_name, width in (("1440", 1440), ("390", 390)):
                height = 900 if width > 400 else 844
                page = browser.new_page(viewport={"width": width, "height": height})
                page.route("**/*", _block_forms)
                page.goto(live + path, wait_until="domcontentloaded", timeout=120000)
                page.wait_for_timeout(2200)
                _close_sidebar(page)
                page.evaluate("window.scrollTo(0, 0)")
                page.wait_for_timeout(400)
                if inject:
                    _inject(page, live)
                    page.wait_for_timeout(700)
                    _close_sidebar(page)
                fname = "{0}-{1}-{2}.png".format(tag, phase, vp_name)
                out = OUT / fname
                page.screenshot(path=str(out), full_page=False)
                report["files"].append(str(out))
                page.close()

    for path in REG_FULL_V2:
        for vp_name, width in (("1440", 1440), ("390", 390)):
            height = 900 if width > 400 else 844
            page = browser.new_page(viewport={"width": width, "height": height})
            page.route("**/*", _block_forms)
            page.goto(live + path, wait_until="domcontentloaded", timeout=120000)
            page.wait_for_timeout(2500)
            _inject(page, live)
            page.wait_for_timeout(800)
            _close_sidebar(page)
            page.evaluate("window.scrollTo(0, 0)")
            page.wait_for_timeout(300)
            fname = "reg-tz-full-after-v2-{0}.png".format(vp_name)
            out = OUT / fname
            page.screenshot(path=str(out), full_page=True)
            report["files"].append(str(out))
            page.close()

    for tag, path, anchor in SECTION_SCROLLS:
        for vp_name, width in (("1440", 1440), ("390", 390)):
            height = 900 if width > 400 else 844
            page = browser.new_page(viewport={"width": width, "height": height})
            page.route("**/*", _block_forms)
            page.goto(live + path + anchor, wait_until="domcontentloaded", timeout=120000)
            page.wait_for_timeout(2000)
            _inject(page, live)
            page.wait_for_timeout(600)
            _close_sidebar(page)
            fname = "{0}-after-v2-{1}.png".format(tag, vp_name)
            out = OUT / fname
            page.locator(anchor).scroll_into_view_if_needed(timeout=15000)
            page.wait_for_timeout(400)
            page.screenshot(path=str(out), full_page=False)
            report["files"].append(str(out))
            page.close()

    (OUT / "report.json").write_text(
        json.dumps(report, ensure_ascii=False, indent=2), encoding="utf-8"
    )


def main():
    with sync_playwright() as p:
        browser = p.chromium.launch(args=["--no-sandbox"])
        report: dict = {"css": [str(SITE_WARM), str(BG_UNIFY)]}
        capture(browser, report)
        browser.close()
    print(json.dumps(report, ensure_ascii=False, indent=2))


if __name__ == "__main__":
    main()
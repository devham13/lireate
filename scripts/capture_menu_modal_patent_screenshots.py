#!/usr/bin/env python3
"""Capture fallback lead modal screenshots on /patentnye-zadachi/ (no form submit)."""
from __future__ import print_function

import os
import pathlib
import sys

REPO = pathlib.Path(__file__).resolve().parent.parent
JS = REPO / "template/js/lireate-sidebar-menu-modal.js"
OUT_DIR = pathlib.Path("/opt/cursor/artifacts/menu-modal-fix")


def main():
    try:
        from playwright.sync_api import sync_playwright
    except ImportError:
        print("playwright not installed", file=sys.stderr)
        return 1

    base = os.environ.get("LIREATE_PUBLIC_SITE_URL", "").strip().rstrip("/")
    if not base:
        print("LIREATE_PUBLIC_SITE_URL required", file=sys.stderr)
        return 2
    modal_js = JS.read_text(encoding="utf-8")
    OUT_DIR.mkdir(parents=True, exist_ok=True)

    def fulfill_modal(route):
        route.fulfill(
            status=200,
            content_type="application/javascript; charset=utf-8",
            body=modal_js,
        )

    with sync_playwright() as pw:
        browser = pw.chromium.launch(headless=True)
        for width, name in ((1440, "patentnye-zadachi-modal-1440.png"), (390, "patentnye-zadachi-modal-390.png")):
            ctx = browser.new_context(viewport={"width": width, "height": min(900, int(width * 0.8))})
            page = ctx.new_page()
            page.route("**/mail.php**", lambda route: route.abort())
            page.route("**/lireate-sidebar-menu-modal.js*", fulfill_modal)
            page.goto(base + "/patentnye-zadachi/", wait_until="networkidle", timeout=90000)
            sidebar = page.locator("#leftSideBar")
            if width < 768:
                mob = page.locator(".lsv7-mobile-toggle").first
                if mob.count():
                    mob.click()
            sidebar.locator(".js-lr-phone-toggle").click()
            page.wait_for_timeout(250)
            sidebar.locator("#lr-menu01-phone-panel .js-modal-form").click()
            page.wait_for_selector("#lr01-sidebar-lead-modal.is-open", timeout=10000)
            page.wait_for_timeout(300)
            page.screenshot(path=str(OUT_DIR / name), full_page=False)
            ctx.close()
        browser.close()
    print("OK", OUT_DIR)
    return 0


if __name__ == "__main__":
    sys.exit(main())
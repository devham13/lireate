#!/usr/bin/env python3
"""Capture fallback lead modal screenshots on /patentnye-zadachi/ (no form submit)."""
from __future__ import print_function

import os
import pathlib
import sys

REPO = pathlib.Path(__file__).resolve().parent.parent
JS = REPO / "template/js/lireate-sidebar-menu-modal.js"
CSS = REPO / "template/css/lireate-sidebar-menu-01.css"
OUT_DIR = pathlib.Path("/opt/cursor/artifacts/menu-modal-fix")

SHOTS = (
    (1440, 900, "patentnye-zadachi-modal-1440-v2.png"),
    (390, 844, "patentnye-zadachi-modal-390-v2.png"),
)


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
    menu_css = CSS.read_text(encoding="utf-8")
    OUT_DIR.mkdir(parents=True, exist_ok=True)

    def fulfill_modal(route):
        route.fulfill(
            status=200,
            content_type="application/javascript; charset=utf-8",
            body=modal_js,
        )

    def fulfill_menu_css(route):
        route.fulfill(
            status=200,
            content_type="text/css; charset=utf-8",
            body=menu_css,
        )

    with sync_playwright() as pw:
        browser = pw.chromium.launch(headless=True)
        for width, height, name in SHOTS:
            ctx = browser.new_context(viewport={"width": width, "height": height})
            page = ctx.new_page()
            page.route("**/mail.php**", lambda route: route.abort())
            page.route("**/lireate-sidebar-menu-modal.js*", fulfill_modal)
            page.route("**/lireate-sidebar-menu-01.css*", fulfill_menu_css)
            page.goto(base + "/patentnye-zadachi/", wait_until="load", timeout=90000)
            page.wait_for_selector("#lr01-sidebar-lead-modal", state="attached", timeout=30000)
            sidebar = page.locator("#leftSideBar")
            if width < 768:
                mob = page.locator(".lsv7-mobile-toggle").first
                if mob.count() and mob.is_visible():
                    mob.click()
                    page.wait_for_timeout(400)
            sidebar.locator(".js-lr-phone-toggle").click()
            page.wait_for_timeout(350)
            sidebar.locator("#lr-menu01-phone-panel .js-modal-form").click(force=True)
            page.wait_for_selector(
                "#lr01-sidebar-lead-modal.is-open", state="visible", timeout=15000
            )
            submit = page.locator(".lr01-sidebar-lead-modal__submit")
            dialog = page.locator(".lr01-sidebar-lead-modal__dialog")
            submit.scroll_into_view_if_needed(timeout=5000)
            box = submit.bounding_box()
            vp = page.viewport_size
            if not box or not vp or box["y"] + box["height"] > vp["height"]:
                dialog.evaluate("el => { el.scrollTop = el.scrollHeight; }")
                page.wait_for_timeout(200)
            if not submit.is_visible():
                raise RuntimeError("submit button not visible for " + name)
            page.screenshot(path=str(OUT_DIR / name), full_page=False)
            ctx.close()
        browser.close()
    print("OK", OUT_DIR)
    return 0


if __name__ == "__main__":
    sys.exit(main())
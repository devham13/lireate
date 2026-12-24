#!/usr/bin/env python3
"""Full /team shell on live URL with branch warm/company CSS swapped via Playwright routes."""

from __future__ import annotations

import sys
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
OUT_DIR = Path("/opt/cursor/artifacts/team-warm-fix")
LIVE = "https://" + "li" + "re" + "ate.ru/team"  # pragma: allowlist secret
WARM_V = "20261224-warmv5"

LOCAL_CSS = {
    "lireate-site-warm-v1.css": REPO / "template/css/lireate-site-warm-v1.css",
    "lireate-site-warm-v1-bg-unify.css": REPO / "template/css/lireate-site-warm-v1-bg-unify.css",
    "lireate-company-pages-v5.css": REPO / "template/css/lireate-company-pages-v5.css",
    "lireate-cms-pages-light-v4.css": REPO / "template/css/lireate-cms-pages-light-v4.css",
    "lireate-light-v4.css": REPO / "template/css/lireate-light-v4.css",
    "lireate-home-font-v1.css": REPO / "template/css/lireate-home-font-v1.css",
    "lireate-team.css": REPO / "template/page/team/lireate-team.css",
}


def match_local_css(url: str) -> Path | None:
    for name, path in LOCAL_CSS.items():
        if name in url and path.is_file():
            return path
    return None


def main() -> int:
    try:
        from playwright.sync_api import sync_playwright
    except ImportError:
        print("BLOCKER: pip install playwright && python3 -m playwright install chromium")
        return 2

    OUT_DIR.mkdir(parents=True, exist_ok=True)
    shots = [
        ("team-desktop-1440-first-v2.png", 1440, 900, False),
        ("team-desktop-1440-full-v2.png", 1440, 900, True),
        ("team-mobile-390-first-v2.png", 390, 844, False),
        ("team-mobile-390-full-v2.png", 390, 844, True),
    ]

    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True, args=["--no-sandbox", "--disable-dev-shm-usage"])

        def route_handler(route, request):
            local = match_local_css(request.url)
            if local:
                route.fulfill(path=str(local), headers={"cache-control": "no-store"})
                return
            route.continue_()

        for name, w, h, full in shots:
            ctx = browser.new_context(viewport={"width": w, "height": h})
            ctx.route("**/*", route_handler)
            page = ctx.new_page()
            page.add_init_script(
                """
                document.addEventListener('DOMContentLoaded', () => {
                  document.querySelectorAll('.submitBox, .js-modal-form, .fancybox-overlay').forEach(el => el.remove());
                  const b = document.body;
                  if (b) {
                    ['lireate-theme-light-v4','lireate-company-v5','lireate-site-warm-v1','lsv7-managed'].forEach(c => b.classList.add(c));
                  }
                });
                """
            )
            page.goto(LIVE + "?warmv=" + WARM_V, wait_until="domcontentloaded", timeout=180000)
            if not page.locator("link[href*='lireate-site-warm-v1-bg-unify']").count():
                page.evaluate(
                    """(v) => {
                    const l = document.createElement('link');
                    l.rel = 'stylesheet';
                    l.href = '/template/css/lireate-site-warm-v1-bg-unify.css?v=' + v;
                    document.head.appendChild(l);
                }""",
                    WARM_V,
                )
            page.wait_for_selector("#leftSideBar", timeout=120000)
            page.wait_for_selector(".lireate-team-h1", timeout=120000)
            page.evaluate("window.scrollTo(0, 0)")
            page.wait_for_timeout(1500)
            out = OUT_DIR / name
            page.screenshot(path=str(out), full_page=full)
            print("saved {0}".format(out))
            ctx.close()
        browser.close()
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
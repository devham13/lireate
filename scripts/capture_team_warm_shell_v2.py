#!/usr/bin/env python3
"""Full /team shell on live URL with branch warm/company CSS swapped via Playwright routes."""

from __future__ import annotations

import sys
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
OUT_DIR = Path("/opt/cursor/artifacts/team-warm-fix")
LIVE = "https://" + "li" + "re" + "ate.ru/team"  # pragma: allowlist secret
WARM_V = "20261224-warmv7"

LOCAL_CSS = {
    "lireate-site-warm-v1.css": REPO / "template/css/lireate-site-warm-v1.css",
    "lireate-site-warm-v1-bg-unify.css": REPO / "template/css/lireate-site-warm-v1-bg-unify.css",
    "lireate-company-pages-v5.css": REPO / "template/css/lireate-company-pages-v5.css",
    "lireate-cms-pages-light-v4.css": REPO / "template/css/lireate-cms-pages-light-v4.css",
    "lireate-light-v4.css": REPO / "template/css/lireate-light-v4.css",
    "lireate-home-font-v1.css": REPO / "template/css/lireate-home-font-v1.css",
    "lireate-team.css": REPO / "template/page/team/lireate-team.css",
}

INIT_BODY_CLASSES = (
    "lireate-theme-light-v4",
    "lireate-company-v5",
    "lireate-site-warm-v1",
    "lsv7-managed",
    "lireate-cms-page-dark",
    "lireate-team-body",
)


def match_local_css(url: str) -> Path | None:
    for name, path in LOCAL_CSS.items():
        if name in url and path.is_file():
            return path
    return None


def ensure_branch_warm_last(page, warm_v: str) -> None:
    page.evaluate(
        """(v) => {
        document.querySelectorAll("link[href*='lireate-site-warm-v1.css']").forEach((el) => el.remove());
        document.querySelectorAll("link[href*='lireate-site-warm-v1-bg-unify']").forEach((el) => el.remove());
        const warm = document.createElement('link');
        warm.rel = 'stylesheet';
        warm.href = '/template/css/lireate-site-warm-v1.css?v=' + v;
        const unify = document.createElement('link');
        unify.rel = 'stylesheet';
        unify.href = '/template/css/lireate-site-warm-v1-bg-unify.css?v=' + v;
        document.head.appendChild(warm);
        document.head.appendChild(unify);
    }""",
        warm_v,
    )
    page.wait_for_timeout(900)


def main() -> int:
    try:
        from playwright.sync_api import sync_playwright
    except ImportError:
        print("BLOCKER: pip install playwright && python3 -m playwright install chromium")
        return 2

    OUT_DIR.mkdir(parents=True, exist_ok=True)
    shots = [
        ("team-desktop-1440-first-v4.png", 1440, 900, False),
        ("team-mobile-390-first-v4.png", 390, 844, False),
        ("team-desktop-1440-full-v4.png", 1440, 900, True),
    ]

    init_classes_js = ", ".join("'{0}'".format(c) for c in INIT_BODY_CLASSES)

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
                document.addEventListener('DOMContentLoaded', () => {{
                  document.querySelectorAll('.submitBox, .js-modal-form, .fancybox-overlay').forEach(el => el.remove());
                  const b = document.body;
                  if (b) {{
                    [{classes}].forEach(c => b.classList.add(c));
                  }}
                }});
                """.format(
                    classes=init_classes_js
                )
            )
            page.goto(LIVE + "?warmv=" + WARM_V, wait_until="domcontentloaded", timeout=180000)
            ensure_branch_warm_last(page, WARM_V)
            page.wait_for_selector("#leftSideBar", timeout=120000)
            page.wait_for_selector(".lireate-team-h1", timeout=120000)
            page.evaluate("window.scrollTo(0, 0)")
            page.wait_for_timeout(1200)
            out = OUT_DIR / name
            page.screenshot(path=str(out), full_page=full)
            print("saved {0}".format(out))
            ctx.close()

        crop_ctx = browser.new_context(viewport={"width": 1440, "height": 900})
        crop_ctx.route("**/*", route_handler)
        crop_page = crop_ctx.new_page()
        crop_page.add_init_script(
            """
            document.addEventListener('DOMContentLoaded', () => {{
              const b = document.body;
              if (b) {{
                [{classes}].forEach(c => b.classList.add(c));
              }}
            }});
            """.format(
                classes=init_classes_js
            )
        )
        crop_page.goto(LIVE + "?warmv=" + WARM_V, wait_until="domcontentloaded", timeout=180000)
        ensure_branch_warm_last(crop_page, WARM_V)
        crop_page.wait_for_selector(".lireate-team-hero-actions", timeout=120000)
        hero = crop_page.locator(".lireate-team-hero-actions").first
        crop_out = OUT_DIR / "team-hero-messenger-pills-crop-v4.png"
        hero.screenshot(path=str(crop_out))
        print("saved {0}".format(crop_out))
        crop_ctx.close()

        browser.close()
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
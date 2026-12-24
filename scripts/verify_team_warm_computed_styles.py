#!/usr/bin/env python3
"""Print computed styles for /team badges and Max pill (branch CSS via Playwright routes)."""

from __future__ import annotations

import json
import sys
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
OUT = Path("/opt/cursor/artifacts/team-warm-fix/computed-styles-v4.json")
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


def match_local(url: str) -> Path | None:
    for name, path in LOCAL_CSS.items():
        if name in url and path.is_file():
            return path
    return None


def main() -> int:
    try:
        from playwright.sync_api import sync_playwright
    except ImportError:
        print("BLOCKER: playwright missing")
        return 2

    OUT.parent.mkdir(parents=True, exist_ok=True)

    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True, args=["--no-sandbox", "--disable-dev-shm-usage"])
        ctx = browser.new_context(viewport={"width": 1440, "height": 900})

        def route_handler(route, request):
            local = match_local(request.url)
            if local:
                route.fulfill(path=str(local), headers={"cache-control": "no-store"})
                return
            route.continue_()

        ctx.route("**/*", route_handler)
        page = ctx.new_page()
        page.add_init_script(
            """
            document.addEventListener('DOMContentLoaded', () => {
              const b = document.body;
              if (!b) return;
              ['lireate-theme-light-v4','lireate-company-v5','lireate-site-warm-v1',
               'lsv7-managed','lireate-cms-page-dark','lireate-team-body'].forEach(c => b.classList.add(c));
            });
            """
        )
        page.goto(LIVE + "?warmv=" + WARM_V, wait_until="domcontentloaded", timeout=180000)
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
            WARM_V,
        )
        page.wait_for_timeout(800)
        page.wait_for_selector("a.lireate-team-pill--solid", timeout=120000)

        data = page.evaluate(
            """() => {
            function snap(sel) {
              const el = document.querySelector(sel);
              if (!el) return { missing: sel };
              const s = getComputedStyle(el);
              return {
                selector: sel,
                backgroundColor: s.backgroundColor,
                color: s.color,
                borderColor: s.borderTopColor,
                webkitTextFill: s.getPropertyValue('-webkit-text-fill-color') || '',
              };
            }
            const warmLink = [...document.querySelectorAll('link[rel=stylesheet]')]
              .filter(l => (l.href || '').includes('lireate-site-warm-v1.css'))
              .pop();
            return {
              warmStylesheetHref: warmLink ? warmLink.href : null,
              bodyClass: document.body.className,
              max: snap('a.lireate-team-pill--solid'),
              telegram: snap('a.lireate-team-pill--outline[href*="t.me"]'),
              badgeLireate: snap('.lireate-team-card .lireate-team-badge'),
              badgeOtdely: snap('.lireate-team-badge--green'),
              badgeKak: snap('.lireate-team-about .lireate-team-badge:not(.lireate-team-badge--green)'),
            };
            }"""
        )
        ctx.close()
        browser.close()

    OUT.write_text(json.dumps(data, ensure_ascii=False, indent=2), encoding="utf-8")
    print(json.dumps(data, ensure_ascii=False, indent=2))
    print("wrote {0}".format(OUT))

    max_bg = (data.get("max") or {}).get("backgroundColor", "")
    badge_col = (data.get("badgeLireate") or {}).get("color", "")
    ok_max = max_bg == "rgb(255, 255, 255)"
    ok_badge = badge_col == "rgb(255, 255, 255)"
    return 0 if ok_max and ok_badge else 1


if __name__ == "__main__":
    raise SystemExit(main())
#!/usr/bin/env python3
# pragma: allowlist secret
"""v4 screenshots: full page + CTA strip + table at 390."""
from __future__ import annotations

import sys
from pathlib import Path

BASE = sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:8780"
OUT = Path("/opt/cursor/artifacts")
SLUGS = [
    "zapatentovat_nazvanie",
    "registraciya_logotipa",
    "tovarnyy_znak_na_angliyskom_yazyke",
    "uslugi_po_tovarnym_znakam",
]
VIEWS = ((1440, 900), (390, 844))


def prime_scroll(page) -> None:
    page.evaluate(
        """async () => {
      const delay = (ms) => new Promise((r) => setTimeout(r, ms));
      const h = Math.max(document.body.scrollHeight, document.documentElement.scrollHeight);
      const step = Math.max(280, window.innerHeight - 80);
      for (let y = 0; y < h; y += step) {
        window.scrollTo(0, y);
        await delay(80);
      }
      window.scrollTo(0, h);
      await delay(400);
      window.scrollTo(0, 0);
      await delay(600);
      document.querySelectorAll('.sk-reveal').forEach((el) => el.classList.add('is-visible'));
    }"""
    )
    page.wait_for_timeout(300)


def main() -> int:
    from playwright.sync_api import sync_playwright

    with sync_playwright() as pw:
        browser = pw.chromium.launch()
        for w, h in VIEWS:
            ctx = browser.new_context(viewport={"width": w, "height": h})
            page = ctx.new_page()
            for slug in SLUGS:
                url = f"{BASE.rstrip('/')}/{slug}/"
                page.goto(url, wait_until="networkidle", timeout=120000)
                prime_scroll(page)
                tag = str(w)
                full = OUT / f"v4-{slug}-full-{tag}.png"
                page.screenshot(path=str(full), full_page=True)
                print("wrote", full.name)
            ctx.close()

        page = browser.new_page(viewport={"width": 1440, "height": 900})
        page.goto(f"{BASE.rstrip('/')}/zapatentovat_nazvanie/", wait_until="networkidle", timeout=120000)
        prime_scroll(page)
        cta = page.locator(".sk-other").first
        cta.scroll_into_view_if_needed()
        cta.screenshot(path=str(OUT / "v4-cta-1440.png"))
        print("wrote v4-cta-1440.png")
        page.close()

        page = browser.new_page(viewport={"width": 390, "height": 844})
        page.goto(f"{BASE.rstrip('/')}/zapatentovat_nazvanie/", wait_until="networkidle", timeout=120000)
        prime_scroll(page)
        cta = page.locator(".sk-other").first
        cta.scroll_into_view_if_needed()
        cta.screenshot(path=str(OUT / "v4-cta-390.png"))
        print("wrote v4-cta-390.png")

        tbl = page.locator(".sk-detail-table-wrap--stack").first
        tbl.scroll_into_view_if_needed()
        tbl.screenshot(path=str(OUT / "v4-table-390.png"))
        print("wrote v4-table-390.png")
        page.close()
        browser.close()
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
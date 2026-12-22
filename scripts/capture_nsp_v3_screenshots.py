#!/usr/bin/env python3
# pragma: allowlist secret
"""v3 screenshots: scroll to bottom, back to top, then capture."""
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
                top = OUT / f"v3-{slug}-top-{tag}.png"
                full = OUT / f"v3-{slug}-full-{tag}.png"
                page.screenshot(path=str(top), full_page=False)
                page.screenshot(path=str(full), full_page=True)
                print("wrote", top.name, full.name)
            ctx.close()
        browser.close()
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
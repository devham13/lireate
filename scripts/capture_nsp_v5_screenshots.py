#!/usr/bin/env python3
# pragma: allowlist secret
"""v5 screenshots for selected slugs at 1440 and 390."""
from __future__ import annotations

import sys
from pathlib import Path

BASE = sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:8780"
OUT = Path("/opt/cursor/artifacts")
SLUGS = ("status_zayavki_na_tovarnyy_znak", "poshliny_za_tovarnyy_znak")
VIEWS = ((1440, 900), (390, 844))


def prime_scroll(page) -> None:
    page.evaluate(
        """async () => {
      const delay = (ms) => new Promise((r) => setTimeout(r, ms));
      const h = Math.max(document.body.scrollHeight, document.documentElement.scrollHeight);
      for (let y = 0; y < h; y += 320) {
        window.scrollTo(0, y);
        await delay(60);
      }
      window.scrollTo(0, 0);
      await delay(400);
      document.querySelectorAll('.sk-reveal').forEach((el) => el.classList.add('is-visible'));
    }"""
    )
    page.wait_for_timeout(300)


def main() -> int:
    from playwright.sync_api import sync_playwright

    with sync_playwright() as pw:
        browser = pw.chromium.launch()
        for w, h in VIEWS:
            page = browser.new_page(viewport={"width": w, "height": h})
            for slug in SLUGS:
                url = f"{BASE.rstrip('/')}/{slug}/"
                page.goto(url, wait_until="networkidle", timeout=120000)
                prime_scroll(page)
                out = OUT / f"v5-{slug}-full-{w}.png"
                page.screenshot(path=str(out), full_page=True)
                print("wrote", out.name)
            page.close()
        browser.close()
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
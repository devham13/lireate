#!/usr/bin/env python3
"""Screenshots главной Warm V5 из fixture AFTER + контроль /news."""

from pathlib import Path
import subprocess
import time

from playwright.sync_api import sync_playwright

REPO = Path(__file__).resolve().parents[1]
OUT = Path("/opt/cursor/artifacts")
HOME = "http://127.0.0.1:19200/tests/fixtures/live-render/after/home.html"
NEWS = "https://{0}/news".format(
    __import__("os").environ.get("PUBLIC_SITE_HOST", "example.invalid")
)
ARTICLE_FALLBACK = "http://127.0.0.1:19200/tests/fixtures/live-render/after/article.html"
FONT_CSS = REPO / "template/css/lireate-home-font-v1.css"
HOME_CSS = REPO / "template/css/lireate-home-light-v4.css"
HOME_JS = REPO / "template/js/lireate-home-light-v4.js"


def prep_home(page):
    page.goto(HOME, wait_until="networkidle", timeout=120000)
    page.evaluate(
        """() => {
        document.querySelectorAll('link[href*="lireate-home-light-v4.css"], link[href*="fonts.googleapis.com"]').forEach((el) => el.remove());
        document.querySelectorAll('#lireate-home-light-v4 .team-card img').forEach((img) => { img.loading = 'eager'; });
    }"""
    )
    page.add_style_tag(path=str(FONT_CSS))
    page.add_style_tag(path=str(HOME_CSS))
    handle = page.query_selector('script[src*="lireate-home-light-v4.js"]')
    if handle:
        handle.evaluate("n => n.remove()")
    page.add_script_tag(path=str(HOME_JS))
    page.wait_for_timeout(700)


def main():
    OUT.mkdir(parents=True, exist_ok=True)
    server = subprocess.Popen(
        ["python3", "-m", "http.server", "19200", "--bind", "127.0.0.1"],
        cwd=str(REPO),
        stdout=subprocess.DEVNULL,
        stderr=subprocess.DEVNULL,
    )
    time.sleep(0.8)
    try:
        with sync_playwright() as p:
            browser = p.chromium.launch(args=["--no-sandbox"])
            for name, width, height in (("1440", 1440, 900), ("390", 390, 844)):
                page = browser.new_page(viewport={"width": width, "height": height})
                prep_home(page)
                page.evaluate("window.scrollTo(0, 0)")
                page.screenshot(path=str(OUT / f"home-warm-full-{name}.png"), full_page=True)
                page.evaluate("window.scrollTo(0, 0)")
                page.screenshot(path=str(OUT / f"home-warm-top-{name}.png"), full_page=False)
                page.close()

            menu = browser.new_page(viewport={"width": 390, "height": 844})
            prep_home(menu)
            btn = menu.locator(".lh4-home-header-menu")
            if btn.count():
                btn.first.click()
                menu.wait_for_timeout(500)
            menu.screenshot(path=str(OUT / "home-warm-menu-open-390.png"), full_page=False)
            menu.close()

            news = browser.new_page(viewport={"width": 1440, "height": 900})
            try:
                news.goto(NEWS, wait_until="domcontentloaded", timeout=60000)
                news.wait_for_timeout(2000)
            except Exception:
                news.goto(ARTICLE_FALLBACK, wait_until="networkidle", timeout=120000)
            news.screenshot(path=str(OUT / "news-1440.png"), full_page=False)
            news.close()
            browser.close()
    finally:
        server.kill()
    print("saved to", OUT)


if __name__ == "__main__":
    main()
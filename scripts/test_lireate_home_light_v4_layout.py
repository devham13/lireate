#!/usr/bin/env python3
"""Home Light V4 layout guards (subnav order, sidebar height CSS)."""

import unittest
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
HOME_INC = ROOT / "pages" / "home" / "_shared" / "lireate-home-page.inc.php"
HOME_CSS = ROOT / "template" / "css" / "lireate-home-light-v4.css"
CMS_CSS = ROOT / "template" / "css" / "lireate-cms-pages-light-v4.css"


class HomeLightV4LayoutTests(unittest.TestCase):
    def test_hero_messenger_buttons_replace_legacy_cta(self):
        text = HOME_INC.read_text(encoding="utf-8")
        self.assertIn("lh4-hero-messengers", text)
        self.assertIn("lh4-messenger-whatsapp", text)
        self.assertIn("lh4-messenger-max", text)
        self.assertIn("lh4-messenger-telegram", text)
        self.assertIn('data-lx-ym-goal="perehod_v_messendzher"', text)
        self.assertIn('data-lx-ym-goal="perehod_v_telegramm"', text)
        self.assertIn("LIREATE_HOME_WHATSAPP_URL", text)
        hero_actions = text[text.find("hero-actions") : text.find("hero-note")]
        self.assertNotIn('href="/findtz"', hero_actions)
        self.assertNotIn("Бесплатная консультация", hero_actions)

    def test_subnav_before_hero_in_markup(self):
        text = HOME_INC.read_text(encoding="utf-8")
        sub = text.find('class="lh4-subnav"')
        hero = text.find('<section class="hero">')
        self.assertGreater(sub, 0)
        self.assertGreater(hero, 0)
        self.assertLess(sub, hero, "lh4-subnav must precede hero section")

    def test_sidebar_full_viewport_css(self):
        home_css = HOME_CSS.read_text(encoding="utf-8")
        cms_css = CMS_CSS.read_text(encoding="utf-8")
        self.assertIn("min-height: 100vh", home_css)
        self.assertIn("#leftSideBar", home_css)
        self.assertIn("min-height: 100vh", cms_css)

    def test_mobile_subnav_shows_single_menu_through_1150(self):
        """≤1150px: компактный #topBar (лого, телефон, меню); lh4-subnav скрыт."""
        css = HOME_CSS.read_text(encoding="utf-8")
        block_start = css.find("/* ≤1150px: компактная шапка как на live")
        self.assertGreater(block_start, 0)
        block = css[block_start : block_start + 2400]
        self.assertIn(".lh4-subnav", block)
        self.assertIn("display: none !important", block)
        self.assertIn("#topBar", block)
        self.assertIn("display: flex !important", block)
        css_all = css[block_start : block_start + 5200]
        self.assertIn("lsv7-mobile-toggle", css_all)
        stale = css.find("@media (max-width: 991px)")
        if stale >= 0:
            stale_block = css[stale : stale + 400]
            self.assertNotIn(".lh4-subnav", stale_block)

    def test_subnav_shown_only_from_1151_css(self):
        """Subnav visible only above lu-viewport 1150px (#topBar breakpoint)."""
        css = HOME_CSS.read_text(encoding="utf-8")
        hide_at = css.find("@media (max-width: 1150px)")
        subnav_rules = css.find(".lh4-subnav", hide_at)
        self.assertGreater(subnav_rules, hide_at)
        self.assertNotRegex(
            css,
            r"@media\s*\(\s*max-width:\s*1151px\s*\)[\s\S]{0,500}\.lh4-subnav[\s\S]{0,120}display:\s*none",
        )

    def test_home_footer_no_double_sidebar_inset_on_desktop(self):
        """Prod: body margin-left + footer margin-left caused 270px white gap; footer uses width 100% in content pane."""
        css = HOME_CSS.read_text(encoding="utf-8")
        self.assertIn("Home footer: body :not(.lsv7-managed)", css)
        self.assertNotRegex(
            css,
            r"body\.lireate-home-light-v4[\s\S]{0,400}footer\.lx-site-footer[\s\S]{0,200}"
            r"margin-left:\s*var\(--lsv7-width",
        )
        self.assertIn(":not(.lsv7-managed):has(#leftSideBar)", css)
        self.assertIn("footer.lx-site-footer .lx-site-footer-inner", css)
        self.assertIn("max-width: min(var(--max", css)

    def test_cms_footer_no_double_sidebar_inset_on_desktop(self):
        """CMS pages: same fix as home #222 — body shift without footer margin-left."""
        css = CMS_CSS.read_text(encoding="utf-8")
        self.assertIn("Prod: legacy .container.content{padding-left:270px}", css)
        self.assertIn("body.lsv7-managed уже с margin-left", css)
        self.assertIn(":not(.lsv7-managed):has(#leftSideBar)", css)
        self.assertIn("margin-left: 0 !important", css)
        self.assertNotRegex(
            css,
            r"body\.lireate-theme-light-v4:has\(#leftSideBar\) > footer\.lx-site-footer[\s\S]{0,120}"
            r"margin-left:\s*var\(--lsv7-width",
        )

    def test_mobile_hamburger_hidden_on_home_light_v4(self):
        css = HOME_CSS.read_text(encoding="utf-8")
        marker = "Legacy CMS .hamburger"
        self.assertIn(marker, css)
        block_start = css.find(marker)
        block = css[block_start : block_start + 1200]
        self.assertIn(".hamburger", block)
        self.assertIn("display: none", block)
        self.assertNotIn("padding-top: 52px", css)

    def test_home_cms_typography_left_manrope_overrides(self):
        css = HOME_CSS.read_text(encoding="utf-8")
        self.assertIn("Warm V5 — типографика CMS shell", css)
        self.assertIn("#lireate-home-light-v4 p", css)
        self.assertIn("text-align: left !important", css)
        self.assertIn("Manrope", css)
        self.assertIn("expert-photo .portrait-fallback:after", css)
        self.assertIn("content:none!important", css.replace(" ", ""))

    def test_lu_viewport_topbar_breakpoint_documented_at_1150(self):
        """Home subnav hide breakpoint must match theme #topBar (1150px in vendored lu-shell CSS)."""
        la = ROOT / "tests/fixtures/live-render/live-assets/template/css"
        chunks = []
        for name in (
            "lireate-bundle-f80a3f772af93748.css",
            "lireate-menu-redesign.css",
            "main/style3.css",
        ):
            path = la / name
            if path.is_file():
                chunks.append(path.read_text(encoding="utf-8", errors="replace"))
        text = "\n".join(chunks)
        self.assertTrue(chunks, "expected vendored lu-shell CSS under live-assets")
        compact = text.replace(" ", "")
        self.assertIn("max-width:1150px", compact)
        self.assertTrue("topBar" in text or "#leftSideBar" in text)


def _has_playwright():
    try:
        import playwright  # noqa: F401

        return True
    except ImportError:
        return False


@unittest.skipUnless(_has_playwright(), "playwright not installed")
class HomeLightV4HeaderPlaywrightTests(unittest.TestCase):
    """Optional: fixture home at 992/1024/1150/1151 — single visible header bar."""

    FIXTURE = ROOT / "tests" / "fixtures" / "live-render" / "after" / "home.html"
    WIDTHS_HIDE = (992, 1024, 1150)
    WIDTH_SHOW = (1151,)

    def test_subnav_display_matches_viewport(self):
        import subprocess
        import time

        from playwright.sync_api import sync_playwright

        if not self.FIXTURE.is_file():
            self.skipTest("fixture home.html missing")

        port = 19201
        server = subprocess.Popen(
            ["python3", "-m", "http.server", str(port), "--bind", "127.0.0.1"],
            cwd=str(ROOT),  # pragma: allowlist secret
            stdout=subprocess.DEVNULL,
            stderr=subprocess.DEVNULL,
        )
        time.sleep(0.6)
        url = "http://127.0.0.1:{0}/tests/fixtures/live-render/after/home.html".format(port)

        def allow_local(route):
            from urllib.parse import urlparse

            host = urlparse(route.request.url).hostname or ""
            if host in ("127.0.0.1", "localhost"):
                route.continue_()
            else:
                route.abort()

        try:
            with sync_playwright() as p:
                browser = p.chromium.launch(args=["--no-sandbox"])
                for width in self.WIDTHS_HIDE:
                    page = browser.new_page(viewport={"width": width, "height": 900})
                    page.route("**/*", allow_local)
                    page.goto(url, wait_until="domcontentloaded")
                    page.wait_for_timeout(800)
                    sub = page.locator(".lh4-subnav").first
                    if sub.count():
                        self.assertEqual(
                            sub.evaluate("el => getComputedStyle(el).display"),
                            "none",
                            "subnav must be hidden at {}px".format(width),
                        )
                    top = page.locator("#topBar").first
                    if top.count():
                        disp = top.evaluate("el => getComputedStyle(el).display")
                        self.assertIn(
                            disp,
                            ("flex", "block"),
                            "#topBar expected visible at {}px, got {}".format(width, disp),
                        )
                    page.close()
                for width in self.WIDTH_SHOW:
                    page = browser.new_page(viewport={"width": width, "height": 900})
                    page.route("**/*", allow_local)
                    page.goto(url, wait_until="domcontentloaded")
                    page.wait_for_timeout(800)
                    sub = page.locator(".lh4-subnav").first
                    if sub.count():
                        self.assertNotEqual(
                            sub.evaluate("el => getComputedStyle(el).display"),
                            "none",
                            "subnav must show at {}px".format(width),
                        )
                    page.close()
                browser.close()
        finally:
            server.kill()


if __name__ == "__main__":
    unittest.main()
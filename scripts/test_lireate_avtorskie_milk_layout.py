#!/usr/bin/env python3
"""Guards: /avtorskie_prava/ milk page background without altering hero nav styles."""

from __future__ import annotations

import os
import re
import signal
import subprocess
import tempfile
import time
import unittest
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
AP_INDEX = REPO / "pages/services/avtorskie-prava-design/index.php"
MILK_CSS = REPO / "template/css/lireate-site-warm-v1-milk-avtorskie.css"

PROBE_JS = """
() => {
  const body = document.body;
  const hero = document.querySelector('.sk-hero--slopek');
  const pill = document.querySelector('.sk-potter-pill.lx-nav-pill');
  const intro = document.querySelector('.sk-intro');
  const pillCs = pill ? getComputedStyle(pill) : null;
  const heroCs = hero ? getComputedStyle(hero) : null;
  return {
    bodyBg: getComputedStyle(body).backgroundColor,
    introBg: intro ? getComputedStyle(intro).backgroundColor : null,
    heroBg: heroCs ? heroCs.backgroundColor : null,
    navColor: pillCs ? pillCs.color : null,
    navBg: pillCs ? pillCs.backgroundColor : null,
    hasMilkClass: body.classList.contains('lireate-avtorskie-milk-v1'),
  };
}
"""


class AvtorskieMilkStaticTests(unittest.TestCase):
    def test_index_includes_milk_head_and_body_class(self):
        text = AP_INDEX.read_text(encoding="utf-8")
        self.assertIn("lireate-service-warm-v1-head.inc.php", text)
        self.assertIn("lireate-avtorskie-milk-v1", text)

    def test_milk_css_v2_covers_ap_blocks(self):
        css = MILK_CSS.read_text(encoding="utf-8")
        self.assertIn("lireate-avtorskie-milk-install:v2", css)
        self.assertIn("sk-ap-block--light", css)
        self.assertNotRegex(css, r"\.sk-hero--slopek[^{]*\{[^}]*background")


class AvtorskieMilkBrowserTests(unittest.TestCase):
    _proc = None
    _base = ""

    @classmethod
    def setUpClass(cls):
        try:
            from playwright.sync_api import sync_playwright  # noqa: F401
        except ImportError:
            raise unittest.SkipTest("playwright not installed")

        preview_base = Path(tempfile.mkdtemp(prefix="lireate-av-preview-"))
        slug = "avtorskie-prava-design"
        link = preview_base / "avtorskie_prava"
        link.symlink_to(REPO / "pages/services" / slug, target_is_directory=True)
        for name in ("template", "_shared"):
            dst = preview_base / name
            if dst.exists() or dst.is_symlink():
                dst.unlink()
            dst.symlink_to(
                REPO / name if name == "template" else REPO / "pages/services/_shared",
                target_is_directory=True,
            )
        port = int(os.environ.get("LIREATE_AV_PREVIEW_PORT", "9881"))
        cls._base = "http://127.0.0.1:{0}/avtorskie_prava/".format(port)
        cls._proc = subprocess.Popen(
            ["php", "-S", "127.0.0.1:{0}".format(port), "-t", str(preview_base)],
            cwd=str(REPO),
            stdout=subprocess.DEVNULL,
            stderr=subprocess.DEVNULL,
        )
        time.sleep(0.8)

    @classmethod
    def tearDownClass(cls):
        if cls._proc and cls._proc.poll() is None:
            cls._proc.send_signal(signal.SIGTERM)
            try:
                cls._proc.wait(timeout=5)
            except subprocess.TimeoutExpired:
                cls._proc.kill()

    def _probe(self, width: int):
        from playwright.sync_api import sync_playwright

        height = 900 if width > 400 else 844
        with sync_playwright() as p:
            browser = p.chromium.launch(args=["--no-sandbox"])
            page = browser.new_page(viewport={"width": width, "height": height})
            page.goto(self._base, wait_until="domcontentloaded", timeout=90000)
            page.wait_for_timeout(2000)
            data = page.evaluate(PROBE_JS)
            browser.close()
        return data

    def test_milk_background_1440(self):
        data = self._probe(1440)
        self.assertTrue(data["hasMilkClass"])
        self.assertEqual(data["bodyBg"], "rgb(248, 246, 242)")
        self.assertEqual(data["introBg"], "rgb(248, 246, 242)")

    def test_hero_nav_styles_preserved(self):
        data = self._probe(1440)
        nav = data.get("navColor") or ""
        self.assertFalse(
            re.match(r"rgb\(248,\s*246,\s*242\)", nav),
            "nav text should not match page milk",
        )
        self.assertIsNotNone(data.get("navColor"))
        self.assertIsNotNone(data.get("heroBg"))


if __name__ == "__main__":
    unittest.main()
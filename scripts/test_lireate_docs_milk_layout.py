#!/usr/bin/env python3
"""Guards: /docs/ milk background without company-v5 layout regression (3 columns @ 1440)."""

from __future__ import annotations

import os
import re
import signal
import subprocess
import time
import unittest
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
DOCS_INC = REPO / "template/page/docs/lireate-docs-page.inc.php"
DOCS_PREVIEW = "/pages/docs/_preview/index.php"

DOCS_GRID_PROBE_JS = """
() => {
  const grid = document.querySelector('.lireate-docs-grid');
  if (!grid) return { error: 'missing .lireate-docs-grid' };
  const cs = getComputedStyle(grid);
  const cols = cs.gridTemplateColumns.split(/\\s+/).filter(Boolean).length;
  const wrap = document.querySelector('.lireate-docs-section .lireate-docs-wrap');
  const hero = document.querySelector('.lireate-docs-hero');
  const wrapCs = wrap ? getComputedStyle(wrap) : null;
  const heroCs = hero ? getComputedStyle(hero) : null;
  return {
    cols,
    gridTemplateColumns: cs.gridTemplateColumns,
    wrapWidth: wrapCs ? wrapCs.width : null,
    heroPaddingTop: heroCs ? heroCs.paddingTop : null,
    heroMarginBottom: heroCs ? heroCs.marginBottom : null,
    bodyBg: getComputedStyle(document.body).backgroundColor,
    pageBg: getComputedStyle(document.querySelector('.lireate-docs-page')).backgroundColor,
  };
}
"""


class DocsMilkLayoutStaticTests(unittest.TestCase):
    def test_docs_inc_no_company_v5_stack(self):
        text = DOCS_INC.read_text(encoding="utf-8")
        self.assertIn("lireate-template-warm-v1-head.inc.php", text)
        self.assertNotIn("lireate-company-pages-v5.css", text)
        self.assertNotIn("lireate-company-v5", text)

    def test_bg_unify_docs_without_company_v5_selector(self):
        css = (REPO / "template/css/lireate-site-warm-v1-bg-unify.css").read_text(encoding="utf-8")
        self.assertIn("milk без company-v5", css)
        self.assertRegex(
            css,
            r"body\.lireate-site-warm-v1\.lireate-docs-body",
        )
        self.assertNotRegex(
            css.replace(" ", ""),
            r"docs-body\.lireate-theme-light-v4\.lireate-company-v5",
        )


class DocsMilkLayoutBrowserTests(unittest.TestCase):
    _server_proc = None
    _base_url = ""

    @classmethod
    def setUpClass(cls):
        try:
            from playwright.sync_api import sync_playwright  # noqa: F401
        except ImportError:
            raise unittest.SkipTest("playwright not installed")

        port = int(os.environ.get("LIREATE_DOCS_PREVIEW_PORT", "9877"))
        cls._base_url = "http://127.0.0.1:{0}".format(port)
        cls._server_proc = subprocess.Popen(
            ["php", "-S", "127.0.0.1:{0}".format(port), "-t", str(REPO)],
            cwd=str(REPO),
            stdout=subprocess.DEVNULL,
            stderr=subprocess.DEVNULL,
        )
        time.sleep(0.8)
        if cls._server_proc.poll() is not None:
            raise unittest.SkipTest("preview php server failed to start")

    @classmethod
    def tearDownClass(cls):
        proc = cls._server_proc
        if proc and proc.poll() is None:
            proc.send_signal(signal.SIGTERM)
            try:
                proc.wait(timeout=5)
            except subprocess.TimeoutExpired:
                proc.kill()

    def test_docs_grid_three_columns_at_1440(self):
        from playwright.sync_api import sync_playwright

        with sync_playwright() as p:
            browser = p.chromium.launch(args=["--no-sandbox"])
            page = browser.new_page(viewport={"width": 1440, "height": 900})
            page.goto(self._base_url + DOCS_PREVIEW, wait_until="domcontentloaded", timeout=60000)
            page.wait_for_timeout(1200)
            probe = page.evaluate(DOCS_GRID_PROBE_JS)
            browser.close()

        self.assertNotIn("error", probe, probe)
        self.assertEqual(
            3,
            probe["cols"],
            "expected 3 grid tracks at 1440, got {0!r} ({1})".format(
                probe["cols"], probe.get("gridTemplateColumns")
            ),
        )
        wrap_px = probe.get("wrapWidth") or ""
        m = re.match(r"([0-9.]+)px", wrap_px)
        if m:
            self.assertLessEqual(float(m.group(1)), 1060.0, "wrap wider than cms-light 1040px cap")

    def test_docs_body_milk_background(self):
        from playwright.sync_api import sync_playwright

        with sync_playwright() as p:
            browser = p.chromium.launch(args=["--no-sandbox"])
            page = browser.new_page(viewport={"width": 1440, "height": 900})
            page.goto(self._base_url + DOCS_PREVIEW, wait_until="domcontentloaded", timeout=60000)
            page.wait_for_timeout(1200)
            probe = page.evaluate(DOCS_GRID_PROBE_JS)
            browser.close()

        self.assertEqual(probe.get("bodyBg"), "rgb(248, 246, 242)")
        self.assertEqual(probe.get("pageBg"), "rgb(248, 246, 242)")

    def test_docs_hero_not_company_v5_tall_spacer(self):
        from playwright.sync_api import sync_playwright

        with sync_playwright() as p:
            browser = p.chromium.launch(args=["--no-sandbox"])
            page = browser.new_page(viewport={"width": 1440, "height": 900})
            page.goto(self._base_url + DOCS_PREVIEW, wait_until="domcontentloaded", timeout=60000)
            page.wait_for_timeout(1200)
            probe = page.evaluate(DOCS_GRID_PROBE_JS)
            browser.close()

        pt = probe.get("heroPaddingTop") or ""
        mb = probe.get("heroMarginBottom") or ""
        m_pt = re.match(r"([0-9.]+)px", pt)
        m_mb = re.match(r"([0-9.]+)px", mb)
        if m_pt:
            self.assertLess(float(m_pt.group(1)), 50.0, "hero padding-top like company-v5")
        if m_mb:
            self.assertLess(float(m_mb.group(1)), 45.0, "hero margin-bottom like company-v5")


if __name__ == "__main__":
    unittest.main()
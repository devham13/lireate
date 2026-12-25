#!/usr/bin/env python3
# pragma: allowlist secret
"""No document-level horizontal scroll from service tables (poisk / findtz / konsultaciya NSP)."""

from __future__ import annotations

import os
import signal
import subprocess
import tempfile
import time
import unittest
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
WIDTHS = (360, 390, 768, 1024, 1440)
KONSULT_SLUG = "konsultaciya_po_registracii_tovarnogo_znaka"

HSCROLL_JS = """
() => {
  const de = document.documentElement;
  const sw = Math.max(de.scrollWidth, document.body ? document.body.scrollWidth : 0);
  const iw = window.innerWidth;
  return { scrollWidth: sw, innerWidth: iw, ok: sw <= iw + 1 };
}
"""


def _symlink_preview(preview_dir: Path) -> None:
    links = (
        ("poisk-tovarnyh-znakov", "poisk_tovarnyh_znakov"),
        ("proverka-tovarnogo-znaka", "findtz"),
    )
    for slug, url_path in links:
        (preview_dir / url_path).symlink_to(
            REPO / "pages/services" / slug, target_is_directory=True
        )
    for name, target in (
        ("template", REPO / "template"),
        ("_shared", REPO / "pages/services/_shared"),
    ):
        dst = preview_dir / name
        if dst.exists() or dst.is_symlink():
            dst.unlink()
        dst.symlink_to(target, target_is_directory=True)


class SvcTzTablesStaticTests(unittest.TestCase):
    def test_poisk_table_wrapped(self):
        html = (REPO / "pages/services/poisk-tovarnyh-znakov/index.php").read_text(
            encoding="utf-8"
        )
        self.assertIn('<div class="lx-table-wrap', html)
        self.assertIn("lx-table-wrap--stack", html)
        self.assertIn("data-label=", html)

    def test_shared_css_has_table_wrap_rules(self):
        css = (REPO / "pages/services/_shared/lireate-light-v4.css").read_text(
            encoding="utf-8"
        )
        self.assertIn(".lx-table-wrap", css)
        self.assertIn("overflow-x:auto", css.replace(" ", ""))
        self.assertIn("lx-table-wrap--stack", css)


class SvcTzTablesBrowserTests(unittest.TestCase):
    _proc = None
    _base_poisk = ""
    _base_findtz = ""
    _base_konsult = ""
    _tmpdir = None

    @classmethod
    def setUpClass(cls):
        try:
            from playwright.sync_api import sync_playwright  # noqa: F401
        except ImportError:
            raise unittest.SkipTest("playwright not installed")

        cls._tmpdir = Path(tempfile.mkdtemp(prefix="lireate-svc-tz-tables-"))
        preview_dir = cls._tmpdir / "doc"
        preview_dir.mkdir()
        _symlink_preview(preview_dir)

        build = subprocess.run(
            [
                "python3",
                str(REPO / "scripts/lireate_new_services_build.py"),
                "--only",
                KONSULT_SLUG,
            ],
            cwd=str(REPO),
            capture_output=True,
            text=True,
        )
        if build.returncode != 0:
            raise unittest.SkipTest("NSP build failed: " + (build.stderr or build.stdout))

        built = REPO / "pages/new-service-pages/built" / KONSULT_SLUG
        if not (built / "index.php").is_file():
            raise unittest.SkipTest("konsultaciya built index missing")
        (preview_dir / KONSULT_SLUG).symlink_to(built, target_is_directory=True)
        nsp_shared = REPO / "pages/new-service-pages/built/_lireate_nsp_shared"
        if nsp_shared.is_dir():
            (preview_dir / "_lireate_nsp_shared").symlink_to(
                nsp_shared, target_is_directory=True
            )

        port = int(os.environ.get("LIREATE_SVC_TZ_TABLE_PORT", "9887"))
        cls._base_poisk = "http://127.0.0.1:{0}/poisk_tovarnyh_znakov/".format(port)
        cls._base_findtz = "http://127.0.0.1:{0}/findtz/".format(port)
        cls._base_konsult = "http://127.0.0.1:{0}/{1}/".format(port, KONSULT_SLUG)

        cls._proc = subprocess.Popen(
            [
                "php",
                "-S",
                "127.0.0.1:{0}".format(port),
                "-t",
                str(preview_dir),
            ],
            cwd=str(REPO),
            stdout=subprocess.DEVNULL,
            stderr=subprocess.DEVNULL,
        )
        time.sleep(0.9)

    @classmethod
    def tearDownClass(cls):
        if cls._proc and cls._proc.poll() is None:
            cls._proc.send_signal(signal.SIGTERM)
            try:
                cls._proc.wait(timeout=5)
            except subprocess.TimeoutExpired:
                cls._proc.kill()

    def _check(self, url: str, width: int):
        from playwright.sync_api import sync_playwright

        height = 900 if width > 500 else 844
        with sync_playwright() as p:
            browser = p.chromium.launch(args=["--no-sandbox"])
            page = browser.new_page(viewport={"width": width, "height": height})
            page.goto(url, wait_until="domcontentloaded", timeout=120000)
            page.wait_for_timeout(1500)
            data = page.evaluate(HSCROLL_JS)
            browser.close()
        return data

    def test_no_page_hscroll_poisk(self):
        for w in WIDTHS:
            data = self._check(self._base_poisk, w)
            self.assertTrue(
                data["ok"],
                "poisk @ {0}px: scrollWidth={1} innerWidth={2}".format(
                    w, data["scrollWidth"], data["innerWidth"]
                ),
            )

    def test_no_page_hscroll_findtz(self):
        for w in WIDTHS:
            data = self._check(self._base_findtz, w)
            self.assertTrue(
                data["ok"],
                "findtz @ {0}px: scrollWidth={1} innerWidth={2}".format(
                    w, data["scrollWidth"], data["innerWidth"]
                ),
            )

    def test_no_page_hscroll_konsultaciya(self):
        for w in WIDTHS:
            data = self._check(self._base_konsult, w)
            self.assertTrue(
                data["ok"],
                "konsult @ {0}px: scrollWidth={1} innerWidth={2}".format(
                    w, data["scrollWidth"], data["innerWidth"]
                ),
            )


if __name__ == "__main__":
    unittest.main()
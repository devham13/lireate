#!/usr/bin/env python3
"""CI guard: lireate.com /en/ English homepage (hosting-snapshots/lireate-com-live/en/)."""
from __future__ import annotations

import shutil
import subprocess
import unittest
from pathlib import Path

PHP_BIN = shutil.which("php")

REPO = Path(__file__).resolve().parents[1]
EN_DIR = REPO / "hosting-snapshots/lireate-com-live/en"


class LireateComEnTests(unittest.TestCase):
    def test_en_index_exists(self) -> None:
        self.assertTrue((EN_DIR / "index.php").is_file())

    def test_en_html_lang_and_hreflang(self) -> None:
        text = (EN_DIR / "index.php").read_text(encoding="utf-8")
        self.assertIn('lang="en"', text)
        self.assertIn('href="https://lireate.com/en/"', text)
        self.assertIn('hreflang="ru"', text)
        self.assertIn('canonical"', text)

    @unittest.skipUnless(PHP_BIN, "php CLI not available")
    def test_en_php_syntax(self) -> None:
        php_files = sorted(EN_DIR.rglob("*.php"))
        self.assertGreater(len(php_files), 5)
        for path in php_files:
            proc = subprocess.run(
                [PHP_BIN, "-l", str(path)],
                capture_output=True,
                text=True,
                check=False,
            )
            self.assertEqual(
                0,
                proc.returncode,
                msg=f"{path}: {proc.stdout}{proc.stderr}",
            )

    def test_main_index_unchanged_no_en_route(self) -> None:
        main_idx = REPO / "hosting-snapshots/lireate-com-live/index.php"
        text = main_idx.read_text(encoding="utf-8")
        self.assertNotIn("/en/", text)
        self.assertNotIn("hreflang", text)

    def test_reviews_json_fixture_exists(self) -> None:
        fixture = REPO / "hosting-snapshots/lireate-com/data/reviews-export.json"
        self.assertTrue(fixture.is_file())

    @unittest.skipUnless(PHP_BIN, "php CLI not available")
    def test_en_renders_review_cards_from_fixture(self) -> None:
        """EN path must use lcom_load_review_rows (same as /) when MySQL is absent."""
        proc = subprocess.run(
            [
                PHP_BIN,
                "-r",
                (
                    "putenv('LIREATE_COM_DB_USER=');"
                    "putenv('LIREATE_COM_DB_NAME=');"
                    "chdir('hosting-snapshots/lireate-com-live');"
                    "include 'en/bootstrap.php';"
                    "$r=lcom_load_review_rows();"
                    "echo count($r);"
                ),
            ],
            cwd=str(REPO),
            capture_output=True,
            text=True,
            check=False,
        )
        self.assertEqual(0, proc.returncode, msg=proc.stderr)
        count = int((proc.stdout or "0").strip() or "0")
        self.assertGreaterEqual(count, 20)


if __name__ == "__main__":
    unittest.main()
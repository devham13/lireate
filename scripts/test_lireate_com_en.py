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


if __name__ == "__main__":
    unittest.main()
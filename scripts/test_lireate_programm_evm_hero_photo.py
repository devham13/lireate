#!/usr/bin/env python3
"""EVM service page wires six-services photo v4; JS maps route to certificate specialist."""
import pathlib
import unittest

ROOT = pathlib.Path(__file__).resolve().parents[1]
INDEX = ROOT / "pages/services/registraciya-programm-evm/index.php"
JS = ROOT / "template/js/lireate-six-services-photo-v4.js"
MARKER = "lireate-six-services-photo-v4-20261126"
IMG = ROOT / "template/images/services-v4/specialist-certificate.webp"


class ProgrammEvmHeroPhotoTests(unittest.TestCase):
    def test_assets_and_mapping(self):
        self.assertTrue(IMG.is_file(), msg=str(IMG))
        html = INDEX.read_text(encoding="utf-8")
        self.assertIn(MARKER, html)
        self.assertIn("lireate-six-services-photo-v4.css", html)
        self.assertIn("lireate-six-services-photo-v4.js", html)
        self.assertIn("registraciya-programm-evm-hero.css", html)
        self.assertIn("20261222-evm5", html)
        self.assertIn("registraciya-programm-evm-layout", html)
        self.assertIn("lx-hero-mini--evm-menu-safe", html)
        js = JS.read_text(encoding="utf-8")
        self.assertIn("'/registraciya_programm_evm'", js)
        self.assertIn("specialist-certificate.webp", js)
        self.assertIn("Габдрахманова Эльвира Дамировна", js)
        self.assertNotIn("Габдрахманова", html)
        self.assertNotIn("blocks/lireate-breadcrumbs.inc.php", html)
        self.assertNotIn('class="lx-breadcrumbs', html)


if __name__ == "__main__":
    unittest.main()
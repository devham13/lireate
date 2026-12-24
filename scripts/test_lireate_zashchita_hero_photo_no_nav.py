#!/usr/bin/env python3
"""Hero photo (six-services v4) and no lx-nav-shell on zashchita_avtorskih_prav."""
import pathlib
import unittest

REPO_HOME = pathlib.Path(__file__).resolve().parents[1]
PAGE = REPO_HOME / "pages/services/zashchita-avtorskih-prav/index.php"
MARKER = "lireate-six-services-photo-v4-20261126"


class ZashchitaAvHeroPhotoNoNavTests(unittest.TestCase):
    def test_hero_photo_assets_breadcrumbs_without_anchor_nav(self):
        html = PAGE.read_text(encoding="utf-8")
        self.assertIn(MARKER, html)
        self.assertIn("lireate-six-services-photo-v4.css", html)
        self.assertIn("lireate-six-services-photo-v4.js", html)
        self.assertIn("blocks/lireate-breadcrumbs.inc.php", html)
        self.assertIn("lireate-svc-no-anchor-nav", html)
        self.assertNotIn('<div class="lx-nav-shell">', html)
        self.assertNotIn("lx-nav-links", html)
        self.assertIn("BreadcrumbList", html)


if __name__ == "__main__":
    unittest.main()
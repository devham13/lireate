#!/usr/bin/env python3
"""Hero photo (six-services v4) and standard lx-nav-shell on zashchita_avtorskih_prav."""
import pathlib
import re
import unittest

REPO_HOME = pathlib.Path(__file__).resolve().parents[1]
PAGE = REPO_HOME / "pages/services/zashchita-avtorskih-prav/index.php"
CONTACT_BLOCK = REPO_HOME / "pages/services/zashchita-avtorskih-prav/blocks/lireate-contact-section.inc.php"
MARKER = "lireate-six-services-photo-v4-20261126"
NAV_HREFS = (
    "#konsultaciya",
    "#obekty",
    "#prava-dokaz",
    "#pretenziya",
    "#sud",
    "#stoimost",
    "#prava-na-po",
    "#faq",
    "#contact",
)


class ZashchitaAvHeroPhotoNavTests(unittest.TestCase):
    def test_hero_photo_assets_with_anchor_nav(self):
        raw = PAGE.read_text(encoding="utf-8")
        self.assertIn(MARKER, raw)
        self.assertIn("lireate-six-services-photo-v4.css", raw)
        self.assertIn("lireate-six-services-photo-v4.js", raw)
        self.assertNotIn("lireate-svc-no-anchor-nav", raw)
        self.assertNotIn("zashchita-av-no-anchor-nav.css", raw)
        self.assertIn('<div class="lx-nav-shell">', raw)
        self.assertIn("lx-nav-links", raw)
        self.assertIn("lireate-svc-topnav-center", raw)
        self.assertIn("lireate-sidebar-v7-explicit", raw)
        self.assertIn("lireate-sidebar-menu-01.css", raw)
        self.assertIn("BreadcrumbList", raw)
        for href in NAV_HREFS:
            self.assertIn(f'href="{href}"', raw, msg=f"missing nav or CTA anchor {href}")
        section_ids = set(re.findall(r'<section[^>]+id="([^"]+)"', raw))
        for href in NAV_HREFS:
            anchor = href.lstrip("#")
            if anchor == "contact":
                contact_html = CONTACT_BLOCK.read_text(encoding="utf-8")
                self.assertIn('id="contact"', contact_html)
            else:
                self.assertIn(anchor, section_ids, msg=f"missing section id={anchor}")


if __name__ == "__main__":
    unittest.main()
#!/usr/bin/env python3
"""Menu font v1 — shared CSS and sitewide include wiring."""
import pathlib
import unittest

ROOT = pathlib.Path(__file__).resolve().parents[1]
FONT_CSS = ROOT / "template/css/lireate-sidebar-font-v1.css"
INC = ROOT / "pages/services/_shared/lireate-sitewide-sidebar-v7.inc.php"
INSTALL = ROOT / "scripts/lireate_sitewide_sidebar_v7_install.py"


class SidebarFontV1Tests(unittest.TestCase):
    def test_font_css_loads_inter_and_manrope_faces(self):
        text = FONT_CSS.read_text(encoding="utf-8")
        self.assertIn("@font-face", text)
        self.assertIn("/template/fonts/inter/inter-cyrillic.woff2", text)
        self.assertIn("/template/fonts/manrope/manrope-cyrillic.woff2", text)
        self.assertIn("font-display: swap", text)
        self.assertIn("#leftSideBar", text)
        self.assertIn("Inter, Manrope", text)

    def test_sitewide_inc_links_menu_font_after_v7_css(self):
        text = INC.read_text(encoding="utf-8")
        i_v7 = text.find("lireate-sitewide-sidebar-v7.css")
        i_font = text.find("lireate-sidebar-font-v1.css")
        self.assertGreater(i_v7, 0)
        self.assertGreater(i_font, i_v7)

    def test_install_assets_list_includes_font_bundle(self):
        text = INSTALL.read_text(encoding="utf-8")
        self.assertIn("lireate-sidebar-font-v1.css", text)
        self.assertIn("template/fonts/inter/inter-cyrillic.woff2", text)
        self.assertIn("lireate-sidebar-font-v1.css", text.split("HEAD = (", 1)[1])


if __name__ == "__main__":
    unittest.main()
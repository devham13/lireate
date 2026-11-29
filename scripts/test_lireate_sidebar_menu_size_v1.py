#!/usr/bin/env python3
"""Sidebar menu size v1 — CSS + install wiring."""
import pathlib
import re
import unittest

ROOT = pathlib.Path(__file__).resolve().parents[1]
MENU_SIZE_CSS = ROOT / "template/css/lireate-sidebar-menu-size-v1.css"
INC = ROOT / "pages/services/_shared/lireate-sitewide-sidebar-v7.inc.php"
INSTALL = ROOT / "scripts/lireate_sitewide_sidebar_v7_install.py"


class SidebarMenuSizeV1Tests(unittest.TestCase):
    def test_menu_size_css_targets_sizes_dots_and_chevron(self):
        text = MENU_SIZE_CSS.read_text(encoding="utf-8")
        self.assertIn("font-size: 16px", text)
        self.assertIn("font-size: 14px", text)
        self.assertIn("leftSideNaviInSection::before", text)
        self.assertIn("leftSideArrow::before", text)
        self.assertIn("data:image/svg+xml", text)

    def test_sitewide_inc_links_menu_size_after_font_css(self):
        text = INC.read_text(encoding="utf-8")
        i_font = text.find("lireate-sidebar-font-v1.css")
        i_size = text.find("lireate-sidebar-menu-size-v1.css")
        self.assertGreater(i_font, 0)
        self.assertGreater(i_size, i_font)
        self.assertIn("20261129s1", text)

    def test_install_head_includes_menu_size_bundle(self):
        text = INSTALL.read_text(encoding="utf-8")
        self.assertIn("lireate-sidebar-menu-size-v1.css", text)
        head = text.split("HEAD = (", 1)[1].split(")", 1)[0]
        self.assertIn("lireate-sidebar-menu-size-v1.css", head)
        self.assertIn("20261129s1", text)


if __name__ == "__main__":
    unittest.main()
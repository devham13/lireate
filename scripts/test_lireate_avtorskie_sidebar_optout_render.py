#!/usr/bin/env python3
"""Simulate post-publish sidebar head injection on avtorskie_prava opt-out page."""
import pathlib
import sys
import tempfile
import unittest

sys.path.insert(0, str(pathlib.Path(__file__).resolve().parent))
import lireate_sitewide_sidebar_v7_install as sidebar_v7


class AvtorskieSidebarOptoutRenderTests(unittest.TestCase):
    def test_overlay_patch_does_not_inject_v7_head(self):
        src = (
            sidebar_v7.REPO_HOME
            / "pages"
            / "services"
            / "avtorskie-prava-design"
            / "index.php"
        )
        self.assertTrue(src.is_file(), "missing service index in repo")
        original = src.read_bytes()
        self.assertTrue(sidebar_v7.index_opts_out_of_sidebar_v7(original))
        rel = pathlib.Path("avtorskie_prava/index.php")
        patched = sidebar_v7.patch_head(original, rel)
        self.assertNotIn(sidebar_v7.VERSION.encode(), patched)
        self.assertIn(sidebar_v7.SIDEBAR_V7_OPT_OUT_BYTES, patched)

    def test_injected_head_plus_opt_out_body_js_guard(self):
        js = (sidebar_v7.REPO_HOME / "template/js/lireate-sitewide-sidebar-v7.js").read_text(
            encoding="utf-8"
        )
        self.assertIn('data-lsv7-opt-out', js)
        self.assertIn("sidebarOptOut", js)


if __name__ == "__main__":
    unittest.main()
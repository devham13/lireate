#!/usr/bin/env python3
"""After home Light V4 CSS copy, performance rebundle must embed centering rules into main.php bundles."""

import re
import shutil
import sys
import tempfile
import unittest
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
sys.path.insert(0, str(REPO / "scripts"))

import lireate_home_light_v4_install_lib as home_lib  # noqa: E402


class HomePerformanceRebundleTests(unittest.TestCase):
    def test_rebundle_embeds_home_center_rules(self):
        tmp = Path(tempfile.mkdtemp(prefix="lireate-home-rebundle-"))
        docroot = tmp / "docroot"
        backup = tmp / "backups"
        try:
            main_rel = docroot / "template" / "main.php"
            main_rel.parent.mkdir(parents=True, exist_ok=True)
            main_rel.write_text(
                "<!doctype html><html><head>\n"
                '<link rel="stylesheet" href="/template/css/lireate-home-light-v4.css?v=old">\n'
                '<link rel="stylesheet" href="/template/css/lireate-light-v4.css?v=old">\n'
                "</head><body class=\"lireate-home-light-v4 lireate-theme-light-v4\"></body></html>",
                encoding="utf-8",
            )
            css_dst = docroot / "template/css/lireate-home-light-v4.css"
            css_dst.parent.mkdir(parents=True, exist_ok=True)
            shutil.copy(REPO / "template/css/lireate-home-light-v4.css", css_dst)
            shutil.copy(REPO / "template/css/lireate-light-v4.css", docroot / "template/css/lireate-light-v4.css")

            changed, notes = home_lib.rebuild_performance_bundles(docroot, backup_dir=backup)
            self.assertTrue(changed, notes)

            main_text = main_rel.read_text(encoding="utf-8")
            m = re.search(r"lireate-bundle-([a-f0-9]+)\.css", main_text)
            self.assertIsNotNone(m, main_text)
            bundle = docroot / "template/css" / ("lireate-bundle-" + m.group(1) + ".css")
            css = bundle.read_text(encoding="utf-8")
            self.assertIn(":not(.lsv7-managed)", css)
            self.assertIn("html:has(#leftSideBar)", css)
        finally:
            shutil.rmtree(tmp, ignore_errors=True)


if __name__ == "__main__":
    unittest.main()
#!/usr/bin/env python3
from __future__ import print_function

import tempfile
import unittest
from pathlib import Path

REPO_BASE = Path(__file__).resolve().parents[1]
from lireate_seo_audit_20261209_install_lib import fix_template_url_css, patch_main_php  # noqa: E402


class AuditInstallLibTest(unittest.TestCase):
    def test_patch_main_php(self):
        text = ".x { background: url(template/img/li.svg); }"
        out, changed = patch_main_php(text)
        self.assertTrue(changed)
        self.assertIn("url(/template/img/li.svg)", out)

    def test_plan_includes_sidebar(self):
        from lireate_seo_audit_20261209_install_lib import plan_audit_file_patches

        with tempfile.TemporaryDirectory() as tmp:
            web_path = Path(tmp)
            (web_path / "template").mkdir()
            main = web_path / "template" / "main.php"
            main.write_text("url(template/img/li.svg)", encoding="utf-8")
            plan = plan_audit_file_patches(web_path, REPO_BASE)
            self.assertIn(Path("template/parts/leftSideNav.php"), plan)
            self.assertIn(Path("template/main.php"), plan)


if __name__ == "__main__":
    unittest.main()
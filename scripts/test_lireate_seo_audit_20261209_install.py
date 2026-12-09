#!/usr/bin/env python3
from __future__ import print_function

import tempfile
import unittest
from pathlib import Path

REPO_BASE = Path(__file__).resolve().parents[1]
from lireate_seo_audit_20261209_install_lib import (  # noqa: E402
    fix_template_url_css,
    patch_left_side_nav_in_place,
    patch_main_php,
)


class AuditInstallLibTest(unittest.TestCase):
    def test_patch_main_php(self):
        text = ".x { background: url(template/img/li.svg); }"
        out, changed = patch_main_php(text)
        self.assertTrue(changed)
        self.assertIn("url(/template/img/li.svg)", out)

    def test_patch_left_side_nav_absolute_findtz(self):
        sample = '<a href="https://example.test/findtz">X</a>'
        out, changed = patch_left_side_nav_in_place(sample)
        self.assertTrue(changed)
        self.assertIn("https://example.test/findtz/", out)

    def test_patch_left_side_nav_preserves_telegram(self):
        sample = (
            '<a href="/findtz" class="leftSideNaviInSection">X</a>'
            '<a class="lsn-soc--tg" href="https://t.me/lireate_patent">TG</a>'
        )
        out, changed = patch_left_side_nav_in_place(sample)
        self.assertTrue(changed)
        self.assertIn('href="/findtz/"', out)
        self.assertIn("https://t.me/lireate_patent", out)

    def test_plan_no_whole_file_from_repo(self):
        from lireate_seo_audit_20261209_install_lib import plan_audit_file_patches

        with tempfile.TemporaryDirectory() as tmp:
            web_path = Path(tmp)
            (web_path / "template" / "parts").mkdir(parents=True)
            nav = web_path / "template" / "parts" / "leftSideNav.php"
            nav.write_text(
                '<a href="/findtz">x</a><a href="https://t.me/lireate_patent">tg</a>',
                encoding="utf-8",
            )
            main = web_path / "template" / "main.php"
            main.write_text("url(template/img/li.svg)", encoding="utf-8")
            plan = plan_audit_file_patches(web_path, REPO_BASE)
            self.assertIn(Path("template/parts/leftSideNav.php"), plan)
            nav_out = plan[Path("template/parts/leftSideNav.php")].decode("utf-8")
            self.assertIn("t.me/lireate_patent", nav_out)
            self.assertIn('href="/findtz/"', nav_out)


if __name__ == "__main__":
    unittest.main()
#!/usr/bin/env python3
"""Top nav centering: CSS + boot (без topnav в warm-v1-head)."""
import pathlib
import unittest

ROOT = pathlib.Path(__file__).resolve().parents[1]
CSS = ROOT / "pages/services/_shared/lireate-svc-topnav-center.css"
WARM_HEAD = ROOT / "pages/services/_shared/lireate-service-warm-v1-head.inc.php"  # pragma: allowlist secret
BOOT = ROOT / "pages/services/_shared/lireate-svc-topnav-center-boot.inc.php"  # pragma: allowlist secret
TOPNAV_HEAD = ROOT / "pages/services/_shared" / "lireate-svc-topnav-center-head.inc.php"  # pragma: allowlist secret
VER = "20261225-topnav1"
SITEVIDE_FRAGMENT = "body.lireate-svc-body.lireate-theme-light-v4"


class SvcTopnavCenterTests(unittest.TestCase):
    def _css_copies(self):
        yield CSS
        for p in sorted(ROOT.glob("pages/services/*/assets/lireate-shared/lireate-svc-topnav-center.css")):
            if "avtorskie-prava-design" in str(p):
                continue
            if p.resolve() != CSS.resolve():
                yield p

    def test_shared_css_has_sitewide_rules(self):
        text = CSS.read_text(encoding="utf-8")
        self.assertIn("lireate-svc-topnav-center", text)
        self.assertIn(SITEVIDE_FRAGMENT, text)
        self.assertIn(":has(.lx-nav-shell > header.lx-nav-pill)", text)
        self.assertIn(":has(#leftSideBar)", text)
        self.assertIn("--lx-svc-nav-gap-below", text)
        self.assertIn("grid-template-columns", text)
        self.assertIn("body.dogovory-layout", text)
        self.assertIn("lireate-site-warm-v1.lireate-svc-body", text)
        self.assertIn("display: flex !important", text)

    def test_warm_head_does_not_include_topnav(self):
        warm = WARM_HEAD.read_text(encoding="utf-8")
        self.assertNotIn("lireate-svc-topnav-center-head", warm)
        self.assertNotIn("lireate-svc-topnav-center.css", warm)

    def test_boot_and_head_exist(self):
        self.assertTrue(BOOT.is_file())
        boot = BOOT.read_text(encoding="utf-8")
        self.assertIn("lireate-svc-topnav-center-head.inc.php", boot)
        topnav = TOPNAV_HEAD.read_text(encoding="utf-8")
        self.assertIn("lireate-topnav-center", topnav)
        self.assertIn(VER, topnav)

    def test_lx_nav_pages_require_boot_in_index(self):
        for rel in (
            "pages/services/registraciya-tovarnogo-znaka/index.php",
            "pages/services/prodlenie-tovarnogo-znaka/index.php",
            "pages/services/dogovory/index.php",
        ):
            html = (ROOT / rel).read_text(encoding="utf-8")
            self.assertIn("lireate-svc-topnav-center-boot.inc.php", html, msg=rel)
            self.assertIn("lireate-service-warm-v1-head", html, msg=rel)

    def test_braces_balanced_and_no_bare_body_display_none(self):
        for path in self._css_copies():
            text = path.read_text(encoding="utf-8")
            self.assertEqual(text.count("{"), text.count("}"), msg=str(path))
            lowered = text.lower()
            self.assertNotIn("body{display:none", lowered.replace(" ", ""))
            self.assertNotIn("body{display:none!important", lowered.replace(" ", ""))
            self.assertNotIn("html{display:none", lowered.replace(" ", ""))
            self.assertNotIn("main{display:none", lowered.replace(" ", ""))


if __name__ == "__main__":
    unittest.main()
#!/usr/bin/env python3
"""Top nav centering: shared CSS + warm head include (правило 24.12.2026)."""
import pathlib
import unittest

ROOT = pathlib.Path(__file__).resolve().parents[1]
CSS = ROOT / "pages/services/_shared/lireate-svc-topnav-center.css"
WARM_HEAD = ROOT / "pages/services/_shared/lireate-service-warm-v1-head.inc.php"  # pragma: allowlist secret
TOPNAV_HEAD = ROOT / "pages/services/_shared" / "lireate-svc-topnav-center-head.inc.php"  # pragma: allowlist secret
VER = "20261224-topnav2"
SITEVIDE_FRAGMENT = "body.lireate-svc-body.lireate-theme-light-v4:not(.dogovory-layout)"


class SvcTopnavCenterTests(unittest.TestCase):
    def test_shared_css_has_sitewide_rules(self):
        text = CSS.read_text(encoding="utf-8")
        self.assertIn("lireate-svc-topnav-center", text)
        self.assertIn(SITEVIDE_FRAGMENT, text)
        self.assertIn(":has(.lx-nav-shell > header.lx-nav-pill)", text)
        self.assertIn(":has(#leftSideBar)", text)
        self.assertIn("--lx-svc-nav-gap-below", text)
        self.assertIn("grid-template-columns", text)

    def test_warm_head_includes_topnav_head(self):
        warm = WARM_HEAD.read_text(encoding="utf-8")
        self.assertIn("lireate-svc-topnav-center-head.inc.php", warm)
        topnav = TOPNAV_HEAD.read_text(encoding="utf-8")
        self.assertIn("lireate-topnav-center", topnav)
        self.assertIn(VER, topnav)
        self.assertIn("dogovory", topnav)

    def test_warm_service_pages_get_head_via_sync(self):
        for rel in (
            "pages/services/registraciya-tovarnogo-znaka/index.php",
            "pages/services/zashchita-avtorskih-prav/index.php",
            "pages/services/patentnye-zadachi-poshliny-registraciya/index.php",
        ):
            html = (ROOT / rel).read_text(encoding="utf-8")
            self.assertIn("lireate-service-warm-v1-head", html, msg=rel)  # pragma: allowlist secret

if __name__ == "__main__":
    unittest.main()
#!/usr/bin/env python3
import pathlib
import unittest

ROOT = pathlib.Path(__file__).resolve().parents[1]
SERVICES = ROOT / "pages" / "services"
SHARED_BLOCKS = SERVICES / "_shared/blocks"


class BreadcrumbPlainLinkTests(unittest.TestCase):
    def test_shared_blocks_are_ui_empty(self):
        for name in ("lireate-breadcrumbs.inc.php", "lireate-patent-breadcrumbs.inc.php"):
            text = (SHARED_BLOCKS / name).read_text(encoding="utf-8")
            self.assertNotIn("<nav", text)
            self.assertIn("return", text)

    def test_breadcrumbs_js_demotes_legacy_dropdown(self):
        js = (SERVICES / "_shared/lireate-breadcrumbs.js").read_text(encoding="utf-8")
        self.assertIn("lx-breadcrumb-services-trigger", js)
        self.assertIn('/uslugi/', js)

    def test_light_v4_css_hides_legacy_breadcrumb_trigger(self):
        css = (SERVICES / "_shared/lireate-light-v4.css").read_text(encoding="utf-8")
        self.assertIn("lx-breadcrumb-services-trigger", css)
        self.assertIn("display:none", css)
        self.assertIn(".lx-breadcrumbs", css)

    def test_service_dark_hides_visible_breadcrumbs(self):
        css = (SERVICES / "_shared/lireate-service-dark.css").read_text(encoding="utf-8")
        self.assertIn(".lx-breadcrumbs", css)
        self.assertIn("display: none", css)

    def test_service_indexes_no_dropdown_markup_or_js(self):
        for index in SERVICES.glob("*/index.php"):
            if index.parent.name.startswith("_"):
                continue
            body = index.read_text(encoding="utf-8")
            self.assertNotIn("lx-breadcrumb-services", body, msg=str(index))
            self.assertNotIn("lireate-breadcrumbs.js", body, msg=str(index))

    def test_dogovory_has_top_nav_without_visible_breadcrumbs(self):
        index = SERVICES / "dogovory/index.php"
        body = index.read_text(encoding="utf-8")
        self.assertIn('class="lx-nav-pill"', body)
        self.assertNotIn("blocks/lireate-breadcrumbs.inc.php", body)
        self.assertNotIn("lireate-service-breadcrumbs-dropdown.inc.php", body)
        self.assertIn("BreadcrumbList", body)


if __name__ == "__main__":
    unittest.main()
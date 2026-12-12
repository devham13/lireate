#!/usr/bin/env python3
"""Footer unify: shared lib + CMS overlay markers."""

import unittest
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
LIB = REPO / "pages/_shared/lireate-cms-sitewide-footer-lib.php"
CSS = REPO / "template/css/lireate-cms-pages-light-v4.css"


class FooterUnifyTests(unittest.TestCase):
    def test_shared_lib_functions(self):
        text = LIB.read_text(encoding="utf-8")
        self.assertIn("lireate_cms_sitewide_footer_enqueue", text)
        self.assertIn("lireate_cms_sitewide_footer_render", text)
        self.assertIn("lireate_blog_render_service_footer", text)
        self.assertIn("lireate-footer-unify-v1", text)
        self.assertIn("lireate_cms_sitewide_footer_enqueue(array());", text)
        self.assertIn("lireate-home-footer-parity-v1.css", text)
        self.assertIn("lireate_cms_sitewide_footer_post_render_link", text)

    def test_home_footer_parity_css_scoped(self):
        css = (REPO / "template/css/lireate-home-footer-parity-v1.css").read_text(
            encoding="utf-8"
        )
        self.assertIn("body.lireate-home-light-v4 footer.lx-site-footer", css)
        self.assertIn("lx-site-footer-social-btn--tg", css)
        self.assertIn("!important", css)

    def test_findtz_footer_not_white_override(self):
        css = (
            REPO
            / "pages/services/proverka-tovarnogo-znaka/assets/findtz-topnav-center.css"
        ).read_text(encoding="utf-8")
        self.assertNotIn("footer.lx-site-footer {\n  background:#fff", css)
        self.assertIn("lireate-service-dark.css", css)

    def test_cms_pages_hook_css(self):
        text = CSS.read_text(encoding="utf-8")
        self.assertIn("lireate-footer-unify-v1", text)
        self.assertIn("footer.lx-site-footer", text)

    def test_overlay_install_lists_new_assets(self):
        inst = (REPO / "scripts/lireate_cms_light_v4_overlay_install.py").read_text(encoding="utf-8")
        self.assertIn("lireate-cms-sitewide-footer-lib.php", inst)
        self.assertIn("template/page/uslugi", inst)

    def test_portfolio_reviews_wire_footer(self):
        pf = (REPO / "template/page/lireate-portfolio-cms.inc.php").read_text(encoding="utf-8")
        rv = (REPO / "template/page/lireate-reviews-cms.inc.php").read_text(encoding="utf-8")
        self.assertIn("lireate_cms_sitewide_footer_enqueue", pf)
        self.assertIn("lireate_cms_sitewide_footer_render", pf)
        self.assertIn("lireate_cms_sitewide_footer_enqueue", rv)
        self.assertIn("lireate_cms_sitewide_footer_render", rv)


if __name__ == "__main__":
    unittest.main()
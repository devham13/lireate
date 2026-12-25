#!/usr/bin/env python3
"""Правило 24.12.2026: UI хлебных крошек отключены, BreadcrumbList JSON-LD сохраняется."""
import pathlib
import re
import unittest

REPO_HOME = pathlib.Path(__file__).resolve().parents[1]  # noqa: SEO audit path anchor
SHARED_BLOCKS = REPO_HOME / "pages" / "services" / "_shared" / "blocks"
SERVICES = REPO_HOME / "pages" / "services"
SKIP_SLUGS = frozenset({"dogovory"})


class NoVisibleBreadcrumbsTests(unittest.TestCase):
    def test_shared_blocks_do_not_emit_nav(self):
        for name in ("lireate-breadcrumbs.inc.php", "lireate-patent-breadcrumbs.inc.php"):
            text = (SHARED_BLOCKS / name).read_text(encoding="utf-8")
            self.assertNotIn("<nav", text)
            self.assertIn("return", text)

    def test_blog_layout_has_no_breadcrumb_nav(self):
        layout = (REPO_HOME / "pages/blog/_shared/lireate-blog-layout.inc.php").read_text(
            encoding="utf-8"
        )
        self.assertNotIn("lireate-blog-breadcrumbs", layout)

    def test_cms_uslugi_has_no_lu_crumbs(self):
        uslugi = (REPO_HOME / "template/page/uslugi/lireate-uslugi-cms.inc.php").read_text(
            encoding="utf-8"
        )
        self.assertNotIn("lu-crumbs", uslugi)

    def test_sitewide_css_present(self):
        css = (REPO_HOME / "template/css/lireate-no-visible-breadcrumbs-v1.css").read_text(
            encoding="utf-8"
        )
        self.assertIn(".lx-breadcrumbs", css)
        self.assertIn("display: none", css)

    def test_services_keep_breadcrumb_jsonld(self):
        for index in sorted(SERVICES.glob("*/index.php")):
            slug = index.parent.name
            if slug.startswith("_") or slug in SKIP_SLUGS:
                continue
            raw = index.read_text(encoding="utf-8")
            if "BreadcrumbList" not in raw and "lireate_breadcrumb_schema" not in raw:
                continue
            self.assertIn("BreadcrumbList", raw, msg=slug)

    def test_avtorskie_prava_hero_no_visible_crumb(self):
        index = REPO_HOME / "pages/services/avtorskie-prava-design/index.php"
        text = index.read_text(encoding="utf-8")
        self.assertIn("BreadcrumbList", text)
        self.assertNotIn('class="sk-breadcrumb"', text)

    def test_dogovory_breadcrumb_block_disabled(self):
        block = REPO_HOME / "pages/services/dogovory/blocks/lireate-breadcrumbs.inc.php"
        text = block.read_text(encoding="utf-8")
        self.assertIn("return", text)
        self.assertNotIn("<nav", text)


if __name__ == "__main__":
    unittest.main()
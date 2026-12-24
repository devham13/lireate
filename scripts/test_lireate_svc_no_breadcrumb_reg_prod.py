#!/usr/bin/env python3
"""Visible breadcrumb UI отключён на всех страницах услуг (JSON-LD сохраняется)."""
import pathlib
import unittest

REPO_HOME = pathlib.Path(__file__).resolve().parents[1]
SERVICES = REPO_HOME / "pages" / "services"
SKIP = frozenset({"dogovory"})


class ServiceNoVisibleBreadcrumbTests(unittest.TestCase):
    def test_shared_blocks_emit_no_nav(self):
        for slug in (
            "registraciya-tovarnogo-znaka",
            "prodlenie-tovarnogo-znaka",
            "registraciya-tovarnogo-znaka-v-kitae",
        ):
            block = SERVICES / slug / "blocks/lireate-breadcrumbs.inc.php"
            text = block.read_text(encoding="utf-8")
            self.assertNotIn("<nav", text, slug)

    def test_flagship_pages_keep_breadcrumb_jsonld(self):
        for slug, title in (
            ("registraciya-tovarnogo-znaka", "Регистрация товарного знака"),
            ("prodlenie-tovarnogo-znaka", "Продление товарного знака"),
        ):
            text = (SERVICES / slug / "index.php").read_text(encoding="utf-8")
            self.assertIn("BreadcrumbList", text, slug)
            self.assertIn(title, text, slug)


if __name__ == "__main__":
    unittest.main()
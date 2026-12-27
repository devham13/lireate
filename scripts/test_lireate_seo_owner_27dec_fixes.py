#!/usr/bin/env python3
"""SEO block owner-approved 2026-12-27: regression tests without PHP CLI."""

from __future__ import print_function

import json
import re
import unittest
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
DATA = REPO / "data"
sys_path = Path(__file__).resolve().parent
import sys

sys.path.insert(0, str(sys_path))
from lireate_seo_output_fixes_lib import apply_output_fixes  # noqa: E402


class Owner27DecSeoFixesTest(unittest.TestCase):
    def test_runtime_classifies_cms_hubs_as_cms(self):
        rt = (DATA / "lireate-seo-runtime.php").read_text(encoding="utf-8")
        self.assertIn("lireate_seo_cms_hubs_with_slash", rt)
        self.assertIn("'uslugi', 'contacts', 'avtor'", rt)
        self.assertRegex(
            rt,
            r"in_array\(\$first, lireate_seo_cms_hubs_with_slash\(\), true\)\)\s*\{\s*return 'cms'",
        )

    def test_schema_uslugi_collection_page(self):
        schema = (DATA / "lireate-seo-schema.inc.php").read_text(encoding="utf-8")
        self.assertIn("lireate_seo_uslugi_hub_itemlist_elements", schema)
        self.assertIn("CollectionPage", schema)
        self.assertIn("lireate_seo_uslugi_hub_itemlist_elements", schema)
        self.assertIn("itemListElement", schema)

    def test_render_catalog_collection_schema(self):
        cat = (REPO / "pages/services/_landing/render-catalog.php").read_text(encoding="utf-8")
        self.assertIn("CollectionPage", cat)
        self.assertIn("ItemList", cat)
        self.assertIn("catalog_list_items", cat)

    def test_og_sync_flags_for_hubs(self):
        overrides = json.loads((DATA / "lireate-seo-cms-overrides.json").read_text(encoding="utf-8"))
        for slug in ("uslugi", "contacts", "avtor"):
            self.assertTrue(overrides.get(slug, {}).get("og_sync"), slug)

    def test_output_fix_injects_og_for_contacts(self):
        html = (
            "<html><head><title>Контакты патентного бюро Лирейт — телефоны и адрес</title>"
            '<meta name="description" content="Телефоны +7 (960) 048-49-57 и +7 (499) 938-45-95.">'
            '<meta property="og:url" content="https://example.test/contacts/" />'
            '<meta property="og:type" content="website" />'
            '<meta property="og:image" content="https://example.test/og.jpg" />'
            "</head><body></body></html>"
        )
        import os

        os.environ["REQUEST_URI"] = "/contacts/"
        out = apply_output_fixes(html)
        self.assertIn('property="og:title" content="Контакты патентного бюро Лирейт — телефоны и адрес"', out)
        self.assertIn("og:description", out)
        self.assertIn("+7 (960) 048-49-57", out)

    def test_index_php_301_snippet_present(self):
        snippet = REPO / "shared/lireate-htaccess-index-php-301.rules"
        self.assertTrue(snippet.is_file(), "snippet missing in repo")
        text = snippet.read_text(encoding="utf-8")
        self.assertIn("R=301", text)
        self.assertIn("index\\.php", text)
        self.assertNotRegex(text, r"Rewrite(?:Cond|Rule).*#")


if __name__ == "__main__":
    unittest.main()
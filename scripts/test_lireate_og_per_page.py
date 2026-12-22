#!/usr/bin/env python3
"""OG registry: unique template JPEGs, no legacy paths, service-page exceptions."""
from __future__ import annotations

import json
import re
import unittest
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
REGISTRY = REPO / "data" / "lireate-og-pages.json"
OG_DIR = REPO / "template" / "images" / "og"

AVTORSKIE_PRAVA_ASSET = (
    REPO / "pages/services/avtorskie-prava-design/assets/og/lireate-avtorskie-prava-og.jpg"
)


class OgRegistryTest(unittest.TestCase):
    def _pages(self) -> dict:
        data = json.loads(REGISTRY.read_text(encoding="utf-8"))
        return data.get("pages") or {}

    def test_avtorskie_prava_managed_by_service_page(self):
        row = self._pages()["avtorskie_prava"]
        self.assertEqual(row.get("og_managed"), "service-page")
        self.assertEqual(row.get("image"), "")
        self.assertEqual(
            row.get("service_og_asset"),
            "pages/services/avtorskie-prava-design/assets/og/lireate-avtorskie-prava-og.jpg",
        )
        self.assertFalse((OG_DIR / "avtorskie_prava-light-v4-v4.jpg").is_file())

    def test_registry_photo_not_under_template_og(self):
        for key, row in self._pages().items():
            photo = (row.get("photo") or "").strip()
            if not photo:
                continue
            self.assertNotIn(
                "/template/images/og/",
                photo,
                msg=f"{key}: photo must not be a generated OG JPEG",
            )

    def test_service_og_asset_path_under_service_dir(self):
        row = self._pages()["avtorskie_prava"]
        rel = row.get("service_og_asset") or ""
        self.assertTrue(rel.startswith("pages/services/avtorskie-prava-design/"))

    def test_service_pages_pass_defined_site_base(self):
        for page in sorted((REPO / "pages/services").glob("*/index.php")):
            text = page.read_text(encoding="utf-8")
            call = re.search(r"lireate_service_resolve_og_urls\(\$path, \$(\w+),", text)
            if not call:
                continue
            self.assertRegex(
                text[: call.start()],
                r"(?m)^\$" + call.group(1) + r"\s*=",
                msg=f"{page}: ${call.group(1)} is not defined",
            )


if __name__ == "__main__":
    unittest.main()

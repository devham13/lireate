#!/usr/bin/env python3
"""Guards for site-wide warm rollout."""

from __future__ import annotations

import re
import unittest
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
SITE_WARM = REPO / "template" / "css" / "lireate-site-warm-v1.css"
EXCL = REPO / "data" / "lireate-warm-exclusions.generated.php"
LIB = REPO / "pages" / "_shared" / "lireate-site-warm-v1-lib.php"


class SiteWarmTests(unittest.TestCase):
    def test_site_warm_tokens(self):
        css = SITE_WARM.read_text(encoding="utf-8").lower()
        self.assertIn("lireate-site-warm-v1-install:v1", css)
        self.assertIn("--lsw-page:#f8f6f2", css.replace(" ", ""))
        self.assertIn("overflow-x:clip", css.replace(" ", ""))
        self.assertNotRegex(css, r"body[^{]*\{[^}]*overflow-x:\s*hidden")

    def test_exclusions_count(self):
        text = EXCL.read_text(encoding="utf-8")
        slugs = re.findall(r"'([a-z0-9_]+)'", text)
        self.assertGreaterEqual(len(slugs), 178)
        self.assertIn("zapatentovat_nazvanie", slugs)

    def test_lib_path_excludes_catalog(self):
        lib = LIB.read_text(encoding="utf-8")
        self.assertIn("uslugi_po_tovarnym_znakam", lib)
        self.assertIn("avtorskie_prava", lib)
        self.assertIn("lireate_site_warm_v1_print_styles", lib)


if __name__ == "__main__":
    unittest.main()
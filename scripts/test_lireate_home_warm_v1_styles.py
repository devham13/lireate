#!/usr/bin/env python3
# pragma: allowlist secret
"""Guards for lireate-home-warm-v1.css (overlay, no sidebar/footer paint)."""

import unittest
from pathlib import Path

REPO = Path(__file__).resolve().parent.parent
WARM = REPO / "template" / "css" / "lireate-home-warm-v1.css"
FONT = REPO / "template" / "css" / "lireate-home-font-v1.css"


class HomeWarmV1Tests(unittest.TestCase):
    def test_warm_file_tokens(self):
        css = WARM.read_text(encoding="utf-8")
        self.assertIn("--lhw-page:#f8f6f2", css.replace(" ", "").lower())
        self.assertIn("#lireate-home-light-v4", css)
        self.assertNotRegex(css, r"#lireate-home\s*\{[^}]*display:\s*block\s*!important")
        self.assertIn("clip-path:inset(0-100vmax)", css.replace(" ", "").lower())
        self.assertIn("label.lx-consent", css)
        self.assertNotRegex(css, r"body\.lireate-home[^\n]*#leftSideBar")
        self.assertNotRegex(css, r"#topBar[^}]*display:\s*flex\s*!important")
        self.assertNotRegex(
            css,
            r"body\.lireate-home-light-v4[^\{]*\{[^}]*overflow-x:\s*hidden",
        )
        self.assertIn("overflow-x:clip", css.replace(" ", "").lower())
        self.assertNotIn("lx-site-footer", css)

    def test_font_file_cyrillic_faces(self):
        text = FONT.read_text(encoding="utf-8")
        self.assertIn("manrope-cyrillic.woff2", text)
        self.assertIn("inter-tight-cyrillic.woff2", text)
        self.assertIn("font-weight: 400 800", text)
        self.assertIn(".lh4-brand-red", text)


if __name__ == "__main__":
    unittest.main()
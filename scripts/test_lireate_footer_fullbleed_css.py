#!/usr/bin/env python3
"""Guards: footer fullbleed must not use 100vw (scrollbar gap)."""

import unittest
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]


class FooterFullbleedCssTests(unittest.TestCase):
    def test_fullbleed_css_avoids_100vw(self):
        path = ROOT / "template" / "css" / "lireate-site-footer-fullbleed-v1.css"
        lines = [
            ln
            for ln in path.read_text(encoding="utf-8").splitlines()
            if ln.strip() and not ln.strip().startswith("/*") and "*/" not in ln
        ]
        text = "\n".join(lines)
        self.assertNotIn("100vw", text)

    def test_service_dark_footer_avoids_100vw_bleed(self):
        path = ROOT / "pages" / "services" / "_shared" / "lireate-service-dark.css"
        text = path.read_text(encoding="utf-8")
        idx = text.find(".lx-site-footer {")
        self.assertGreater(idx, -1)
        block = text[idx : idx + 400]
        self.assertNotIn("100vw", block)
        self.assertNotIn("50% - 50vw", block)


if __name__ == "__main__":
    unittest.main()
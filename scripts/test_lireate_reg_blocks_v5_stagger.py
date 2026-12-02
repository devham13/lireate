#!/usr/bin/env python3
"""Guards reg-blocks-v5 stagger when reveal target is also the stagger container (#risks)."""

import unittest
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
JS = ROOT / "pages/services/registraciya-tovarnogo-znaka/assets/reg-blocks-v5.js"
CSS = ROOT / "pages/services/registraciya-tovarnogo-znaka/assets/reg-blocks-v5.css"
RISKS = ROOT / "pages/services/registraciya-tovarnogo-znaka/blocks/lireate-reg-risks-cards.inc.php"


class RegBlocksV5StaggerTests(unittest.TestCase):
    def test_reveal_stagger_includes_self_when_block_is_stagger_root(self):
        text = JS.read_text(encoding="utf-8")
        self.assertIn("function revealStagger(block)", text)
        self.assertIn("getAttribute('data-lx-reg-stagger')", text)
        self.assertIn("groups.push(block)", text)

    def test_risks_markup_uses_combined_reveal_stagger_on_container(self):
        text = RISKS.read_text(encoding="utf-8")
        self.assertIn('data-lx-reg-reveal data-lx-reg-stagger', text)

    def test_css_fallback_when_reveal_visible_on_stagger_root(self):
        css = CSS.read_text(encoding="utf-8")
        self.assertIn("[data-lx-reg-reveal].lx-reg-reveal-visible[data-lx-reg-stagger] > *", css)


if __name__ == "__main__":
    unittest.main()
#!/usr/bin/env python3
"""CSS contract tests for CMS-embedded blog articles."""

import unittest
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
CSS = REPO / "pages/blog/_shared/lireate-blog-article.css"


class BlogCmsCssTests(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        cls.text = CSS.read_text(encoding="utf-8")

    def test_articlebox_shell_override(self):
        self.assertIn("#articleBox:has(.lireate-blog-page)", self.text)
        self.assertIn(".content:has(#articleBox .lireate-blog-page)", self.text)
        import re

        content_rule = re.search(
            r"\.content:has\(#articleBox \.lireate-blog-page\)\s*\{[^}]+\}",
            self.text,
            re.S,
        )
        self.assertIsNotNone(content_rule)
        self.assertNotIn("padding-left", content_rule.group(0))
        self.assertNotIn("margin-left", content_rule.group(0))
        articlebox_rule = re.search(
            r"#articleBox:has\(\.lireate-blog-page\)\s*\{[^}]+\}",
            self.text,
            re.S,
        )
        self.assertIsNotNone(articlebox_rule)
        self.assertNotIn("width:", articlebox_rule.group(0))
        self.assertNotIn("margin:", articlebox_rule.group(0))

    def test_h1_beats_legacy_articlebox(self):
        self.assertIn("#articleBox h1.lireate-blog-h1", self.text)
        self.assertIn("color: #fff !important", self.text)

    def test_prose_h2_display(self):
        self.assertIn("#articleBox .lireate-blog-prose h2", self.text)
        self.assertIn("Inter", self.text)
        self.assertNotIn("Unbounded", self.text)

    def test_tables_and_blockquote(self):
        self.assertIn("#articleBox .lireate-blog-prose blockquote", self.text)
        self.assertIn("#articleBox .lireate-blog-prose table", self.text)

    def test_desktop_article_triple_gap_layout(self):
        self.assertIn("display: contents", self.text)
        self.assertIn("padding-left: var(--lb-grid-gap)", self.text)
        self.assertIn("--lb-rail-pad-right: var(--lb-grid-gap)", self.text)
        self.assertIn("grid-column: 2", self.text)
        self.assertIn("minmax(0, 1fr)", self.text)
        self.assertIn("--lb-article-col-max: 1230px", self.text)

    def test_desktop_article_wide_cap_and_hero(self):
        self.assertIn("@media (min-width: 1921px)", self.text)
        self.assertIn("minmax(0, var(--lb-article-col-max, 1230px))", self.text)
        self.assertIn("max-width: 900px !important", self.text)
        self.assertIn("lireate-blog-collage-hero-wrap", self.text)

    def test_desktop_prose_full_main_width(self):
        self.assertIn("Prose на всю ширину колонки main", self.text)
        self.assertIn("#articleBox .lireate-blog-page .lireate-blog-prose p", self.text)
        self.assertIn("max-width: 100% !important", self.text)


if __name__ == "__main__":
    unittest.main()

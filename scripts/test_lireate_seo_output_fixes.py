#!/usr/bin/env python3
"""Unit tests for SEO output fixes (mirrors data/lireate-seo-output-fixes.inc.php)."""

from __future__ import print_function

import unittest

from lireate_seo_output_fixes_lib import apply_output_fixes  # noqa: E402


class SeoOutputFixesTest(unittest.TestCase):
    def test_fixes_li_svg_url(self):
        out = apply_output_fixes("background-image: url(template/img/li.svg);")
        self.assertIn("url(/template/img/li.svg)", out)
        self.assertNotIn("url(template/", out)

    def test_fixes_findtz_href(self):
        out = apply_output_fixes('<a href="/findtz">x</a>')
        self.assertIn('href="/findtz/"', out)

    def test_fixes_news_trailing_slash(self):
        out = apply_output_fixes('<a href="/news/">blog</a>')
        self.assertIn('href="/news"', out)

    def test_fixes_reg_tz_main(self):
        out = apply_output_fixes('<a href="/reg-tz-main">reg</a>')
        self.assertIn('href="/registraciya_tovarnogo_znaka/"', out)

    def test_fixes_absolute_findtz(self):
        out = apply_output_fixes('<a href="https://example.test/findtz">x</a>')
        self.assertIn('href="https://example.test/findtz/"', out)


if __name__ == "__main__":
    unittest.main()
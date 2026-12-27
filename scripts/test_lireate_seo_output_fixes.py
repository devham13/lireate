#!/usr/bin/env python3
"""Unit tests for SEO output fixes (mirrors data/lireate-seo-output-fixes.inc.php)."""

from __future__ import print_function

import os
import unittest

from lireate_seo_output_fixes_lib import apply_output_fixes  # noqa: E402


class SeoOutputFixesTest(unittest.TestCase):
    def test_fixes_li_svg_url(self):
        out = apply_output_fixes("background-image: url(template/img/li.svg);")
        self.assertIn("url(/template/img/li.svg)", out)
        self.assertNotIn("url(template/", out)

    def test_fixes_absolute_blog_slugs(self):
        out = apply_output_fixes(
            '<a href="https://example.test/neskolko_obektov_i_publikatsiy_kak_proveryat_raschet_trebovaniy">x</a>'
        )
        self.assertIn(
            "https://example.test/neskolko_obektov_i_publikatsiy_kak_proveryat_raschet_trebovaniy/",
            out,
        )

    def test_fixes_absolute_news_trailing_slash(self):
        out = apply_output_fixes('<a href="https://example.test/news/">blog</a>')
        self.assertIn('href="https://example.test/news"', out)

    def test_blog_article_strips_legacy_policy_footer(self):
        legacy = (
            '<footer class="">'
            '<div class="topLine"></div>'
            '<div class="flex paddingSection">'
            '<a href="/private_data/">Согласие</a>'
            '<a href="/politika_konfidencialnosti/">Политика</a>'
            "</div></footer>"
        )
        html = (
            '<body class="lireate-legacy-article-lu">'
            '<footer class="lx-site-footer" role="contentinfo">'
            '<div class="lx-site-footer-nav">'
            '<a href="/private_data">Согласие</a>'
            "</div></footer>"
            + legacy
            + "</body>"
        )
        out = apply_output_fixes(html)
        self.assertNotIn("topLine", out)
        self.assertEqual(out.count("</footer>"), 1)
        self.assertIn("lx-site-footer", out)

    def test_blog_article_injects_footer_tail_style(self):
        html = (
            '<body class="lireate-legacy-article-lu">'
            '<section id="articleBox"><footer class="lx-site-footer"></footer></section>'
            "</body>"
        )
        out = apply_output_fixes(html)
        self.assertIn('id="lireate-blog-article-footer-tail"', out)
        self.assertIn("padding-bottom:0!important", out)

    def test_news_list_not_stripped_without_article_marker(self):
        legacy = (
            '<footer class=""><div class="topLine"></div>'
            '<div class="flex paddingSection">'
            '<a href="/private_data/">Согласие</a></div></footer>'
        )
        html = '<body class="cms-default">' + '<footer class="lx-site-footer"></footer>' + legacy
        out = apply_output_fixes(html)
        self.assertIn("topLine", out)

    def test_home_inserts_business_profile_verification_meta(self):
        os.environ["REQUEST_URI"] = "/"
        html = "<html><head><meta charset=\"utf-8\"></head><body class=\"lireate-home-light-v4\"></body></html>"
        out = apply_output_fixes(html)
        self.assertEqual(out.lower().count('name="business-profile-verification"'), 1)
        self.assertIn(
            'content="oZqxMHDfoR-Sht6vXI_hBCicBfcISCc8Xk5Lxu97i24"',
            out,
        )
        head_end = out.lower().find("</head>")
        meta_pos = out.lower().find('name="business-profile-verification"')
        self.assertGreater(head_end, meta_pos)

    def test_home_business_meta_idempotent(self):
        os.environ["REQUEST_URI"] = "/"
        existing = (
            '<meta name="business-profile-verification" content="oZqxMHDfoR-Sht6vXI_hBCicBfcISCc8Xk5Lxu97i24">'
        )
        html = "<html><head>" + existing + "</head><body></body></html>"
        out = apply_output_fixes(html)
        self.assertEqual(out.lower().count('name="business-profile-verification"'), 1)

    def test_article_has_no_business_meta(self):
        os.environ["REQUEST_URI"] = "/some_article_slug/"
        html = (
            '<html><head></head><body class="lireate-legacy-article-lu">'
            '<footer class="lx-site-footer"></footer></body></html>'
        )
        out = apply_output_fixes(html)
        self.assertNotIn("business-profile-verification", out)

    def test_contacts_hub_og_from_title_description(self):
        import os

        os.environ["REQUEST_URI"] = "/uslugi/"
        html = (
            "<head><title>Услуги по интеллектуальной собственности — Лирейт</title>"
            '<meta name="description" content="Регистрация и проверка товарных знаков.">'
            '<meta property="og:type" content="website" />'
            '<meta property="og:image" content="https://example.test/og.jpg" />'
            "</head>"
        )
        out = apply_output_fixes(html)
        self.assertIn("og:title", out)
        self.assertIn("og:description", out)
        self.assertIn("Услуги по интеллектуальной собственности", out)

    def test_home_defer_and_team_lazy(self):
        html = (
            '<body class="lireate-home-light-v4">'
            '<script src="/registraciya_tovarnogo_znaka/assets/lireate-shared/lireate-lead-mail.js"></script>'
            '<article class="team-card"><img src="/x.webp" alt="n"></article>'
            "</body>"
        )
        out = apply_output_fixes(html)
        self.assertIn("defer", out)
        self.assertIn('loading="lazy"', out)


if __name__ == "__main__":
    unittest.main()
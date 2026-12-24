#!/usr/bin/env python3
import sys
import tempfile
import unittest
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parents[0]))
from lireate_sitemap_index_lib import (  # noqa: E402
    articles_group_key,
    build_sitemap_bundle,
    child_map_order,
    classify_path,
    load_config,
    sitemap_index_enabled,
)

SITE = "https://lireate.ru"  # pragma: allowlist secret


class TestSitemapIndexLib(unittest.TestCase):
    def test_classify_news_as_articles(self):
        self.assertEqual(classify_path("/news"), "articles")

    def test_config_enabled(self):
        cfg = load_config()
        self.assertTrue(sitemap_index_enabled(cfg))

    def test_child_maps_match_prod(self):
        cfg = load_config()
        self.assertEqual(
            child_map_order(cfg),
            (
                "sitemap-services.xml",
                "sitemap-articles.xml",
                "sitemap-mktu.xml",
                "sitemap-tools.xml",
                "sitemap-portfolio.xml",
                "sitemap-pages.xml",
            ),
        )
        self.assertEqual(articles_group_key(child_map_order(cfg)), "articles")

    def test_bundle_index_six_children_lireate_ru(self):
        rows = [
            {"seo_url": "test_article_slug", "datetime": 1700000000},
        ]
        bundle = build_sitemap_bundle(SITE, rows, load_config())
        index = bundle["sitemap.xml"]
        self.assertIn("<sitemapindex", index)
        self.assertNotIn("<urlset", index)
        for fname in child_map_order(load_config()):
            loc = "{0}/{1}".format(SITE, fname)
            self.assertIn("<loc>{0}</loc>".format(loc), index)
        self.assertNotIn("lireate.com", index)
        articles = bundle["sitemap-articles.xml"]
        self.assertIn("<loc>{0}/test_article_slug/</loc>".format(SITE), articles)
        self.assertIn("<loc>{0}/news</loc>".format(SITE), articles)
        self.assertIn("<lastmod>2023-11-14</lastmod>", articles)

    def test_flat_mode_when_disabled(self):
        cfg = dict(load_config())
        cfg["sitemap_index"] = dict(cfg.get("sitemap_index") or {})
        cfg["sitemap_index"]["enabled"] = False
        from lireate_fast_indexing import render_sitemaps  # noqa: E402

        out = render_sitemaps(SITE, [{"seo_url": "x", "datetime": 1}], cfg)
        self.assertIsInstance(out, str)
        self.assertIn("<urlset", out)
        self.assertNotIn("<sitemapindex", out)


class TestFastIndexingConfigPath(unittest.TestCase):
    def test_office_repo_env_json(self):
        from lireate_fast_indexing import load_sitemap_static_config  # noqa: E402

        with tempfile.TemporaryDirectory() as tmp:
            data = tmp + "/data"
            Path(data).mkdir()
            path = Path(data) / "lireate-sitemap-static.json"
            path.write_text(
                '{"sitemap_index": {"enabled": true}, "paths": []}',
                encoding="utf-8",
            )
            old = __import__("os").environ.get("LIREATE_OFFICE_REPO")
            try:
                __import__("os").environ["LIREATE_OFFICE_REPO"] = tmp
                __import__("os").environ.pop("LIREATE_SITEMAP_STATIC_JSON", None)
                cfg = load_sitemap_static_config()
                self.assertTrue(cfg["sitemap_index"]["enabled"])
            finally:
                if old is None:
                    __import__("os").environ.pop("LIREATE_OFFICE_REPO", None)
                else:
                    __import__("os").environ["LIREATE_OFFICE_REPO"] = old


class TestFastIndexingHelpers(unittest.TestCase):
    def test_normalize_trailing_slash(self):
        from lireate_fast_indexing import normalize_article_url  # noqa: E402

        self.assertEqual(
            normalize_article_url(SITE, "{0}/foo".format(SITE)),
            "{0}/foo/".format(SITE),
        )

    def test_render_sitemaps_index_mode(self):
        from lireate_fast_indexing import render_sitemaps  # noqa: E402

        out = render_sitemaps(
            SITE,
            [{"seo_url": "slug_1", "datetime": 1700000000}],
            load_config(),
        )
        self.assertIsInstance(out, dict)
        self.assertIn("sitemap-articles.xml", out)

    def test_sitemap_index_enabled_from_json(self):
        from lireate_fast_indexing import (  # noqa: E402
            _sitemap_index_enabled,
            load_sitemap_static_config,
        )

        cfg = load_sitemap_static_config()
        self.assertTrue(_sitemap_index_enabled(cfg))


if __name__ == "__main__":
    unittest.main()
#!/usr/bin/env python3
import unittest
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
ROBOTS = ROOT / "shared" / "robots.txt.yandex-recommended"


class RobotsRecommendedTests(unittest.TestCase):
    def test_has_yandex_clean_param_view(self):
        body = ROBOTS.read_text(encoding="utf-8")
        self.assertIn("Clean-param: view /", body)
        self.assertIn("Sitemap:", body)
        self.assertNotRegex(body, r"(?m)^\s*Disallow:\s*/\*\?")
        self.assertNotRegex(body, r"(?m)^\s*Disallow:\s*/\?")


if __name__ == "__main__":
    unittest.main()
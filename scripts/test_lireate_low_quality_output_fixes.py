#!/usr/bin/env python3
"""Unit tests for LOW_QUALITY page prose output fixes."""
from __future__ import print_function

import json
import shutil
import subprocess
import unittest
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]  # pragma: allowlist secret
DATA = ROOT / "data"  # pragma: allowlist secret


class LowQualityOutputFixesTest(unittest.TestCase):
    def test_mktu_prose_json_has_45_keys(self):
        path = DATA / "lireate-seo-mktu-class-prose.json"
        self.assertTrue(path.is_file(), str(path))
        data = json.loads(path.read_text(encoding="utf-8"))
        self.assertEqual(45, len(data))
        for n in ("20", "37", "42"):
            self.assertIn(n, data)
            self.assertTrue(data[n].get("description_paragraphs") or data[n].get("description_html"))

    def test_portfolio_prose_slugs(self):
        path = DATA / "lireate-portfolio-case-prose.json"
        data = json.loads(path.read_text(encoding="utf-8"))
        expected = {
            "avenue-deluxe",
            "avtopravo",
            "bentax",
            "berti",
            "doza",
            "elisa-hotels",
            "emiz",
            "estetic",
            "happy-mind",
            "nerud-grupp",
            "strigoon",
            "svoya-kultura",
            "vf",
        }
        self.assertEqual(expected, set(data.keys()))

    @unittest.skipUnless(shutil.which("php"), "php CLI not installed")
    def test_mktu_output_fix_injects(self):
        fixes = (DATA / "lireate-seo-output-fixes.inc.php").read_text(encoding="utf-8")
        self.assertIn("lireate_seo_output_fix_mktu_class_prose", fixes)
        self.assertIn("lireate_seo_output_fix_portfolio_case_prose", fixes)
        html = (
            '<div class="txt-content news-content">'
            "<h2>Описание</h2><p>Коротко.</p>"
            "<h2>К классу относятся:</h2><ul><li>x</li></ul>"
            "<h2>Товары:</h2><p>list</p></div>"
        )
        snippet = ROOT / "tmp-test-mktu-fix.php"  # pragma: allowlist secret
        snippet.write_text(
            "<?php\n"
            "$_SERVER['REQUEST_URI'] = '/20/';\n"
            "chdir(dirname(__FILE__) . '/..');\n"
            "require 'data/lireate-seo-output-fixes.inc.php';\n"
            "require 'data/lireate-seo-runtime.php';\n"
            "$html = " + repr(html) + ";\n"
            "echo lireate_seo_apply_output_fixes($html);\n",
            encoding="utf-8",
        )
        proc = subprocess.run(["php", str(snippet)], capture_output=True, text=True, cwd=str(ROOT))
        self.assertEqual(0, proc.returncode, proc.stderr)
        out = proc.stdout
        self.assertNotIn("Коротко.", out)
        self.assertIn("20 класс МКТУ", out)
        self.assertIn("Смежные классы", out)


if __name__ == "__main__":
    unittest.main()
#!/usr/bin/env python3
"""Unit tests for legacy mixed h2/h3 heading normalization."""

import subprocess
import unittest
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
LIB = REPO / "pages/blog/_shared/lireate-blog-lib.php"
PHP_SNIPPET = r"""
require {lib};
$html = {input};
$out = lireate_blog_prepare_body_html($html);
$toc = lireate_blog_extract_toc($out);
echo json_encode(array('html' => $out, 'toc' => $toc), JSON_UNESCAPED_UNICODE);
"""


def run_php(html_fragment: str) -> dict:
    import json

    php = PHP_SNIPPET.format(
        lib=repr(str(LIB)),
        input=repr(html_fragment),
    )
    try:
        proc = subprocess.run(
            ["php", "-r", php],
            capture_output=True,
            text=True,
            timeout=30,
            cwd=str(REPO),
        )
    except FileNotFoundError:
        raise unittest.SkipTest("php not installed")
    if proc.returncode != 0:
        raise AssertionError(proc.stderr or proc.stdout)
    return json.loads(proc.stdout)


class BlogHeadingNormalizeTests(unittest.TestCase):
    def test_h2_with_paragraph_splits_for_toc(self):
        raw = '<h2>Заголовок<br/>Длинный вводный абзац внутри тега.</h2>'
        data = run_php(raw)
        self.assertIn("Длинный вводный", data["html"])
        self.assertNotRegex(data["html"], r"<h2[^>]*>.*Длинный вводный.*</h2>")
        self.assertEqual(data["toc"][0]["text"], "Заголовок")

    def test_h2_with_nested_p(self):
        raw = "<h2>Только заголовок<p>Текст абзаца</p></h2>"
        data = run_php(raw)
        self.assertIn('class="lireate-blog-heading-lead"', data["html"])
        self.assertEqual(data["toc"][0]["text"], "Только заголовок")


if __name__ == "__main__":
    unittest.main()
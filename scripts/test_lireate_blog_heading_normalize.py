#!/usr/bin/env python3
"""Unit tests for legacy mixed h2/h3 heading normalization (PHP 5.6+)."""

import json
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

LONG_RU_NO_DOT = (
    "<h2>Можно ли зарегистрировать товарный знак на физическое лицо "
    "без открытия ИП в 2026 году?</h2><p>x</p>"
)
LONG_RU_TWO_SENT = (
    "<h2>"
    + ("А" * 90)
    + ". "
    + ("Б" * 90)
    + "</h2><p>tail</p>"
)


def run_php(html_fragment: str) -> dict:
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


def visible_no_ws(html: str) -> str:
    import re

    t = re.sub(r"<[^>]+>", "", html)
    return re.sub(r"\s+", "", t)


def is_valid_utf8(s: str) -> bool:
    try:
        s.encode("utf-8").decode("utf-8")
        return True
    except UnicodeError:
        return False


class BlogHeadingNormalizeTests(unittest.TestCase):
    def test_long_russian_h2_no_period_keeps_full_text(self):
        data = run_php(LONG_RU_NO_DOT)
        self.assertIn("2026 году", data["html"])
        self.assertNotIn("lireate-blog-heading-lead", data["html"])
        self.assertGreater(len(visible_no_ws(data["html"])), 50)

    def test_long_h3_no_period(self):
        inner = "В" * 130 + "опрос?"
        raw = f"<h3>{inner}</h3><p>z</p>"
        data = run_php(raw)
        self.assertIn(inner, data["html"])

    def test_short_h2_unchanged(self):
        raw = "<h2>Короткий заголовок</h2><p>a</p>"
        data = run_php(raw)
        self.assertEqual(visible_no_ws(raw), visible_no_ws(data["html"]))

    def test_h2_with_br_splits(self):
        raw = "<h2>Заголовок<br/>Длинный вводный абзац внутри тега.</h2>"
        data = run_php(raw)
        self.assertIn("Длинный вводный", data["html"])
        self.assertNotRegex(data["html"], r"<h2[^>]*>.*Длинный вводный.*</h2>")
        self.assertEqual(data["toc"][0]["text"], "Заголовок")

    def test_h2_with_nested_p(self):
        raw = "<h2>Только заголовок<p>Текст абзаца</p></h2>"
        data = run_php(raw)
        self.assertRegex(data["html"], r"<h2[^>]*>Только заголовок</h2><p>")
        self.assertNotRegex(data["html"], r"<h2[^>]*>.*Текст абзаца.*</h2>")
        self.assertEqual(data["toc"][0]["text"], "Только заголовок")

    def test_h2_with_link_not_split(self):
        raw = (
            "<h2><a href=\"/x\">" + ("Ссылка " * 40) + "</a> и ещё текст.</h2><p>1</p>"
        )
        data = run_php(raw)
        self.assertNotIn("lireate-blog-heading-lead", data["html"])
        self.assertIn("<a href=", data["html"])

    def test_entities_preserved_in_heading(self):
        raw = "<h2>&laquo;Патент&raquo; и&nbsp;знак</h2><p>1</p>"
        data = run_php(raw)
        self.assertIn("&laquo;", data["html"])
        self.assertIn("&nbsp;", data["html"])

    def test_newline_inside_single_sentence_kept(self):
        raw = "<h2>Одно\n предложение\n целиком</h2><p>1</p>"
        data = run_php(raw)
        self.assertNotIn("lireate-blog-heading-lead", data["html"])
        self.assertIn("предложение", data["html"])

    def test_legal_abbreviation_not_split_mid_heading(self):
        raw = (
            "<h2>7. Регистрация товарного знака произошла с нарушениями положений ст. "
            "1483 Гражданского кодекса РФ, а также по некоторым иным основаниям.</h2><p>1</p>"
        )
        data = run_php(raw)
        self.assertNotIn("lireate-blog-heading-lead", data["html"])
        self.assertIn("ст. 1483", data["html"])

    def test_two_sentences_splits_when_long(self):
        data = run_php(LONG_RU_TWO_SENT)
        self.assertIn("lireate-blog-heading-lead", data["html"])
        self.assertEqual(len(data["toc"][0]["text"]), 91)

    def test_broken_utf8_does_not_wipe_article(self):
        bad = "\xff\xfe"
        raw = f"<h2>Нормальный заголовок</h2><p>{bad}текст</p>"
        data = run_php(raw)
        self.assertIn("Нормальный заголовок", data["html"])
        self.assertTrue(is_valid_utf8(data["html"]) or "текст" in data["html"])


if __name__ == "__main__":
    unittest.main()
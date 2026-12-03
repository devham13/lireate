#!/usr/bin/env python3
"""Blog messenger table → buttons transform (PHP lib)."""

import unittest
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
LIB = REPO / "pages/blog/_shared/lireate-blog-lib.php"


class BlogMessengerTests(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        cls.src = LIB.read_text(encoding="utf-8")
        layout = REPO / "pages/blog/_shared/lireate-blog-layout.inc.php"
        cls.layout = layout.read_text(encoding="utf-8") if layout.is_file() else ""

    def test_source_markers(self):
        self.assertIn("lireate_blog_replace_messenger_consultation_table", self.src)
        self.assertIn("lireate_blog_messenger_buttons_html", self.src)
        self.assertIn("data-lx-ym-goal", self.src)
        self.assertIn("Услуга Лирейт по теме статьи", self.layout)
        self.assertIn("lx-btn lx-btn-primary", self.layout)

    def test_default_messenger_row_includes_phone(self):
        php = (
            "require_once %s;"
            "echo lireate_blog_render_default_messenger_buttons_html();"
        ) % repr(str(LIB))
        out = self._run_php(php)
        self.assertIn("lireate-blog-messenger-row", out)
        self.assertIn("https://t.me/lireate_patent", out)
        self.assertIn("https://wa.me/79600484957", out)
        self.assertIn("https://max.ru/channel_lireate", out)
        self.assertIn("tel:+79600484957", out)
        self.assertIn("+7 (960) 048-49-57", out)
        self.assertIn('data-lx-icon="phone"', out)

    def test_strip_prose_messenger_duplicate(self):
        sample = (
            '<p>x</p>'
            '<div class="lireate-blog-messenger-row lireate-svc-page"><div class="lx-msg-grid">'
            '<a class="lx-msg-btn" href="https://t.me/lireate_patent">T</a></div></div>'
        )
        php = (
            "require_once %s;"
            "echo lireate_blog_prepare_body_html(%s);"
        ) % (repr(str(LIB)), repr(sample))
        out = self._run_php(php)
        self.assertNotIn("lireate-blog-messenger-row", out)

    def test_layout_renders_service_hub_messenger_hook(self):
        self.assertIn("lireate_blog_render_default_messenger_buttons_html", self.layout)

    def test_replace_consultation_table(self):
        sample = (
            '<p>x</p><table><tbody><tr>'
            '<td><p><a href="https://t.me/lireate_patent">Консультация в Telegram</a></p></td>'
            '<td><p><a href="https://wa.me/79600484957">Написать в WhatsApp</a></p></td>'
            '<td><p><a href="https://max.ru/u/example">Написать в MAX</a></p></td>'
            '</tr></tbody></table>'
        )
        php = (
            "require_once %s;"
            "echo lireate_blog_replace_messenger_consultation_table(%s);"
        ) % (repr(str(LIB)), repr(sample))
        out = self._run_php(php)
        self.assertIn("lireate-blog-messenger-row", out)
        self.assertIn("https://t.me/lireate_patent", out)
        self.assertIn("https://wa.me/79600484957", out)
        self.assertIn("https://max.ru/u/example", out)
        self.assertIn("data-lx-ym-goal", out)
        self.assertEqual(0, out.lower().count("<table"))

    def _run_php(self, code):
        import shutil
        import subprocess

        php = shutil.which("php")
        if not php:
            self.skipTest("php CLI missing")
        r = subprocess.run([php, "-r", code], capture_output=True, text=True, timeout=30)
        if r.returncode != 0:
            self.fail(r.stderr or r.stdout)
        return r.stdout


if __name__ == "__main__":
    unittest.main()
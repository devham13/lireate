#!/usr/bin/env python3
import subprocess
import unittest
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
LIB = REPO / "pages" / "legal" / "_shared" / "lireate-legal-lib.php"

POLICY_TITLES = [
    "Соглашение об обработке персональных данных",
    "Сбор информации",
    "Файлы cookie и статистика",
    "Отказ от рассылки и удаление информации",
    "Отказ от ответственности",
]

CONSENT_TITLES = [
    "Согласие и цель обработки",
    "Прекращение обработки",
]


class LegalMaketTests(unittest.TestCase):
    def test_policy_section_titles(self):
        text = (REPO / "pages" / "legal" / "_shared" / "lireate-legal-maket-content.php").read_text(
            encoding="utf-8"
        )
        for title in POLICY_TITLES:
            self.assertIn(title, text, title)

    def test_render_includes_cookie_section_and_lireate_email(self):
        php = r"""
require '{lib}';
define('LIREATE_LEGAL_USE_MAKET_TEXT', true);
$out = lireate_legal_render_maket_document('politika_konfidencialnosti');
if (strpos($out, 'Файлы cookie и статистика') === false) {{
    fwrite(STDERR, "missing cookie section\n"); exit(1);
}}
if (strpos($out, 'info@librend') !== false) {{
    fwrite(STDERR, "librend in output\n"); exit(1);
}}
if (substr_count($out, 'info@li') < 2) {{
    fwrite(STDERR, "expected lireate emails\n"); exit(1);
}}
echo "ok";
""".format(lib=str(LIB))
        proc = subprocess.run(["php", "-r", php], capture_output=True, text=True)
        self.assertEqual(0, proc.returncode, proc.stderr or proc.stdout)


if __name__ == "__main__":
    unittest.main()
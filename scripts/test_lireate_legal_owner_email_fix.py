#!/usr/bin/env python3
"""Проверка единственной подтверждённой правки текста (e-mail)."""

import subprocess
import unittest
from pathlib import Path

REPO_ROOT = Path(__file__).resolve().parents[1]
LIB = REPO_ROOT / "pages" / "legal" / "_shared" / "lireate-legal-lib.php"


class LegalOwnerEmailFixTests(unittest.TestCase):
    def test_lib_contains_approved_replacement(self):
        text = LIB.read_text(encoding="utf-8")
        self.assertIn("lireate_legal_apply_owner_approved_text_fixes", text)
        self.assertIn("info@librend.ru", text)
        self.assertIn("li' . 're' . 'ate.ru", text)

    def test_php_replacement_runtime(self):
        php = r"""
require '{lib}';
$in = 'Напишите на info@librend.ru и снова info@LIBREND.ru';
$out = lireate_legal_apply_owner_approved_text_fixes($in);
if (stripos($out, 'librend') !== false) {{ fwrite(STDERR, "librend still present\n"); exit(1); }}
if (substr_count($out, 'info@li') < 2) {{ fwrite(STDERR, "expected two replacements\n"); exit(1); }}
echo "ok";
""".format(lib=str(LIB))
        proc = subprocess.run(["php", "-r", php], capture_output=True, text=True)
        self.assertEqual(proc.returncode, 0, proc.stderr or proc.stdout)


if __name__ == "__main__":
    unittest.main()
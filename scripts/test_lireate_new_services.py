#!/usr/bin/env python3
# pragma: allowlist secret
import subprocess
import unittest
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
BUILT = REPO / "pages" / "new-service-pages" / "built"


class NewServicesPipelineTests(unittest.TestCase):
    def test_check_three_fixtures(self):
        proc = subprocess.run(
            ["python3", "scripts/lireate_new_services_check.py"],
            cwd=REPO,
            capture_output=True,
            text=True,
        )
        self.assertEqual(proc.returncode, 0, proc.stdout + proc.stderr)

    def test_build_idempotent_hashes(self):
        cmd = [
            "python3",
            "scripts/lireate_new_services_build.py",
            "--only",
            "zapatentovat_nazvanie,registraciya_logotipa,tovarnyy_znak_na_angliyskom_yazyke",
        ]
        proc = subprocess.run(cmd, cwd=REPO, capture_output=True, text=True)
        self.assertEqual(proc.returncode, 0, proc.stdout + proc.stderr)

        def tree_hash(tree_base: Path) -> str:
            import hashlib

            h = hashlib.sha256()
            for path in sorted(tree_base.rglob("*")):
                if path.is_file() and "og-preview.jpg" not in path.name:
                    h.update(path.relative_to(tree_base).as_posix().encode())
                    h.update(path.read_bytes())
            return h.hexdigest()

        h1 = tree_hash(BUILT)
        proc2 = subprocess.run(cmd, cwd=REPO, capture_output=True, text=True)
        self.assertEqual(proc2.returncode, 0, proc2.stdout + proc2.stderr)
        h2 = tree_hash(BUILT)
        self.assertEqual(h1, h2)

    def test_built_pages_have_engine(self):
        for slug in (
            "zapatentovat_nazvanie",
            "registraciya_logotipa",
            "tovarnyy_znak_na_angliyskom_yazyke",
        ):
            d = BUILT / slug
            self.assertTrue((d / "engine" / "render-page.php").is_file(), slug)
            self.assertTrue((d / "content.json").is_file(), slug)

    def test_hosting_install_dry_run(self):
        proc = subprocess.run(
            [
                "python3",
                "scripts/lireate_new_services_hosting_install.py",
                "--install-dir",
                str(REPO / ".ci-new-services-site"),
                "zapatentovat_nazvanie",
            ],
            cwd=REPO,
            capture_output=True,
            text=True,
        )
        self.assertEqual(proc.returncode, 0, proc.stdout + proc.stderr)
        self.assertIn("DRY", proc.stdout)


if __name__ == "__main__":
    unittest.main()
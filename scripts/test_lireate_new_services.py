#!/usr/bin/env python3
# pragma: allowlist secret
import hashlib
import os
import shutil
import subprocess
import tempfile
import unittest
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
BUILT = REPO / "pages" / "new-service-pages" / "built"
SHARED = "_lireate_nsp_shared"


class NewServicesPipelineTests(unittest.TestCase):
    def test_content_no_raw_markdown(self):
        import json
        import sys

        sys.path.insert(0, str(REPO / "scripts"))
        from lireate_new_services_lib import scan_raw_markdown

        content_dir = REPO / "data" / "new-service-pages" / "content"
        bad: list[str] = []
        for path in sorted(content_dir.glob("*.json")):
            doc = json.loads(path.read_text(encoding="utf-8"))
            bad.extend(scan_raw_markdown(doc))
        if bad:
            self.fail("raw markdown in content JSON:\n" + "\n".join(bad[:30]))

    def test_content_url_fields_no_markdown(self):
        import json
        import re

        content_dir = REPO / "data" / "new-service-pages" / "content"
        bad = []
        for path in sorted(content_dir.glob("*.json")):
            doc = json.loads(path.read_text(encoding="utf-8"))
            slug = doc.get("slug", path.stem)
            raw = doc.get("url", "")
            if re.search(r"[\[\]()]", str(raw)):
                bad.append(f"{slug}: url={raw!r}")
            norm = raw.strip("/") if isinstance(raw, str) else ""
            if norm and norm != slug:
                if not raw.startswith(f"/{slug}/"):
                    bad.append(f"{slug}: url not /{slug}/ -> {raw!r}")
        if bad:
            self.fail("markdown or slug/url mismatch:\n" + "\n".join(bad[:20]))

    def test_check_three_fixtures(self):
        proc = subprocess.run(
            ["python3", "scripts/lireate_new_services_check.py"],
            cwd=REPO,
            capture_output=True,
            text=True,
        )
        self.assertEqual(proc.returncode, 0, proc.stdout + proc.stderr)

    def test_quality_three_fixtures(self):
        proc = subprocess.run(
            [
                "python3",
                "scripts/lireate_new_services_quality.py",
                "zapatentovat_nazvanie",
                "registraciya_logotipa",
                "tovarnyy_znak_na_angliyskom_yazyke",
            ],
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

    def test_built_slim_pages_and_shared_bundle(self):
        for slug in (
            "zapatentovat_nazvanie",
            "registraciya_logotipa",
            "tovarnyy_znak_na_angliyskom_yazyke",
        ):
            d = BUILT / slug
            self.assertTrue((d / "index.php").is_file(), slug)
            self.assertTrue((d / ".htaccess").is_file(), slug)
            self.assertTrue((d / "content.json").is_file(), slug)
            self.assertFalse((d / "engine").exists(), slug)
            size = sum(f.stat().st_size for f in d.rglob("*") if f.is_file())
            self.assertLess(size, 400_000, f"{slug} folder too heavy: {size}")
        bundle = BUILT / SHARED
        self.assertTrue((bundle / "render-page.php").is_file())
        self.assertTrue((bundle / ".lireate-new-service-shared.json").is_file())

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

    def test_hosting_install_apply_protects_site_top_and_rollback(self):
        with tempfile.TemporaryDirectory() as tmp:
            www = Path(tmp) / "www"
            www.mkdir()
            for name, body in {
                "index.php": b"<?php echo 'WWW_TOP';",
                ".htaccess": b"# site",
                "mail.php": b"<?php // mail",
                "consent-gate.php": b"<?php // gate",
            }.items():
                (www / name).write_bytes(body)
            env = os.environ.copy()
            env["LIREATE_ALLOW_HOSTING_INSTALL"] = "yes"
            env["HOME"] = tmp
            proc = subprocess.run(
                [
                    "python3",
                    "scripts/lireate_new_services_hosting_install.py",
                    "--install-dir",
                    str(www),
                    "--built-dir",
                    str(BUILT),
                    "--apply",
                    "zapatentovat_nazvanie",
                ],
                cwd=REPO,
                capture_output=True,
                text=True,
                env=env,
            )
            self.assertEqual(proc.returncode, 0, proc.stdout + proc.stderr)
            page = www / "zapatentovat_nazvanie"
            self.assertTrue((page / "index.php").is_file())
            self.assertTrue((page / ".htaccess").is_file())
            self.assertEqual((www / "index.php").read_bytes(), b"<?php echo 'WWW_TOP';")
            self.assertEqual((www / "mail.php").read_bytes(), b"<?php // mail")
            stamp = None
            for line in proc.stdout.splitlines():
                if line.startswith("BACKUP_STAMP zapatentovat_nazvanie "):
                    stamp = line.split()[-1]
            self.assertTrue(stamp)
            reapply = subprocess.run(
                [
                    "python3",
                    "scripts/lireate_new_services_hosting_install.py",
                    "--install-dir",
                    str(www),
                    "--built-dir",
                    str(BUILT),
                    "--apply",
                    "zapatentovat_nazvanie",
                ],
                cwd=REPO,
                capture_output=True,
                text=True,
                env=env,
            )
            self.assertEqual(reapply.returncode, 0, reapply.stdout + reapply.stderr)
            rb = subprocess.run(
                [
                    "python3",
                    "scripts/lireate_new_services_hosting_install.py",
                    "--install-dir",
                    str(www),
                    "--built-dir",
                    str(BUILT),
                    "--rollback",
                    stamp,
                    "zapatentovat_nazvanie",
                ],
                cwd=REPO,
                capture_output=True,
                text=True,
                env=env,
            )
            self.assertEqual(rb.returncode, 0, rb.stdout + rb.stderr)
            self.assertFalse(page.exists())


if __name__ == "__main__":
    unittest.main()
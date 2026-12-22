#!/usr/bin/env python3
"""Hosting install apply/rollback/re-apply smoke for Python 3.6 (REG.RU)."""

import json
import os
import subprocess
import sys
import tempfile
from pathlib import Path

NPS_REPO = Path(__file__).resolve().parents[1]  # pragma: allowlist secret
SCRIPTS = NPS_REPO / "scripts"
SLUG = "zapatentovat_nazvanie"
SHARED = "_lireate_nsp_shared"
MANAGED = ".lireate-new-service-managed.json"
SHARED_MANAGED = ".lireate-new-service-shared.json"


def _write_min_built(built_base, slug):
    built_base = Path(built_base)
    shared = built_base / SHARED
    shared.mkdir(parents=True, exist_ok=True)
    (shared / "render-page.php").write_text("<?php // shared\n", encoding="utf-8")
    (shared / SHARED_MANAGED).write_text(
        json.dumps({"kind": "lireate-new-service-shared-v1", "manifest": {"files": []}}, indent=2)
        + "\n",
        encoding="utf-8",
    )
    page = built_base / slug
    page.mkdir(parents=True, exist_ok=True)
    (page / "index.php").write_text("<?php echo 'NSP';", encoding="utf-8")
    (page / ".htaccess").write_text("# service\n", encoding="utf-8")
    (page / MANAGED).write_text(
        json.dumps({"kind": "lireate-new-service-pages-v1", "manifest": {"slug": slug}}, indent=2) + "\n",
        encoding="utf-8",
    )


def _run(argv, env, cwd):
    proc = subprocess.run(
        [sys.executable] + argv,
        cwd=str(cwd),
        env=env,
        stdout=subprocess.PIPE,
        stderr=subprocess.PIPE,
        universal_newlines=True,
    )
    if proc.returncode != 0:
        raise SystemExit(proc.stdout + proc.stderr)
    return proc.stdout


def main():
    with tempfile.TemporaryDirectory() as tmp:
        tmp_path = Path(tmp)
        www = tmp_path / "www"
        www.mkdir()
        built = tmp_path / "built"
        _write_min_built(built, SLUG)
        for name in ("index.php", "mail.php", "consent-gate.php", ".htaccess"):
            (www / name).write_bytes(b"# %s\n" % name.encode())

        env = os.environ.copy()
        env["HOME"] = str(tmp_path)
        env["LIREATE_ALLOW_HOSTING_INSTALL"] = "yes"
        install = [
            str(SCRIPTS / "lireate_new_services_hosting_install.py"),
            "--install-dir",
            str(www),
            "--built-dir",
            str(built),
            "--apply",
            SLUG,
        ]
        out1 = _run(install, env, NPS_REPO)
        if "BACKUP_STAMP" not in out1:
            raise SystemExit("expected BACKUP_STAMP on first apply")
        stamp = None
        for line in out1.splitlines():
            if line.startswith("BACKUP_STAMP " + SLUG):
                stamp = line.split()[-1]
        if not stamp:
            raise SystemExit("missing backup stamp")
        page = www / SLUG
        if not (page / "index.php").is_file():
            raise SystemExit("page not installed")

        _run(
            [
                str(SCRIPTS / "lireate_new_services_hosting_install.py"),
                "--install-dir",
                str(www),
                "--built-dir",
                str(built),
                "--apply",
                SLUG,
            ],
            env,
            NPS_REPO,
        )

        _run(
            [
                str(SCRIPTS / "lireate_new_services_hosting_install.py"),
                "--install-dir",
                str(www),
                "--built-dir",
                str(built),
                "--rollback",
                stamp,
                SLUG,
            ],
            env,
            NPS_REPO,
        )
        if page.exists():
            raise SystemExit("rollback did not remove page dir")

    print("OK: new_services hosting py36 apply/reapply/rollback")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
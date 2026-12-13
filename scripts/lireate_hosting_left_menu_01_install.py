#!/usr/bin/env python3
"""Deploy LIREATE left menu variant 01 to production public web tree.

Updates sitewide sidebar assets, CMS template/parts/leftSideNav.php and bumps head
markers via the V7 installer (with --replace-assets). Dry-run by default.
"""
from __future__ import print_function

import argparse
import hashlib
import json
import os
import subprocess
import sys
from datetime import datetime
from pathlib import Path

REPO_HOME = Path(__file__).resolve().parents[1]
sys.path.insert(0, str(REPO_HOME / "scripts"))

import lireate_sitewide_sidebar_v7_install as v7  # noqa: E402

EXTRA_TARGETS = (
    Path("template/parts/leftSideNav.php"),
    Path("pages/services/_shared/lireate-sidebar-v7-asset-lib.php"),
    Path("pages/services/_shared/lireate-sitewide-sidebar-v7.inc.php"),
)


def sha256_file(path):
    return hashlib.sha256(path.read_bytes()).hexdigest()


def main(argv=None):
    ap = argparse.ArgumentParser(description=__doc__)
    ap.add_argument("--doc_dir", required=True)
    ap.add_argument(
        "--backup-dir",
        help="Backup directory (default: ~/lireate-autopub/backups/left-menu-01-<msk-ts>)",
    )
    ap.add_argument("--apply", action="store_true")
    ap.add_argument("--php-bin", default=os.environ.get("LIREATE_PHP_BIN", "php"))
    args = ap.parse_args(argv)

    doc_dir = Path(args.doc_dir).expanduser().resolve()
    if not doc_dir.is_dir():
        raise ValueError("BLOCKER doc_dir not found: " + str(doc_dir))

    if args.backup_dir:
        backup_dir = Path(args.backup_dir).expanduser().resolve()
    else:
        msk = datetime.now().strftime("%Y%m%d-%H%M%S")
        backup_dir = Path.home() / "lireate-autopub" / "backups" / ("left-menu-01-" + msk)
    if doc_dir in backup_dir.parents or backup_dir == doc_dir:
        raise ValueError("BLOCKER backup must be outside doc_dir")

    changes = {}
    manifest_files = []
    for rel in EXTRA_TARGETS:
        src = REPO_HOME / rel
        if not src.is_file():
            raise ValueError("BLOCKER missing repo file " + str(src))
        dest = doc_dir / rel
        new_bytes = src.read_bytes()
        old_bytes = dest.read_bytes() if dest.is_file() else None
        if old_bytes == new_bytes:
            continue
        changes[rel] = {"new": new_bytes, "old_sha": sha256_file(dest) if old_bytes else None}
        manifest_files.append(
            {
                "path": str(rel),
                "old_sha256": changes[rel]["old_sha"],
                "new_sha256": hashlib.sha256(new_bytes).hexdigest(),
            }
        )

    v7_argv = ["--doc_dir", str(doc_dir), "--backup-base", str(backup_dir)]
    if args.apply:
        v7_argv.extend(["--apply", "--replace-assets"])
    print("V7_INSTALLER", " ".join(v7_argv))
    v7_code = v7.run(v7_argv + ["--php-bin", args.php_bin])
    if v7_code not in (0,):
        raise SystemExit(v7_code)

    for rel in changes:
        print(("APPLY" if args.apply else "DRY_RUN"), rel)

    if not changes:
        print("MENU01_NO_EXTRA_CHANGES")
        return 0

    if not args.apply:
        print("DRY_RUN_ONLY menu01 extras")
        return 0

    backup_dir.mkdir(parents=True, exist_ok=True)
    for rel, payload in changes.items():
        dest = doc_dir / rel
        if dest.is_file():
            archived = backup_dir / rel
            archived.parent.mkdir(parents=True, exist_ok=True)
            archived.write_bytes(dest.read_bytes())
        dest.parent.mkdir(parents=True, exist_ok=True)
        dest.write_bytes(payload["new"])

    php = args.php_bin
    proc = subprocess.run(
        [php, "-l", str(doc_dir / "template/parts/leftSideNav.php")],
        stdout=subprocess.PIPE,
        stderr=subprocess.PIPE,
        universal_newlines=True,
    )
    if proc.returncode:
        raise RuntimeError("BLOCKER php -l leftSideNav: " + proc.stdout + proc.stderr)

    manifest = {
        "task": "left-menu-01",
        "version": v7.VERSION,
        "files": manifest_files,
    }
    (backup_dir / "menu01-manifest.json").write_text(
        json.dumps(manifest, ensure_ascii=False, indent=2),
        encoding="utf-8",
    )
    opcache_touch = (
        Path("template/parts/leftSideNav.php"),
        Path("template/main.php"),
        Path("pages/services/_shared/lireate-sitewide-sidebar-v7.inc.php"),
        Path("pages/services/_shared/lireate-sidebar-v7-asset-lib.php"),
        Path("template/lireate/lireate-sidebar-menu-01-body.inc.php"),
        Path("template/lireate/lireate-sidebar-v7-content.inc.php"),
    )
    for rel in opcache_touch:
        target = doc_dir / rel
        if target.is_file():
            os.utime(str(target), None)
    print("APPLIED menu01 backup=" + str(backup_dir))
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
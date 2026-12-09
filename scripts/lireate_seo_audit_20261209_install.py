#!/usr/bin/env python3
"""Apply SEO audit 2026-12-09 hosting file patches (main.php CSS urls, leftSideNav.php).

Does not touch DB, index.php, .htaccess, mail.php. Dry-run by default; --apply writes
with backup under /tmp/lireate-seo-audit-backups/seo-audit-20261209-<ts>/.
"""
from __future__ import print_function

import argparse
import datetime
import hashlib
import json
import os
import shutil
import subprocess
import sys
from pathlib import Path

REPO_BASE = Path(__file__).resolve().parents[1]
from lireate_seo_audit_20261209_install_lib import MARKER, plan_audit_file_patches  # noqa: E402


def sha256_bytes(data):
    return hashlib.sha256(data).hexdigest()


def php_lint(path):
    php = os.environ.get("PHP_BIN", "php")
    try:
        proc = subprocess.run(
            [php, "-l", str(path)],
            stdout=subprocess.PIPE,
            stderr=subprocess.STDOUT,
            timeout=60,
        )
    except FileNotFoundError:
        return "php not found"
    out = proc.stdout.decode("utf-8", errors="replace") if proc.stdout else ""
    return "" if proc.returncode == 0 else out


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument(
        "--web-base",
        default=os.environ.get("LIREATE_WEB_BASE", "").strip(),
        help="Production or staging web tree path (required for --apply)",
    )
    parser.add_argument("--apply", action="store_true")
    args = parser.parse_args()

    web_base = args.web_base or os.environ.get("LIREATE_WEB_BASE", "").strip()
    if not web_base:
        print("BLOCKER: pass --web-base or set LIREATE_WEB_BASE")
        return 2
    web_path = Path(web_base)
    if not web_path.is_dir():
        print("BLOCKER: web base not found:", web_path)
        return 2

    plan = plan_audit_file_patches(web_path, REPO_BASE)
    print("=== {0} ===".format(MARKER))
    print("WEB_BASE:", web_path)
    if not plan:
        print("STATUS: noop (nothing to patch)")
        return 0

    for rel, content in sorted(plan.items(), key=lambda x: str(x[0])):
        dest = web_path / rel
        existed = dest.is_file()
        old_hash = sha256_bytes(dest.read_bytes()) if existed else None
        new_hash = sha256_bytes(content)
        action = "update" if existed and old_hash != new_hash else "create"
        if existed and old_hash == new_hash:
            action = "unchanged"
        print("{0}: {1} ({2} bytes)".format(rel, action, len(content)))

    if not args.apply:
        print("DRY-RUN: pass --apply --web-base=... on hosting/staging to write files")
        print(
            "Also run: python3 scripts/lireate_seo_data_hosting_install.py "
            "(data/lireate-seo-output-fixes.inc.php + runtime)"
        )
        return 0

    ts = datetime.datetime.now(datetime.timezone.utc).strftime("%Y%m%dT%H%M%SZ")
    backup_store = Path("/tmp/lireate-seo-audit-backups") / ("seo-audit-20261209-" + ts)
    backup_store.mkdir(parents=True, exist_ok=True)
    records = []
    for rel, content in plan.items():
        dest = web_path / rel
        dest.parent.mkdir(parents=True, exist_ok=True)
        if dest.is_file():
            backup = backup_store / rel
            backup.parent.mkdir(parents=True, exist_ok=True)
            shutil.copy2(dest, backup)
        dest.write_bytes(content)
        if dest.suffix == ".php":
            err = php_lint(dest)
            if err:
                print("BLOCKER: php -l failed for", dest, "\n", err)
                return 1
        records.append({"path": str(rel), "sha256": sha256_bytes(content)})
    (backup_store / "manifest.json").write_text(
        json.dumps(records, indent=2, ensure_ascii=False), encoding="utf-8"
    )
    print("OK: wrote", len(plan), "file(s); backup:", backup_store)
    return 0


if __name__ == "__main__":
    sys.exit(main() or 0)
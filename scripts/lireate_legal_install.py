#!/usr/bin/env python3
"""Install LIREATE legal CMS shell (policy + consent) — check / apply only."""

import argparse
import os
import sys
from pathlib import Path

SCRIPT_DIR = Path(__file__).resolve().parent
REPO_ROOT = SCRIPT_DIR.parent
if str(SCRIPT_DIR) not in sys.path:
    sys.path.insert(0, str(SCRIPT_DIR))

import lireate_legal_install_lib as lib  # noqa: E402


def resolve_office_repo():
    explicit = os.environ.get("LIREATE_OFFICE_REPO", "").strip()
    if explicit:
        return Path(explicit).expanduser().resolve()
    return REPO_ROOT


def cmd_check(office_repo, docroot):
    php_bin = lib.resolve_php_bin()
    pairs = lib.copy_plan(office_repo)
    main_path = lib.find_main_template(docroot)
    print("docroot: {0}".format(docroot))
    print("office_repo: {0}".format(office_repo))
    print("php_bin: {0}".format(php_bin))
    print("=== COPY (office-repo → DOCROOT) ===")
    for src, rel in pairs:
        print("{0}  →  {1}".format(src, docroot / rel))
    print("")
    print("=== template/main.php PATCH ===")
    exit_code = 0
    if main_path is None:
        print("WARN: no template/main.php under docroot")
    else:
        rel = main_path.relative_to(docroot)
        print("file: {0}".format(rel))
        original = main_path.read_text(encoding="utf-8", errors="replace")
        planned = lib.plan_main_content(original)
        print("status: {0}".format(lib.legal_patch_status(original, planned)))
        if planned != original:
            diff = lib.unified_diff(original, planned, str(rel))
            if diff:
                print(diff.rstrip())
        lint_err = lib.validate_planned_php(php_bin, original, planned, str(rel))
        if lint_err:
            print("FAIL: {0}".format(lint_err))
            exit_code = 1
        else:
            print("OK: php -l planned patch")
    print("")
    print("SKIP (never touched): data/db.php, .htaccess, forms, mail.php, consent-gate.php")
    print("Owner-approved text fix: info@librend.ru → LIREATE mailbox at render (not DB).")
    return exit_code


def cmd_apply(office_repo, docroot, backups_root):
    php_bin = lib.resolve_php_bin()
    backup_id = lib.make_backup_id()
    backup_dir = backups_root / backup_id
    pairs = lib.copy_plan(office_repo)
    rels = [rel for _src, rel in pairs]
    main_path = lib.find_main_template(docroot)
    if main_path is not None:
        rels.append(main_path.relative_to(docroot))
    lib.validate_legal_patch_planned(docroot, main_path, php_bin=php_bin)
    lib.backup_files(backup_dir, docroot, rels)
    created, notes, _ = lib.apply_legal_install(office_repo, docroot, php_bin=php_bin)
    lib.write_created_manifest(backup_dir, created)
    print("backup: {0}".format(backup_dir))
    if created:
        print("created: " + ", ".join(str(r) for r in created))
    for line in notes:
        print(line)
    return 0


def main():
    parser = argparse.ArgumentParser(description="LIREATE legal pages install")
    parser.add_argument("--check", action="store_true")
    parser.add_argument("--apply", action="store_true")
    parser.add_argument("--docroot", type=Path, required=True)
    parser.add_argument(
        "--backups-root",
        type=Path,
        default=Path.home() / "lireate-autopub" / "backups" / "legal-install",
    )
    args = parser.parse_args()
    if not args.check and not args.apply:
        parser.error("use --check or --apply")
    office_repo = resolve_office_repo()
    docroot = args.docroot.expanduser().resolve()
    if not docroot.is_dir():
        print("BLOCKER: docroot not found: {0}".format(docroot))
        return 2
    if args.check:
        return cmd_check(office_repo, docroot)
    return cmd_apply(office_repo, docroot, args.backups_root)


if __name__ == "__main__":
    raise SystemExit(main())
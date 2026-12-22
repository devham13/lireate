#!/usr/bin/env python3
# pragma: allowlist secret
"""Install new service landings (dry-run default, optional --apply)."""
from __future__ import annotations

import argparse
import hashlib
import json
import os
import shutil
import subprocess
import sys
from datetime import datetime, timezone
from pathlib import Path

SCRIPTS = Path(__file__).resolve().parent
REPO = SCRIPTS.parent
if str(SCRIPTS) not in sys.path:
    sys.path.insert(0, str(SCRIPTS))

from lireate_new_services_lib import (  # noqa: E402
    BUILT_DIR,
    CATALOG_SLUG,
    MANAGED_MARKER,
    SHARED_BUNDLE_SLUG,
    SHARED_MANAGED_MARKER,
    SHARED_MARKER_KIND,
    MARKER_KIND_PAGE,
    load_plan,
    normalize_url_path,
    sha256_file,
)

PROTECTED_WWW_TOP = frozenset(
    {
        "index.php",
        ".htaccess",
        "mail.php",
        "consent-gate.php",
    }
)
PHP56_BIN = os.environ.get("LIREATE_PHP56_BIN", "/opt/php/5.6/bin/php")
MARKER_KIND = MARKER_KIND_PAGE


def _atomic_write_bytes(dst: Path, data: bytes) -> None:
    dst.parent.mkdir(parents=True, exist_ok=True)
    tmp = dst.with_suffix(dst.suffix + ".tmp")
    tmp.write_bytes(data)
    os.replace(tmp, dst)


def _copy_file(src: Path, dst: Path, apply: bool) -> None:
    if not apply:
        return
    _atomic_write_bytes(dst, src.read_bytes())


def _php_lint(paths: list[Path]) -> None:
    bin_path = Path(PHP56_BIN)
    if not bin_path.is_file():
        print(f"skip php -l: missing {PHP56_BIN}")
        return
    for path in paths:
        proc = subprocess.run([str(bin_path), "-l", str(path)], capture_output=True, text=True)
        if proc.returncode != 0:
            raise SystemExit(proc.stdout + proc.stderr)


def _backup_dir(home: Path, label: str) -> Path:
    stamp = datetime.now(timezone.utc).strftime("%Y%m%dT%H%M%SZ")
    return home / "lireate-autopub" / "backups" / "new-services" / label / stamp


def dest_is_protected_site_top(www_base: Path, dest: Path) -> bool:
    """Защита только корневых файлов сайта, не index.php внутри услуги."""
    try:
        rel = dest.resolve().relative_to(www_base.resolve())
    except ValueError:
        return False
    if len(rel.parts) != 1:
        return False
    return rel.parts[0] in PROTECTED_WWW_TOP


def install_shared_bundle(www_base: Path, apply: bool) -> None:
    src_dir = BUILT_DIR / SHARED_BUNDLE_SLUG
    if not src_dir.is_dir():
        raise SystemExit(f"no shared bundle: {src_dir}")
    marker = src_dir / SHARED_MANAGED_MARKER
    if not marker.is_file():
        raise SystemExit(f"missing shared marker in {src_dir}")
    payload = json.loads(marker.read_text(encoding="utf-8"))
    if payload.get("kind") != SHARED_MARKER_KIND:
        raise SystemExit(f"refuse: bad shared marker kind in {src_dir}")

    dest_dir = www_base / SHARED_BUNDLE_SLUG
    if dest_dir.exists():
        existing = dest_dir / SHARED_MANAGED_MARKER
        if not existing.is_file():
            raise SystemExit(f"refuse: {dest_dir} exists without shared marker")

    files = [p for p in src_dir.rglob("*") if p.is_file()]
    _php_lint([p for p in files if p.suffix == ".php"])

    backup = None
    if apply:
        home = Path(os.environ.get("HOME", str(Path.home())))
        backup = _backup_dir(home, SHARED_BUNDLE_SLUG)
        backup.mkdir(parents=True, exist_ok=True)
        if dest_dir.exists():
            shutil.copytree(dest_dir, backup / "tree", dirs_exist_ok=True)

    manifest = {"slug": SHARED_BUNDLE_SLUG, "files": []}
    for src in files:
        rel = src.relative_to(src_dir).as_posix()
        dst = dest_dir / rel
        if dest_is_protected_site_top(www_base, dst):
            continue
        manifest["files"].append({"rel": rel, "sha256": sha256_file(src)})
        print(f"{'COPY' if apply else 'DRY'} {src} -> {dst}")
        _copy_file(src, dst, apply)

    rollback = {
        "slug": SHARED_BUNDLE_SLUG,
        "kind": SHARED_MARKER_KIND,
        "generator": "lireate_new_services_hosting_install.py",
        "files": manifest["files"],
    }

    if apply:
        managed = {"kind": SHARED_MARKER_KIND, "manifest": manifest}
        _atomic_write_bytes(
            dest_dir / SHARED_MANAGED_MARKER,
            (json.dumps(managed, ensure_ascii=False, indent=2) + "\n").encode("utf-8"),
        )
        if backup is not None:
            _atomic_write_bytes(
                backup / "rollback-manifest.json",
                (json.dumps(rollback, ensure_ascii=False, indent=2) + "\n").encode("utf-8"),
            )
            print(f"BACKUP_SHARED_STAMP {backup.name}")


def install_slug(slug: str, www_base: Path, apply: bool) -> None:
    src_dir = BUILT_DIR / slug
    if not src_dir.is_dir():
        raise SystemExit(f"no built folder: {src_dir}")
    marker = src_dir / MANAGED_MARKER
    if not marker.is_file():
        raise SystemExit(f"missing managed marker in {src_dir}")

    plan = {r["slug"]: r for r in load_plan()}
    if slug not in plan and slug != CATALOG_SLUG:
        raise SystemExit(f"slug not in plan: {slug}")
    url_path = slug if slug == CATALOG_SLUG else normalize_url_path(plan[slug]["url"]).strip("/")
    dest_dir = www_base / url_path

    if dest_dir.exists():
        existing_marker = dest_dir / MANAGED_MARKER
        if not existing_marker.is_file():
            raise SystemExit(f"refuse: {dest_dir} exists and was not created by new-services installer")
        payload = json.loads(existing_marker.read_text(encoding="utf-8"))
        if payload.get("kind") != MARKER_KIND:
            raise SystemExit(f"refuse: foreign marker in {dest_dir}")

    files = [p for p in src_dir.rglob("*") if p.is_file()]
    _php_lint([p for p in files if p.suffix == ".php"])

    backup = None
    if apply:
        home = Path(os.environ.get("HOME", str(Path.home())))
        backup = _backup_dir(home, slug)
        backup.mkdir(parents=True, exist_ok=True)
        if dest_dir.exists():
            shutil.copytree(dest_dir, backup / "tree", dirs_exist_ok=True)

    manifest = {"url_path": url_path, "slug": slug, "files": []}
    for src in files:
        rel = src.relative_to(src_dir).as_posix()
        dst = dest_dir / rel
        if dest_is_protected_site_top(www_base, dst):
            continue
        manifest["files"].append({"rel": rel, "sha256": sha256_file(src)})
        print(f"{'COPY' if apply else 'DRY'} {src} -> {dst}")
        _copy_file(src, dst, apply)

    rollback = {
        "url_path": url_path,
        "slug": slug,
        "generator": "lireate_new_services_hosting_install.py",
        "files": manifest["files"],
    }

    if apply:
        managed = {"kind": MARKER_KIND, "manifest": manifest}
        _atomic_write_bytes(
            dest_dir / MANAGED_MARKER,
            (json.dumps(managed, ensure_ascii=False, indent=2) + "\n").encode("utf-8"),
        )
        if backup is not None:
            _atomic_write_bytes(
                backup / "rollback-manifest.json",
                (json.dumps(rollback, ensure_ascii=False, indent=2) + "\n").encode("utf-8"),
            )
            print(f"BACKUP_STAMP {slug} {backup.name}")


def rollback_install(slug: str, stamp: str, www_base: Path) -> None:
    home = Path(os.environ.get("HOME", str(Path.home())))
    backup = home / "lireate-autopub" / "backups" / "new-services" / slug / stamp
    manifest_path = backup / "rollback-manifest.json"
    if not manifest_path.is_file():
        raise SystemExit(f"no rollback manifest {manifest_path}")
    manifest = json.loads(manifest_path.read_text(encoding="utf-8"))
    label = manifest.get("slug", slug)
    if label == SHARED_BUNDLE_SLUG:
        dest_dir = www_base / SHARED_BUNDLE_SLUG
    else:
        url_path = manifest["url_path"]
        dest_dir = www_base / url_path
    tree = backup / "tree"
    if tree.is_dir():
        if dest_dir.exists():
            shutil.rmtree(dest_dir)
        shutil.copytree(tree, dest_dir)
    elif dest_dir.exists():
        shutil.rmtree(dest_dir)
    print(f"rollback done for {slug} @ {stamp}")


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("slugs", nargs="*", help="slug list (default: all built pages, not shared)")
    parser.add_argument("--install-dir", type=Path, default=Path(os.environ.get("LIREATE_WWW_PATH", "")))
    parser.add_argument("--apply", action="store_true")
    parser.add_argument("--rollback", type=str, default="", metavar="STAMP")
    parser.add_argument("--shared-only", action="store_true")
    args = parser.parse_args()

    if not args.install_dir or not str(args.install_dir):
        print("set --install-dir or env LIREATE_WWW_PATH")
        return 1

    slugs = args.slugs
    if args.rollback:
        if len(slugs) != 1:
            print("rollback requires exactly one slug")
            return 1
        rollback_install(slugs[0], args.rollback, args.install_dir)
        return 0

    allow = os.environ.get("LIREATE_ALLOW_HOSTING_INSTALL", "").lower() in ("1", "yes", "true")
    if args.apply and not allow:
        print("refuse --apply without LIREATE_ALLOW_HOSTING_INSTALL=yes")
        return 1

    install_shared_bundle(args.install_dir, args.apply)
    if args.shared_only:
        print("STATUS: NEW_SERVICES_HOSTING_OK")
        return 0

    if not slugs:
        slugs = sorted(
            p.name
            for p in BUILT_DIR.iterdir()
            if p.is_dir() and p.name not in (SHARED_BUNDLE_SLUG,) and (p / MANAGED_MARKER).is_file()
        )

    for slug in slugs:
        install_slug(slug, args.install_dir, args.apply)
    print("STATUS: NEW_SERVICES_HOSTING_OK")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
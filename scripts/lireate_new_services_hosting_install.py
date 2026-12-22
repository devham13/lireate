#!/usr/bin/env python3
# pragma: allowlist secret
"""Install new service landings (dry-run default, optional --apply). Python 3.6+ on hosting."""

import argparse
import json
import os
import shutil
import subprocess
import sys
from datetime import datetime, timezone
from pathlib import Path

SCRIPTS = Path(__file__).resolve().parent
NPS_REPO = SCRIPTS.parent  # pragma: allowlist secret
if str(SCRIPTS) not in sys.path:
    sys.path.insert(0, str(SCRIPTS))

from lireate_new_services_hosting_lib import (  # noqa: E402
    CATALOG_SLUG,
    MANAGED_MARKER,
    MARKER_KIND_PAGE,
    SHARED_BUNDLE_SLUG,
    SHARED_MANAGED_MARKER,
    SHARED_MARKER_KIND,
    copytree_into_existing,
    get_built_dir,
    load_plan,
    normalize_url_path,
    set_built_dir,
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


def _atomic_write_bytes(dst, data):
    dst = Path(dst)
    dst.parent.mkdir(parents=True, exist_ok=True)
    tmp = dst.with_suffix(dst.suffix + ".tmp")
    tmp.write_bytes(data)
    os.replace(str(tmp), str(dst))


def _copy_file(src, dst, apply):
    if not apply:
        return
    _atomic_write_bytes(dst, Path(src).read_bytes())


def _php_lint(paths):
    bin_path = Path(PHP56_BIN)
    if not bin_path.is_file():
        print("skip php -l: missing {0}".format(PHP56_BIN))
        return
    for path in paths:
        proc = subprocess.run(
            [str(bin_path), "-l", str(path)],
            stdout=subprocess.PIPE,
            stderr=subprocess.PIPE,
            universal_newlines=True,
        )
        if proc.returncode != 0:
            raise SystemExit(proc.stdout + proc.stderr)


def _backup_dir(home, label):
    stamp = datetime.now(timezone.utc).strftime("%Y%m%dT%H%M%S%fZ")
    return Path(home) / "lireate-autopub" / "backups" / "new-services" / label / stamp


def dest_is_protected_site_top(www_base, dest):
    try:
        rel = dest.resolve().relative_to(Path(www_base).resolve())
    except ValueError:
        return False
    if len(rel.parts) != 1:
        return False
    return rel.parts[0] in PROTECTED_WWW_TOP


def install_shared_bundle(www_base, apply):
    built_dir = get_built_dir()
    src_dir = built_dir / SHARED_BUNDLE_SLUG
    if not src_dir.is_dir():
        raise SystemExit("no shared bundle: {0}".format(src_dir))
    marker = src_dir / SHARED_MANAGED_MARKER
    if not marker.is_file():
        raise SystemExit("missing shared marker in {0}".format(src_dir))
    payload = json.loads(marker.read_text(encoding="utf-8"))
    if payload.get("kind") != SHARED_MARKER_KIND:
        raise SystemExit("refuse: bad shared marker kind in {0}".format(src_dir))

    www_base = Path(www_base)
    dest_dir = www_base / SHARED_BUNDLE_SLUG
    if dest_dir.exists():
        existing = dest_dir / SHARED_MANAGED_MARKER
        if not existing.is_file():
            raise SystemExit("refuse: {0} exists without shared marker".format(dest_dir))

    files = [p for p in src_dir.rglob("*") if p.is_file()]
    _php_lint([p for p in files if p.suffix == ".php"])

    backup = None
    if apply:
        home = Path(os.environ.get("HOME", str(Path.home())))
        backup = _backup_dir(home, SHARED_BUNDLE_SLUG)
        backup.mkdir(parents=True, exist_ok=True)
        if dest_dir.exists():
            copytree_into_existing(dest_dir, backup / "tree")

    manifest = {"slug": SHARED_BUNDLE_SLUG, "files": []}
    for src in files:
        rel = src.relative_to(src_dir).as_posix()
        dst = dest_dir / rel
        if dest_is_protected_site_top(www_base, dst):
            continue
        manifest["files"].append({"rel": rel, "sha256": sha256_file(src)})
        print("{0} {1} -> {2}".format("COPY" if apply else "DRY", src, dst))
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
            print("BACKUP_SHARED_STAMP {0}".format(backup.name))


def install_slug(slug, www_base, apply):
    built_dir = get_built_dir()
    src_dir = built_dir / slug
    if not src_dir.is_dir():
        raise SystemExit("no built folder: {0}".format(src_dir))
    marker = src_dir / MANAGED_MARKER
    if not marker.is_file():
        raise SystemExit("missing managed marker in {0}".format(src_dir))

    plan = {r["slug"]: r for r in load_plan()}
    if slug not in plan and slug != CATALOG_SLUG:
        raise SystemExit("slug not in plan: {0}".format(slug))
    url_path = slug if slug == CATALOG_SLUG else normalize_url_path(plan[slug]["url"]).strip("/")
    www_base = Path(www_base)
    dest_dir = www_base / url_path

    if dest_dir.exists():
        existing_marker = dest_dir / MANAGED_MARKER
        if not existing_marker.is_file():
            raise SystemExit("refuse: {0} exists and was not created by new-services installer".format(dest_dir))
        payload = json.loads(existing_marker.read_text(encoding="utf-8"))
        if payload.get("kind") != MARKER_KIND:
            raise SystemExit("refuse: foreign marker in {0}".format(dest_dir))

    files = [p for p in src_dir.rglob("*") if p.is_file()]
    _php_lint([p for p in files if p.suffix == ".php"])

    backup = None
    if apply:
        home = Path(os.environ.get("HOME", str(Path.home())))
        backup = _backup_dir(home, slug)
        backup.mkdir(parents=True, exist_ok=True)
        if dest_dir.exists():
            copytree_into_existing(dest_dir, backup / "tree")

    manifest = {"url_path": url_path, "slug": slug, "files": []}
    for src in files:
        rel = src.relative_to(src_dir).as_posix()
        dst = dest_dir / rel
        if dest_is_protected_site_top(www_base, dst):
            continue
        manifest["files"].append({"rel": rel, "sha256": sha256_file(src)})
        print("{0} {1} -> {2}".format("COPY" if apply else "DRY", src, dst))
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
            print("BACKUP_STAMP {0} {1}".format(slug, backup.name))


def rollback_install(slug, stamp, www_base):
    home = Path(os.environ.get("HOME", str(Path.home())))
    backup = home / "lireate-autopub" / "backups" / "new-services" / slug / stamp
    manifest_path = backup / "rollback-manifest.json"
    if not manifest_path.is_file():
        raise SystemExit("no rollback manifest {0}".format(manifest_path))
    manifest = json.loads(manifest_path.read_text(encoding="utf-8"))
    label = manifest.get("slug", slug)
    www_base = Path(www_base)
    if label == SHARED_BUNDLE_SLUG:
        dest_dir = www_base / SHARED_BUNDLE_SLUG
    else:
        url_path = manifest["url_path"]
        dest_dir = www_base / url_path
    tree = backup / "tree"
    if tree.is_dir():
        if dest_dir.exists():
            shutil.rmtree(str(dest_dir))
        shutil.copytree(str(tree), str(dest_dir))
    elif dest_dir.exists():
        shutil.rmtree(str(dest_dir))
    print("rollback done for {0} @ {1}".format(slug, stamp))


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("slugs", nargs="*", help="slug list (default: all built pages, not shared)")
    parser.add_argument("--install-dir", type=Path, default=Path(os.environ.get("LIREATE_WWW_PATH", "") or "."))
    parser.add_argument(
        "--built-dir",
        type=Path,
        default=None,
        help="folder with pre-built pages (default pages/new-service-pages/built or LIREATE_NSP_BUILT_DIR)",
    )
    parser.add_argument("--apply", action="store_true")
    parser.add_argument("--rollback", type=str, default="", metavar="STAMP")
    parser.add_argument("--shared-only", action="store_true")
    args = parser.parse_args()

    if args.built_dir is not None:
        set_built_dir(args.built_dir)
    elif os.environ.get("LIREATE_NSP_BUILT_DIR", "").strip():
        set_built_dir(os.environ["LIREATE_NSP_BUILT_DIR"])

    install_dir = args.install_dir
    if not install_dir or not str(install_dir).strip():
        print("set --install-dir or env LIREATE_WWW_PATH")
        return 1

    slugs = args.slugs
    if args.rollback:
        if len(slugs) != 1:
            print("rollback requires exactly one slug")
            return 1
        rollback_install(slugs[0], args.rollback, install_dir)
        return 0

    allow = os.environ.get("LIREATE_ALLOW_HOSTING_INSTALL", "").lower() in ("1", "yes", "true")
    if args.apply and not allow:
        print("refuse --apply without LIREATE_ALLOW_HOSTING_INSTALL=yes")
        return 1

    install_shared_bundle(install_dir, args.apply)
    if args.shared_only:
        print("STATUS: NEW_SERVICES_HOSTING_OK")
        return 0

    built_dir = get_built_dir()
    if not slugs:
        slugs = sorted(
            p.name
            for p in built_dir.iterdir()
            if p.is_dir() and p.name not in (SHARED_BUNDLE_SLUG,) and (p / MANAGED_MARKER).is_file()
        )

    for slug in slugs:
        install_slug(slug, install_dir, args.apply)
    print("STATUS: NEW_SERVICES_HOSTING_OK")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
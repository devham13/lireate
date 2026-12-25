#!/usr/bin/env python3
"""Install LIREATE Sidebar V7 across CMS and standalone public pages.

Default: dry-run; only with --apply are files written.  Patches only an
explicit whitelist: template/main.php, published service manifests, and
known standalone legacy routes (findtz, dogovory, etc.).  Never scans
separate landing trees (everest, reg-tov-znak, …).
No database writes. Creates an external backup and supports --rollback.
"""
from __future__ import print_function
import argparse
import datetime
import hashlib
import json
import os
from pathlib import Path
import re
import shutil
import subprocess
import tempfile

REPO_HOME = Path(__file__).resolve().parent.parent
VERSION = "lireate-sitewide-sidebar-v7-20261220homeburger1"
ASSET_QS = "20261224m01"
MODAL_ASSET_QS = "20261224m02"
SIDEBAR_V7_OPT_OUT_MARKER = "<!-- lireate-sitewide-sidebar-v7-opt-out -->"
SIDEBAR_V7_OPT_OUT_BYTES = SIDEBAR_V7_OPT_OUT_MARKER.encode("utf-8")
MAIN = Path("template/main.php")
ASSETS = (
    Path("template/css/lireate-sitewide-sidebar-v7.css"),
    Path("template/css/lireate-sidebar-font-v1.css"),
    Path("template/css/lireate-sidebar-menu-size-v1.css"),
    Path("template/js/lireate-sitewide-sidebar-v7.js"),
    Path("template/js/lireate-sidebar-menu-modal.js"),
    Path("template/lireate/lireate-sidebar-lead-modal.inc.php"),
    Path("template/lireate/lireate-sidebar-v7-content.inc.php"),
    Path("template/lireate/lireate-sidebar-v7-fragment.php"),
    Path("template/lireate/lireate-sidebar-v7.html"),
    Path("template/images/logo/logo-light-v7.svg"),
    Path("template/fonts/inter/inter-cyrillic.woff2"),
    Path("template/fonts/inter/inter-latin.woff2"),
    Path("template/fonts/inter/OFL.txt"),
    Path("template/fonts/manrope/manrope-cyrillic.woff2"),
    Path("template/fonts/manrope/manrope-latin.woff2"),
    Path("template/css/lireate-sidebar-menu-01.css"),
    Path("template/lireate/lireate-sidebar-menu-01-body.inc.php"),
)
HEAD = (
    "\n<!-- " + VERSION + " -->\n"
    '<link rel="stylesheet" href="/template/css/lireate-sitewide-sidebar-v7.css?v=' + ASSET_QS + '">\n'
    '<link rel="stylesheet" href="/template/css/lireate-sidebar-font-v1.css?v=' + ASSET_QS + '">\n'
    '<link rel="stylesheet" href="/template/css/lireate-sidebar-menu-size-v1.css?v=' + ASSET_QS + '">\n'
    '<link rel="stylesheet" href="/template/css/lireate-sidebar-menu-01.css?v=' + ASSET_QS + '">\n'
    '<script defer src="/template/js/lireate-sitewide-sidebar-v7.js?v=' + ASSET_QS + '"></script>\n'
    '<script defer src="/template/js/lireate-sidebar-menu-modal.js?v=' + MODAL_ASSET_QS + '"></script>\n'
)
# Top-level DOCROOT directories that must never be patched (separate landings / infra).
FORBIDDEN_TOP_DIRS = frozenset({
    "everest", "reg-tov-znak", "reg-tov-znak1(test)", "reg-tov-znak1.ru",
    "lireatecom", "copy", "sms", "captcha", "engine", "mail_parse",
    "lireate-analytics",
})
# Files that must never be modified by this installer.
NEVER_PATCH_REL = frozenset({
    Path("index.php"),
    Path(".htaccess"),
    Path("mail.php"),
    Path("consent-gate.php"),
    Path("inc/lireate-amo-lead.php"),
    Path("uslugi/index.php"),
})
# Legacy standalone routes on production (not always in pages/services manifests).
EXTRA_STANDALONE_ROUTES = (
    "dogovory",
    "registraciya_programm_evm",
)
TEMPLATE_SLUG_MARKERS = ("SLUG-ЗАМЕНИТЬ", "SLUG-ZAMENIT")

V7_HEAD_BLOCK_RE = re.compile(
    r"\n<!--\s*" + re.escape(VERSION) + r"\s*-->\s*"
    r'<link rel="stylesheet" href="/template/css/lireate-sitewide-sidebar-v7\.css\?v=[^"]+">\s*'
    r'<link rel="stylesheet" href="/template/css/lireate-sidebar-font-v1\.css\?v=[^"]+">\s*'
    r'<link rel="stylesheet" href="/template/css/lireate-sidebar-menu-size-v1\.css\?v=[^"]+">\s*'
    r'<link rel="stylesheet" href="/template/css/lireate-sidebar-menu-01\.css\?v=[^"]+">\s*'
    r'<script defer src="/template/js/lireate-sitewide-sidebar-v7\.js\?v=[^"]+"></script>\s*'
    r'(?:<script defer src="/template/js/lireate-sidebar-menu-modal\.js\?v=[^"]+"></script>\s*)?'
    r'\n',
    re.IGNORECASE | re.DOTALL,
)
LEGACY_V7_M1_HEAD_BLOCK_RE = re.compile(
    r"\n<!--\s*lireate-sitewide-sidebar-v7-20261129m1\s*-->\s*"
    r'<link rel="stylesheet" href="/template/css/lireate-sitewide-sidebar-v7\.css\?v=20261129m1">\s*'
    r'<link rel="stylesheet" href="/template/css/lireate-sidebar-font-v1\.css\?v=20261129m1">\s*'
    r'<script defer src="/template/js/lireate-sitewide-sidebar-v7\.js\?v=20261129m1"></script>\s*\n',
    re.IGNORECASE | re.DOTALL,
)

LEGACY_V7_S1_HEAD_BLOCK_RE = re.compile(
    r"\n<!--\s*lireate-sitewide-sidebar-v7-20261129s1\s*-->\s*"
    r'<link rel="stylesheet" href="/template/css/lireate-sitewide-sidebar-v7\.css\?v=[^"]+">\s*'
    r'<link rel="stylesheet" href="/template/css/lireate-sidebar-font-v1\.css\?v=[^"]+">\s*'
    r'<link rel="stylesheet" href="/template/css/lireate-sidebar-menu-size-v1\.css\?v=[^"]+">\s*'
    r'<script defer src="/template/js/lireate-sitewide-sidebar-v7\.js\?v=[^"]+"></script>\s*\n',
    re.IGNORECASE | re.DOTALL,
)
LEGACY_V7_HEAD_BLOCK_RE = re.compile(
    r"\n<!--\s*lireate-sitewide-sidebar-v7-20261126\s*-->\s*"
    r'<link rel="stylesheet" href="/template/css/lireate-sitewide-sidebar-v7\.css\?v=20261126">\s*'
    r'<script defer src="/template/js/lireate-sitewide-sidebar-v7\.js\?v=20261126"></script>\s*\n',
    re.IGNORECASE | re.DOTALL,
)
ORPHAN_LEGACY_S1_SCRIPT_RE = re.compile(
    r"\n<!--\s*lireate-sitewide-sidebar-v7-20261129s1\s*-->\s*"
    r'<script defer src="/template/js/lireate-sitewide-sidebar-v7\.js\?v=[^"]+"></script>\s*',
    re.IGNORECASE,
)
ORPHAN_LEGACY_S1_COMMENT_RE = re.compile(
    r"\n<!--\s*lireate-sitewide-sidebar-v7-20261129s1\s*-->\s*",
    re.IGNORECASE,
)

def index_opts_out_of_sidebar_v7(data):
    """Standalone pages that ship their own nav must not get v7 head injection."""
    if SIDEBAR_V7_OPT_OUT_BYTES in data:
        return True
    if b'data-lsv7-opt-out="1"' in data or b"data-lsv7-opt-out='1'" in data:
        return True
    return False


def maybe_strip_v7_head_block(data):
    if VERSION.encode() not in data and b"lireate-sitewide-sidebar-v7.js" not in data:
        return data
    try:
        return strip_v7_head_block(data)
    except ValueError:
        return data


def scrub_orphan_sidebar_head_fragments(text):
    """Remove stale partial s1 injections left after manual bumps (main.php duplicates)."""
    for orphan_re in (ORPHAN_LEGACY_S1_SCRIPT_RE, ORPHAN_LEGACY_S1_COMMENT_RE):
        while True:
            new, count = orphan_re.subn("\n", text, count=1)
            if count == 0:
                break
            text = new
    return text

def sha(data):
    return hashlib.sha256(data).hexdigest()

def rel_is_template_placeholder(rel):
    joined = str(rel).replace("\\", "/")
    for marker in TEMPLATE_SLUG_MARKERS:
        if marker in joined:
            return True
    return False

def rel_under_forbidden_top(rel):
    if not rel.parts:
        return False
    top = rel.parts[0].lower()
    return top in FORBIDDEN_TOP_DIRS or top.startswith("reg-tov-znak")

def is_allowed_patch_target(rel):
    if rel in NEVER_PATCH_REL:
        return False
    if rel_under_forbidden_top(rel):
        return False
    if rel_is_template_placeholder(rel):
        return False
    if rel.is_absolute() or ".." in rel.parts:
        return False
    return True

def doc_file(doc_dir, rel, allow_assets=False):
    if rel == MAIN or rel in ASSETS:
        pass
    elif not is_allowed_patch_target(rel):
        raise ValueError("BLOCKER unsafe or excluded path: " + str(rel))
    dest = doc_dir / rel
    if not str(dest.resolve()).startswith(str(doc_dir) + os.sep):
        raise ValueError("BLOCKER path outside DOCROOT: " + str(rel))
    for ancestor in [dest] + list(dest.parents):
        if ancestor == doc_dir.parent:
            break
        if ancestor.is_symlink():
            raise ValueError("BLOCKER symlink: " + str(rel))
    if dest.exists() and not dest.is_file():
        raise ValueError("BLOCKER target is not a regular file: " + str(rel))
    return dest

def service_route_paths():
    """Published service url_path → index.php (excludes template placeholder)."""
    services_path = REPO_HOME / "pages" / "services"
    seen = set()
    for child in sorted(services_path.iterdir()):
        if not child.is_dir() or child.name.startswith("_"):
            continue
        if not (child / "index.php").is_file():
            continue
        manifest = child / "publish.manifest.json"
        if not manifest.is_file():
            continue
        record = json.loads(manifest.read_text(encoding="utf-8"))
        path = record.get("url_path", "").strip("/")
        if not path:
            continue
        rel = Path(path) / "index.php"
        if rel_is_template_placeholder(rel) or not is_allowed_patch_target(rel):
            continue
        if rel in seen:
            raise ValueError("BLOCKER duplicate URL: " + str(rel))
        seen.add(rel)
    return seen

def whitelist_standalone_paths():
    """Explicit whitelist of standalone public index.php entrypoints."""
    paths = set(service_route_paths())
    for route in EXTRA_STANDALONE_ROUTES:
        rel = Path(route) / "index.php"
        if is_allowed_patch_target(rel):
            paths.add(rel)
    return {p for p in paths if is_allowed_patch_target(p)}

def strip_v7_head_block(data):
    """Remove the v7 head injection block without reverting the whole file."""
    if VERSION.encode() not in data and b"lireate-sitewide-sidebar-v7.js" not in data:
        return data
    try:
        original = data.decode("utf-8")
    except UnicodeDecodeError:
        raise ValueError("BLOCKER non-UTF-8 file during rollback strip")
    stripped, count = V7_HEAD_BLOCK_RE.subn("", original, count=1)
    if count != 1:
        raise ValueError("BLOCKER could not locate v7 head block to remove")
    return stripped.encode("utf-8")

def patch_head(old, rel):
    encoding = "utf-8"
    if index_opts_out_of_sidebar_v7(old):
        stripped = maybe_strip_v7_head_block(old)
        return stripped
    try:
        original = old.decode(encoding)
    except UnicodeDecodeError:
        raise ValueError("BLOCKER non-UTF-8 entrypoint " + str(rel))
    original = scrub_orphan_sidebar_head_fragments(original)
    expected_qs = "?v=" + ASSET_QS
    has_menu01_head = (
        VERSION in original
        and "lireate-sidebar-menu-size-v1.css" in original
        and "lireate-sidebar-menu-01.css" in original
    )
    if has_menu01_head and expected_qs in original:
        cleaned = original.encode(encoding)
        return cleaned if cleaned != old else old
    if has_menu01_head and expected_qs not in original:
        upgraded, n = V7_HEAD_BLOCK_RE.subn(HEAD, original, count=1)
        if n == 1:
            return upgraded.encode(encoding)
    matches = list(re.finditer(r"</head\s*>", original, flags=re.I))
    if len(matches) != 1:
        raise ValueError("BLOCKER expected exactly one </head> in " + str(rel))
    if "<body" not in original.lower():
        raise ValueError("BLOCKER no body tag in standalone " + str(rel))
    upgraded, n = V7_HEAD_BLOCK_RE.subn(HEAD, original, count=1)
    if n == 1:
        return upgraded.encode(encoding)
    for legacy_re in (LEGACY_V7_S1_HEAD_BLOCK_RE, LEGACY_V7_M1_HEAD_BLOCK_RE, LEGACY_V7_HEAD_BLOCK_RE):
        upgraded, n = legacy_re.subn(HEAD, original, count=1)
        if n == 1:
            return upgraded.encode(encoding)
    pos = matches[0].start()
    return (original[:pos] + HEAD + original[pos:]).encode(encoding)

def plan(doc_dir, scan=True, replace_assets=False):
    # scan= kept for CLI compatibility; whitelist is always used (no directory walk).
    del scan
    changes = {}
    before = {}
    notes = []
    main_path = doc_file(doc_dir, MAIN, allow_assets=True)
    if not main_path.is_file():
        raise ValueError("BLOCKER template/main.php not found")
    old_main = main_path.read_bytes()
    new_main = patch_head(old_main, MAIN) if b"</head>" in old_main.lower() else None
    if new_main is None:
        raise ValueError("BLOCKER main.php has no </head>; inspect the live CMS template")
    if new_main != old_main:
        changes[MAIN] = new_main
        before[MAIN] = sha(old_main)
    for rel in ASSETS:
        source = REPO_HOME / rel
        if not source.is_file():
            raise ValueError("BLOCKER source missing: " + str(source))
        new = source.read_bytes()
        target = doc_file(doc_dir, rel, allow_assets=True)
        old = target.read_bytes() if target.is_file() else None
        if old == new:
            continue
        if old is not None:
            if not replace_assets:
                raise ValueError("BLOCKER existing V7 shared asset differs: " + str(rel))
            changes[rel] = new
            before[rel] = sha(old)
            continue
        changes[rel] = new
        before[rel] = None
    known = whitelist_standalone_paths()
    for rel in sorted(known):
        dest = doc_file(doc_dir, rel)
        if not dest.is_file():
            notes.append("SKIP_NOT_PUBLISHED " + str(rel))
            continue
        old = dest.read_bytes()
        if b"</head>" not in old.lower() or b"<body" not in old.lower():
            notes.append("SKIP_NON_STANDALONE " + str(rel))
            continue
        if index_opts_out_of_sidebar_v7(old):
            stripped = maybe_strip_v7_head_block(old)
            if stripped != old:
                changes[rel] = stripped
                before[rel] = sha(old)
            notes.append("SKIP_SIDEBAR_OPT_OUT " + str(rel))
            continue
        updated = patch_head(old, rel)
        if updated != old:
            changes[rel] = updated
            before[rel] = sha(old)
    return changes, before, notes

def entry_mode_for(rel, had_file=False):
    if rel in ASSETS:
        return "asset-replace" if had_file else "asset-new"
    return "head-patch"

def resolve_apply_bytes(rel, dest, planned, expected_sha):
    """Re-read target; verify or rebuild patch immediately before write."""
    if rel in ASSETS:
        if dest.is_file():
            if expected_sha is not None and sha(dest.read_bytes()) != expected_sha:
                raise ValueError("BLOCKER concurrent edit detected " + str(rel))
            if expected_sha is not None:
                return planned
            raise ValueError("BLOCKER asset already on disk: " + str(rel))
        return planned
    if not dest.is_file():
        raise ValueError("BLOCKER missing patch target " + str(rel))
    existing = dest.read_bytes()
    current = sha(existing)
    if current != expected_sha:
        try:
            rebuilt = patch_head(existing, rel)
        except ValueError:
            raise ValueError("BLOCKER concurrent edit detected " + str(rel))
        if rebuilt == existing:
            return None
        return rebuilt
    rebuilt = patch_head(existing, rel)
    if rebuilt == existing:
        return None
    return rebuilt

def atomic(dest, data):
    dest.parent.mkdir(parents=True, exist_ok=True)
    fd, tmp = tempfile.mkstemp(prefix=".lsv7-", dir=str(dest.parent))
    try:
        with os.fdopen(fd, "wb") as f:
            f.write(data)
        os.chmod(tmp, dest.stat().st_mode & 0o777 if dest.is_file() else 0o644)
        os.replace(tmp, dest)
    finally:
        if os.path.exists(tmp):
            os.unlink(tmp)

def rollback(doc_dir, backup):
    manifest = json.loads((backup / "manifest.json").read_text(encoding="utf-8"))
    if manifest.get("version") != VERSION:
        raise ValueError("BLOCKER backup version mismatch")
    for entry in manifest["files"]:
        rel = Path(entry["path"])
        dest = doc_file(doc_dir, rel, allow_assets=True)
        mode = entry.get("mode") or entry_mode_for(rel)
        if mode == "head-patch":
            if not dest.is_file():
                raise ValueError("BLOCKER missing patched file " + str(rel))
            atomic(dest, strip_v7_head_block(dest.read_bytes()))
            continue
        if mode == "asset-new":
            if dest.is_file():
                dest.unlink()
            continue
        if mode == "asset-replace":
            original = backup / rel
            if not original.is_file():
                raise ValueError("BLOCKER missing backup " + str(rel))
            atomic(dest, original.read_bytes())
            continue
        if entry["exists"]:
            original = backup / rel
            if not original.is_file():
                raise ValueError("BLOCKER missing backup " + str(rel))
            atomic(dest, original.read_bytes())
        elif dest.is_file():
            dest.unlink()
    print("ROLLED_BACK", backup)

def run(argv=None):
    ap = argparse.ArgumentParser(description=__doc__)
    ap.add_argument("--doc_dir", required=True)
    ap.add_argument("--backup-base")
    ap.add_argument("--apply", action="store_true")
    ap.add_argument("--rollback", metavar="BACKUP_DIRECTORY")
    ap.add_argument("--no-scan", action="store_true",
                    help="legacy flag (installer always uses manifest whitelist)")
    ap.add_argument("--php-bin", default="php")
    ap.add_argument(
        "--replace-assets",
        action="store_true",
        help="Allow overwriting existing V7 asset files (controlled migration with backup)",
    )
    args = ap.parse_args(argv)
    doc_dir = Path(args.doc_dir).expanduser().resolve()
    if not doc_dir.is_dir():
        raise ValueError("BLOCKER DOCROOT not found")
    backup_base = (Path(args.backup_base).expanduser().resolve() if args.backup_base
                   else doc_dir.parent / "lireate-sidebar-v7-backups")
    if backup_base == doc_dir or doc_dir in backup_base.parents:
        raise ValueError("BLOCKER backup must be outside public web tree")
    if args.rollback:
        rollback(doc_dir, Path(args.rollback).expanduser().resolve())
        return 0
    changes, before, notes = plan(
        doc_dir,
        scan=not args.no_scan,
        replace_assets=args.replace_assets,
    )
    for line in notes:
        print(line)
    for rel in changes:
        print(("APPLY" if args.apply else "DRY_RUN"), rel)
    if not changes:
        print("NO_CHANGES")
        return 0
    if not args.apply:
        print("DRY_RUN_ONLY; no files changed")
        return 0
    php = shutil.which(args.php_bin) or (args.php_bin if Path(args.php_bin).is_file() else None)
    if not php:
        raise ValueError("BLOCKER PHP CLI unavailable")
    stamp = datetime.datetime.now(datetime.timezone.utc).strftime("%Y%m%dT%H%M%S%fZ")
    backup = backup_base / stamp
    backup.mkdir(parents=True, exist_ok=False)
    manifest = {"version": VERSION, "files": []}
    for rel in changes:
        dest = doc_file(doc_dir, rel, allow_assets=True)
        had = dest.is_file()
        entry_mode = entry_mode_for(rel, had_file=had)
        manifest["files"].append({"path": str(rel), "exists": had, "mode": entry_mode})
        if had:
            archived = backup / rel
            archived.parent.mkdir(parents=True, exist_ok=True)
            shutil.copy2(dest, archived)
    (backup / "manifest.json").write_text(
        json.dumps(manifest, ensure_ascii=False, indent=2), encoding="utf-8")
    try:
        for rel, planned in changes.items():
            dest = doc_file(doc_dir, rel, allow_assets=True)
            payload = resolve_apply_bytes(rel, dest, planned, before[rel])
            if payload is None:
                continue
            atomic(dest, payload)
        for rel in changes:
            if rel.suffix != ".php":
                continue
            proc = subprocess.run(
                [php, "-l", str(doc_dir / rel)],
                stdout=subprocess.PIPE,
                stderr=subprocess.PIPE,
                universal_newlines=True,
                timeout=30,
            )
            if proc.returncode:
                raise RuntimeError("BLOCKER php -l failed " + str(rel) + ": "
                                   + proc.stdout + " " + proc.stderr)
    except Exception:
        rollback(doc_dir, backup)
        raise
    print("APPLIED backup=" + str(backup))
    print("MANDATORY: run browser audit; skipped routes and JS/CSS conflicts may need Cursor review")
    return 0

if __name__ == "__main__":
    raise SystemExit(run())
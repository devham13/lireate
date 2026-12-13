#!/usr/bin/env python3
"""Copy pages/services/_shared/* into each service's assets/lireate-shared/."""

import argparse
import hashlib
import shutil
import sys
from pathlib import Path

REPO_HOME = Path(__file__).resolve().parents[1]
SHARED = REPO_HOME / "pages" / "services" / "_shared"
SERVICES = REPO_HOME / "pages" / "services"
SKIP_DIRS = {"_shared", "_template"}
DEST_REL = Path("assets") / "lireate-shared"
FOOTER_NAME = "lireate-service-footer.inc.php"
LEAD_SCRIPTS_NAME = "lireate-lead-scripts.inc.php"
CONSENT_BUNDLE_NAMES = (
    "lireate-lead-consent-resolve.inc.php",
)
MESSENGER_BUNDLE_NAMES = (
    "lireate-messenger-urls.php",
    "lireate-messenger-load.php",
    "lireate-messenger-require.inc.php",
    "lireate-service-messenger.inc.php",
    "lireate-service-messenger-include.inc.php",
    "lireate-service-assets.php",
)
BLOCKS_DIR = SHARED / "blocks"
VK_CASES_NAME = "vk-cases.json"
SIDEBAR_V7_CONTENT = REPO_HOME / "template" / "lireate" / "lireate-sidebar-v7-content.inc.php"
MENU_01_BODY = REPO_HOME / "template" / "lireate" / "lireate-sidebar-menu-01-body.inc.php"
SIDEBAR_V7_ASSET_LIB = SHARED / "lireate-sidebar-v7-asset-lib.php"


def _sha256(path):
    h = hashlib.sha256()
    with path.open("rb") as fh:
        for chunk in iter(lambda: fh.read(65536), b""):
            h.update(chunk)
    return h.hexdigest()


def sync_service(service_dir, dry_run=False):
    dest = service_dir / DEST_REL
    changed = []
    for src in sorted(SHARED.glob("*")):
        if not src.is_file() or src.name.startswith("."):
            continue
        if src.suffix.lower() not in (".css", ".js", ".json") and not src.name.endswith(".inc.php"):
            continue
        dst = dest / src.name
        if dst.is_file() and _sha256(src) == _sha256(dst):
            continue
        if (
            src.name == VK_CASES_NAME
            and dst.is_file()
            and _sha256(src) != _sha256(dst)
        ):
            continue
        changed.append(dst.relative_to(service_dir))
        if not dry_run:
            dest.mkdir(parents=True, exist_ok=True)
            shutil.copy2(str(src), str(dst))
    footer_src = SHARED / FOOTER_NAME
    if footer_src.is_file():
        footer_dst = service_dir / FOOTER_NAME
        if not footer_dst.is_file() or _sha256(footer_src) != _sha256(footer_dst):
            changed.append(footer_dst.relative_to(service_dir))
            if not dry_run:
                shutil.copy2(str(footer_src), str(footer_dst))
    lead_scripts_src = SHARED / LEAD_SCRIPTS_NAME
    if lead_scripts_src.is_file():
        lead_dst = service_dir / LEAD_SCRIPTS_NAME
        if not lead_dst.is_file() or _sha256(lead_scripts_src) != _sha256(lead_dst):
            changed.append(lead_dst.relative_to(service_dir))
            if not dry_run:
                shutil.copy2(str(lead_scripts_src), str(lead_dst))
    for name in CONSENT_BUNDLE_NAMES + MESSENGER_BUNDLE_NAMES:
        src = SHARED / name
        if not src.is_file():
            continue
        dst = service_dir / name
        if dst.is_file() and _sha256(src) == _sha256(dst):
            continue
        changed.append(dst.relative_to(service_dir))
        if not dry_run:
            shutil.copy2(str(src), str(dst))
    if SIDEBAR_V7_CONTENT.is_file():
        dst = dest / "lireate-sidebar-v7-content.inc.php"
        if not dst.is_file() or _sha256(SIDEBAR_V7_CONTENT) != _sha256(dst):
            changed.append(dst.relative_to(service_dir))
            if not dry_run:
                dest.mkdir(parents=True, exist_ok=True)
                shutil.copy2(str(SIDEBAR_V7_CONTENT), str(dst))
    if MENU_01_BODY.is_file():
        dst = dest / "lireate-sidebar-menu-01-body.inc.php"
        if not dst.is_file() or _sha256(MENU_01_BODY) != _sha256(dst):
            changed.append(dst.relative_to(service_dir))
            if not dry_run:
                dest.mkdir(parents=True, exist_ok=True)
                shutil.copy2(str(MENU_01_BODY), str(dst))
    if SIDEBAR_V7_ASSET_LIB.is_file():
        dst = dest / "lireate-sidebar-v7-asset-lib.php"
        if not dst.is_file() or _sha256(SIDEBAR_V7_ASSET_LIB) != _sha256(dst):
            changed.append(dst.relative_to(service_dir))
            if not dry_run:
                dest.mkdir(parents=True, exist_ok=True)
                shutil.copy2(str(SIDEBAR_V7_ASSET_LIB), str(dst))
    if BLOCKS_DIR.is_dir():
        for src in sorted(BLOCKS_DIR.glob("*.inc.php")):
            dst = service_dir / "blocks" / src.name
            if dst.is_file() and _sha256(src) == _sha256(dst):
                continue
            changed.append(dst.relative_to(service_dir))
            if not dry_run:
                dst.parent.mkdir(parents=True, exist_ok=True)
                shutil.copy2(str(src), str(dst))
    return changed


def main():
    parser = argparse.ArgumentParser(description="Sync LIREATE service shared assets")
    parser.add_argument("--slug", help="Only sync one service slug")
    parser.add_argument("--dry-run", action="store_true")
    args = parser.parse_args()

    if not SHARED.is_dir():
        print("BLOCKER: missing pages/services/_shared/")
        return 2

    targets = []
    if args.slug:
        d = SERVICES / args.slug
        if not d.is_dir():
            print("BLOCKER: unknown slug {0}".format(args.slug))
            return 2
        targets.append(d)
    else:
        for child in sorted(SERVICES.iterdir()):
            if not child.is_dir() or child.name in SKIP_DIRS:
                continue
            if (child / "index.php").is_file() or (child / "index.html").is_file():
                targets.append(child)

    total = 0
    for service_dir in targets:
        changed = sync_service(service_dir, dry_run=args.dry_run)
        if changed:
            print("{0}: {1}".format(service_dir.name, ", ".join(str(c) for c in changed)))
            total += len(changed)
    if args.dry_run and total:
        print("dry-run: would update {0} file(s)".format(total))
    return 0


if __name__ == "__main__":
    raise SystemExit(main())

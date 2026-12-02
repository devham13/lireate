#!/usr/bin/env python3
"""Post-copy overlays (sidebar v7, perf) and sidebar guard for standalone services."""
from __future__ import print_function

import sys
from datetime import datetime, timezone
from pathlib import Path

_SCRIPTS = Path(__file__).resolve().parent
if str(_SCRIPTS) not in sys.path:
    sys.path.insert(0, str(_SCRIPTS))

import lireate_hosting_service_sidebar_guard as sidebar_guard  # noqa: E402


def apply_after_service_copy(docroot_path, home, office_repo, items_to_copy, backup_root):
    """Run overlays then verify sidebar markers; rollback copied files on failure."""
    overlay_ran = False
    try:
        from lireate_hosting_service_post_publish import apply_overlays  # pragma: allowlist secret

        overlay_backup = home / "backups" / "post-service-overlay"
        ts_overlay = datetime.now(timezone.utc).strftime("%Y%m%dT%H%M%SZ")
        overlay_backup = overlay_backup / ts_overlay
        rc = apply_overlays(
            docroot_path,
            overlay_backup,
            apply=True,
            office_repo=office_repo,
        )
        overlay_ran = True
        if rc != 0:
            sidebar_guard.rollback_service_files_from_backup(items_to_copy, backup_root)
            return 1, "post-service overlay failed rc={0}".format(rc)
    except Exception as exc:
        sidebar_guard.rollback_service_files_from_backup(items_to_copy, backup_root)
        return 1, "post-service overlay failed: {0}".format(exc)

    dest_dir = None
    for item in items_to_copy:
        rel = str(item.get("rel", "")).replace("\\", "/")
        if rel.endswith("/index.php") or rel == "index.php":
            dest_dir = Path(item["dst"]).parent
            break
    if dest_dir is None and items_to_copy:
        dest_dir = Path(items_to_copy[0]["dst"]).parent

    if dest_dir is not None:
        index_ok, index_reason = sidebar_guard.standalone_index_has_sidebar_v7(dest_dir / "index.php")
        if not index_ok:
            sidebar_guard.rollback_service_files_from_backup(items_to_copy, backup_root)
            if overlay_ran:
                return 1, "{0} (overlay ran but sidebar marker still missing)".format(index_reason)
            return 1, index_reason

    return 0, ""
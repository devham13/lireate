#!/usr/bin/env python3
"""Verify standalone service pages keep sitewide sidebar v7 after deploy."""
from pathlib import Path

import shutil

import lireate_sitewide_sidebar_v7_install as sidebar_v7


def standalone_index_has_sidebar_v7(index_path):
    path = Path(index_path)
    if not path.is_file():
        return False, "index.php missing under service dest"
    data = path.read_bytes()
    if sidebar_v7.index_opts_out_of_sidebar_v7(data):
        return True, ""
    if sidebar_v7.VERSION.encode() in data:
        return True, ""
    if b"lireate_sitewide_sidebar_v7_head" in data or b"lireate_sitewide_sidebar_v7_render" in data:
        return True, ""
    if b"leftSideBar" in data and b"lireate-sitewide-sidebar-v7" in data:
        return True, ""
    return False, "BLOCKER: left menu overlay missing in {0}".format(path)


def rollback_service_files_from_backup(items_to_copy, backup_root):
    for item in items_to_copy:
        dst = Path(item["dst"])
        backup_file = backup_root / item["rel"]
        if backup_file.is_file():
            shutil.copy2(str(backup_file), str(dst))
        elif dst.is_file():
            dst.unlink()
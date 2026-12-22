#!/usr/bin/env python3
# pragma: allowlist secret
"""Python 3.6-safe helpers for lireate_new_services_hosting_install.py (no PIL)."""

import hashlib
import json
import os
import shutil
from pathlib import Path

NPS_REPO = Path(__file__).resolve().parents[1]  # pragma: allowlist secret
PLAN_PATH = NPS_REPO / "data" / "new-service-pages" / "plan.json"
_DEFAULT_BUILT = NPS_REPO / "pages" / "new-service-pages" / "built"
_BUILTIN_BUILT = None


def _env_built():
    override = os.environ.get("LIREATE_NSP_BUILT_DIR", "").strip()
    if override:
        return Path(override)
    return None

SHARED_BUNDLE_SLUG = "_lireate_nsp_shared"
CATALOG_SLUG = "uslugi_po_tovarnym_znakam"
MANAGED_MARKER = ".lireate-new-service-managed.json"
SHARED_MANAGED_MARKER = ".lireate-new-service-shared.json"
SHARED_MARKER_KIND = "lireate-new-service-shared-v1"
MARKER_KIND_PAGE = "lireate-new-service-pages-v1"


def get_built_dir():
    env = _env_built()
    if env is not None:
        return env
    if _BUILTIN_BUILT is not None:
        return _BUILTIN_BUILT
    return _DEFAULT_BUILT


def set_built_dir(path):
    global _BUILTIN_BUILT
    _BUILTIN_BUILT = Path(path)


def copytree_into_existing(src, dst):
    """Like shutil.copytree(..., dirs_exist_ok=True) for Python 3.6."""
    src = Path(src)
    dst = Path(dst)
    if not dst.exists():
        shutil.copytree(str(src), str(dst))
        return
    for dirpath, _dirs, files in os.walk(str(src)):
        rel = os.path.relpath(dirpath, str(src))
        if rel == ".":
            dest_base = dst
        else:
            dest_base = dst / rel
            dest_base.mkdir(parents=True, exist_ok=True)
        for name in files:
            shutil.copy2(os.path.join(dirpath, name), str(dest_base / name))


def load_plan():
    with open(str(PLAN_PATH), encoding="utf-8") as fh:
        return json.load(fh)


def normalize_url_path(url):
    url = (url or "").strip()
    if not url:
        return ""
    if "://" in url:
        from urllib.parse import urlparse

        url = urlparse(url).path or "/"
    if not url.startswith("/"):
        url = "/" + url
    if not url.endswith("/"):
        url += "/"
    return url


def sha256_file(path):
    path = Path(path)
    digest = hashlib.sha256()
    with path.open("rb") as fh:
        while True:
            chunk = fh.read(65536)
            if not chunk:
                break
            digest.update(chunk)
    return digest.hexdigest()
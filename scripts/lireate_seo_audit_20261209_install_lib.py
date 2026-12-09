"""Hosting file patches for SEO audit 2026-12-09 (no DB)."""

from __future__ import print_function

import re
from pathlib import Path

MARKER = "lireate-seo-audit-20261209-v1"
MAIN_REL = Path("template/main.php")
SIDEBAR_REL = Path("template/parts/leftSideNav.php")

TEMPLATE_URL_FIX_RE = re.compile(
    r"url\(\s*([\"']?)template/",
    re.IGNORECASE,
)


def fix_template_url_css(text):
    return TEMPLATE_URL_FIX_RE.sub(r"url(\1/template/", text)


def patch_main_php(text):
    if "url(template/" not in text and "url('template/" not in text:
        return text, False
    return fix_template_url_css(text), True


def plan_audit_file_patches(web_base, repo_base):
    """Return {relative_path: new_bytes} for hosting web tree updates from repo."""
    doc = Path(web_base)
    repo = Path(repo_base)
    plan = {}

    sidebar_src = repo / "template" / "parts" / "leftSideNav.php"
    if sidebar_src.is_file():
        plan[SIDEBAR_REL] = sidebar_src.read_bytes()

    main_path = doc / MAIN_REL
    if main_path.is_file():
        original = main_path.read_text(encoding="utf-8", errors="replace")
        patched, changed = patch_main_php(original)
        if changed:
            plan[MAIN_REL] = patched.encode("utf-8")

    return plan
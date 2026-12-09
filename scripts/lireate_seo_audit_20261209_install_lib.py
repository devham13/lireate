"""Hosting file patches for SEO audit 2026-12-09 (no DB)."""

from __future__ import print_function

import re
from pathlib import Path

MARKER = "lireate-seo-audit-20261209-v1"
MAIN_REL = Path("template/main.php")
LEFT_SIDE_NAV_REL = Path("template/parts/leftSideNav.php")

TEMPLATE_URL_FIX_RE = re.compile(
    r"url\(\s*([\"']?)template/",
    re.IGNORECASE,
)

# Только href/CSS в живом leftSideNav — без замены файла целиком.
LEFT_SIDE_NAV_HREF_PAIRS = (
    ('href="/findtz"', 'href="/findtz/"'),
    ("href='/findtz'", "href='/findtz/'"),
    ('href="/registraciya_tovarnogo_znaka"', 'href="/registraciya_tovarnogo_znaka/"'),
    ("href='/registraciya_tovarnogo_znaka'", "href='/registraciya_tovarnogo_znaka/'"),
)

FINDTZ_ABS_RE = re.compile(
    r'href=(["\'])https?://([^/"\'\s]+)/findtz\1',
    re.IGNORECASE,
)
REGTZ_ABS_RE = re.compile(
    r'href=(["\'])https?://([^/"\'\s]+)/registraciya_tovarnogo_znaka\1',
    re.IGNORECASE,
)


def fix_template_url_css(text):
    return TEMPLATE_URL_FIX_RE.sub(r"url(\1/template/", text)


def patch_main_php(text):
    if "url(template/" not in text and "url('template/" not in text:
        return text, False
    return fix_template_url_css(text), True


def patch_left_side_nav_in_place(text):
    """Point fixes on existing hosting leftSideNav.php only."""
    original = text
    for old, new in LEFT_SIDE_NAV_HREF_PAIRS:
        text = text.replace(old, new)
    text = FINDTZ_ABS_RE.sub(r'href=\1https://\2/findtz/\1', text)
    text = REGTZ_ABS_RE.sub(
        r'href=\1https://\2/registraciya_tovarnogo_znaka/\1', text
    )
    text = fix_template_url_css(text)
    return text, text != original


def plan_audit_file_patches(web_base, repo_base):
    """Return {relative_path: new_bytes} for in-place patches on hosting tree."""
    doc = Path(web_base)
    plan = {}

    nav_path = doc / LEFT_SIDE_NAV_REL
    if nav_path.is_file():
        original = nav_path.read_text(encoding="utf-8", errors="replace")
        patched, changed = patch_left_side_nav_in_place(original)
        if changed:
            plan[LEFT_SIDE_NAV_REL] = patched.encode("utf-8")

    main_path = doc / MAIN_REL
    if main_path.is_file():
        original = main_path.read_text(encoding="utf-8", errors="replace")
        patched, changed = patch_main_php(original)
        if changed:
            plan[MAIN_REL] = patched.encode("utf-8")

    return plan
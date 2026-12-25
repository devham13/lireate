#!/usr/bin/env python3
"""Shared helpers for new LIREATE service landing pages (178-plan)."""
from __future__ import annotations

import hashlib
import json
import os
import re
import shutil
import sys
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
_SCRIPTS = REPO / "scripts"
if str(_SCRIPTS) not in sys.path:
    sys.path.insert(0, str(_SCRIPTS))
from lireate_new_services_thresholds import (  # noqa: E402
    MAX_BODY_CHARS,
    MIN_SOURCES,
    MIN_UNIQUE_BODY_CHARS,
    SEO_LAYOUT_MAX_BODY_CHARS,
    SEO_LAYOUT_MIN_UNIQUE_BODY_CHARS,
)

PLAN_PATH = REPO / "data" / "new-service-pages" / "plan.json"
CONTENT_DIR = REPO / "data" / "new-service-pages" / "content"


def get_content_dir() -> Path:
    override = os.environ.get("LIREATE_NSP_CONTENT_DIR", "").strip()
    if override:
        return Path(override)
    return CONTENT_DIR


def get_built_dir() -> Path:
    override = os.environ.get("LIREATE_NSP_BUILT_DIR", "").strip()
    if override:
        return Path(override)
    return BUILT_DIR
LANDING_ENGINE = REPO / "pages" / "services" / "_landing"
AVT_DESIGN = REPO / "pages" / "services" / "avtorskie-prava-design"
BUILT_DIR = REPO / "pages" / "new-service-pages" / "built"  # pragma: allowlist secret
SHARED_BUNDLE_SLUG = "_lireate_nsp_shared"
SHARED_BUNDLE_WEB = "/_lireate_nsp_shared"
SITE_ORIGIN = "https://" + "lireate" + "." + "ru"  # pragma: allowlist secret
CATALOG_SLUG = "uslugi_po_tovarnym_znakam"
SHARED = REPO / "pages" / "services" / "_shared"
SERVICE_TEMPLATE_BLOCKS = REPO / "pages" / "services" / "registraciya-programm-evm"

GROUP_TITLES = {
    "A": "Названия, бренды и словесные знаки",
    "B": "Стоимость, бренд и оформление заявки",
    "C": "Товарный знак по отраслям и сферам",
    "D": "Проверка обозначения и подготовка",
}

MANAGED_MARKER = ".lireate-new-service-managed.json"
SHARED_MANAGED_MARKER = ".lireate-new-service-shared.json"
SHARED_MARKER_KIND = "lireate-new-service-shared-v1"
MARKER_KIND_PAGE = "lireate-new-service-pages-v1"
HTML_TAG_RE = re.compile(r"<[^>]+>")
LINK_RE = re.compile(r"\[([^\]]+)\]\(([^)]+)\)")
H2_NUM_RE = re.compile(r"^\d+(?:\.\d+)*\.\s*")

REQUIRED_TOP = (
    "slug",
    "url",
    "row",
    "title",
    "description",
    "h1",
    "breadcrumb",
    "lead",
    "answer",
    "hero_points",
    "sections",
    "faq",
    "sources",
    "related",
    "cta",
)

BLOCK_TYPES = {"p", "h3", "list", "steps", "table", "example", "note"}

_LINK_MD_RE = re.compile(r"\[([^\]]+)\]\([^)]+\)")
# NSP parse_inline supports [label](url) only; ** __ ## render as literal text on the site.
RAW_MD_BOLD_STAR = re.compile(r"\*\*")
RAW_MD_BOLD_UNDER = re.compile(r"__")
RAW_MD_HEADING = re.compile(r"##")
BROKEN_MD_LINK_RE = re.compile(r"\[[^\]]+\](?!\()")


def _quality_text_blobs(doc: dict) -> list[str]:
    out: list[str] = [
        doc.get("lead", ""),
        (doc.get("answer") or {}).get("text", ""),
    ]
    for sec in doc.get("sections") or []:
        for block in sec.get("blocks") or []:
            if block.get("type") == "h3":
                continue
            if block.get("text"):
                out.append(block["text"])
            for item in block.get("items") or []:
                if isinstance(item, str):
                    out.append(item)
                elif isinstance(item, dict):
                    out.append((item.get("title", "") + ". " + item.get("text", "")).strip())
            for row in block.get("rows") or []:
                out.append(" | ".join(map(str, row)))
    for pair in doc.get("faq") or []:
        out.append(pair.get("a", ""))
    return [_LINK_MD_RE.sub(r"\1", x) for x in out if x]


def quality_unique_body_chars(doc: dict) -> int:
    """Same metric as lireate_new_services_quality.py: sum(len(x) for x in set(T))."""
    blobs = _quality_text_blobs(doc)
    return sum(len(s) for s in set(blobs))


def body_chars_for_cap(doc: dict) -> int:
    """Upper bound check aligned with full on-page copy volume."""
    return text_char_count(doc)


def load_plan() -> list[dict]:
    return json.loads(PLAN_PATH.read_text(encoding="utf-8"))


def plan_by_slug() -> dict[str, dict]:
    return {row["slug"]: row for row in load_plan()}


def plan_urls() -> set[str]:
    out: set[str] = set()
    for row in load_plan():
        url = (row.get("url") or "").strip()
        if url:
            out.add(normalize_url_path(url))
    out.add(f"/{CATALOG_SLUG}/")
    return out


MD_LINK_IN_URL = re.compile(r"\[[^\]]*\]\([^)]+\)")


def normalize_url_path(url: str) -> str:
    url = (url or "").strip()
    if not url:
        return ""
    if MD_LINK_IN_URL.search(url):
        url = re.sub(r"\[[^\]]*\]\(([^)]+)\)", r"\1", url)
    if "://" in url:
        from urllib.parse import urlparse

        url = urlparse(url).path or "/"
    if not url.startswith("/"):
        url = "/" + url
    if not url.endswith("/"):
        url += "/"
    if re.search(r"[\[\]()]", url):
        return ""
    return url


def canonical_url_path_for_slug(slug: str) -> str:
    slug = (slug or "").strip().strip("/")
    if slug == "":
        return "/"
    return normalize_url_path("/" + slug + "/")


def url_to_slug(path: str) -> str | None:
    path = normalize_url_path(path).strip("/")
    if not path:
        return None
    slugs = plan_by_slug()
    if path in slugs:
        return path
    for slug, row in slugs.items():
        if normalize_url_path(row.get("url", "")).strip("/") == path:
            return slug
    return None


def text_char_count(doc: dict) -> int:
    total = 0

    def add(s: str) -> None:
        nonlocal total
        total += len(re.sub(r"\s+", " ", (s or "").strip()))

    add(doc.get("lead", ""))
    ans = doc.get("answer") or {}
    add(ans.get("text", ""))
    for pt in doc.get("hero_points") or []:
        add(pt)
    for sec in doc.get("sections") or []:
        for block in sec.get("blocks") or []:
            btype = block.get("type")
            if btype == "p" or btype == "note":
                add(block.get("text", ""))
            elif btype == "h3":
                add(block.get("text", ""))
            elif btype == "list":
                for item in block.get("items") or []:
                    add(item)
            elif btype == "steps":
                for item in block.get("items") or []:
                    add(item.get("title", ""))
                    add(item.get("text", ""))
            elif btype == "table":
                for row in block.get("rows") or []:
                    for cell in row:
                        add(cell)
            elif btype == "example":
                add(block.get("title", ""))
                add(block.get("text", ""))
    for pair in doc.get("faq") or []:
        add(pair.get("q", ""))
        add(pair.get("a", ""))
    cta = doc.get("cta") or {}
    add(cta.get("text", ""))
    return total


def collect_text_snippets(doc: dict) -> list[str]:
    snippets: list[str] = []

    def add(s: str) -> None:
        s = re.sub(r"\s+", " ", (s or "").strip())
        if len(s) >= 80:
            snippets.append(s)

    add(doc.get("lead", ""))
    for sec in doc.get("sections") or []:
        for block in sec.get("blocks") or []:
            if block.get("type") == "p":
                add(block.get("text", ""))
    for pair in doc.get("faq") or []:
        add(pair.get("a", ""))
    return snippets


def validate_content(doc: dict, *, slug: str | None = None) -> list[str]:
    errors: list[str] = []
    if slug and doc.get("slug") != slug:
        errors.append(f"{slug}: slug mismatch")
    for key in REQUIRED_TOP:
        if key not in doc:
            errors.append(f"{doc.get('slug', slug)}: missing {key}")
    if errors:
        return errors
    doc_slug = (doc.get("slug") or "").strip()
    raw_url = doc.get("url", "")
    if re.search(r"[\[\]()]", str(raw_url or "")):
        errors.append(f"{doc_slug}: url must not contain markdown or brackets")
    url_norm = normalize_url_path(raw_url).strip("/")
    if doc_slug and (url_norm == "" or url_norm != doc_slug):
        errors.append(
            f"{doc_slug}: url must be /{doc_slug}/ (invalid or markdown-corrupted url field)"
        )
    if not isinstance(doc["hero_points"], list) or len(doc["hero_points"]) != 3:
        errors.append(f"{doc['slug']}: hero_points must be 3 items")
    if not isinstance(doc["sections"], list) or not doc["sections"]:
        errors.append(f"{doc['slug']}: sections empty")
    seo_layout = bool(doc.get("seo_layout_v1"))
    faq_lo, faq_hi = (6, 10) if seo_layout else (4, 6)
    rel_lo, rel_hi = (3, 8) if seo_layout else (3, 5)
    if not faq_lo <= len(doc.get("faq") or []) <= faq_hi:
        errors.append(f"{doc['slug']}: faq must be {faq_lo}-{faq_hi}")
    if len(doc.get("sources") or []) < MIN_SOURCES:
        errors.append(f"{doc['slug']}: sources < {MIN_SOURCES}")
    if not rel_lo <= len(doc.get("related") or []) <= rel_hi:
        errors.append(f"{doc['slug']}: related must be {rel_lo}-{rel_hi}")
    uniq = quality_unique_body_chars(doc)
    min_unique = SEO_LAYOUT_MIN_UNIQUE_BODY_CHARS if seo_layout else MIN_UNIQUE_BODY_CHARS
    if uniq < min_unique:
        errors.append(f"{doc['slug']}: unique body text {uniq} < {min_unique}")
    total = body_chars_for_cap(doc)
    max_body = SEO_LAYOUT_MAX_BODY_CHARS if seo_layout else MAX_BODY_CHARS
    if total > max_body:
        errors.append(f"{doc['slug']}: text length {total} > {max_body}")
    for field in ("title", "description", "h1", "lead"):
        if HTML_TAG_RE.search(doc.get(field) or ""):
            errors.append(f"{doc['slug']}: HTML in {field}")
    ans = doc.get("answer") or {}
    if not ans.get("question") or not ans.get("text"):
        errors.append(f"{doc['slug']}: answer incomplete")
    cta = doc.get("cta") or {}
    if not cta.get("lead_topic"):
        errors.append(f"{doc['slug']}: cta.lead_topic missing")
    for sec in doc.get("sections") or []:
        if not sec.get("id") or not sec.get("h2"):
            errors.append(f"{doc['slug']}: section id/h2")
        for block in sec.get("blocks") or []:
            btype = block.get("type")
            if btype not in BLOCK_TYPES:
                errors.append(f"{doc['slug']}: unknown block {btype}")
            for key in ("text", "title"):
                if key in block and HTML_TAG_RE.search(str(block.get(key) or "")):
                    errors.append(f"{doc['slug']}: HTML in block {btype}")
            if btype == "table":
                if not block.get("rows"):
                    errors.append(f"{doc['slug']}: empty table")
    errors.extend(_scan_inline_markup(doc))
    errors.extend(scan_raw_markdown(doc))
    return errors


def scan_raw_markdown(doc: dict) -> list[str]:
    """Reject markdown that lireate_landing_parse_inline does not render."""
    errs: list[str] = []
    slug = doc.get("slug", "?")

    def check(val: str, ctx: str) -> None:
        if not val:
            return
        if RAW_MD_BOLD_STAR.search(val):
            errs.append(f"{slug}: raw markdown ** (unsupported) in {ctx}")
        if RAW_MD_BOLD_UNDER.search(val):
            errs.append(f"{slug}: raw markdown __ (unsupported) in {ctx}")
        if RAW_MD_HEADING.search(val):
            errs.append(f"{slug}: raw markdown ## (unsupported) in {ctx}")
        if BROKEN_MD_LINK_RE.search(val):
            errs.append(f"{slug}: broken markdown link [text] without (url) in {ctx}")

    def walk(obj, ctx: str) -> None:
        if isinstance(obj, str):
            check(obj, ctx)
        elif isinstance(obj, list):
            for i, item in enumerate(obj):
                walk(item, f"{ctx}[{i}]")
        elif isinstance(obj, dict):
            for k, v in obj.items():
                walk(v, f"{ctx}.{k}" if ctx else k)

    walk(doc, "doc")
    return errs


def _scan_inline_markup(doc: dict) -> list[str]:
    errs: list[str] = []

    def check(val: str, ctx: str) -> None:
        if HTML_TAG_RE.search(val or ""):
            errs.append(f"{doc.get('slug')}: HTML in {ctx}")
        if re.search(r"\[[^\]]+\]\([^\)]*\)", val or "") is None:
            return
        for m in LINK_RE.finditer(val or ""):
            url = m.group(2).strip()
            if not (url.startswith("/") or url.startswith("https://")):
                errs.append(f"{doc.get('slug')}: bad link {url} in {ctx}")

    def walk(val, ctx: str) -> None:
        if isinstance(val, str):
            check(val, ctx)
        elif isinstance(val, list):
            for i, item in enumerate(val):
                walk(item, f"{ctx}[{i}]")
        elif isinstance(val, dict):
            for k, v in val.items():
                walk(v, f"{ctx}.{k}")

    walk(doc, "doc")
    return errs


def built_slugs() -> set[str]:
    if not BUILT_DIR.is_dir():
        return set()
    return {
        p.name
        for p in BUILT_DIR.iterdir()
        if p.is_dir() and p.name != CATALOG_SLUG and (p / "content.json").is_file()
    }


def link_target_available(url: str, available_paths: set[str], available_slugs: set[str]) -> bool:
    url = (url or "").strip()
    if url.startswith("https://"):
        return True
    if not url.startswith("/"):
        return True
    norm = normalize_url_path(url)
    if norm in available_paths:
        return True
    slug = url_to_slug(norm)
    if slug and slug in available_slugs:
        return True
    # live site paths (not in plan)
    live_ok_prefixes = (
        "/findtz/",
        "/registraciya_tovarnogo_znaka/",
        "/mktu",
        "/patent",
        "/news",
        "/uslugi/",
    )
    for prefix in live_ok_prefixes:
        if norm.startswith(prefix) or norm == prefix.rstrip("/"):
            return True
    return False


def strip_unavailable_links(text: str, available_paths: set[str], available_slugs: set[str]) -> str:
    def repl(m: re.Match) -> str:
        label, url = m.group(1), m.group(2).strip()
        if link_target_available(url, available_paths, available_slugs):
            return m.group(0)
        return label

    return LINK_RE.sub(repl, text or "")


def filter_content_links(doc: dict, available_slugs: set[str]) -> dict:
    import copy

    out = copy.deepcopy(doc)
    available_paths = {normalize_url_path(row["url"]) for row in load_plan() if row["slug"] in available_slugs}
    available_paths.add(f"/{CATALOG_SLUG}/")

    def filt_str(s: str) -> str:
        return strip_unavailable_links(s, available_paths, available_slugs)

    out["lead"] = filt_str(out.get("lead", ""))
    if out.get("answer"):
        out["answer"]["text"] = filt_str(out["answer"].get("text", ""))
    out["hero_points"] = [filt_str(x) for x in out.get("hero_points") or []]
    for sec in out.get("sections") or []:
        for block in sec.get("blocks") or []:
            for key in ("text", "title"):
                if key in block:
                    block[key] = filt_str(block.get(key, ""))
            if block.get("type") == "list":
                block["items"] = [filt_str(i) for i in block.get("items") or []]
            if block.get("type") == "steps":
                for item in block.get("items") or []:
                    item["text"] = filt_str(item.get("text", ""))
            if block.get("type") == "table":
                block["rows"] = [[filt_str(c) for c in row] for row in block.get("rows") or []]
    for pair in out.get("faq") or []:
        pair["a"] = filt_str(pair.get("a", ""))
    related = []
    for item in out.get("related") or []:
        url = normalize_url_path(item.get("url", ""))
        slug = url.strip("/")
        if slug in available_slugs or link_target_available(url, available_paths, available_slugs):
            related.append(item)
    out["related"] = related
    if out.get("cta"):
        out["cta"]["text"] = filt_str(out["cta"].get("text", ""))
    return out


def sha256_file(path: Path) -> str:
    h = hashlib.sha256()
    with path.open("rb") as fh:
        for chunk in iter(lambda: fh.read(65536), b""):
            h.update(chunk)
    return h.hexdigest()


PAGE_HTACCESS = r"""DirectoryIndex index.php
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteRule ^$ index.php [END]
</IfModule>
<FilesMatch "^(content\\.json|catalog\\.json|\\.lireate.+\.json|hosting\\.manifest\\.json)$">
  <IfModule mod_authz_core.c>
    Require all denied
  </IfModule>
  <IfModule !mod_authz_core.c>
    Order deny,allow
    Deny from all
  </IfModule>
</FilesMatch>
"""

BUNDLE_HTACCESS = """# Общий бандл: только статика (CSS/JS/изображения)
<FilesMatch "^(?:.*\\.php|.*\\.inc\\.php|.*\\.json)$">
  <IfModule mod_authz_core.c>
    Require all denied
  </IfModule>
  <IfModule !mod_authz_core.c>
    Order deny,allow
    Deny from all
  </IfModule>
</FilesMatch>
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteCond %{REQUEST_URI} \\.(css|js|jpe?g|png|svg|webp|woff2?|ico)$ [NC]
RewriteRule ^ - [L]
RewriteRule . - [F,L]
</IfModule>
"""


def copy_engine(dest_engine: Path) -> None:
    if dest_engine.exists():
        shutil.rmtree(dest_engine)
    shutil.copytree(
        LANDING_ENGINE,
        dest_engine,
        ignore=shutil.ignore_patterns("README.md", ".gitkeep"),
    )


def build_shared_bundle() -> Path:
    """Один общий бандл: движок, CSS/JS, фото, блоки (~2.8 МБ на весь план)."""
    dest = get_built_dir() / SHARED_BUNDLE_SLUG
    if dest.exists():
        shutil.rmtree(dest)
    dest.mkdir(parents=True)
    copy_engine(dest)
    sync_service_bundle(dest)
    (dest / ".htaccess").write_text(BUNDLE_HTACCESS, encoding="utf-8")
    managed_files: list[tuple[str, Path]] = []
    for path in dest.rglob("*"):
        if path.is_file() and path.name != SHARED_MANAGED_MARKER:
            managed_files.append((path.relative_to(dest).as_posix(), path))
    manifest = {"version": 1, "files": []}
    for rel, path in sorted(managed_files, key=lambda x: x[0]):
        manifest["files"].append({"rel": rel, "sha256": sha256_file(path), "size": path.stat().st_size})
    managed_payload = {
        "kind": SHARED_MARKER_KIND,
        "slug": SHARED_BUNDLE_SLUG,
        "web_path": SHARED_BUNDLE_WEB,
        "manifest": manifest,
    }
    (dest / SHARED_MANAGED_MARKER).write_text(
        json.dumps(managed_payload, ensure_ascii=False, indent=2) + "\n",
        encoding="utf-8",
    )
    return dest


def sync_slopek_design_assets(service_dir: Path) -> None:
    """Slopek UI assets (avtorskie_prava reference), reviews posters, landing blocks."""
    assets = service_dir / "assets"
    assets.mkdir(parents=True, exist_ok=True)
    landing_assets = LANDING_ENGINE / "assets"
    for name in ("ap-design-slopek.css", "ap-design-blocks.js", "ap-design-page.js"):
        src = landing_assets / name
        if src.is_file():
            shutil.copy2(str(src), str(assets / name))
    team_dst = assets / "team"
    team_dst.mkdir(parents=True, exist_ok=True)
    for fname in (
        "hero-gabdrakhmanova-elvira-2026-11.jpg",
        "uldanova-alyona.jpg",
        "kvasova-anna.jpg",
    ):
        src = LANDING_ENGINE / "assets" / "team" / fname
        if src.is_file():
            shutil.copy2(str(src), str(team_dst / fname))
    ap_rev_src = AVT_DESIGN / "assets" / "ap-reviews"
    if ap_rev_src.is_dir():
        shutil.copytree(str(ap_rev_src), str(assets / "ap-reviews"), dirs_exist_ok=True)
    blocks_dst = service_dir / "blocks"
    blocks_dst.mkdir(parents=True, exist_ok=True)
    blocks_src = LANDING_ENGINE / "blocks"
    if blocks_src.is_dir():
        for php in blocks_src.glob("*.php"):
            shutil.copy2(str(php), str(blocks_dst / php.name))
    engine_dst = service_dir / "engine"
    engine_dst.mkdir(parents=True, exist_ok=True)
    prose = LANDING_ENGINE / "lireate-landing-prose.css"
    if prose.is_file():
        shutil.copy2(str(prose), str(engine_dst / "lireate-landing-prose.css"))


def sync_service_bundle(service_dir: Path) -> None:
    """Copy shared assets + footer/lead/messenger bundles like service sync."""
    from lireate_service_sync_shared import sync_service  # noqa: WPS433

    sync_service(service_dir, dry_run=False)
    sync_slopek_design_assets(service_dir)
    for name in (
        "lireate-service-footer.inc.php",
        "lireate-lead-consent-resolve.inc.php",
        "lireate-messenger-urls.php",
        "lireate-messenger-load.php",
        "lireate-messenger-require.inc.php",
        "lireate-service-messenger.inc.php",
        "lireate-service-messenger-include.inc.php",
        "lireate-service-assets.php",
    ):
        src = SHARED / name
        if src.is_file():
            shutil.copy2(str(src), str(service_dir / name))
    lead_src = LANDING_ENGINE / "lireate-landing-lead-scripts.inc.php"
    if lead_src.is_file():
        shutil.copy2(str(lead_src), str(service_dir / "lireate-lead-scripts.inc.php"))
    blocks_src = SERVICE_TEMPLATE_BLOCKS / "blocks"
    blocks_dst = service_dir / "blocks"
    blocks_dst.mkdir(parents=True, exist_ok=True)
    for fname in ("lireate-contact-section.inc.php", "lireate-sticky-mobile.inc.php", "lireate-breadcrumbs.inc.php"):
        src = blocks_src / fname
        if src.is_file():
            shutil.copy2(str(src), str(blocks_dst / fname))
    htaccess_src = SHARED / "service-directory.htaccess"
    if htaccess_src.is_file():
        shutil.copy2(str(htaccess_src), str(service_dir / ".htaccess"))
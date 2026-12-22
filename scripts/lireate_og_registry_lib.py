#!/usr/bin/env python3
"""Build per-page OG registry entries from audit CSV + repo meta (no HTTP)."""
from __future__ import annotations

import csv
import json
import re
from pathlib import Path
from urllib.parse import urlparse

REPO = Path(__file__).resolve().parents[1]
DATA = REPO / "data"
OG_DIR = REPO / "template" / "images" / "og"
OG_VERSION = "v2"
OG_SUFFIX = f"-light-v4-{OG_VERSION}.jpg"

FORBIDDEN_PHOTO_HINTS = (
    "person/11",
    "yuriy-gorbachev",
    "yuriy_gorbachev",
    "OG_image",
    "librend",
    "lireate-default-light-v4-v1",
)

FEMALE_SLUG_RE = re.compile(
    r"(avtorsk|zashchita_avt|zashchita-avt|spory|urheber|_prav|copyright|авторск)",
    re.I,
)

PHOTO_BY_SLUG_PREFIX = (
    ("patent_prom_obr", "template/images/patent-v4/patent-industrial-design.webp"),
    ("patent", "template/images/patent-v4/patent-inventions.webp"),
    ("findtz", "template/images/findtz/findtz-hero.jpg"),
    ("poisk_tovarnyh", "template/images/findtz/findtz-hero.jpg"),
    ("prodlenie", "template/images/services-v4/specialist-prolongation.webp"),
    ("registraciya_tovarnogo", "template/images/services-v4/specialist-registraciya.webp"),
    ("registracija_torgovyh", "template/images/services-v4/specialist-registraciya.webp"),
    ("vozrazhenie", "template/images/services-v4/specialist-opposition.webp"),
    ("ekspertiza", "template/images/services-v4/specialist-opposition.webp"),
    ("mezhdunarodnaja", "template/images/services-v4/specialist-registraciya.webp"),
)

DEFAULT_FEMALE = "template/images/home/gabdrakhmanova-elvira-2026-11.jpg"
DEFAULT_BRAND = "template/images/services-v4/specialist-certificate.webp"


def slug_from_url(url: str) -> str:
    path = urlparse(url).path or "/"
    path = path.strip("/")
    if path == "":
        return "home"
    return path.replace("/", "__")


def og_filename_for_slug(slug_key: str) -> str:
    safe = re.sub(r"[^a-zA-Z0-9_\-\.]", "-", slug_key)
    return f"{safe}{OG_SUFFIX}"


def og_web_path(slug_key: str) -> str:
    return f"/template/images/og/{og_filename_for_slug(slug_key)}"


def _load_json(name: str) -> dict:
    p = DATA / name
    if not p.is_file():
        return {}
    return json.loads(p.read_text(encoding="utf-8"))


def meta_for_slug(slug_key: str) -> tuple[str, str]:
    overrides = _load_json("lireate-seo-cms-overrides.json")
    route_key = slug_key.replace("__", "/")
    for key in (slug_key, route_key):
        if key in overrides:
            row = overrides[key]
            return (row.get("title") or "").strip(), (row.get("description") or "").strip()
    if slug_key == "home" and "home" in overrides:
        row = overrides["home"]
        return (row.get("title") or "").strip(), (row.get("description") or "").strip()
    if re.fullmatch(r"\d{1,2}", slug_key):
        mktu = _load_json("lireate-seo-mktu-classes.json")
        row = mktu.get(str(int(slug_key))) or {}
        return (row.get("title") or "").strip(), (row.get("description") or "").strip()
    return "", ""


def pick_photo(slug_key: str, live_image: str) -> Path | None:
    for bad in FORBIDDEN_PHOTO_HINTS:
        if bad.lower() in (live_image or "").lower():
            live_image = ""
            break
    if live_image:
        parsed = urlparse(live_image)
        rel = parsed.path if parsed.path else live_image
        if rel.startswith("/template/") or rel.startswith("template/"):
            candidate = REPO / rel.lstrip("/")
            if candidate.is_file():
                return candidate
        blog_rel = REPO / "template" / "images" / "blog" / Path(rel).name
        if blog_rel.is_file():
            return blog_rel
    first = slug_key.split("__")[0]
    if FEMALE_SLUG_RE.search(slug_key):
        return REPO / DEFAULT_FEMALE
    for prefix, rel in PHOTO_BY_SLUG_PREFIX:
        if first.startswith(prefix) or slug_key.startswith(prefix):
            p = REPO / rel
            if p.is_file():
                return p
    if first in ("team", "contacts", "kontaktyi", "docs", "o_kompanii", "partners", "uslugi"):
        return REPO / DEFAULT_BRAND
    if first in ("news", "home", "mktu", "portfolio") or slug_key.startswith("portfolio__"):
        return REPO / DEFAULT_BRAND
    if re.fullmatch(r"\d{1,2}", slug_key):
        return REPO / DEFAULT_BRAND
    return REPO / DEFAULT_FEMALE


def load_audit_csv(path: Path) -> list[dict]:
    rows: list[dict] = []
    with path.open(encoding="utf-8-sig") as fh:
        reader = csv.DictReader(fh)
        for row in reader:
            rows.append(row)
    return rows


def collect_slug_keys(audit_csv: Path | None = None) -> dict[str, dict]:
    """slug_key -> {title, description, live_image}."""
    out: dict[str, dict] = {}
    if audit_csv and audit_csv.is_file():
        for row in load_audit_csv(audit_csv):
            url = row.get("url") or ""
            if not url:
                continue
            key = slug_from_url(url)
            title = (row.get("og_title") or row.get("title") or "").strip()
            desc = (row.get("og_description") or row.get("meta_description") or "").strip()
            live_img = (row.get("og_image") or "").strip()
            out[key] = {"title": title, "description": desc, "live_image": live_img}
    mktu = _load_json("lireate-seo-mktu-classes.json")
    for n in range(1, 46):
        key = str(n)
        t, d = meta_for_slug(key)
        if key not in out:
            out[key] = {"title": t, "description": d, "live_image": ""}
    overrides = _load_json("lireate-seo-cms-overrides.json")
    for slug, meta in overrides.items():
        key = slug.replace("/", "__") if "/" in slug else slug
        t = (meta.get("title") or "").strip()
        d = (meta.get("description") or "").strip()
        if key not in out:
            out[key] = {"title": t, "description": d, "live_image": ""}
        else:
            if not out[key].get("title") and t:
                out[key]["title"] = t
            if not out[key].get("description") and d:
                out[key]["description"] = d
    return out


def build_registry_entries(slugs: dict[str, dict]) -> dict:
    pages: dict[str, dict] = {}
    for slug_key, row in sorted(slugs.items()):
        title = row.get("title") or ""
        desc = row.get("description") or ""
        if not title:
            t2, d2 = meta_for_slug(slug_key)
            title = title or t2
            desc = desc or d2
        if not title:
            title = slug_key.replace("__", " / ")
        if not desc:
            desc = title
        subtitle = desc if len(desc) <= 160 else desc[:157] + "…"
        image_path = og_web_path(slug_key)
        photo = pick_photo(slug_key, row.get("live_image") or "")
        pages[slug_key] = {
            "title": title,
            "description": desc,
            "subtitle": subtitle,
            "image": image_path,
            "image_alt": title,
            "photo": str(photo.relative_to(REPO)) if photo and photo.is_file() else "",
        }
    return {
        "version": OG_VERSION,
        "suffix": OG_SUFFIX,
        "generated_by": "lireate_og_registry_build.py",
        "pages": pages,
    }
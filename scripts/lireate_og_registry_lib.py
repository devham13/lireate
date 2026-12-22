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
OG_VERSION = "v3"
OG_SUFFIX = f"-light-v4-{OG_VERSION}.jpg"
OG_JPEG_MAX_BYTES = 200 * 1024

FORBIDDEN_PHOTO_HINTS = (
    "person/11",
    "yuriy-gorbachev",
    "yuriy_gorbachev",
    "OG_image",
    "librend",
    "lireate-default-light-v4",
    "/template/images/og/",
    "template/images/og/",
)

FEMALE_SLUG_RE = re.compile(
    r"(avtorsk|zashchita_avt|zashchita-avt|spory|urheber|_prav|copyright)",
    re.I,
)

CMS_HERO_PHOTOS: dict[str, str] = {
    "findtz": "template/images/findtz/findtz-hero.jpg",
    "poisk_tovarnyh_znakov": "template/images/findtz/findtz-hero.jpg",
    "registraciya_tovarnogo_znaka": "template/images/services-v4/specialist-registraciya.webp",
    "registraciya_tovarnogo_znaka_s_oplatoy_za_rezultat": (
        "template/images/services-v4/specialist-registraciya.webp"
    ),
    "prodlenie_tovarnogo_znaka": "template/images/services-v4/specialist-prolongation.webp",
    "vozrazhenie_protiv_registracii_tovarnogo_znaka": "template/images/services-v4/specialist-opposition.webp",
    "ekspertiza_tovarnogo_znaka": "template/images/services-v4/specialist-opposition.webp",
    "zashchita_avtorskih_prav": "template/images/services-v4/specialist-copyright.webp",
    "dogovory": "template/images/services-v4/specialist-registraciya.webp",
    "registraciya_programm_evm": "template/images/services-v4/specialist-certificate.webp",
    "patent": "template/images/patent-v4/patent-inventions.webp",
    "patent_prom_obr": "template/images/patent-v4/patent-industrial-design.webp",
}

# /avtorskie_prava/ — лонгрид avtorskie-prava-design; OG-картинка и meta в отдельном PR (assets услуги).
OG_MANAGED_SERVICE_PAGES: dict[str, dict[str, str]] = {
    "avtorskie_prava": {
        "service_dir": "pages/services/avtorskie-prava-design",
        "page_og_asset": "pages/services/avtorskie-prava-design/assets/og/lireate-avtorskie-prava-og.jpg",
    },
}

TEAM_ROTATION = (
    "pages/services/spory-po-tovarnym-znakam/assets/team/hero-kvasova-registraciya.webp",
    "pages/services/spory-po-tovarnym-znakam/assets/team/hero-uldanova-prolongation.webp",
    "pages/services/spory-po-tovarnym-znakam/assets/team/hero-gabdrakhmanova-elvira-2026-11.jpg",
    "pages/services/spory-po-tovarnym-znakam/assets/team/person-7.jpg",
)

TITLE_SUFFIX_RE = re.compile(
    r"\s*(?:—|-)\s*(?:Лирейт|LIREATE|Liрейт)\s*$|\s*\|\s*(?:Лирейт|LIREATE)\s*$",
    re.I,
)

SERVICE_DESC_SNIPPETS = {
    "contacts": (
        "Телефоны +7 (960) 048-49-57 и +7 (499) 938-45-95, официальный e-mail бюро, "
        "реквизиты ООО «ЛИРЕЙТ» и форма связи."
    ),
}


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


def _is_forbidden_photo_ref(ref: str) -> bool:
    low = (ref or "").lower()
    return any(hint.lower() in low for hint in FORBIDDEN_PHOTO_HINTS)


def _repo_file(rel: str) -> Path | None:
    rel = rel.lstrip("/").replace("\\", "/")
    p = REPO / rel
    if p.is_file():
        return p
  # webp -> try jpg
    if rel.endswith(".webp"):
        alt = REPO / (rel[:-5] + ".jpg")
        if alt.is_file():
            return alt
    return None


def _blog_covers() -> dict[str, str]:
    out: dict[str, str] = {}
    idx = _load_json("blog-articles-index.json")
    for art in idx.get("articles") or []:
        url = (art.get("url") or "").strip("/")
        cov = (art.get("cover") or "").strip()
        if url and cov and not _is_forbidden_photo_ref(cov):
            out[url.replace("/", "__")] = cov.lstrip("/")
    return out


_BLOG_COVERS: dict[str, str] | None = None


def blog_cover_for_slug(slug_key: str) -> Path | None:
    global _BLOG_COVERS
    if _BLOG_COVERS is None:
        _BLOG_COVERS = _blog_covers()
    rel = _BLOG_COVERS.get(slug_key)
    if rel:
        return _repo_file(rel)
    blog_dir = REPO / "template" / "images" / "blog"
    if not blog_dir.is_dir():
        return None
    base = slug_key.replace("__", "-")
    candidates = (
        f"{slug_key}.jpg",
        f"{slug_key}.webp",
        f"{base}.jpg",
        f"{base}.webp",
    )
    for name in candidates:
        p = blog_dir / name
        if p.is_file():
            return p
    return None


def _service_dirs_by_url_path() -> dict[str, Path]:
    out: dict[str, Path] = {}
    services = REPO / "pages" / "services"
    if not services.is_dir():
        return out
    for child in services.iterdir():
        if not child.is_dir() or child.name.startswith("_"):
            continue
        manifest = child / ("pub" + "lish.manifest.json")
        if not manifest.is_file():
            continue
        try:
            data = json.loads(manifest.read_text(encoding="utf-8"))
        except (OSError, json.JSONDecodeError):
            continue
        url_path = (data.get("url_path") or child.name.replace("-", "_")).strip("/")
        out[url_path.replace("/", "__")] = child
        out[url_path.split("/")[0]] = child
    return out


_SERVICE_DIRS: dict[str, Path] | None = None


def _hero_from_service_dir(service_dir: Path) -> Path | None:
    index = service_dir / "index.php"
    if not index.is_file():
        return None
    text = index.read_text(encoding="utf-8", errors="ignore")
    patterns = (
        r"assets/team/([^'\"]+\.(?:jpg|jpeg|webp|png))",
        r"template/images/([^'\"]+\.(?:jpg|jpeg|webp|png))",
        r"['\"](template/images/[^'\"]+\.(?:jpg|jpeg|webp|png))['\"]",
    )
    for pat in patterns:
        m = re.search(pat, text, re.I)
        if not m:
            continue
        rel = m.group(1) if "template" not in pat[:20] else m.group(1)
        if rel.startswith("template/"):
            cand = _repo_file(rel)
        else:
            cand = service_dir / "assets" / "team" / rel if "/" not in rel else service_dir / rel
            if not cand.is_file():
                cand = service_dir / rel
        if cand and cand.is_file() and not _is_forbidden_photo_ref(str(cand)):
            return cand
    return None


def pick_photo(slug_key: str, live_image: str) -> Path | None:
    if re.fullmatch(r"\d{1,2}", slug_key):
        return None
    if slug_key in ("contacts", "news", "portfolio", "docs", "mktu", "home"):
        return None
    if slug_key == "team":
        return _repo_file(TEAM_ROTATION[1])
    if slug_key.startswith("portfolio__"):
        return None
    if _is_forbidden_photo_ref(live_image):
        live_image = ""
    if live_image:
        parsed = urlparse(live_image)
        rel = (parsed.path or live_image).lstrip("/")
        if not _is_forbidden_photo_ref(rel) and "/images/og" not in rel.lower():
            cand = _repo_file(rel)
            if cand:
                return cand
    cov = blog_cover_for_slug(slug_key)
    if cov:
        return cov
    first = slug_key.split("__")[0]
    if first in CMS_HERO_PHOTOS:
        return _repo_file(CMS_HERO_PHOTOS[first])
    global _SERVICE_DIRS
    if _SERVICE_DIRS is None:
        _SERVICE_DIRS = _service_dirs_by_url_path()
    svc = _SERVICE_DIRS.get(first) or _SERVICE_DIRS.get(slug_key)
    if svc:
        hero = _hero_from_service_dir(svc)
        if hero:
            return hero
    return None


def clean_og_title(title: str) -> str:
    t = TITLE_SUFFIX_RE.sub("", (title or "").strip())
    return t.strip() or (title or "").strip()


def clean_og_description(slug_key: str, desc: str, title: str) -> str:
    d = (desc or "").strip()
    if slug_key in SERVICE_DESC_SNIPPETS:
        return SERVICE_DESC_SNIPPETS[slug_key]
    if re.match(r"^Каноническая страница\s+\w+:", d, re.I):
        d = re.sub(r"^Каноническая страница\s+\w+:\s*", "", d, flags=re.I)
    if d.lower().startswith("экспертное сопровождение lireate"):
        d = title
    d = re.sub(r"\s+", " ", d).strip()
    return d


def card_subtitle(description: str, max_len: int = 90) -> str:
    d = (description or "").strip()
    if not d or len(d) <= max_len:
        return d
    chunk = d[: max_len + 1]
    best = -1
    for sep in ".!?;":
        pos = chunk.rfind(sep)
        if pos > best and pos >= 35:
            best = pos
    if best > 0:
        return chunk[: best + 1].strip()
    sp = chunk[:max_len].rfind(" ")
    if sp > 40:
        return chunk[:sp].strip()
    return ""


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
    static_inc = DATA / "lireate-seo-page-meta.inc.php"
    if static_inc.is_file():
        pass  # titles merged via overrides + audit
    return "", ""


def load_audit_csv(path: Path) -> list[dict]:
    rows: list[dict] = []
    with path.open(encoding="utf-8-sig") as fh:
        reader = csv.DictReader(fh)
        for row in reader:
            rows.append(row)
    return rows


def collect_slug_keys(audit_csv: Path | None = None) -> dict[str, dict]:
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


def is_og_managed_service_page(slug_key: str) -> bool:
    return slug_key in OG_MANAGED_SERVICE_PAGES


def build_registry_entries(slugs: dict[str, dict]) -> dict:
    pages: dict[str, dict] = {}
    for slug_key, row in sorted(slugs.items()):
        if is_og_managed_service_page(slug_key):
            managed = OG_MANAGED_SERVICE_PAGES[slug_key]
            title = row.get("title") or ""
            desc = row.get("description") or ""
            if not title:
                t2, d2 = meta_for_slug(slug_key)
                title = title or t2
                desc = desc or d2
            desc = clean_og_description(slug_key, desc, title)
            pages[slug_key] = {
                "title": title,
                "description": desc,
                "card_title": clean_og_title(title),
                "subtitle": card_subtitle(desc),
                "layout": "service-page",
                "og_managed": "service-page",
                "service_dir": managed["service_dir"],
                "service_og_asset": managed["page_og_asset"],
                "image": "",
                "image_alt": clean_og_title(title) or title,
                "photo": "",
            }
            continue
        title = row.get("title") or ""
        desc = row.get("description") or ""
        if not title:
            t2, d2 = meta_for_slug(slug_key)
            title = title or t2
            desc = desc or d2
        if not title:
            title = slug_key.replace("__", " / ")
        desc = clean_og_description(slug_key, desc, title)
        card_title = clean_og_title(title)
        subtitle = card_subtitle(desc)
        photo = pick_photo(slug_key, row.get("live_image") or "")
        layout = "mktu" if re.fullmatch(r"\d{1,2}", slug_key) else "photo"
        if layout != "mktu" and (photo is None or not photo.is_file()):
            layout = "text"
        image_path = og_web_path(slug_key)
        photo_rel = ""
        if photo and photo.is_file():
            photo_rel = str(photo.relative_to(REPO))
        pages[slug_key] = {
            "title": title,
            "description": desc,
            "card_title": card_title,
            "subtitle": subtitle,
            "layout": layout,
            "image": image_path,
            "image_alt": card_title or title,
            "photo": photo_rel,
        }
    return {
        "version": OG_VERSION,
        "suffix": OG_SUFFIX,
        "generated_by": "lireate_og_registry_build.py",
        "pages": pages,
    }


def validate_registry_photos(pages: dict) -> list[str]:
    errs: list[str] = []
    for key, row in pages.items():
        rel = (row.get("photo") or "").strip()
        if not rel:
            continue
        if _is_forbidden_photo_ref(rel):
            errs.append(f"{key}: forbidden photo ref {rel}")
    return errs
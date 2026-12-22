#!/usr/bin/env python3
"""Build per-page OG registry entries from audit CSV + repo meta (no HTTP)."""
from __future__ import annotations

import csv
import difflib
import json
import re
import time
from pathlib import Path
from urllib.error import HTTPError, URLError
from urllib.parse import quote, urlparse
from urllib.request import Request, urlopen

REPO = Path(__file__).resolve().parents[1]
DATA = REPO / "data"
OG_DIR = REPO / "template" / "images" / "og"
OG_VERSION = "v4"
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
    if rel.endswith(".webp"):
        alt = REPO / (rel[:-5] + ".jpg")
        if alt.is_file():
            return alt
    if rel.endswith(".jpg"):
        alt = REPO / (rel[:-4] + ".webp")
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


PORTFOLIO_REVIEW_DIR = (
    REPO / "hosting-snapshots" / "lireate-com-live" / "pages" / "main" / "img" / "reviews"
)

STATIC_SECTION_LABELS = {
    "home": "Главная",
    "contacts": "Контакты",
    "team": "Команда",
    "news": "Блог",
    "portfolio": "Портфолио",
    "docs": "Документы",
    "uslugi": "Услуги",
    "mktu": "МКТУ",
}


def portfolio_case_image(slug_key: str) -> Path | None:
    if not slug_key.startswith("portfolio__"):
        return None
    case = slug_key.replace("portfolio__", "")
    if not PORTFOLIO_REVIEW_DIR.is_dir():
        return None
    for name in (case.replace("-", "_") + ".jpg", case + ".jpg"):
        p = PORTFOLIO_REVIEW_DIR / name
        if p.is_file() and not _is_forbidden_photo_ref(str(p)):
            return p
    return None


def _cms_route_slugs() -> set[str]:
    overrides = _load_json("lireate-seo-cms-overrides.json")
    out = {k.replace("/", "__") for k in overrides}
    out.update(overrides.keys())
    return out


def is_article_slug(slug_key: str) -> bool:
    if re.fullmatch(r"\d{1,2}", slug_key):
        return False
    if slug_key.startswith("portfolio__"):
        return False
    if slug_key in STATIC_SECTION_LABELS or slug_key in _cms_route_slugs():
        return False
    first = slug_key.split("__")[0]
    if first in CMS_HERO_PHOTOS:
        return False
    global _SERVICE_DIRS
    if _SERVICE_DIRS is None:
        _SERVICE_DIRS = _service_dirs_by_url_path()
    if first in _SERVICE_DIRS or slug_key in _SERVICE_DIRS:
        return False
    return True


def section_label_for_slug(slug_key: str) -> str:
    if re.fullmatch(r"\d{1,2}", slug_key):
        return "Класс МКТУ"
    if slug_key.startswith("portfolio__"):
        return "Кейс"
    if slug_key in STATIC_SECTION_LABELS:
        return STATIC_SECTION_LABELS[slug_key]
    first = slug_key.split("__")[0]
    if first in CMS_HERO_PHOTOS or first in _cms_route_slugs():
        return "Услуга"
    global _SERVICE_DIRS
    if _SERVICE_DIRS is None:
        _SERVICE_DIRS = _service_dirs_by_url_path()
    if first in _SERVICE_DIRS or slug_key in _SERVICE_DIRS:
        return "Услуга"
    if is_article_slug(slug_key):
        return "Статья"
    return "Страница"


def short_card_title(title: str, slug_key: str = "") -> str:
    overrides = _load_json("lireate-seo-cms-overrides.json")
    route = slug_key.replace("__", "/")
    for key in (slug_key, route, slug_key.split("__")[0]):
        row = overrides.get(key)
        if row and row.get("title"):
            title = row.get("title") or title
            break
    t = clean_og_title(title)
    if " — " in (title or ""):
        t = clean_og_title((title or "").split(" — ", 1)[0])
    parts = t.split()
    incomplete = {
        "в",
        "и",
        "для",
        "на",
        "по",
        "с",
        "или",
        "как",
        "при",
        "к",
        "о",
        "от",
        "до",
        "без",
        "под",
    }
    while len(parts) > 2 and parts[-1].lower().rstrip(".,") in incomplete:
        parts.pop()
    t = " ".join(parts).strip()
    t = re.sub(r"\s+в\s+Роспатенте\s*$", "", t, flags=re.I)
    t = re.sub(
        r"\s+интеллектуальной\s+собственности\s*$",
        " ИС",
        t,
        flags=re.I,
    )
    if len(t) > 58 and ":" in t:
        left = t.split(":", 1)[0].strip()
        if len(left) >= 24:
            t = left
    return t or clean_og_title(title)


def pick_photo(slug_key: str, live_image: str) -> Path | None:
    if re.fullmatch(r"\d{1,2}", slug_key):
        return None
    if slug_key in ("contacts", "news", "portfolio", "docs", "mktu", "home"):
        return None
    if slug_key == "team":
        return _repo_file(TEAM_ROTATION[1])
    if slug_key.startswith("portfolio__") or is_article_slug(slug_key):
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
            live_img = (row.get("og_image") or row.get("twitter_image") or "").strip()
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
    photo_plan: dict[str, Path | None] = {}
    for slug_key, row in sorted(slugs.items()):
        if is_og_managed_service_page(slug_key):
            continue
        photo_plan[slug_key] = pick_photo(slug_key, row.get("live_image") or "")

    used_photo_keys: set[str] = set()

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
                "card_title": short_card_title(title, slug_key),
                "subtitle": "",
                "section": section_label_for_slug(slug_key),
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
        card_title = short_card_title(title, slug_key)
        section = section_label_for_slug(slug_key)
        layout = "text"
        photo: Path | None = None

        if re.fullmatch(r"\d{1,2}", slug_key):
            layout = "mktu"
            card_title = f"Класс {int(slug_key)} МКТУ"
        else:
            case_img = portfolio_case_image(slug_key)
            blog_img = None
            if is_article_slug(slug_key):
                blog_img = resolve_article_cover(slug_key, row.get("live_image") or "")
            if case_img and case_img.is_file():
                layout = "cover"
                photo = case_img
            elif blog_img and blog_img.is_file():
                layout = "cover"
                photo = blog_img
            else:
                candidate = photo_plan.get(slug_key)
                if candidate and candidate.is_file():
                    key = str(candidate.resolve())
                    if key not in used_photo_keys:
                        layout = "card"
                        photo = candidate
                        used_photo_keys.add(key)
                    else:
                        layout = "text"
                        photo = None
                else:
                    layout = "text"
                    photo = None

        image_path = og_web_path(slug_key)
        photo_rel = ""
        if photo and photo.is_file() and _is_forbidden_photo_ref(str(photo)):
            photo = None
            if layout in ("card", "cover"):
                layout = "text"
        if photo and photo.is_file() and layout in ("card", "cover"):
            photo_rel = str(photo.relative_to(REPO))
        pages[slug_key] = {
            "title": title,
            "description": desc,
            "card_title": card_title,
            "subtitle": "",
            "section": section,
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


OG_SOURCES_BLOG = REPO / "template" / "images" / "og-sources" / "blog"
OG_SOURCES_STATIC = REPO / "template" / "images" / "og-sources" / "site-images"
OG_SOURCE_MIN_BYTES = 4096
OG_SOURCE_IMAGE_EXT = {".jpg", ".jpeg", ".png", ".webp", ".gif"}


def _slug_norm_for_blog(slug: str) -> str:
    s = slug.lower().replace("-", "_")
    s = s.replace("tovarnyiy", "tovarnyj").replace("yiy", "yj")
    return re.sub(r"[^a-z0-9_]", "", s)


def _live_image_path(live_image: str) -> str:
    if not live_image or _is_forbidden_photo_ref(live_image):
        return ""
    parsed = urlparse(live_image.strip())
    path = (parsed.path or live_image).strip()
    if "://" in path and not parsed.path:
        return ""
    path = path.lstrip("/")
    if _is_forbidden_photo_ref(path):
        return ""
    return path


def _og_source_cache_dest(url_path: str) -> Path:
    name = Path(url_path).name
    if url_path.startswith("images/"):
        return OG_SOURCES_STATIC / name
    return OG_SOURCES_BLOG / name


def _fuzzy_blog_file(slug_key: str) -> Path | None:
    blog_dir = REPO / "template" / "images" / "blog"
    if not blog_dir.is_dir():
        return None
    want = _slug_norm_for_blog(slug_key)
    best: tuple[float, Path] | None = None
    for p in blog_dir.iterdir():
        if p.suffix.lower() not in OG_SOURCE_IMAGE_EXT or p.name.startswith("."):
            continue
        stem = p.stem.replace("-430", "").replace("-", "_").lower()
        stem_n = re.sub(r"[^a-z0-9_]", "", stem)
        if want in stem_n or stem_n in want:
            return p
        ratio = difflib.SequenceMatcher(a=want, b=stem_n).ratio()
        if ratio >= 0.72 and (best is None or ratio > best[0]):
            best = (ratio, p)
    return best[1] if best else None


def _fetch_og_source_image(url_path: str) -> Path | None:
    from lireate_og_site_lib import lireate_public_origin

    url_path = url_path.lstrip("/")
    if not url_path or _is_forbidden_photo_ref(url_path):
        return None
    if "/images/og/" in url_path.lower() or "og_image" in url_path.lower():
        return None
    dest = _og_source_cache_dest(url_path)
    if dest.is_file() and dest.stat().st_size >= OG_SOURCE_MIN_BYTES:
        return dest
    origin = lireate_public_origin().rstrip("/")
    url = origin + quote("/" + url_path, safe="/:@")
    dest.parent.mkdir(parents=True, exist_ok=True)
    req = Request(url, headers={"User-Agent": "LIREATE-OG-Builder/1.0"})
    try:
        with urlopen(req, timeout=45) as resp:
            data = resp.read()
    except (HTTPError, URLError, TimeoutError):
        return None
    if len(data) < OG_SOURCE_MIN_BYTES:
        return None
    dest.write_bytes(data)
    return dest


def resolve_article_cover(slug_key: str, live_image: str = "") -> Path | None:
    if not is_article_slug(slug_key):
        return None
    cov = blog_cover_for_slug(slug_key)
    if cov and cov.is_file():
        return cov
    fuzzy = _fuzzy_blog_file(slug_key)
    if fuzzy and fuzzy.is_file():
        return fuzzy
    for base in (OG_SOURCES_BLOG, OG_SOURCES_STATIC):
        if not base.is_dir():
            continue
        for ext in OG_SOURCE_IMAGE_EXT:
            direct = base / f"{slug_key}{ext}"
            if direct.is_file():
                return direct
    path = _live_image_path(live_image)
    if path:
        repo = _repo_file(path) or (REPO / path if (REPO / path).is_file() else None)
        if repo and repo.is_file():
            return repo
        cached = _og_source_cache_dest(path)
        if cached.is_file() and cached.stat().st_size >= OG_SOURCE_MIN_BYTES:
            return cached
    return None


def ensure_article_cover(slug_key: str, live_image: str = "") -> Path | None:
    found = resolve_article_cover(slug_key, live_image)
    if found:
        return found
    path = _live_image_path(live_image)
    if not path:
        return None
    return _fetch_og_source_image(path)


def prefetch_article_covers(slugs: dict[str, dict], *, delay_s: float = 0.05) -> None:
    for slug_key in sorted(slugs.keys()):
        if not is_article_slug(slug_key):
            continue
        row = slugs[slug_key]
        live = (row.get("live_image") or "").strip()
        if ensure_article_cover(slug_key, live):
            continue
        path = _live_image_path(live)
        if path:
            _fetch_og_source_image(path)
        if delay_s:
            time.sleep(delay_s)


def article_cover_stats(slugs: dict[str, dict]) -> tuple[int, int]:
    with_cover = 0
    without = 0
    for slug_key in slugs:
        if not is_article_slug(slug_key):
            continue
        row = slugs[slug_key]
        if resolve_article_cover(slug_key, row.get("live_image") or ""):
            with_cover += 1
        else:
            without += 1
    return with_cover, without


def validate_registry_photos(pages: dict) -> list[str]:
    errs: list[str] = []
    for key, row in pages.items():
        rel = (row.get("photo") or "").strip()
        if not rel:
            continue
        if _is_forbidden_photo_ref(rel):
            errs.append(f"{key}: forbidden photo ref {rel}")
    return errs
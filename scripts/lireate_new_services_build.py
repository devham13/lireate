#!/usr/bin/env python3
"""Build new service landing folders from data/new-service-pages/content/*.json."""
from __future__ import annotations

import argparse
import json
import os
import shutil
import sys
from pathlib import Path

SCRIPTS = Path(__file__).resolve().parent
if str(SCRIPTS) not in sys.path:
    sys.path.insert(0, str(SCRIPTS))

from lireate_new_services_lib import (  # noqa: E402
    CATALOG_SLUG,
    get_built_dir,
    get_content_dir,
    GROUP_TITLES,
    MANAGED_MARKER,
    PAGE_HTACCESS,
    PLAN_PATH,
    REPO,
    SHARED_BUNDLE_SLUG,
    SHARED_BUNDLE_WEB,
    SITE_ORIGIN,
    MARKER_KIND_PAGE,
    build_shared_bundle,
    built_slugs,
    canonical_url_path_for_slug,
    filter_content_links,
    load_plan,
    normalize_url_path,
    sha256_file,
    text_char_count,
    validate_content,
)

INDEX_PHP = """<?php
$lireate_landing_bundle_dir = dirname(__DIR__) . '%s';
$lireate_nsp_bundle_web = '%s';
$lireate_landing_content_file = __DIR__ . '/content.json';
require $lireate_landing_bundle_dir . '/render-page.php';
""" % (
    "/" + SHARED_BUNDLE_SLUG,
    SHARED_BUNDLE_WEB,
)

CATALOG_INDEX_PHP = """<?php
$lireate_landing_bundle_dir = dirname(__DIR__) . '%s';
$lireate_nsp_bundle_web = '%s';
$lireate_landing_catalog_file = __DIR__ . '/catalog.json';
require $lireate_landing_bundle_dir . '/render-page.php';
""" % (
    "/" + SHARED_BUNDLE_SLUG,
    SHARED_BUNDLE_WEB,
)


def _write_json(path: Path, data: dict) -> None:
    text = json.dumps(data, ensure_ascii=False, indent=2, sort_keys=True) + "\n"
    path.write_text(text, encoding="utf-8")


def _stable_manifest(files: list[tuple[str, Path]]) -> dict:
    rows = []
    for rel, path in sorted(files, key=lambda x: x[0]):
        if path.is_file():
            rows.append({"rel": rel, "sha256": sha256_file(path), "size": path.stat().st_size})
    return {"version": 1, "files": rows}


def _generate_og(out: Path, title: str, section: str) -> None:
    from lireate_og_compose_light_v4 import compose_text_card  # noqa: WPS433

    out.parent.mkdir(parents=True, exist_ok=True)
    compose_text_card(title, section, out)


def build_slug(slug: str, available: set[str]) -> Path:
    content_dir = get_content_dir()
    built_dir = get_built_dir()
    src = content_dir / f"{slug}.json"
    if not src.is_file():
        raise SystemExit(f"missing content: {src}")
    doc = json.loads(src.read_text(encoding="utf-8"))
    errs = validate_content(doc, slug=slug)
    if errs:
        raise SystemExit("content invalid: " + "; ".join(errs))

    filtered = filter_content_links(doc, available)
    filtered["url"] = canonical_url_path_for_slug(slug)
    dest = built_dir / slug
    if dest.exists():
        shutil.rmtree(dest)
    dest.mkdir(parents=True)

    _write_json(dest / "content.json", filtered)
    (dest / "index.php").write_text(INDEX_PHP, encoding="utf-8")
    (dest / ".htaccess").write_text(PAGE_HTACCESS, encoding="utf-8")

    plan_row = {r["slug"]: r for r in load_plan()}[slug]
    url_path = normalize_url_path(plan_row["url"]).strip("/")
    manifest = {
        "slug": slug,
        "url_path": url_path,
        "title": doc["h1"],
        "description": doc["description"],
        "generator": "lireate_new_services_build.py",
        "shared_bundle": SHARED_BUNDLE_SLUG,
        "canonical_origin": SITE_ORIGIN,
    }
    _write_json(dest / "hosting.manifest.json", manifest)

    og_path = dest / "assets" / "og-preview.jpg"
    card_title = doc["h1"]
    if len(card_title) > 72:
        card_title = card_title[:69].rstrip() + "…"
    _generate_og(og_path, card_title, "Услуга Лирейт")

    managed_files: list[tuple[str, Path]] = []
    for path in dest.rglob("*"):
        if path.is_file() and path.name != MANAGED_MARKER:
            managed_files.append((path.relative_to(dest).as_posix(), path))
    managed_payload = _stable_manifest(managed_files)
    managed_payload["kind"] = MARKER_KIND_PAGE
    managed_payload["slug"] = slug
    _write_json(dest / MANAGED_MARKER, managed_payload)
    return dest


def build_catalog(available: set[str]) -> None:
    plan_rows = load_plan()
    by_group: dict[str, list[dict]] = {g: [] for g in GROUP_TITLES}
    for row in plan_rows:
        if row["slug"] not in available:
            continue
        g = row.get("group") or "A"
        by_group.setdefault(g, []).append(
            {
                "url": normalize_url_path(row["url"]),
                "title": row.get("h1") or row.get("service"),
            }
        )
    groups = []
    for gid in sorted(GROUP_TITLES.keys()):
        items = sorted(by_group.get(gid, []), key=lambda x: x["title"])
        if not items:
            continue
        groups.append({"id": gid, "title": GROUP_TITLES[gid], "items": items})

    catalog = {
        "url": f"/{CATALOG_SLUG}/",
        "title": "Услуги по товарным знакам — Лирейт",
        "description": "Список опубликованных страниц о регистрации и проверке товарных знаков, сгруппированных по темам.",
        "h1": "Услуги по товарным знакам",
        "lead": "Страницы о регистрации, проверке и сопровождении товарных знаков — выберите тему и перейдите к нужной услуге.",
        "groups": groups,
    }

    dest = get_built_dir() / CATALOG_SLUG
    if dest.exists():
        shutil.rmtree(dest)
    dest.mkdir(parents=True)
    _write_json(dest / "catalog.json", catalog)
    (dest / "index.php").write_text(CATALOG_INDEX_PHP, encoding="utf-8")
    (dest / ".htaccess").write_text(PAGE_HTACCESS, encoding="utf-8")
    _generate_og(dest / "assets" / "og-preview.jpg", "Услуги по товарным знакам", "Каталог Лирейт")
    _write_json(
        dest / "hosting.manifest.json",
        {
            "slug": CATALOG_SLUG,
            "url_path": CATALOG_SLUG,
            "title": catalog["h1"],
            "description": catalog["description"],
            "generator": "lireate_new_services_build.py",
            "shared_bundle": SHARED_BUNDLE_SLUG,
            "canonical_origin": SITE_ORIGIN,
        },
    )
    managed_files = [(p.relative_to(dest).as_posix(), p) for p in dest.rglob("*") if p.is_file()]
    managed_payload = _stable_manifest(managed_files)
    managed_payload["kind"] = MARKER_KIND_PAGE
    managed_payload["slug"] = CATALOG_SLUG
    _write_json(dest / MANAGED_MARKER, managed_payload)


def update_sitemap_pending(slugs: set[str]) -> None:
    pending_path = REPO / "data" / "lireate-new-services-sitemap-pending.json"
    rows = []
    plan = {r["slug"]: r for r in load_plan()}
    for slug in sorted(slugs):
        if slug not in plan:
            continue
        rows.append(
            {
                "path": normalize_url_path(plan[slug]["url"]),
                "lastmod_source": "site",
                "slug": slug,
                "hosting_ready": True,
            }
        )
    if (get_built_dir() / CATALOG_SLUG).is_dir():
        rows.append(
            {
                "path": f"/{CATALOG_SLUG}/",
                "lastmod_source": "site",
                "slug": CATALOG_SLUG,
                "hosting_ready": True,
            }
        )
    payload = {
        "comment": "Merge into data/lireate-sitemap-static.json after REG.RU cron (sitemap_index still false).",
        "paths": rows,
    }
    _write_json(pending_path, payload)

    og_patch = REPO / "data" / "lireate-new-services-og-pending.json"
    pages = {}
    for slug in sorted(slugs):
        if slug not in plan:
            continue
        url = normalize_url_path(plan[slug]["url"])
        key = url.strip("/").replace("/", "__") or "home"
        pages[key] = {
            "title": plan[slug]["title"],
            "description": plan[slug]["description"],
            "card_title": plan[slug]["h1"],
            "section": "Новая услуга",
            "layout": "text",
            "image": url.rstrip("/") + "/assets/og-preview.jpg",
            "og_managed": True,
        }
    _write_json(og_patch, {"pages": pages})


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("--only", type=str, default="", help="slug1,slug2")
    parser.add_argument("--skip-catalog", action="store_true")
    args = parser.parse_args()

    if args.only.strip():
        slugs = [s.strip() for s in args.only.split(",") if s.strip()]
    else:
        slugs = sorted(p.stem for p in get_content_dir().glob("*.json"))

    available = set(slugs)
    build_shared_bundle()
    for slug in slugs:
        build_slug(slug, available)
        doc = json.loads((get_content_dir() / f"{slug}.json").read_text(encoding="utf-8"))
        print(f"built {slug} chars={text_char_count(doc)}")
    if not args.skip_catalog:
        build_catalog(available)
    if os.environ.get("LIREATE_NSP_SKIP_SITEMAP", "").strip() != "1":
        update_sitemap_pending(available)
    print("STATUS: NEW_SERVICES_BUILD_OK")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
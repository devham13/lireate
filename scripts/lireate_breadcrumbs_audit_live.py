#!/usr/bin/env python3
"""Audit live HTML for visible breadcrumb UI (curl). Writes markdown table."""
import os
import re
import sys
from concurrent.futures import ThreadPoolExecutor, as_completed
import urllib.error
import urllib.parse
import urllib.request
import xml.etree.ElementTree as ET
from pathlib import Path

REPO_HOME = Path(__file__).resolve().parents[1]
OUT = REPO_HOME / "docs/design/breadcrumbs-audit-2026-12-24.md"
NS = {"sm": "http://www.sitemaps.org/schemas/sitemap/0.9"}

MARKERS = (
    ('nav_crumbs', r'<nav[^>]+aria-label=["\']Хлебные крошки["\']'),
    ('lx_breadcrumbs', r'class=["\'][^"\']*lx-breadcrumbs'),
    ('lu_crumbs', r'class=["\'][^"\']*lu-crumbs'),
    ('blog_crumbs', r'class=["\'][^"\']*lireate-blog-breadcrumbs'),
    ('legal_crumb', r'class=["\'][^"\']*lireate-legal-crumb'),
    ('sk_breadcrumb', r'class=["\'][^"\']*sk-breadcrumb'),
    ('breadcrumb_wrap', r'class=["\'][^"\']*breadcrumb_wrap'),
    ('jsonld', r'"@type"\s*:\s*"BreadcrumbList"'),
)


def public_site_url():
    url = os.environ.get("LIREATE_PUBLIC_SITE_URL", "").rstrip("/")
    if url:
        return url
    return "https://lireate.ru"  # pragma: allowlist secret


def fetch(url, timeout=25):
    req = urllib.request.Request(
        url,
        headers={"User-Agent": "LIREATE-breadcrumbs-audit/1.0"},
    )
    with urllib.request.urlopen(req, timeout=timeout) as resp:
        return resp.read().decode("utf-8", errors="replace"), resp.getcode()


def _iter_locs(xml_tree):
    for loc in xml_tree.findall(".//sm:loc", NS):
        if loc.text:
            yield loc.text.strip()
    for loc in xml_tree.findall(".//{http://www.sitemaps.org/schemas/sitemap/0.9}loc"):
        if loc.text:
            yield loc.text.strip()


def collect_sitemap_urls(sitemap_url):
    xml_text, _ = fetch(sitemap_url)
    xml_tree = ET.fromstring(xml_text)
    child_maps = [
        u for u in _iter_locs(xml_tree) if u.endswith(".xml") and "sitemap" in u
    ]
    page_urls = []
    if child_maps and xml_tree.tag.endswith("sitemapindex"):
        for sm_url in child_maps:
            try:
                sm_xml, _ = fetch(sm_url)
                sm_tree = ET.fromstring(sm_xml)
                page_urls.extend(list(_iter_locs(sm_tree)))
            except (urllib.error.URLError, ET.ParseError):
                continue
        return page_urls
    return list(_iter_locs(xml_tree))


def audit_topnav(html, path):
    """HTML heuristics for top chrome type and centered menu (live prod)."""
    if path.startswith("/dogovory") or path == "/dogovory/":
        return "dogovory", "n/a"
    has_pill = bool(re.search(r'class=["\'][^"\']*lx-nav-pill', html, re.I)) or bool(
        re.search(r"<header[^>]+class=[\"'][^\"']*lx-nav-pill", html, re.I)
    )
    has_lh4 = bool(re.search(r'class=["\'][^"\']*lh4-subnav', html, re.I))
    if has_pill:
        nav_type = "lx-nav-pill"
        centered = bool(
            re.search(
                r'lireate-svc-topnav-center\.css|name=["\']lireate-topnav-center["\']',
                html,
                re.I,
            )
        )
        return nav_type, "yes" if centered else "no"
    if has_lh4:
        return "lh4-subnav", "yes"
    if re.search(r'class=["\'][^"\']*lx-nav-shell', html, re.I):
        return "lx-nav-other", "unknown"
    return "—", "n/a"


def audit_html(html):
    flags = {}
    for key, pat in MARKERS:
        flags[key] = bool(re.search(pat, html, re.I))
    ui = any(
        flags[k]
        for k in (
            "nav_crumbs",
            "lx_breadcrumbs",
            "lu_crumbs",
            "blog_crumbs",
            "legal_crumb",
            "sk_breadcrumb",
            "breadcrumb_wrap",
        )
    )
    return ui, flags


def main():
    base = public_site_url()
    sitemap_url = base + "/sitemap.xml"
    try:
        urls = collect_sitemap_urls(sitemap_url)
    except (urllib.error.URLError, ET.ParseError) as exc:
        print("BLOCKER sitemap: {0}".format(exc), file=sys.stderr)
        return 2

    def audit_url(url):
        path = urllib.parse.urlparse(url).path or "/"
        try:
            html, code = fetch(url)
        except urllib.error.HTTPError as exc:
            return path, "err", str(exc.code), False, {}
        except urllib.error.URLError as exc:
            return path, "err", str(exc.reason), False, {}
        ui, flags = audit_html(html)
        nav_type, nav_center = audit_topnav(html, path)
        return (
            path,
            str(code),
            "yes" if ui else "no",
            flags.get("jsonld"),
            flags,
            nav_type,
            nav_center,
        )

    rows = []
    errors = 0
    unique_urls = sorted(set(urls))
    with ThreadPoolExecutor(max_workers=12) as pool:
        futures = [pool.submit(audit_url, url) for url in unique_urls]
        for fut in as_completed(futures):
            row = fut.result()
            if row[1] == "err":
                errors += 1
            rows.append(row)

    sample_paths = (
        "/",
        "/news/",
        "/team/",
        "/contacts/",
        "/docs/",
        "/uslugi/",
        "/avtorskie_prava/",
        "/zashchita_avtorskih_prav/",
        "/patentnye-zadachi/",
        "/registraciya_tovarnogo_znaka/",
        "/dogovory/",
    )
    existing_paths = {r[0] for r in rows}
    for sp in sample_paths:
        if sp in existing_paths:
            continue
        page_url = base + sp
        try:
            html, code = fetch(page_url)
            ui, flags = audit_html(html)
            nav_type, nav_center = audit_topnav(html, sp)
            rows.append(
                (
                    sp,
                    str(code),
                    "yes" if ui else "no",
                    flags.get("jsonld"),
                    flags,
                    nav_type,
                    nav_center,
                )
            )
        except urllib.error.URLError as exc:
            rows.append((sp, "err", str(exc.reason), False, {}, "—", "—"))
    rows.sort(key=lambda r: r[0])
    with_ui = [r for r in rows if r[2] == "yes"]

    lines = [
        "# Аудит видимых хлебных крошек (live prod)",
        "",
        "Дата: 2026-12-24. Источник: `/sitemap.xml` + дочерние sitemap ({0} URL).".format(
            len(rows)
        ),
        "Проверка: HTTP GET + regex по HTML. Колонка «Меню по центру» — снимок **prod** (meta `lireate-topnav-center` / CSS); после merge PR #309 warm-head подключает центрирование на услугах с `lx-nav-pill`.",
        "",
        "## Исправление (ветка no-visible-breadcrumbs)",
        "",
        "- UI отключён в shared blocks, блоге, CMS `/uslugi/`, legal, slopek-лендингах.",
        "- CSS: `template/css/lireate-no-visible-breadcrumbs-v1.css`. JSON-LD сохранён.",
        "- Центрирование шапки: `lireate-svc-topnav-center-head.inc.php` + `lireate-svc-topnav-center.css` (кроме `/dogovory/`).",
        "- `/dogovory/` не менялся (PR #307).",
        "",
        "## Сводка",
        "",
        "- Страниц с разметкой UI-крошек в HTML: **{0}**".format(len(with_ui)),
        "- Ошибок загрузки: **{0}**".format(errors),
        "- `lx-nav-pill` без центрирования на prod (до выкладки): см. строки `Меню по центру` = no.",
        "",
        "## Таблица",
        "",
        "| Путь | HTTP | UI-крошки в HTML | BreadcrumbList JSON-LD | Верхнее меню | Меню по центру | Маркеры |",
        "| --- | --- | --- | --- | --- | --- | --- |",
    ]
    for path, code, ui, jsonld, flags, nav_type, nav_center in rows:
        if isinstance(flags, dict):
            hit = ",".join(k for k, v in flags.items() if v and k != "jsonld") or "—"
            jd = "yes" if jsonld else "no"
        else:
            hit = flags
            jd = "—"
        lines.append(
            "| `{0}` | {1} | {2} | {3} | {4} | {5} | {6} |".format(
                path, code, ui, jd, nav_type, nav_center, hit
            )
        )

    OUT.parent.mkdir(parents=True, exist_ok=True)
    OUT.write_text("\n".join(lines) + "\n", encoding="utf-8")
    print("Wrote {0} ({1} rows, {2} with UI)".format(OUT, len(rows), len(with_ui)))
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
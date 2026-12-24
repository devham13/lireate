"""Sitemap regeneration helpers (fail-safe); used after blog autopub on hosting."""

import json
import logging
import os
import re
import tempfile
import urllib.error
import urllib.parse
import urllib.request
from datetime import datetime, timezone
from pathlib import Path
from xml.sax.saxutils import escape

from lireate_sitemap_index_lib import DEFAULT_JSON as SITEMAP_STATIC_JSON  # noqa: E402
INDEXNOW_ENDPOINT = "https://yandex.com/indexnow"


def _resolve_sitemap_static_json():
    env_path = (os.environ.get("LIREATE_SITEMAP_STATIC_JSON") or "").strip()
    if env_path:
        return Path(env_path)
    office_repo = (os.environ.get("LIREATE_OFFICE_REPO") or "").strip()
    if office_repo:
        candidate = Path(office_repo) / "data" / "lireate-sitemap-static.json"
        if candidate.is_file():
            return candidate
    return SITEMAP_STATIC_JSON


def _site_base(site_url):
    base = (site_url or "").strip().rstrip("/")
    if not base:
        return "", ""
    parsed = urllib.parse.urlparse(base if "://" in base else "https://" + base)
    scheme = parsed.scheme or "https"
    host = parsed.netloc or parsed.path.split("/")[0]
    return "{0}://{1}".format(scheme, host), host


def normalize_article_url(site_url, article_url):
    """Canonical article URL on site host with trailing slash."""
    base, host = _site_base(site_url)
    if not base:
        return (article_url or "").strip()
    raw = (article_url or "").strip()
    if not raw:
        return ""
    parsed = urllib.parse.urlparse(raw if "://" in raw else base + raw)
    if host and parsed.netloc and parsed.netloc.lower() != host.lower():
        return raw
    path = parsed.path or "/"
    if not path.endswith("/"):
        path = path + "/"
    return base + path


def datetime_to_lastmod(ts):
    try:
        n = int(ts)
    except (TypeError, ValueError):
        return None
    return datetime.fromtimestamp(n, tz=timezone.utc).strftime("%Y-%m-%d")


def load_sitemap_static_config(path=None):
    path = Path(path) if path else _resolve_sitemap_static_json()
    if not path.is_file():
        return {"paths": [], "exclude_article_slugs": [], "dedupe_article_slugs": []}
    data = json.loads(path.read_text(encoding="utf-8"))
    return {
        "paths": data.get("paths") or [],
        "exclude_article_slugs": set(data.get("exclude_article_slugs") or []),
        "dedupe_article_slugs": set(data.get("dedupe_article_slugs") or []),
        "sitemap_index": data.get("sitemap_index") or {},
    }


def _static_loc(base, path):
    path = (path or "/").strip()
    if path == "/":
        return base + "/"
    if not path.startswith("/"):
        path = "/" + path
    return base + path


def build_sitemap_xml(site_url, entries, static_config=None, news_list_path="/news"):
    """
    Flat urlset (legacy mode when sitemap_index.enabled is false).
    entries: list of dicts with seo_url, datetime (unix int).
    """
    base, _host = _site_base(site_url)
    if not base:
        raise ValueError("LIREATE_PUBLIC_SITE_URL required for sitemap")

    cfg = static_config if static_config is not None else load_sitemap_static_config()
    exclude = cfg.get("exclude_article_slugs") or set()
    dedupe_once = cfg.get("dedupe_article_slugs") or set()
    seen_dedupe = set()
    url_nodes = []
    seen_urls = set()
    max_ts = 0

    for row in entries or []:
        seo = (row.get("seo_url") or "").strip().strip("/")
        if not seo or seo in exclude:
            continue
        if seo in dedupe_once:
            if seo in seen_dedupe:
                continue
            seen_dedupe.add(seo)
        ts = row.get("datetime") or 0
        try:
            ts = int(ts)
        except (TypeError, ValueError):
            ts = 0
        if ts > max_ts:
            max_ts = ts
        loc_raw = "{0}/{1}/".format(base, seo)
        if loc_raw in seen_urls:
            continue
        seen_urls.add(loc_raw)
        loc = escape(loc_raw)
        lastmod = datetime_to_lastmod(ts)
        if lastmod:
            url_nodes.append(
                "  <url>\n    <loc>{0}</loc>\n    <lastmod>{1}</lastmod>\n  </url>".format(
                    loc, lastmod
                )
            )
        else:
            url_nodes.append("  <url>\n    <loc>{0}</loc>\n  </url>".format(loc))

    site_lastmod = datetime_to_lastmod(max_ts) if max_ts else None
    static_nodes = []
    news_in_static = False
    for item in cfg.get("paths") or []:
        p = item.get("path") if isinstance(item, dict) else item
        if not p:
            continue
        if p.rstrip("/") == "/news" or p == "/news/":
            news_in_static = True
        raw_loc = _static_loc(base, p)
        if raw_loc in seen_urls:
            continue
        seen_urls.add(raw_loc)
        loc = escape(raw_loc)
        src = item.get("lastmod_source") if isinstance(item, dict) else "site"
        lm = site_lastmod if src == "articles_max" else None
        if lm:
            static_nodes.append(
                "  <url>\n    <loc>{0}</loc>\n    <lastmod>{1}</lastmod>\n  </url>".format(loc, lm)
            )
        else:
            static_nodes.append("  <url>\n    <loc>{0}</loc>\n  </url>".format(loc))

    if not news_in_static:
        news_path = news_list_path if news_list_path.startswith("/") else "/" + news_list_path
        static_nodes.insert(
            0,
            ("  <url>\n    <loc>{0}</loc>\n".format(escape(_static_loc(base, news_path)))
             + ("    <lastmod>{0}</lastmod>\n".format(site_lastmod) if site_lastmod else "")
             + "  </url>"),
        )

    body = "\n".join(static_nodes + url_nodes)
    return (
        '<?xml version="1.0" encoding="UTF-8"?>\n'
        '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n'
        + body
        + "\n</urlset>\n"
    )


def write_sitemap_atomic(site_dir, xml_text):
    site_dir = Path(site_dir)
    target = site_dir / "sitemap.xml"
    fd, tmp_name = tempfile.mkstemp(prefix="sitemap.", suffix=".xml", dir=str(site_dir))
    try:
        with os.fdopen(fd, "w", encoding="utf-8") as fh:
            fh.write(xml_text)
        os.replace(tmp_name, str(target))
    except Exception:
        try:
            os.unlink(tmp_name)
        except OSError:
            pass
        raise
    return str(target)


def write_sitemap_bundle_atomic(site_dir, bundle):
    """bundle: filename -> xml str (includes sitemap.xml index)."""
    site_dir = Path(site_dir)
    written = []
    for fname, xml_text in sorted(bundle.items()):
        target = site_dir / fname
        fd, tmp_name = tempfile.mkstemp(
            prefix="sitemap.", suffix=".xml", dir=str(site_dir)
        )
        try:
            with os.fdopen(fd, "w", encoding="utf-8") as fh:
                fh.write(xml_text)
            os.replace(tmp_name, str(target))
            written.append(str(target))
        except Exception:
            try:
                os.unlink(tmp_name)
            except OSError:
                pass
            raise
    return written


def _sitemap_index_enabled(static_config):
    block = static_config.get("sitemap_index") if isinstance(static_config, dict) else None
    return bool(isinstance(block, dict) and block.get("enabled"))


def render_sitemaps(site_url, article_rows, static_config=None):
    """
    Return sitemap bundle dict when index mode enabled, else single urlset XML string.
    """
    cfg = static_config if static_config is not None else load_sitemap_static_config()
    rows = article_rows or []
    if _sitemap_index_enabled(cfg):
        from lireate_sitemap_index_lib import build_sitemap_bundle

        return build_sitemap_bundle(site_url, rows, cfg)
    return build_sitemap_xml(site_url, rows, cfg)
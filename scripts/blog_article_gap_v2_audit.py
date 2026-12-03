#!/usr/bin/env python3
"""Audit blog article gaps (triple-rail) — Agent Store output, not repo artifacts."""

import json
import os
import re
import sys
import time
from datetime import datetime, timezone
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
DEFAULT_STORE = Path("/cursor/stores/self/artifacts/blog-article-gap-v2")
WIDTHS = (1280, 1440, 1920, 2560)
MEASURE_JS = """() => {
  const sb = document.querySelector('#leftSideBar');
  const main = document.querySelector('#blog-article') || document.querySelector('.lireate-blog-main');
  const toc = document.querySelector('.lireate-blog-aside .lireate-blog-toc-card');
  const vw = document.documentElement.clientWidth;
  const r = (el) => el ? el.getBoundingClientRect() : null;
  const rs = r(sb), rm = r(main), rt = r(toc);
  const g1 = rs && rm ? rm.left - rs.right : null;
  const g2 = rm && rt ? rt.left - rm.right : null;
  const g3 = rt ? vw - rt.right : null;
  const maxDev = (g1 != null && g2 != null && g3 != null)
    ? Math.max(Math.abs(g1 - g2), Math.abs(g1 - g3), Math.abs(g2 - g3)) : null;
  return {
    leftGapPx: g1,
    midGapPx: g2,
    rightGapPx: g3,
    gapMaxDevPx: maxDev,
    mainWidthPx: rm ? rm.width : null,
    scrollW: document.documentElement.scrollWidth,
    clientW: vw,
    horizontalScroll: document.documentElement.scrollWidth > vw + 1,
  };
}"""


def load_css():
    return (
        (REPO / "pages/blog/_shared/lireate-blog-article.css").read_text(encoding="utf-8"),
        (REPO / "pages/blog/_shared/lireate-blog-light-v4.css").read_text(encoding="utf-8"),
    )


def collect_article_paths(page, base):
    paths = set()
    for pnum in range(1, 40):
        url = "%s/news/?page=%s" % (base, pnum) if pnum > 1 else "%s/news/" % base
        page.goto(url, wait_until="domcontentloaded", timeout=120000)
        page.wait_for_timeout(800)
        hrefs = page.eval_on_selector_all(
            "h2.lireate-blog-list-card-title a, a.lireate-blog-list-card-more",
            "els => els.map(e => e.getAttribute('href')).filter(Boolean)",
        )
        if not hrefs:
            hrefs = page.eval_on_selector_all(
                "a[href]",
                """els => els.map(e => e.getAttribute('href')).filter(h => h && h.startsWith('/') && !h.startsWith('//') && !h.includes('/news'))""",
            )
        batch = 0
        for h in hrefs:
            h = h.split("?")[0].split("#")[0]
            if h in ("/", "/news", "/news/") or h.startswith("/news"):
                continue
            if not h.endswith("/"):
                h += "/"
            if h not in paths:
                paths.add(h)
                batch += 1
        nxt = page.query_selector('a.lireate-blog-list-page-nav--next[href*="page="]')
        if not nxt and batch == 0 and pnum > 1:
            break
        if pnum >= 35:
            break
    return sorted(paths)


def main():
    try:
        from playwright.sync_api import sync_playwright
    except ImportError:
        print("BLOCKER: pip install playwright")
        return 2

    mode = sys.argv[1] if len(sys.argv) > 1 else "after"
    if mode not in ("before", "after"):
        print("usage: before|after")
        return 2
    base = os.environ.get("LIREATE_PUBLIC_SITE_URL", "").strip().rstrip("/")
    if not base:
        return 2
    out = Path(os.environ.get("BLOG_GAP_STORE", str(DEFAULT_STORE)))
    out.mkdir(parents=True, exist_ok=True)
    (out / "viewport" / mode).mkdir(parents=True, exist_ok=True)
    article_css, light_css = load_css()
    nocache = "nocache=%d" % int(time.time())
    rows = []

    with sync_playwright() as pw:
        browser = pw.chromium.launch(headless=True)
        page = browser.new_page()
        if mode == "after":
            page.route("**/lireate-blog-article.css**", lambda r: r.fulfill(status=200, content_type="text/css", body=article_css))
            page.route("**/lireate-blog-light-v4.css**", lambda r: r.fulfill(status=200, content_type="text/css", body=light_css))
        wait = "load" if mode == "after" else "networkidle"

        paths = collect_article_paths(page, base)
        print("articles", len(paths))

        slug_slogan = "/kak_zaregistrirovat_slogan_kak_tovarnyy-znak_chto_proverit_do_podachi/"

        for path in paths:
            label = path.strip("/").split("/")[-1][:48]
            url = base + path + ("?%s" % nocache)
            for w in WIDTHS:
                page.set_viewport_size({"width": w, "height": 900})
                try:
                    page.goto(url, wait_until=wait, timeout=90000)
                    page.evaluate("window.scrollTo(0, 0)")
                    page.wait_for_timeout(900)
                    m = page.evaluate(MEASURE_JS)
                except Exception as e:
                    rows.append({"path": path, "label": label, "width": w, "mode": mode, "error": str(e)[:200]})
                    continue
                row = {"path": path, "label": label, "width": w, "mode": mode, **{k: round(v, 2) if isinstance(v, float) else v for k, v in m.items()}}
                rows.append(row)
            if path == slug_slogan:
                for w, h, tag in ((1920, 1080, "1920"), (390, 844, "390")):
                    page.set_viewport_size({"width": w, "height": h})
                    page.goto(url, wait_until=wait, timeout=90000)
                    page.wait_for_timeout(800)
                    shot = out / "viewport" / mode / ("slogan-%s.png" % tag)
                    page.screenshot(path=str(shot), full_page=False)

        browser.close()

    report = {"generatedAt": datetime.now(timezone.utc).isoformat(), "mode": mode, "articleCount": len(paths), "rows": rows}
    (out / ("gaps-%s.json" % mode)).write_text(json.dumps(report, indent=2), encoding="utf-8")
    failures = [r for r in rows if r.get("gapMaxDevPx") is not None and r["gapMaxDevPx"] > 8]
    print("failures", len(failures), "of", len(rows))
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
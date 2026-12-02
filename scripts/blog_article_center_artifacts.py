#!/usr/bin/env python3
"""Screenshots + bounding-box intersection report for blog article center layout."""

import json
import os
import sys
import time
from datetime import datetime, timezone
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
OUT = REPO / "artifacts" / "blog-article-center"
WIDTHS = [360, 390, 768, 1024, 1280, 1366, 1440, 1920, 2560]
MAIN_SLUG = "kompensatsiya_za_narushenie_avtorskih_prav_kak_podgotovit_raschet"
EXTRA = (
    ("pretenziya", "otvet_na_pretenziyu_pravoobladatelya_tovarnogo_znaka_poryadok_srok_30_dney_i_obrazec"),
    ("proverka", "proverka_tovarnogo_znaka_pered_registraciey_chek_list_po_reestram_rospatenta"),
)


def rect_overlap(a, b):
    if not a or not b:
        return None
    xo = max(0, min(a["right"], b["right"]) - max(a["left"], b["left"]))
    yo = max(0, min(a["bottom"], b["bottom"]) - max(a["top"], b["top"]))
    area = xo * yo
    if area <= 0:
        return None
    return {"area": area, "xOverlap": xo, "yOverlap": yo}


def load_css():
    return (
        (REPO / "pages/blog/_shared/lireate-blog-article.css").read_text(encoding="utf-8"),
        (REPO / "pages/blog/_shared/lireate-blog-light-v4.css").read_text(encoding="utf-8"),
    )


def main():
    try:
        from playwright.sync_api import sync_playwright
    except ImportError:
        print("BLOCKER: pip install playwright && python3 -m playwright install chromium")
        return 2

    mode = "after" if len(sys.argv) > 1 and sys.argv[1] == "after" else "before"
    base = os.environ.get("LIREATE_PUBLIC_SITE_URL", "").strip().rstrip("/")
    if not base:
        site_host = os.environ.get("PUBLIC_SITE_HOST", "").strip()
        if site_host:
            base = "https://%s" % site_host
    if not base:
        print("BLOCKER: set LIREATE_PUBLIC_SITE_URL or PUBLIC_SITE_HOST")
        return 2
    nocache = "nocache=%d" % int(time.time())
    article_css, light_css = load_css()
    out_mode = OUT / mode
    out_mode.mkdir(parents=True, exist_ok=True)
    rows = []

    with sync_playwright() as pw:
        browser = pw.chromium.launch(headless=True)
        ctx = browser.new_context()
        page = ctx.new_page()

        if mode == "after":

            def route_article(route):
                route.fulfill(
                    status=200,
                    content_type="text/css; charset=utf-8",
                    body=article_css,
                )

            def route_light(route):
                route.fulfill(
                    status=200,
                    content_type="text/css; charset=utf-8",
                    body=light_css,
                )

            page.route("**/lireate-blog-article.css**", route_article)
            page.route("**/lireate-blog-light-v4.css**", route_light)

        def run_case(label, slug, widths):
            for w in widths:
                page.set_viewport_size({"width": w, "height": 900})
                url = "%s/%s/?%s" % (base, slug.strip("/"), nocache)
                page_path = "/%s/" % slug.strip("/")
                wait = "load" if mode == "after" else "networkidle"
                page.goto(url, wait_until=wait, timeout=120000)
                page.wait_for_timeout(2500)
                shot = out_mode / ("%s-w%d.png" % (label, w))
                page.screenshot(path=str(shot), full_page=True)
                m = page.evaluate(
                    """() => {
                    const pick = (sel) => {
                      const el = document.querySelector(sel);
                      if (!el) return null;
                      const r = el.getBoundingClientRect();
                      return {left:r.left, top:r.top, right:r.right, bottom:r.bottom,
                              width:r.width, height:r.height};
                    };
                    const proseEl = document.querySelector('#blog-article .lireate-blog-prose')
                      || document.querySelector('.lireate-blog-prose');
                    const prose = proseEl ? proseEl.getBoundingClientRect() : null;
                    const pg = document.querySelector('#articleBox .lireate-blog-page')
                      || document.querySelector('.lireate-blog-page');
                    return {
                      sidebar: pick('#leftSideBar'),
                      prose: prose ? {left:prose.left, top:prose.top, right:prose.right,
                        bottom:prose.bottom, width:prose.width, height:prose.height} : null,
                      toc: pick('.lireate-blog-aside .lireate-blog-toc-card'),
                      maxCard: pick('.lireate-blog-aside .lireate-blog-subscribe-card--aside'),
                      aside: pick('.lireate-blog-aside'),
                      scrollW: document.documentElement.scrollWidth,
                      clientW: document.documentElement.clientWidth,
                      articlePagePadRight: pg ? parseFloat(getComputedStyle(pg).paddingRight) || 0 : null,
                    };
                }"""
                )
                prose = m.get("prose")
                overlaps = {
                    "prose_sidebar": rect_overlap(prose, m.get("sidebar")),
                    "prose_toc": rect_overlap(prose, m.get("toc")),
                    "prose_max": rect_overlap(prose, m.get("maxCard")),
                    "toc_sidebar": rect_overlap(m.get("toc"), m.get("sidebar")),
                    "max_sidebar": rect_overlap(m.get("maxCard"), m.get("sidebar")),
                }
                hs = m["scrollW"] > m["clientW"] + 1
                rows.append(
                    {
                        "label": label,
                        "width": w,
                        "mode": mode,
                        "path": page_path,
                        "screenshot": str(shot.relative_to(REPO)),
                        "paddingRightPx": m.get("articlePagePadRight"),
                        "overlaps": overlaps,
                        "horizontalScroll": hs,
                        "boxes": {
                            "sidebar": m.get("sidebar"),
                            "prose": prose,
                            "toc": m.get("toc"),
                            "maxCard": m.get("maxCard"),
                            "aside": m.get("aside"),
                        },
                    }
                )
                print("OK", mode, label, w, "H-SCROLL" if hs else "")

        run_case("kompensatsiya", MAIN_SLUG, WIDTHS)
        for label, slug in EXTRA:
            run_case(label, slug, [1440, 390])

        browser.close()

    report = {
        "generatedAt": datetime.now(timezone.utc).isoformat(),
        "mode": mode,
        "rows": rows,
    }
    report_path = OUT / ("intersections-%s.json" % mode)
    report_path.write_text(json.dumps(report, ensure_ascii=False, indent=2), encoding="utf-8")
    print("report", report_path)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
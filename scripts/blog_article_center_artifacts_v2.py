#!/usr/bin/env python3
"""Viewport screenshots + overlap report (v2) for blog article center layout."""

import json
import os
import sys
import time
from datetime import datetime, timezone
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
OUT = REPO / "artifacts" / "blog-article-center-v2"
MAIN_SLUG = "kompensatsiya_za_narushenie_avtorskih_prav_kak_podgotovit_raschet"
EXTRA = (
    ("pretenziya", "otvet_na_pretenziyu_pravoobladatelya_tovarnogo_znaka_poryadok_srok_30_dney_i_obrazec"),
    ("proverka", "proverka_tovarnogo_znaka_pered_registraciey_chek_list_po_reestram_rospatenta"),
)
INTERSECTION_WIDTHS = [360, 390, 768, 1024, 1280, 1366, 1440, 1920, 2560]
VIEWPORT_SHOTS = [
    ("1440x900", 1440, 900),
    ("1920x1080", 1920, 1080),
    ("2560x1440", 2560, 1440),
    ("1024x768", 1024, 768),
    ("390x844", 390, 844),
    ("360x800", 360, 800),
]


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


MEASURE_JS = """() => {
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
  const vw = window.innerWidth;
  const aside = pick('.lireate-blog-aside');
  return {
    viewportW: vw,
    sidebar: pick('#leftSideBar'),
    prose: prose ? {left:prose.left, top:prose.top, right:prose.right,
      bottom:prose.bottom, width:prose.width, height:prose.height} : null,
    toc: pick('.lireate-blog-aside .lireate-blog-toc-card'),
    maxCard: pick('.lireate-blog-aside .lireate-blog-subscribe-card--aside'),
    aside: aside,
    floatingWidget: pick('#floatingBlock'),
    asideRightGapPx: aside ? (vw - aside.right) : null,
    proseCenterDeltaPx: prose ? ((prose.left + prose.right) / 2 - vw / 2) : null,
    scrollW: document.documentElement.scrollWidth,
    clientW: document.documentElement.clientWidth,
    articlePagePadRight: pg ? parseFloat(getComputedStyle(pg).paddingRight) || 0 : null,
    sidebarVisibleHeight: (() => {
      const sb = document.querySelector('#leftSideBar');
      if (!sb) return null;
      const r = sb.getBoundingClientRect();
      return r.height;
    })(),
  };
}"""


def prep_page(page, mode, article_css, light_css):
    if mode == "after":

        def route_article(route):
            route.fulfill(status=200, content_type="text/css; charset=utf-8", body=article_css)

        def route_light(route):
            route.fulfill(status=200, content_type="text/css; charset=utf-8", body=light_css)

        page.route("**/lireate-blog-article.css**", route_article)
        page.route("**/lireate-blog-light-v4.css**", route_light)


def capture_row(page, m, label, w, h, mode, page_path, shot_rel, shot_kind):
    prose = m.get("prose")
    widget = m.get("floatingWidget")
    overlaps = {
        "prose_sidebar": rect_overlap(prose, m.get("sidebar")),
        "prose_toc": rect_overlap(prose, m.get("toc")),
        "prose_max": rect_overlap(prose, m.get("maxCard")),
        "toc_sidebar": rect_overlap(m.get("toc"), m.get("sidebar")),
        "max_sidebar": rect_overlap(m.get("maxCard"), m.get("sidebar")),
        "toc_widget": rect_overlap(m.get("toc"), widget),
        "max_widget": rect_overlap(m.get("maxCard"), widget),
        "aside_widget": rect_overlap(m.get("aside"), widget),
    }
    return {
        "label": label,
        "width": w,
        "height": h,
        "mode": mode,
        "path": page_path,
        "shotKind": shot_kind,
        "screenshot": shot_rel,
        "paddingRightPx": m.get("articlePagePadRight"),
        "asideRightGapPx": m.get("asideRightGapPx"),
        "proseCenterDeltaPx": m.get("proseCenterDeltaPx"),
        "sidebarVisibleHeightPx": m.get("sidebarVisibleHeight"),
        "overlaps": overlaps,
        "horizontalScroll": m["scrollW"] > m["clientW"] + 1,
        "boxes": {
            "sidebar": m.get("sidebar"),
            "prose": prose,
            "toc": m.get("toc"),
            "maxCard": m.get("maxCard"),
            "aside": m.get("aside"),
            "floatingWidget": widget,
        },
    }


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
    (out_mode / "viewport").mkdir(parents=True, exist_ok=True)
    (out_mode / "fullpage").mkdir(parents=True, exist_ok=True)
    rows = []

    with sync_playwright() as pw:
        browser = pw.chromium.launch(headless=True)
        page = browser.new_page()
        prep_page(page, mode, article_css, light_css)
        wait = "load" if mode == "after" else "networkidle"

        def visit(slug):
            url = "%s/%s/?%s" % (base, slug.strip("/"), nocache)
            page.goto(url, wait_until=wait, timeout=120000)
            page.evaluate("window.scrollTo(0, 0)")
            page.wait_for_timeout(2000)
            return url, "/%s/" % slug.strip("/")

        def measure():
            return page.evaluate(MEASURE_JS)

        _, page_path = visit(MAIN_SLUG)

        for tag, w, h in VIEWPORT_SHOTS:
            page.set_viewport_size({"width": w, "height": h})
            page.evaluate("window.scrollTo(0, 0)")
            page.wait_for_timeout(800)
            rel = str((out_mode / "viewport" / ("kompensatsiya-%s.png" % tag)).relative_to(REPO))
            page.screenshot(path=str(REPO / rel), full_page=False)
            m = measure()
            rows.append(capture_row(page, m, "kompensatsiya", w, h, mode, page_path, rel, "viewport"))
            print("OK viewport", mode, tag)

        page.set_viewport_size({"width": 1440, "height": 900})
        page.evaluate("window.scrollTo(0, 0)")
        rel_fp = str((out_mode / "fullpage" / "kompensatsiya-1440x900-fullpage.png").relative_to(REPO))
        page.screenshot(path=str(REPO / rel_fp), full_page=True)
        rows.append(
            capture_row(
                page,
                measure(),
                "kompensatsiya",
                1440,
                900,
                mode,
                page_path,
                rel_fp,
                "fullpage-reference",
            )
        )
        print("OK fullpage ref", mode)

        for w in INTERSECTION_WIDTHS:
            page.set_viewport_size({"width": w, "height": 900})
            page.evaluate("window.scrollTo(0, 0)")
            page.wait_for_timeout(600)
            m = measure()
            rows.append(capture_row(page, m, "kompensatsiya", w, 900, mode, page_path, "", "metrics-only"))
            gap = m.get("asideRightGapPx")
            delta = m.get("proseCenterDeltaPx")
            print(
                "metrics",
                mode,
                w,
                "asideGap",
                gap,
                "centerDelta",
                delta,
            )

        for label, slug in EXTRA:
            visit(slug)
            for tag, w, h in (("1440x900", 1440, 900), ("390x844", 390, 844)):
                page.set_viewport_size({"width": w, "height": h})
                page.evaluate("window.scrollTo(0, 0)")
                page.wait_for_timeout(800)
                rel = str((out_mode / "viewport" / ("%s-%s.png" % (label, tag))).relative_to(REPO))
                page.screenshot(path=str(REPO / rel), full_page=False)
                rows.append(capture_row(page, measure(), label, w, h, mode, "/%s/" % slug, rel, "viewport"))

        browser.close()

    report = {"generatedAt": datetime.now(timezone.utc).isoformat(), "mode": mode, "rows": rows}
    report_path = OUT / ("intersections-%s.json" % mode)
    report_path.write_text(json.dumps(report, ensure_ascii=False, indent=2), encoding="utf-8")
    notes = OUT / "NOTES.md"
    if not notes.is_file():
        notes.write_text(
            """# blog-article-center-v2 notes

## Sidebar на fullPage
У `position: fixed` сайдбар на **fullPage**-скрине виден только как полоса у верхнего вьюпорта — это артефакт съёмки, не баг шаблона. Для ревью используйте **viewport/**.

## Центр на 1024–1280
Когда `50vw` упирается в минимальный зазор, колонка текста смещается влево (`proseCenterDeltaPx` в json).
""",
            encoding="utf-8",
        )
    print("report", report_path)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
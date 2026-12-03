#!/usr/bin/env python3
"""Symmetric gap metrics + preview screenshots for blog articles."""

import json
import os
import sys
import time
from datetime import datetime, timezone
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
OUT = REPO / "artifacts" / "blog-article-gap"
WIDTHS = [1280, 1440, 1920, 2560]
ARTICLES = (
    ("promyshlennyy", "promyshlennyy-obrazec-ili-tovarnyy-znak-dizayn-tovara"),
    ("kompensatsiya", "kompensatsiya_za_narushenie_avtorskih_prav_kak_podgotovit_raschet"),
    ("proverka", "proverka_tovarnogo_znaka_pered_registraciey_chek_list_po_reestram_rospatenta"),
)
MEASURE_JS = """() => {
  const pick = (sel) => {
    const el = document.querySelector(sel);
    if (!el) return null;
    const r = el.getBoundingClientRect();
    return { left: r.left, right: r.right, top: r.top, bottom: r.bottom, width: r.width, height: r.height };
  };
  const sb = pick('#leftSideBar');
  const main = pick('#blog-article') || pick('.lireate-blog-main');
  const toc = pick('.lireate-blog-aside .lireate-blog-toc-card');
  const leftGap = sb && main ? main.left - sb.right : null;
  const rightGap = main && toc ? toc.left - main.right : null;
  return {
    leftGapPx: leftGap,
    rightGapPx: rightGap,
    gapDeltaPx: leftGap != null && rightGap != null ? leftGap - rightGap : null,
    sidebar: sb,
    main: main,
    toc: toc,
    scrollW: document.documentElement.scrollWidth,
    clientW: document.documentElement.clientWidth,
  };
}"""


def load_css():
    return (
        (REPO / "pages/blog/_shared/lireate-blog-article.css").read_text(encoding="utf-8"),
        (REPO / "pages/blog/_shared/lireate-blog-light-v4.css").read_text(encoding="utf-8"),
    )


def main():
    try:
        from playwright.sync_api import sync_playwright
    except ImportError:
        print("BLOCKER: pip install playwright")
        return 2

    mode = "after" if len(sys.argv) > 1 and sys.argv[1] == "after" else "before"
    base = os.environ.get("LIREATE_PUBLIC_SITE_URL", "").strip().rstrip("/")
    if not base:
        host = os.environ.get("PUBLIC_SITE_HOST", "").strip()
        if host:
            base = "https://%s" % host
    if not base:
        print("BLOCKER: LIREATE_PUBLIC_SITE_URL or PUBLIC_SITE_HOST")
        return 2

    nocache = "nocache=%d" % int(time.time())
    article_css, light_css = load_css()
    out_mode = OUT / mode
    (out_mode / "viewport").mkdir(parents=True, exist_ok=True)
    rows = []

    with sync_playwright() as pw:
        browser = pw.chromium.launch(headless=True)
        page = browser.new_page()
        if mode == "after":
            page.route("**/lireate-blog-article.css**", lambda r: r.fulfill(status=200, content_type="text/css", body=article_css))
            page.route("**/lireate-blog-light-v4.css**", lambda r: r.fulfill(status=200, content_type="text/css", body=light_css))
        wait = "load" if mode == "after" else "networkidle"

        for label, slug in ARTICLES:
            url = "%s/%s/?%s" % (base, slug.strip("/"), nocache)
            path = "/%s/" % slug.strip("/")
            for w in WIDTHS:
                page.set_viewport_size({"width": w, "height": 900})
                page.goto(url, wait_until=wait, timeout=120000)
                page.evaluate("window.scrollTo(0, 0)")
                page.wait_for_timeout(2000)
                m = page.evaluate(MEASURE_JS)
                rows.append(
                    {
                        "label": label,
                        "path": path,
                        "width": w,
                        "mode": mode,
                        "leftGapPx": round(m["leftGapPx"], 2) if m.get("leftGapPx") is not None else None,
                        "rightGapPx": round(m["rightGapPx"], 2) if m.get("rightGapPx") is not None else None,
                        "gapDeltaPx": round(m["gapDeltaPx"], 2) if m.get("gapDeltaPx") is not None else None,
                        "horizontalScroll": m["scrollW"] > m["clientW"] + 1,
                    }
                )
                print(
                    "metrics",
                    mode,
                    label,
                    w,
                    "L",
                    rows[-1]["leftGapPx"],
                    "R",
                    rows[-1]["rightGapPx"],
                    "d",
                    rows[-1]["gapDeltaPx"],
                )

            if label == "promyshlennyy":
                for w, h, tag in ((1440, 900, "1440"), (1920, 1080, "1920"), (390, 844, "390")):
                    page.set_viewport_size({"width": w, "height": h})
                    page.goto(url, wait_until=wait, timeout=120000)
                    page.evaluate("window.scrollTo(0, 0)")
                    page.wait_for_timeout(1500)
                    shot = out_mode / "viewport" / ("%s-%s.png" % (label, tag))
                    page.screenshot(path=str(shot), full_page=False)
                    print("shot", shot.relative_to(REPO))

        if mode == "after":
            page.set_viewport_size({"width": 390, "height": 844})
            slug = ARTICLES[0][1]
            page.goto("%s/%s/?%s" % (base, slug, nocache), wait_until=wait)
            page.evaluate("window.scrollTo(0, 0)")
            page.wait_for_timeout(1000)
            page.screenshot(path=str(out_mode / "viewport/mobile-390-kompensatsiya.png"), full_page=False)

        browser.close()

    report_path = OUT / ("gaps-%s.json" % mode)
    report_path.write_text(
        json.dumps({"generatedAt": datetime.now(timezone.utc).isoformat(), "mode": mode, "rows": rows}, indent=2),
        encoding="utf-8",
    )
    print("report", report_path)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
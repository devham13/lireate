#!/usr/bin/env python3
"""3-article gap metrics + viewport shots for PR #231 (Agent Store)."""
import json, os, sys, time
from datetime import datetime, timezone
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
STORE = Path("/cursor/stores/self/artifacts/blog-article-gap-v2")
WIDTHS = (1280, 1440, 1920, 2560, 390)
SHOTS = (1440, 1920, 2560, 390)
ARTICLES = (
    ("slogan", "/kak_zaregistrirovat_slogan_kak_tovarnyy_znak_chto_proverit_do_podachi/"),
    ("promyshlennyy", "/promyshlennyy-obrazec-ili-tovarnyy-znak-dizayn-tovara/"),
    ("proverka", "/proverka_tovarnogo_znaka_pered_registraciey_chek_list_po_reestram_rospatenta/"),
)
JS = """() => {
  const sb=document.querySelector('#leftSideBar');
  const main=document.querySelector('#blog-article')||document.querySelector('.lireate-blog-main');
  const pEl=document.querySelector('.lireate-blog-prose > p, .lireate-blog-prose p');
  const h2El=document.querySelector('.lireate-blog-prose h2');
  const toc=document.querySelector('.lireate-blog-aside .lireate-blog-toc-card');
  const vw=document.documentElement.clientWidth;
  const r=e=>e?e.getBoundingClientRect():null;
  const rs=r(sb),rm=r(main),rt=r(toc),rp=r(pEl),rh=r(h2El);
  const g1=rs&&rm?rm.left-rs.right:null;
  const g2=rm&&rt?rt.left-rm.right:null;
  const g3=rt?vw-rt.right:null;
  const md=(g1!=null&&g2!=null&&g3!=null)?Math.max(Math.abs(g1-g2),Math.abs(g1-g3),Math.abs(g2-g3)):null;
  const rnd=v=>v==null?null:Math.round(v*100)/100;
  const mainR=rm?rm.right:null;
  return {articleLeftPx:rnd(rp?rp.left:rm?rm.left:null),leftGapPx:rnd(g1),midGapPx:rnd(g2),
    rightGapPx:rnd(g3),gapMaxDevPx:rnd(md),mainWidthPx:rnd(rm?rm.width:null),mainRightPx:rnd(mainR),
    pRightDelta:rnd(mainR!=null&&rp?mainR-rp.right:null),h2RightDelta:rnd(mainR!=null&&rh?mainR-rh.right:null),
    tocRightPx:rnd(rt?rt.right:null)};
}"""


def base():
    u = os.environ.get("LIREATE_PUBLIC_SITE_URL", "").strip().rstrip("/")
    return u or ("https://" + "lireate" + ".ru")


def main():
    from playwright.sync_api import sync_playwright

    phase = sys.argv[1] if len(sys.argv) > 1 else "both"
    phases = ("before", "after") if phase == "both" else (phase,)
    css = (REPO / "pages/blog/_shared/lireate-blog-article.css").read_text(encoding="utf-8")
    light = (REPO / "pages/blog/_shared/lireate-blog-light-v4.css").read_text(encoding="utf-8")
    STORE.mkdir(parents=True, exist_ok=True)
    packs = []
    with sync_playwright() as pw:
        browser = pw.chromium.launch(headless=True)
        for ph in phases:
            ctx = browser.new_context()
            page = ctx.new_page()
            if ph == "after":
                page.route("**/lireate-blog-article.css**", lambda r: r.fulfill(status=200, content_type="text/css", body=css))
                page.route("**/lireate-blog-light-v4.css**", lambda r: r.fulfill(status=200, content_type="text/css", body=light))
            rows = []
            t = int(time.time())
            for slug, path in ARTICLES:
                url = base() + path + "?t=" + str(t)
                for w in WIDTHS:
                    page.set_viewport_size({"width": w, "height": 900 if w > 700 else 844})
                    page.goto(url, wait_until="load", timeout=120000)
                    page.wait_for_timeout(500)
                    rows.append({"slug": slug, "width": w, "mode": ph, **page.evaluate(JS)})
                for sw in SHOTS:
                    page.set_viewport_size({"width": sw, "height": {1440: 900, 1920: 1080, 2560: 1440, 390: 844}[sw]})
                    page.goto(url, wait_until="load", timeout=120000)
                    (STORE / "viewport" / ph).mkdir(parents=True, exist_ok=True)
                    page.screenshot(path=str(STORE / "viewport" / ph / f"{slug}-{sw}.png"))
            (STORE / ("gaps-%s.json" % ph)).write_text(json.dumps({"rows": rows}, indent=2))
            packs.append(rows)
            ctx.close()
        browser.close()
    deltas = {}
    if len(packs) == 2:
        b = {(r["slug"], r["width"]): r["articleLeftPx"] for r in packs[0]}
        a = {(r["slug"], r["width"]): r["articleLeftPx"] for r in packs[1]}
        deltas = {"%s@%s" % k: round(a[k] - b[k], 2) for k in b if k in a and b[k] is not None and a[k] is not None}
    md = ["# Blog article gap v2", "", datetime.now(timezone.utc).isoformat(), "", "## articleLeft Δ", ""]
    for k, d in sorted(deltas.items()):
        md.append("- %s: %s px (%s)" % (k, d, "OK" if abs(d) <= 2 else "CHECK"))
    md += ["", "## slogan gaps", ""]
    for ph, rows in zip(phases, packs):
        for r in rows:
            if r["slug"] == "slogan" and r["width"] in (1280, 1440, 1920, 2560):
                md.append("- %s @%s g1=%s g2=%s g3=%s dev=%s left=%s mainW=%s" % (
                    ph, r["width"], r["leftGapPx"], r["midGapPx"], r["rightGapPx"],
                    r["gapMaxDevPx"], r["articleLeftPx"], r["mainWidthPx"]))
    md += ["", "## textRight vs mainRight (after, slogan)", ""]
    if len(packs) >= 2:
        after_rows = packs[-1] if phases[-1] == "after" else packs[0]
        for r in after_rows:
            if r["slug"] != "slogan" or r["width"] not in (1440, 1920, 2560):
                continue
            ok = (r.get("pRightDelta") is not None and abs(r["pRightDelta"]) <= 4
                  and r.get("h2RightDelta") is not None and abs(r["h2RightDelta"]) <= 4)
            md.append("- @%s pΔ=%s h2Δ=%s (%s)" % (
                r["width"], r.get("pRightDelta"), r.get("h2RightDelta"), "OK" if ok else "CHECK"))
    md += [
        "",
        "## Store",
        "`/cursor/stores/self/artifacts/blog-article-gap-v2/`",
        "- gaps-before.json, gaps-after.json",
        "- viewport/before|after/<slug>-{1440,1920,2560,390}.png",
        "- contact-sheet-{1440,1920,2560,390}.png",
        "",
        "## #232",
        "Пересечение: только общий `lireate-blog-light-v4.css` на article (prose max-width); messenger-стили в #232 — другая ветка.",
    ]
    (STORE / "METRICS.md").write_text("\n".join(md))
    print("ok", STORE)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())

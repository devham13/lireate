#!/usr/bin/env python3
"""Проверка варианта 3 (#231): prod HTML + CSS ветки — метрики и contact-sheet."""
import json
import os
import time
from datetime import datetime, timezone
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
STORE = Path(os.environ.get("BLOG_V3_STORE", "/cursor/stores/self/artifacts/blog-width-v3-final"))
WIDTHS = (1440, 1920, 2560, 390)
HEIGHTS = {1440: 920, 1920: 1080, 2560: 1200, 390: 1200}
ARTICLES = (
    ("slogan", "/kak_zaregistrirovat_slogan_kak_tovarnyy_znak_chto_proverit_do_podachi/"),
    ("proverka", "/proverka_tovarnogo_znaka_pered_registraciey_chek_list_po_reestram_rospatenta/"),
    ("promyshlennyy", "/promyshlennyy-obrazec-ili-tovarnyy-znak-dizayn-tovara/"),
)
MIN_PANEL = 1000

JS = """() => {
  const sb=document.querySelector('#leftSideBar');
  const main=document.querySelector('#blog-article')||document.querySelector('.lireate-blog-main');
  const pEl=document.querySelector('.lireate-blog-prose > p, .lireate-blog-prose p');
  const toc=document.querySelector('.lireate-blog-aside .lireate-blog-toc-card');
  const hero=document.querySelector(
    '#articleBox .lireate-blog-collage-hero-wrap, #articleBox .lireate-blog-cover, .lireate-blog-collage-hero'
  );
  const vw=document.documentElement.clientWidth;
  const r=e=>e?e.getBoundingClientRect():null;
  const rs=r(sb),rm=r(main),rt=r(toc),rp=r(pEl),rh=r(hero);
  const g1=rs&&rm?rm.left-rs.right:null;
  const g2=rm&&rt?rt.left-rm.right:null;
  const g3=rt?vw-rt.right:null;
  const md=(g1!=null&&g2!=null&&g3!=null)?Math.max(Math.abs(g1-g2),Math.abs(g1-g3),Math.abs(g2-g3)):null;
  const rnd=v=>v==null?null:Math.round(v*100)/100;
  const desktop=vw>=1024&&rt&&rt.width>80;
  return {
    articleLeftPx:rnd(rp?rp.left:rm?rm.left:null),
    leftGapPx:desktop?rnd(g1):null,
    midGapPx:desktop?rnd(g2):null,
    rightGapPx:desktop?rnd(g3):null,
    gapMaxDevPx:desktop?rnd(md):null,
    mainWidthPx:rnd(rm?rm.width:null),
    heroImgW:rnd(rh?rh.width:null),
  };
}"""


def base_url():
    u = os.environ.get("LIREATE_PUBLIC_SITE_URL", "").strip().rstrip("/")
    return u or ("https://" + "lireate" + ".ru")


def bundle():
    css = (REPO / "pages/blog/_shared/lireate-blog-article.css").read_text(encoding="utf-8")
    light = (REPO / "pages/blog/_shared/lireate-blog-light-v4.css").read_text(encoding="utf-8")
    return css + "\n" + light


def compose_contact():
    from PIL import Image, ImageDraw, ImageFont

    def font(sz):
        for p in (
            "/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf",
            "/usr/share/fonts/truetype/liberation/LiberationSans-Bold.ttf",
        ):
            if Path(p).is_file():
                return ImageFont.truetype(p, sz)
        return ImageFont.load_default()

    title_f, row_f = font(32), font(24)
    rows = []
    for w in (1440, 1920, 2560, 390):
        parts = []
        for slug, _ in ARTICLES:
            p = STORE / "viewport" / slug / f"after-{w}.png"
            if p.is_file():
                parts.append((slug, Image.open(p).convert("RGB")))
        if parts:
            rows.append((w, parts))
    if not rows:
        return
    pad, gap, label_w = 20, 12, 140
    tw = max(MIN_PANEL, 1920 if any(w >= 1920 for w, _ in rows) else 1440)
    imgs_per_row = []
    for w, parts in rows:
        scaled = []
        for slug, im in parts:
            if im.size[0] != tw:
                im = im.resize((tw, int(im.size[1] * tw / im.size[0])), Image.Resampling.LANCZOS)
            scaled.append((slug, im))
        imgs_per_row.append((w, scaled))
    rh = max(max(im.size[1] for _, im in parts) for _, parts in imgs_per_row) + 50
    cw = pad * 2 + label_w + len(ARTICLES) * tw + (len(ARTICLES) - 1) * gap
    ch = 70 + len(imgs_per_row) * rh
    c = Image.new("RGB", (cw, ch), (255, 255, 255))
    d = ImageDraw.Draw(c)
    d.text((pad, 16), "Вариант 3 — слоган | проверка ТЗ | промышленный образец", fill=(31, 33, 44), font=title_f)
    y = 64
    for w, parts in imgs_per_row:
        d.text((pad, y), f"{w}px", fill=(227, 32, 32), font=row_f)
        x = pad + label_w
        for slug, im in parts:
            d.text((x, y), slug, fill=(82, 99, 123), font=row_f)
            c.paste(im, (x, y + 28))
            x += tw + gap
        y += rh
    c.save(STORE / "contact-sheet-v3-final.png")


def main():
    from playwright.sync_api import sync_playwright

    STORE.mkdir(parents=True, exist_ok=True)
    body = bundle()
    t = int(time.time())
    before_rows, after_rows = [], []
    with sync_playwright() as pw:
        browser = pw.chromium.launch(headless=True)
        for phase, rows in (("before", before_rows), ("after", after_rows)):
            ctx = browser.new_context()
            page = ctx.new_page()
            if phase == "after":

                def fulfill(route):
                    route.fulfill(status=200, content_type="text/css", body=body)

                page.route("**/lireate-blog-article.css**", fulfill)
                page.route("**/lireate-blog-light-v4.css**", fulfill)
            for slug, path in ARTICLES:
                url = base_url() + path + "?t=" + str(t)
                (STORE / "viewport" / slug).mkdir(parents=True, exist_ok=True)
                for w in WIDTHS:
                    page.set_viewport_size({"width": w, "height": HEIGHTS[w]})
                    page.goto(url, wait_until="load", timeout=120000)
                    page.evaluate("window.scrollTo(0, 0)")
                    page.wait_for_timeout(450)
                    rows.append({"slug": slug, "width": w, "mode": phase, **page.evaluate(JS)})
                    page.screenshot(
                        path=str(STORE / "viewport" / slug / f"{phase}-{w}.png"), full_page=False
                    )
            ctx.close()
        browser.close()

    deltas = {}
    bmap = {(r["slug"], r["width"]): r["articleLeftPx"] for r in before_rows}
    for r in after_rows:
        k = (r["slug"], r["width"])
        if k in bmap and bmap[k] is not None and r["articleLeftPx"] is not None:
            deltas["%s@%s" % k] = round(r["articleLeftPx"] - bmap[k], 2)

    out = {
        "capturedAt": datetime.now(timezone.utc).isoformat(),
        "articleLeftDelta": deltas,
        "before": before_rows,
        "after": after_rows,
    }
    (STORE / "metrics.json").write_text(json.dumps(out, indent=2), encoding="utf-8")
    compose_contact()

    md = ["# Blog width v3 final (#231)", "", out["capturedAt"], "", "## articleLeft Δ (prod → branch CSS)", ""]
    for k, d in sorted(deltas.items()):
        md.append("- %s: **%s px** %s" % (k, d, "OK" if abs(d) <= 2 else "CHECK"))
    md += ["", "## Desktop gaps + hero (after)", "", "| slug | w | g1 | g2 | g3 | dev | mainW | heroImgW |", "|------|---|----|----|-----|-----|-------|----------|"]
    for r in after_rows:
        if r["width"] < 1024:
            continue
        md.append(
            "| {slug} | {width} | {leftGapPx} | {midGapPx} | {rightGapPx} | {gapMaxDevPx} | {mainWidthPx} | {heroImgW} |".format(
                **r
            )
        )
    (STORE / "METRICS.md").write_text("\n".join(md), encoding="utf-8")
    print("ok", STORE)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
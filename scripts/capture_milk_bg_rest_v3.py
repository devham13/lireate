#!/usr/bin/env python3
# -*- coding: utf-8 -*-
# pragma: allowlist secret
"""v3: docs 390 top seam + avtorskie regression screenshots."""
from __future__ import annotations

import json
import os
import pathlib

from playwright.sync_api import sync_playwright

REPO = pathlib.Path(__file__).resolve().parents[1]
OUT = pathlib.Path("/opt/cursor/artifacts/milk-bg-rest-v3")
FONT_CSS = REPO / "template/css/lireate-home-font-v1.css"
SITE_WARM = REPO / "template/css/lireate-site-warm-v1.css"
BG_UNIFY = REPO / "template/css/lireate-site-warm-v1-bg-unify.css"
COMPANY_V5 = REPO / "template/css/lireate-company-pages-v5.css"
MILK_AP = REPO / "template/css/lireate-site-warm-v1-milk-avtorskie.css"


def _live_base():
    base = os.environ.get("LIREATE_PUBLIC_SITE_URL", "").strip().rstrip("/")
    if not base:
        raise SystemExit("Set live capture base URL in env (see script docstring)")
    return base


def _block_forms(route):
    if route.request.method == "POST" and "mail.php" in route.request.url:
        route.abort()
    else:
        route.continue_()


def _close_sidebar(page):
    page.evaluate(
        """() => {
  const bar = document.getElementById('leftSideBar');
  if (bar && bar.classList.contains('open')) bar.classList.remove('open');
  document.body.classList.remove('lsv7-sidebar-open');
}"""
    )


def _inject_docs(page, live: str):
    font = FONT_CSS.read_text(encoding="utf-8").replace(
        "url('/template/", "url('{0}/template/".format(live)
    )
    css = font + "\n" + SITE_WARM.read_text(encoding="utf-8") + "\n"
    css += COMPANY_V5.read_text(encoding="utf-8") + "\n" + BG_UNIFY.read_text(encoding="utf-8")
    page.add_style_tag(content=css)
    page.evaluate(
        "document.documentElement.classList.add('lireate-docs-html','lireate-company-v5');"
        "if(document.body){document.body.classList.add('lireate-site-warm-v1','lireate-theme-light-v4',"
        "'lireate-docs-body','lireate-cms-page-dark','lireate-company-v5');}"
    )


def _inject_av(page, live: str):
    page.add_style_tag(content=MILK_AP.read_text(encoding="utf-8"))
    page.evaluate("document.body&&document.body.classList.add('lireate-avtorskie-milk-v1');")


def _probe(page):
    return page.evaluate(
        """() => {
      const pick = (x,y) => {
        const canvas = document.createElement('canvas');
        const el = document.elementFromPoint(x,y);
        const chain=[];
        let n=el;
        for (let i=0;i<8 && n;i++) {
          chain.push({tag:n.tagName, id:n.id||'', cls:(n.className||'').toString().slice(0,72),
            bg:getComputedStyle(n).backgroundColor});
          n=n.parentElement;
        }
        return {x,y, element: chain};
      };
      return {p30: pick(195,30), p120: pick(195,120)};
    }"""
    )


def _png_rgba_pixel(png: bytes):
    import struct
    import zlib

    if png[:8] != b"\x89PNG\r\n\x1a\n":
        raise ValueError("not png")
    pos = 8
    width = height = None
    idat = b""
    while pos < len(png):
        length = struct.unpack(">I", png[pos : pos + 4])[0]
        pos += 4
        ctype = png[pos : pos + 4]
        pos += 4
        chunk = png[pos : pos + length]
        pos += length + 4
        if ctype == b"IHDR":
            width, height = struct.unpack(">II", chunk[:8])
            color_type = chunk[9]
            if color_type not in (2, 6):
                raise ValueError("unexpected color type")
        elif ctype == b"IDAT":
            idat += chunk
        elif ctype == b"IEND":
            break
    raw = zlib.decompress(idat)
    bpp = 4 if len(raw) == (1 + width * 4) * height else 3
    row = raw[1 : 1 + width * bpp]
    if bpp == 4:
        return [row[0], row[1], row[2]]
    return [row[0], row[1], row[2]]


def _pixel_rgb(page, x: int, y: int):
    png = page.screenshot(type="png", clip={"x": x, "y": y, "width": 1, "height": 1})
    return _png_rgba_pixel(png)


def run(browser, live: str):
    report = {"live": live, "files": [], "pixels": {}, "probes": {}}
    OUT.mkdir(parents=True, exist_ok=True)

    # docs 390 after
    page = browser.new_page(viewport={"width": 390, "height": 844})
    page.route("**/*", _block_forms)
    page.goto(live + "/docs/", wait_until="domcontentloaded", timeout=120000)
    page.wait_for_timeout(2200)
    _inject_docs(page, live)
    page.wait_for_timeout(600)
    _close_sidebar(page)
    page.evaluate("window.scrollTo(0, 0)")
    for name, full in (
        ("docs-after-top-390", False),
        ("docs-after-390", False),
        ("docs-after-full-390", True),
    ):
        path = OUT / (name + ".png")
        page.screenshot(path=str(path), full_page=full)
        report["files"].append(str(path))
    report["probes"]["docs-390-after"] = _probe(page)
    rgb30 = _pixel_rgb(page, 195, 30)
    rgb120 = _pixel_rgb(page, 195, 120)
    report["pixels"]["docs-390"] = {
        "at_195_30": rgb30,
        "at_195_120": rgb120,
        "equal": rgb30 == rgb120,
    }
    page.close()

    # docs 1440 after
    page = browser.new_page(viewport={"width": 1440, "height": 900})
    page.route("**/*", _block_forms)
    page.goto(live + "/docs/", wait_until="domcontentloaded", timeout=120000)
    page.wait_for_timeout(2000)
    _inject_docs(page, live)
    page.wait_for_timeout(500)
    _close_sidebar(page)
    path = OUT / "docs-after-1440.png"
    page.screenshot(path=str(path), full_page=False)
    report["files"].append(str(path))
    page.close()

    for vp_name, width in (("1440", 1440), ("390", 390)):
        height = 844 if width <= 400 else 900
        page = browser.new_page(viewport={"width": width, "height": height})
        page.route("**/*", _block_forms)
        page.goto(live + "/avtorskie_prava/", wait_until="domcontentloaded", timeout=120000)
        page.wait_for_timeout(2200)
        _inject_av(page, live)
        page.wait_for_timeout(500)
        _close_sidebar(page)
        fname = "avtorskie-prava-after-{0}.png".format(vp_name)
        path = OUT / fname
        page.screenshot(path=str(path), full_page=False)
        report["files"].append(str(path))
        page.close()

    (OUT / "report.json").write_text(
        json.dumps(report, ensure_ascii=False, indent=2), encoding="utf-8"
    )
    return report


def main():
    live = _live_base()
    with sync_playwright() as p:
        browser = p.chromium.launch(args=["--no-sandbox"])
        report = run(browser, live)
        browser.close()
    print(json.dumps(report, ensure_ascii=False, indent=2))


if __name__ == "__main__":
    main()
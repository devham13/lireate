#!/usr/bin/env python3
# -*- coding: utf-8 -*-
# pragma: allowlist secret
"""v2 screenshots + computed-style parity for /docs and /avtorskie_prava/."""
from __future__ import annotations

import json
import os
import pathlib

from playwright.sync_api import sync_playwright

REPO = pathlib.Path(__file__).resolve().parents[1]
OUT = pathlib.Path("/opt/cursor/artifacts/milk-bg-rest-v2")
FONT_CSS = REPO / "template/css/lireate-home-font-v1.css"
SITE_WARM = REPO / "template/css/lireate-site-warm-v1.css"
BG_UNIFY = REPO / "template/css/lireate-site-warm-v1-bg-unify.css"
COMPANY_V5 = REPO / "template/css/lireate-company-pages-v5.css"
MILK_AP = REPO / "template/css/lireate-site-warm-v1-milk-avtorskie.css"
HOME_WARM = REPO / "template/css/lireate-home-warm-v1.css"

PAGES = (
    ("docs", "/docs/"),
    ("avtorskie-prava", "/avtorskie_prava/"),
    ("home", "/"),
)

AP_PROBE_JS = """() => {
  const q = (sel) => {
    const el = document.querySelector(sel);
    if (!el) return null;
    const s = getComputedStyle(el);
    return {
      color: s.color,
      backgroundColor: s.backgroundColor,
      fontFamily: s.fontFamily.split(',')[0].trim(),
    };
  };
  return {
    navPill: q('.sk-potter-pill.lx-nav-pill'),
    heroLead: q('.sk-hero-lead'),
    heroP: q('.sk-hero-situation p'),
    breadcrumb: q('.sk-breadcrumb, .lx-breadcrumbs, .sk-hero .sk-wrap a'),
    mainBg: q('.sk-main'),
    sectionIntro: q('#intro'),
  };
}"""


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


def _inject_home(page, live: str):
    font = FONT_CSS.read_text(encoding="utf-8").replace(
        "url('/template/", "url('{0}/template/".format(live)
    )
    page.add_style_tag(content=font + "\n" + HOME_WARM.read_text(encoding="utf-8"))


def run(browser, live: str):
    report = {"live": live, "files": [], "computed": {}, "parity": {}}
    OUT.mkdir(parents=True, exist_ok=True)
    for tag, path in PAGES:
        report["computed"][tag] = {"before": None, "after": None}
        inject_fn = None
        if tag == "docs":
            inject_fn = _inject_docs
        elif tag == "avtorskie-prava":
            inject_fn = _inject_av
        elif tag == "home":
            inject_fn = _inject_home

        for phase, do_inject in (("before", False), ("after", True)):
            for vp_name, width in (("1440", 1440), ("390", 390)):
                height = 844 if width <= 400 else 900
                page = browser.new_page(viewport={"width": width, "height": height})
                page.route("**/*", _block_forms)
                page.goto(live + path, wait_until="domcontentloaded", timeout=120000)
                page.wait_for_timeout(2200)
                _close_sidebar(page)
                if do_inject and inject_fn:
                    inject_fn(page, live)
                    page.wait_for_timeout(600)
                    _close_sidebar(page)
                fname = "{0}-{1}-{2}.png".format(tag, phase, vp_name)
                page.screenshot(path=str(OUT / fname), full_page=False)
                report["files"].append(str(OUT / fname))
                top_fname = "{0}-{1}-top-{2}.png".format(tag, phase, vp_name)
                page.evaluate("window.scrollTo(0, 0)")
                page.wait_for_timeout(200)
                page.screenshot(path=str(OUT / top_fname), full_page=False, clip={"x": 0, "y": 0, "width": width, "height": min(120, height)})
                report["files"].append(str(OUT / top_fname))
                full_fname = "{0}-{1}-full-{2}.png".format(tag, phase, vp_name)
                page.screenshot(path=str(OUT / full_fname), full_page=True)
                report["files"].append(str(OUT / full_fname))
                if tag == "avtorskie-prava" and width == 1440:
                    report["computed"][tag][phase] = page.evaluate(AP_PROBE_JS)
                page.close()

    b = report["computed"].get("avtorskie-prava", {})
    if b.get("before") and b.get("after"):
        report["parity"]["avtorskie-prava-hero"] = {
            k: b["before"].get(k) == b["after"].get(k)
            for k in ("navPill", "heroLead", "heroP", "breadcrumb")
            if b["before"].get(k) and b["after"].get(k)
        }
        if b["after"].get("mainBg"):
            report["parity"]["avtorskie-main-after-milk"] = (
                b["after"]["mainBg"]["backgroundColor"] == "rgb(248, 246, 242)"
            )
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
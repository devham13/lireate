#!/usr/bin/env python3
# -*- coding: utf-8 -*-
# pragma: allowlist secret
"""Before/after screenshots: /docs, /avtorskie_prava/, / (milk bg rest PR)."""
from __future__ import annotations

import json
import os
import pathlib

from playwright.sync_api import sync_playwright

REPO = pathlib.Path(__file__).resolve().parents[1]
OUT = pathlib.Path("/opt/cursor/artifacts/milk-bg-rest")
FONT_CSS = REPO / "template/css/lireate-home-font-v1.css"
SITE_WARM = REPO / "template/css/lireate-site-warm-v1.css"
BG_UNIFY = REPO / "template/css/lireate-site-warm-v1-bg-unify.css"
COMPANY_V5 = REPO / "template/css/lireate-company-pages-v5.css"
HOME_WARM = REPO / "template/css/lireate-home-warm-v1.css"

PAGES = (
    ("docs", "/docs/"),
    ("avtorskie-prava", "/avtorskie_prava/"),
    ("home", "/"),
)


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


def _inject_site_warm(page, live: str, tag: str):
    font = FONT_CSS.read_text(encoding="utf-8").replace(
        "url('/template/", "url('{0}/template/".format(live)
    )
    extra = COMPANY_V5.read_text(encoding="utf-8")
    css = font + "\n" + SITE_WARM.read_text(encoding="utf-8") + "\n" + extra + "\n"
    css += BG_UNIFY.read_text(encoding="utf-8")
    page.add_style_tag(content=css)
    classes = ["lireate-site-warm-v1", "lireate-theme-light-v4", "lireate-company-v5"]
    if tag == "docs":
        classes.extend(["lireate-docs-body", "lireate-cms-page-dark"])
    if tag == "avtorskie-prava":
        classes.extend(["sk-page", "lireate-svc-body"])
    page.evaluate(
        "document.documentElement.classList.add('lireate-company-v5');"
        + ("document.documentElement.classList.add('lireate-docs-html');" if tag == "docs" else "")
        + "if(document.body){document.body.classList.add("
        + ",".join("'%s'" % c for c in classes)
        + ");}"
    )


def _inject_home(page, live: str):
    font = FONT_CSS.read_text(encoding="utf-8").replace(
        "url('/template/", "url('{0}/template/".format(live)
    )
    page.add_style_tag(content=font + "\n" + HOME_WARM.read_text(encoding="utf-8"))
    page.evaluate(
        "document.body && document.body.classList.add('lireate-home-light-v4','lireate-theme-light-v4');"
    )


def _sample_bg(page):
    return page.evaluate(
        """() => {
  const pick = (sel) => {
    const el = document.querySelector(sel);
    return el ? getComputedStyle(el).backgroundColor : null;
  };
  return {
    body: pick('body'),
    docs: pick('.lireate-docs-page'),
    skmain: pick('.sk-main'),
    homeWrap: pick('#lireate-home-light-v4'),
    homeSection: pick('#lireate-home-light-v4 > .section'),
  };
}"""
    )


def run(browser, live: str):
    report = {"live": live, "files": [], "backgrounds": {}}
    OUT.mkdir(parents=True, exist_ok=True)
    for tag, path in PAGES:
        report["backgrounds"][tag] = {"before": None, "after": None}
        for phase, do_inject in (("before", False), ("after", True)):
            for vp_name, width in (("1440", 1440), ("390", 390)):
                height = 900 if width > 400 else 844
                page = browser.new_page(viewport={"width": width, "height": height})
                page.route("**/*", _block_forms)
                page.goto(live + path, wait_until="domcontentloaded", timeout=120000)
                page.wait_for_timeout(2200)
                _close_sidebar(page)
                page.evaluate("window.scrollTo(0, 0)")
                if do_inject:
                    if tag == "home":
                        _inject_home(page, live)
                    else:
                        _inject_site_warm(page, live, tag)
                    page.wait_for_timeout(600)
                    _close_sidebar(page)
                if width == 1440:
                    report["backgrounds"][tag][phase] = _sample_bg(page)
                fname = "{0}-{1}-{2}.png".format(tag, phase, vp_name)
                out = OUT / fname
                page.screenshot(path=str(out), full_page=False)
                report["files"].append(str(out))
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
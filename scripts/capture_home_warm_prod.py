#!/usr/bin/env python3
"""Screenshots главной Warm V5: live-render AFTER + CSS/JS ветки + контроль live."""

from __future__ import annotations

import json
import mimetypes
import os
import subprocess
import sys
import time
import urllib.request
from pathlib import Path
from urllib.parse import urlparse

from playwright.sync_api import sync_playwright

REPO = Path(__file__).resolve().parents[1]
OUT = Path("/opt/cursor/artifacts")
sys.path.insert(0, str(REPO / "scripts"))
from lireate_light_v4_asset_version import HOME_CSS_VERSION  # noqa: E402

PORT = int(os.environ.get("LIREATE_FIXTURE_PORT", "19200"))
FIXTURE_HOME = f"http://127.0.0.1:{PORT}/tests/fixtures/live-render/after/home.html"
def _live_home_url() -> str:
    explicit = os.environ.get("LIREATE_PUBLIC_SITE_URL", "").strip().rstrip("/")
    if explicit:
        return explicit + "/"
    host = os.environ.get("PUBLIC_SITE_HOST", "").strip()
    host = host.replace("https://", "").replace("http://", "").strip("/")
    if not host or host in ("example.invalid", "localhost"):
        return ""
    return "https://{0}/".format(host)

ASSETS = {
    "font": REPO / "template/css/lireate-home-font-v1.css",
    "home": REPO / "template/css/lireate-home-light-v4.css",
    "sidebar_v7": REPO / "template/css/lireate-sitewide-sidebar-v7.css",
    "menu01": REPO / "template/css/lireate-sidebar-menu-01.css",
    "home_js": REPO / "template/js/lireate-home-light-v4.js",
    "sidebar_js": REPO / "template/js/lireate-sitewide-sidebar-v7.js",
}

PREP_JS = r"""
() => {
  document.documentElement.classList.add('lireate-capture-prep');
  document.body.classList.add('lireate-capture-prep');
  document.body.classList.remove('motion-ready');
  document.querySelectorAll('.reveal').forEach((el) => el.classList.add('visible'));
  document.querySelectorAll('#lireate-home-light-v4 img[src]').forEach((img) => {
    try {
      const u = new URL(img.src, location.href);
      if (u.pathname.startsWith('/template/')) {
        img.src = u.pathname;
      }
    } catch (e) {}
    img.loading = 'eager';
    img.decoding = 'sync';
  });
  document.querySelectorAll('#lireate-home-light-v4 .portrait-fallback').forEach((el) => {
    const parent = el.parentElement;
    const photo = parent && parent.querySelector('img');
    if (photo && photo.naturalWidth > 0) {
      el.remove();
      photo.hidden = false;
      photo.style.display = '';
    }
  });
}
"""

FONT_CHECK_JS = r"""
async () => {
  if (document.fonts && document.fonts.ready) {
    await document.fonts.ready;
  }
  const h1 = document.querySelector('#lireate-home-light-v4 h1, #lireate-home-light-v4 .lh4-seo-h1');
  const p = document.querySelector('#lireate-home-light-v4 p.lead');
  const pick = (el) => {
    if (!el) return null;
    const cs = getComputedStyle(el);
    return {
      tag: el.tagName,
      fontFamily: cs.fontFamily,
      fontSize: cs.fontSize,
      textAlign: cs.textAlign,
    };
  };
  const families = [];
  document.querySelectorAll('link[rel="stylesheet"][href*="lireate-home-font"]').forEach((l) => {
    families.push(l.href);
  });
  return {
    h1: pick(h1),
    lead: pick(p),
    scopeEl: document.getElementById('lireate-home-light-v4'),
    body: getComputedStyle(document.getElementById('lireate-home-light-v4') || document.body).fontFamily,
    fontLinks: families,
    loaded: document.fonts ? document.fonts.size : null,
  };
}
"""

LAYOUT_CHECK_JS = r"""
() => {
  const bar = document.getElementById('leftSideBar');
  const h1 = document.querySelector('#lireate-home-light-v4 h1, #lireate-home-light-v4 .lh4-seo-h1');
  const heroBg = h1 ? getComputedStyle(h1.closest('.hero') || h1).backgroundColor : null;
  const rects = {
    sidebar: bar ? bar.getBoundingClientRect() : null,
    h1: h1 ? h1.getBoundingClientRect() : null,
    bodyMargin: getComputedStyle(document.body).marginLeft,
    bodyClass: document.body.className,
  };
  let overlap = false;
  if (bar && h1) {
    const a = bar.getBoundingClientRect();
    const b = h1.getBoundingClientRect();
    overlap = a.right > b.left + 4 && a.left < b.right && a.top < b.bottom && a.bottom > b.top;
  }
  return { overlap, heroBg, rects };
}
"""


def _fulfill_css(route, path: Path):
    body = path.read_text(encoding="utf-8")
    headers = {"cache-control": "no-store", "content-type": "text/css; charset=utf-8"}
    route.fulfill(status=200, headers=headers, body=body)


def _inject_head(page, ver: str):
    page.evaluate(
        """(ver) => {
        const head = document.head;
        const ensure = (href) => {
          if (document.querySelector('link[href*="' + href.split('?')[0].split('/').pop() + '"]')) return;
          const link = document.createElement('link');
          link.rel = 'stylesheet';
          link.href = href;
          head.appendChild(link);
        };
        ensure('/template/css/lireate-home-font-v1.css?v=' + ver);
        ensure('/template/css/lireate-sitewide-sidebar-v7.css?v=' + ver);
        ensure('/template/css/lireate-sidebar-menu-01.css?v=' + ver);
        document.querySelectorAll('link[href*="fonts.googleapis.com"]').forEach((el) => el.remove());
    }""",
        ver,
    )


def _live_origin_host() -> str:
    url = _live_home_url()
    if not url:
        return ""
    return urlparse(url).hostname or ""


def _fetch_live_path(path: str) -> tuple[bytes, str] | None:
    origin = _live_home_url().rstrip("/")
    if not origin or not path.startswith("/"):
        return None
    try:
        req = urllib.request.Request(
            origin + path,
            headers={"User-Agent": "lireate-home-warm-capture/1"},
        )
        with urllib.request.urlopen(req, timeout=45) as resp:
            body = resp.read()
        ctype = resp.headers.get("Content-Type") or mimetypes.guess_type(path)[0] or "application/octet-stream"
        return body, ctype.split(";")[0].strip()
    except Exception:
        return None


def _route_capture(route):
    host = urlparse(route.request.url).hostname or ""
    if host in ("127.0.0.1", "localhost"):
        path = urlparse(route.request.url).path
        if path.startswith("/template/images/") or path.startswith("/template/img/"):
            local = REPO / path.lstrip("/")
            if not local.is_file():
                fetched = _fetch_live_path(path)
                if fetched:
                    body, ctype = fetched
                    return route.fulfill(
                        status=200,
                        headers={"content-type": ctype, "cache-control": "no-store"},
                        body=body,
                    )
        return route.continue_()
    live_host = _live_origin_host()
    if live_host and host == live_host:
        return route.continue_()
    return route.abort()


def _inject_head_links(page, ver: str):
    for href in (
        f"/template/css/lireate-home-font-v1.css?v={ver}",
        f"/template/css/lireate-sitewide-sidebar-v7.css?v={ver}",
        f"/template/css/lireate-sidebar-menu-01.css?v={ver}",
        f"/template/css/lireate-home-light-v4.css?v={ver}",
    ):
        page.add_style_tag(url=f"http://127.0.0.1:{PORT}{href}")


def prep_page(page, ver: str):
    page.route("**/lireate-home-font-v1.css*", lambda r: _fulfill_css(r, ASSETS["font"]))
    page.route("**/lireate-home-light-v4.css*", lambda r: _fulfill_css(r, ASSETS["home"]))
    page.route("**/lireate-sitewide-sidebar-v7.css*", lambda r: _fulfill_css(r, ASSETS["sidebar_v7"]))
    page.route("**/lireate-sidebar-menu-01.css*", lambda r: _fulfill_css(r, ASSETS["menu01"]))
    page.route("**/lireate-home-light-v4.js*", lambda r: r.fulfill(
        status=200,
        headers={"content-type": "application/javascript; charset=utf-8", "cache-control": "no-store"},
        body=ASSETS["home_js"].read_text(encoding="utf-8"),
    ))
    page.route("**/lireate-sitewide-sidebar-v7.js*", lambda r: r.fulfill(
        status=200,
        headers={"content-type": "application/javascript; charset=utf-8", "cache-control": "no-store"},
        body=ASSETS["sidebar_js"].read_text(encoding="utf-8"),
    ))
    page.route("**/*", _route_capture)

    page.goto(FIXTURE_HOME, wait_until="domcontentloaded", timeout=120000)
    _inject_head_links(page, ver)
    page.add_script_tag(path=str(ASSETS["sidebar_js"]))
    page.add_script_tag(path=str(ASSETS["home_js"]))
    page.wait_for_timeout(1400)
    page.evaluate(
        """async () => {
        if (document.fonts && document.fonts.ready) await document.fonts.ready;
    }"""
    )
    page.evaluate(PREP_JS)
    page.wait_for_timeout(1200)
    page.evaluate("window.scrollTo(0, document.body.scrollHeight)")
    page.wait_for_timeout(400)
    page.evaluate("window.scrollTo(0, 0)")
    page.wait_for_timeout(300)


def capture_home(browser, report: dict):
    ver = HOME_CSS_VERSION
    for name, width, height in (("1440", 1440, 900), ("390", 390, 844)):
        page = browser.new_page(viewport={"width": width, "height": height})
        prep_page(page, ver)
        if name == "1440":
            report["fonts"] = page.evaluate(FONT_CHECK_JS)
            report["layout1440"] = page.evaluate(LAYOUT_CHECK_JS)
        page.evaluate("window.scrollTo(0, 0)")
        page.screenshot(path=str(OUT / f"home-warm3-top-{name}.png"), full_page=False)
        page.evaluate("window.scrollTo(0, document.body.scrollHeight)")
        page.wait_for_timeout(350)
        page.evaluate("window.scrollTo(0, 0)")
        page.wait_for_timeout(200)
        page.screenshot(path=str(OUT / f"home-warm3-full-{name}.png"), full_page=True)
        page.close()

    menu = browser.new_page(viewport={"width": 390, "height": 844})
    prep_page(menu, ver)
    top_btn = menu.locator("#topBar .topBarButton")
    if top_btn.count():
        top_btn.first.click()
    else:
        hb = menu.locator(".lh4-home-header-menu")
        if hb.count():
            hb.first.click()
    menu.wait_for_timeout(600)
    menu.screenshot(path=str(OUT / f"home-warm3-menu-open-390.png"), full_page=False)
    menu.close()


def capture_live(browser, report: dict):
    live_url = _live_home_url()
    if not live_url:
        report["liveSkip"] = "LIREATE_PUBLIC_SITE_URL or PUBLIC_SITE_HOST unset"
        return
    for name, width, height in (("1440", 1440, 900), ("390", 390, 844)):
        page = browser.new_page(viewport={"width": width, "height": height})
        try:
            page.goto(live_url, wait_until="domcontentloaded", timeout=90000)
            page.wait_for_timeout(2500)
            page.screenshot(path=str(OUT / f"live-home-top-{name}.png"), full_page=False)
        except Exception as exc:
            report["liveError"] = str(exc)
        finally:
            page.close()


def main():
    OUT.mkdir(parents=True, exist_ok=True)
    report = {"homeCssVersion": HOME_CSS_VERSION, "fixture": FIXTURE_HOME}
    server = subprocess.Popen(
        ["python3", "-m", "http.server", str(PORT), "--bind", "127.0.0.1"],
        cwd=str(REPO),
        stdout=subprocess.DEVNULL,
        stderr=subprocess.DEVNULL,
    )
    time.sleep(0.8)
    try:
        with sync_playwright() as p:
            browser = p.chromium.launch(args=["--no-sandbox"])
            capture_home(browser, report)
            capture_live(browser, report)
            browser.close()
    finally:
        server.kill()
    report_path = OUT / "home-warm3-capture-report.json"
    report_path.write_text(json.dumps(report, ensure_ascii=False, indent=2), encoding="utf-8")
    print("saved to", OUT)
    print("report", report_path)
    if report.get("layout1440", {}).get("overlap"):
        print("WARN: sidebar overlaps h1 at 1440", file=sys.stderr)
        sys.exit(1)
    fonts = report.get("fonts") or {}
    lead_ff = (fonts.get("lead") or {}).get("fontFamily", "")
    if "Manrope" not in lead_ff:
        print("WARN: hero lead font not Manrope:", lead_ff, file=sys.stderr)
        sys.exit(1)
    lead = fonts.get("lead") or {}
    if lead and lead.get("textAlign") == "justify":
        print("WARN: hero lead still justified", file=sys.stderr)
        sys.exit(1)
    if lead and "Georgia" in (lead.get("fontFamily") or ""):
        print("WARN: hero lead still Georgia", lead, file=sys.stderr)
        sys.exit(1)


if __name__ == "__main__":
    main()
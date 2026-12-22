#!/usr/bin/env python3
# pragma: allowlist secret
"""QA-скриншоты главной: live + инъекция Warm V1 (без POST на mail.php)."""

from __future__ import annotations

import json
import os
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

REPO = Path(__file__).resolve().parents[1]
OUT = Path("/opt/cursor/artifacts")
HOME_WARM_CSS_VERSION = "20261222-warmv1"

FONT_CSS = REPO / "template/css/lireate-home-font-v1.css"
WARM_CSS = REPO / "template/css/lireate-home-warm-v1.css"

SCROLL_PREP_JS = """
async () => {
  const wait = (ms) => new Promise((r) => setTimeout(r, ms));
  const step = 500;
  let y = 0;
  const max = Math.max(document.body.scrollHeight, document.documentElement.scrollHeight);
  while (y <= max) {
    window.scrollTo(0, y);
    await wait(380);
    y += step;
  }
  window.scrollTo(0, max);
  await wait(700);
  document.querySelectorAll('.reveal').forEach((el) => el.classList.add('visible'));
  document.querySelectorAll('[data-reveal]').forEach((el) => el.classList.add('visible'));
  document.querySelectorAll('img[loading="lazy"]').forEach((img) => {
    img.loading = 'eager';
    if (img.dataset.src) img.src = img.dataset.src;
  });
  await wait(600);
  window.dispatchEvent(new Event('scroll'));
  await wait(300);
}
"""


def _live_url() -> str:
    explicit = os.environ.get("LIREATE_PUBLIC_SITE_URL", "").strip().rstrip("/")
    if explicit:
        return explicit
    host = os.environ.get("PUBLIC_SITE_HOST", "").strip()
    host = host.replace("https://", "").replace("http://", "").strip("/")
    if host and host not in ("example.invalid", "localhost"):
        return "https://{0}".format(host)
    return ""


def _inject_overlay_css(page, origin: str):
    font = FONT_CSS.read_text(encoding="utf-8").replace(
        "url('/template/", "url('{0}/template/".format(origin)
    )
    warm = WARM_CSS.read_text(encoding="utf-8")
    page.add_style_tag(content=font + "\n" + warm)


FONT_AUDIT_JS = r"""
() => {
  const pick = (sel) => {
    const el = document.querySelector(sel);
    if (!el) return null;
    const cs = getComputedStyle(el);
    return { selector: sel, fontFamily: cs.fontFamily, fontWeight: cs.fontWeight };
  };
  return {
    h1: pick('#lireate-home-light-v4 .lh4-seo-h1'),
    h2: pick('#lireate-home-light-v4 .section-head h2'),
    h3: pick('#lireate-home-light-v4 .service-card h3'),
    p: pick('#lireate-home-light-v4 p.lead'),
    li: pick('#lireate-home-light-v4 .hero-bullets li'),
    button: pick('#lireate-home-light-v4 .btn.primary'),
    strong: pick('#lireate-home-light-v4 strong'),
    eyebrow: pick('#lireate-home-light-v4 .eyebrow'),
    expertRole: pick('#lireate-home-light-v4 .expert-info .role'),
  };
}
"""


def _block_forms(route):
    if route.request.method == "POST" and "mail.php" in route.request.url:
        return route.abort()
    return route.continue_()


def _prep_page(page):
    page.evaluate(SCROLL_PREP_JS)
    page.evaluate("window.scrollTo(0, 0)")
    page.wait_for_timeout(350)


def _viewport_slices(page, prefix: str, width: int, height: int, max_shots: int = 24):
    _prep_page(page)
    total = page.evaluate(
        "Math.max(document.body.scrollHeight, document.documentElement.scrollHeight)"
    )
    stride = max(340, int(height * 0.82))
    y = 0
    idx = 1
    while y < total and idx <= max_shots:
        page.evaluate("y => window.scrollTo(0, y)", y)
        page.wait_for_timeout(220)
        page.screenshot(path=str(OUT / f"{prefix}-{idx:02d}.png"), full_page=False)
        y += stride
        idx += 1


def _open_sidebar_menu(page):
    for sel in (
        "#lsv7-mobile-toggle",
        ".lsv7-mobile-toggle",
        "button.lh4-home-header-menu",
    ):
        loc = page.locator(sel)
        if loc.count() and loc.first.is_visible():
            loc.first.click()
            page.wait_for_timeout(650)
            if page.evaluate("document.body.classList.contains('lsv7-open')"):
                return True
    btn = page.get_by_role("button", name="☰ Меню")
    if btn.count():
        btn.first.click(force=True)
        page.wait_for_timeout(650)
    return page.evaluate("document.body.classList.contains('lsv7-open')")


def capture(browser, report: dict):
    live = _live_url()
    if not live:
        raise SystemExit("Set LIREATE_PUBLIC_SITE_URL or PUBLIC_SITE_HOST for capture")
    report["liveUrl"] = live + "/"
    report["warmVersion"] = HOME_WARM_CSS_VERSION

    for warm, live_tag, warm_tag in (
        (False, "live5", None),
        (True, None, "home-warm5"),
    ):
        for name, width, height in (("1440", 1440, 900), ("390", 390, 844)):
            page = browser.new_page(viewport={"width": width, "height": height})
            page.route("**/*", _block_forms)
            page.goto(live + "/", wait_until="domcontentloaded", timeout=120000)
            page.wait_for_timeout(2000)
            if warm:
                _inject_overlay_css(page, live)
                page.wait_for_timeout(900)
                if name == "1440":
                    report["fontsWarm"] = page.evaluate(FONT_AUDIT_JS)
            elif name == "1440":
                report["fontsLive"] = page.evaluate(FONT_AUDIT_JS)

            _prep_page(page)
            tag = warm_tag if warm else live_tag
            page.screenshot(path=str(OUT / f"{tag}-top-{name}.png"), full_page=False)
            _prep_page(page)
            page.screenshot(path=str(OUT / f"{tag}-full-{name}.png"), full_page=True)
            _viewport_slices(page, f"{tag}-{name}", width, height)
            page.close()

    menu = browser.new_page(viewport={"width": 390, "height": 844})
    menu.route("**/*", _block_forms)
    menu.goto(live + "/", wait_until="domcontentloaded", timeout=120000)
    menu.wait_for_timeout(2000)
    _inject_overlay_css(menu, live)
    menu.wait_for_timeout(900)
    opened = _open_sidebar_menu(menu)
    report["menuOpen"] = opened
    menu.screenshot(path=str(OUT / f"home-warm5-menu-open-390.png"), full_page=False)
    menu.close()


def main():
    OUT.mkdir(parents=True, exist_ok=True)
    report = {}
    with sync_playwright() as p:
        browser = p.chromium.launch(args=["--no-sandbox"])
        capture(browser, report)
        browser.close()
    report_path = OUT / "home-warm5-capture-report.json"
    report_path.write_text(json.dumps(report, ensure_ascii=False, indent=2), encoding="utf-8")
    print("saved to", OUT)
    print("report", report_path)
    fonts = report.get("fontsWarm") or {}
    for key in ("eyebrow", "expertRole", "p", "h1"):
        ff = (fonts.get(key) or {}).get("fontFamily", "")
        if ff and "Manrope" not in ff and "Inter Tight" not in ff:
            print("WARN: {0} font unexpected: {1}".format(key, ff), file=sys.stderr)
            sys.exit(1)
    if not report.get("menuOpen"):
        print("WARN: sidebar menu did not open for screenshot", file=sys.stderr)
        sys.exit(1)


if __name__ == "__main__":
    main()
#!/usr/bin/env python3
# pragma: allowlist secret
"""Screenshots главной: прод URL + инъекция Warm V1 (без отправки форм)."""

from __future__ import annotations

import json
import os
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

REPO = Path(__file__).resolve().parents[1]
OUT = Path("/opt/cursor/artifacts")
sys.path.insert(0, str(REPO / "scripts"))
from lireate_light_v4_asset_version import HOME_WARM_CSS_VERSION  # noqa: E402

FONT_CSS = REPO / "template/css/lireate-home-font-v1.css"
WARM_CSS = REPO / "template/css/lireate-home-warm-v1.css"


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
    h1: pick('#lireate-home .lireate-legacy-hero-title') || pick('#lireate-home-light-v4 h1'),
    h2: pick('#lireate-home-light-v4 .section-head h2'),
    h3: pick('#lireate-home-light-v4 .service-card h3'),
    p: pick('#lireate-home-light-v4 p.lead') || pick('#lireate-home .lireate-hero-v4__lead'),
    li: pick('#lireate-home-light-v4 .hero-bullets li') || pick('#lireate-home .lireate-hero-v4__facts li'),
    button: pick('#lireate-home .main-button') || pick('#lireate-home-light-v4 .btn.primary'),
    strong: pick('#lireate-home-light-v4 strong') || pick('#lireate-home strong'),
  };
}
"""


def _prep_images(page):
    page.evaluate(
        """async () => {
        window.scrollTo(0, document.body.scrollHeight);
        await new Promise((r) => setTimeout(r, 1200));
        document.querySelectorAll('img[loading="lazy"]').forEach((img) => {
          img.loading = 'eager';
        });
        window.scrollTo(0, 0);
        await new Promise((r) => setTimeout(r, 400));
    }"""
    )


def _block_forms(route):
    if route.request.method == "POST" and "mail.php" in route.request.url:
        return route.abort()
    return route.continue_()


def capture(browser, report: dict):
    live = _live_url()
    if not live:
        raise SystemExit("Set LIREATE_PUBLIC_SITE_URL or PUBLIC_SITE_HOST for capture")
    report["liveUrl"] = live + "/"
    report["warmVersion"] = HOME_WARM_CSS_VERSION

    for warm, prefix in ((False, "live4"), (True, "home-warm4")):
        for name, width, height in (("1440", 1440, 900), ("390", 390, 844)):
            page = browser.new_page(viewport={"width": width, "height": height})
            page.route("**/*", _block_forms)
            page.goto(live + "/", wait_until="domcontentloaded", timeout=120000)
            page.wait_for_timeout(2500)
            if warm:
                _inject_overlay_css(page, live)
                page.wait_for_timeout(900)
                if name == "1440":
                    report["fontsWarm"] = page.evaluate(FONT_AUDIT_JS)
            if not warm and name == "1440":
                report["fontsLive"] = page.evaluate(FONT_AUDIT_JS)
            _prep_images(page)
            page.screenshot(path=str(OUT / f"{prefix}-top-{name}.png"), full_page=False)
            _prep_images(page)
            page.screenshot(path=str(OUT / f"{prefix}-full-{name}.png"), full_page=True)
            page.close()

    menu = browser.new_page(viewport={"width": 390, "height": 844})
    menu.route("**/*", _block_forms)
    menu.goto(live + "/", wait_until="domcontentloaded", timeout=120000)
    menu.wait_for_timeout(2000)
    _inject_overlay_css(menu, live)
    menu.wait_for_timeout(700)
    btn = menu.locator("#topBar .topBarButton")
    if btn.count():
        btn.first.click()
        menu.wait_for_timeout(500)
    menu.screenshot(path=str(OUT / f"home-warm4-menu-open-390.png"), full_page=False)
    menu.close()


def main():
    OUT.mkdir(parents=True, exist_ok=True)
    report = {}
    with sync_playwright() as p:
        browser = p.chromium.launch(args=["--no-sandbox"])
        capture(browser, report)
        browser.close()
    report_path = OUT / "home-warm4-capture-report.json"
    report_path.write_text(json.dumps(report, ensure_ascii=False, indent=2), encoding="utf-8")
    print("saved to", OUT)
    print("report", report_path)
    fonts = report.get("fontsWarm") or {}
    for key in ("h1", "h2", "p", "button", "strong"):
        ff = (fonts.get(key) or {}).get("fontFamily", "")
        if ff and "Manrope" not in ff and "Inter Tight" not in ff:
            print("WARN: {0} font unexpected: {1}".format(key, ff), file=sys.stderr)
            sys.exit(1)
    p_ff = (fonts.get("p") or {}).get("fontFamily", "")
    if p_ff and "Manrope" not in p_ff:
        print("WARN: body p not Manrope:", p_ff, file=sys.stderr)
        sys.exit(1)


if __name__ == "__main__":
    main()
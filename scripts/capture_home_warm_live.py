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
HOME_WARM_CSS_VERSION = "20261222-warmv2"
STICKY_TOLERANCE_PX = 3.0
STICKY_SCROLL_Y = (0, 900, 3000, 6000)
VIEWPORT_WIDTHS_NO_HSCROLL = (360, 390, 768, 1024, 1440)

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

STICKY_MEASURE_JS = """
async ([scrollY, selector]) => {
  window.scrollTo(0, scrollY);
  await new Promise((r) => requestAnimationFrame(() => requestAnimationFrame(r)));
  const el = document.querySelector(selector);
  if (!el) {
    return { scrollY: window.scrollY, missing: selector };
  }
  const r = el.getBoundingClientRect();
  const cs = getComputedStyle(el);
  const b = getComputedStyle(document.body);
  return {
    scrollY: window.scrollY,
    top: Math.round(r.top * 1000) / 1000,
    position: cs.position,
    bodyOverflowX: b.overflowX,
    bodyOverflowY: b.overflowY,
  };
}
"""

HSCROLL_CHECK_JS = """
() => {
  const sw = Math.max(
    document.documentElement.scrollWidth,
    document.body.scrollWidth
  );
  const cw = document.documentElement.clientWidth;
  return { scrollWidth: sw, clientWidth: cw, ok: sw <= cw + 1 };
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


def _new_home_page(browser, live: str, width: int, height: int, warm: bool):
    page = browser.new_page(viewport={"width": width, "height": height})
    page.route("**/*", _block_forms)
    page.goto(live + "/", wait_until="domcontentloaded", timeout=120000)
    page.wait_for_timeout(2000)
    if warm:
        _inject_overlay_css(page, live)
        page.wait_for_timeout(900)
    return page


def _measure_sticky(page, scroll_y: int, selector: str) -> dict:
    return page.evaluate(STICKY_MEASURE_JS, [scroll_y, selector])


def _sticky_suite(browser, live: str, sticky_report: dict) -> list[str]:
    errors = []
    suites = (
        ("lh4Subnav", 1440, 900, "#lh4Subnav"),
        ("ln3AnchorBar", 390, 844, "#ln3AnchorBar"),
    )
    measurements = sticky_report.setdefault("measurements", {})

    for key, width, height, selector in suites:
        live_by_y = {}
        warm_by_y = {}
        for warm_flag, bucket in ((False, live_by_y), (True, warm_by_y)):
            page = _new_home_page(browser, live, width, height, warm=warm_flag)
            for sy in STICKY_SCROLL_Y:
                m = _measure_sticky(page, sy, selector)
                bucket[str(sy)] = m
                if m.get("missing"):
                    errors.append("{0} @ {1}px warm={2} missing {3}".format(
                        key, width, warm_flag, selector
                    ))
            page.close()

        row = {}
        for sy in STICKY_SCROLL_Y:
            sk = str(sy)
            lv = live_by_y[sk]
            wm = warm_by_y[sk]
            delta = None
            if "top" in lv and "top" in wm:
                delta = abs(lv["top"] - wm["top"])
            row[sk] = {"live": lv, "warm": wm, "deltaTop": delta}
            if delta is not None and delta > STICKY_TOLERANCE_PX:
                errors.append(
                    "sticky mismatch {0} scrollY={1}: live.top={2} warm.top={3} delta={4}".format(
                        key, sy, lv["top"], wm["top"], delta
                    )
                )
            if sy == 900 and "top" in wm and wm["top"] < -50:
                errors.append(
                    "warm sticky broken {0} scrollY=900 top={1}".format(key, wm["top"])
                )
        measurements[key] = row

    sticky_report["tolerancePx"] = STICKY_TOLERANCE_PX
    sticky_report["scrollY"] = list(STICKY_SCROLL_Y)
    sticky_report["pass"] = len(errors) == 0
    sticky_report["errors"] = errors
    return errors


def _horizontal_overflow_suite(browser, live: str, sticky_report: dict) -> list[str]:
    errors = []
    hscroll = {}
    page = _new_home_page(browser, live, 1440, 900, warm=True)
    for w in VIEWPORT_WIDTHS_NO_HSCROLL:
        page.set_viewport_size({"width": w, "height": 844 if w < 768 else 900})
        page.wait_for_timeout(400)
        check = page.evaluate(HSCROLL_CHECK_JS)
        hscroll[str(w)] = check
        if not check.get("ok"):
            errors.append(
                "horizontal overflow @ {0}px: scrollWidth={1} clientWidth={2}".format(
                    w, check.get("scrollWidth"), check.get("clientWidth")
                )
            )
    page.close()
    sticky_report["horizontalOverflow"] = hscroll
    return errors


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


def capture_warm6(browser, report: dict):
    live = _live_url()
    if not live:
        raise SystemExit("Set LIREATE_PUBLIC_SITE_URL or PUBLIC_SITE_HOST for capture")
    report["liveUrl"] = live + "/"
    report["warmVersion"] = HOME_WARM_CSS_VERSION

    sticky_report = {
        "liveUrl": live + "/",
        "warmVersion": HOME_WARM_CSS_VERSION,
    }
    all_errors = []
    all_errors.extend(_sticky_suite(browser, live, sticky_report))
    all_errors.extend(_horizontal_overflow_suite(browser, live, sticky_report))

    sticky_path = OUT / "home-warm6-sticky.json"
    sticky_path.write_text(
        json.dumps(sticky_report, ensure_ascii=False, indent=2), encoding="utf-8"
    )
    report["sticky"] = sticky_report
    report["stickyPath"] = str(sticky_path)

    for name, width, height in (("1440", 1440, 900), ("390", 390, 844)):
        page_live = _new_home_page(browser, live, width, height, warm=False)
        page_warm = _new_home_page(browser, live, width, height, warm=True)
        if name == "1440":
            report["fontsLive"] = page_live.evaluate(FONT_AUDIT_JS)
            report["fontsWarm"] = page_warm.evaluate(FONT_AUDIT_JS)

        _prep_page(page_warm)
        page_warm.screenshot(path=str(OUT / f"home-warm6-top-{name}.png"), full_page=False)

        page_warm.evaluate("window.scrollTo(0, 0)")
        page_warm.wait_for_timeout(200)
        page_warm.evaluate("window.scrollTo(0, 900)")
        page_warm.wait_for_timeout(450)
        page_warm.screenshot(
            path=str(OUT / f"home-warm6-scroll900-{name}.png"), full_page=False
        )

        _prep_page(page_warm)
        page_warm.screenshot(path=str(OUT / f"home-warm6-full-{name}.png"), full_page=True)

        page_live.close()
        page_warm.close()

    menu = _new_home_page(browser, live, 390, 844, warm=True)
    opened = _open_sidebar_menu(menu)
    report["menuOpen"] = opened
    menu.screenshot(path=str(OUT / f"home-warm6-menu-open-390.png"), full_page=False)
    menu.close()

    if all_errors:
        report["stickyErrors"] = all_errors
    report["stickyPass"] = len(all_errors) == 0
    return all_errors


def main():
    OUT.mkdir(parents=True, exist_ok=True)
    report = {}
    with sync_playwright() as p:
        browser = p.chromium.launch(args=["--no-sandbox"])
        errors = capture_warm6(browser, report)
        browser.close()

    report_path = OUT / "home-warm6-capture-report.json"
    report_path.write_text(json.dumps(report, ensure_ascii=False, indent=2), encoding="utf-8")
    print("saved to", OUT)
    print("report", report_path)
    print("sticky", OUT / "home-warm6-sticky.json")

    fonts = report.get("fontsWarm") or {}
    for key in ("eyebrow", "expertRole", "p", "h1"):
        ff = (fonts.get(key) or {}).get("fontFamily", "")
        if ff and "Manrope" not in ff and "Inter Tight" not in ff:
            print("WARN: {0} font unexpected: {1}".format(key, ff), file=sys.stderr)
            sys.exit(1)
    if not report.get("menuOpen"):
        print("WARN: sidebar menu did not open for screenshot", file=sys.stderr)
        sys.exit(1)
    if errors:
        print("FAIL sticky/overflow:", file=sys.stderr)
        for e in errors:
            print(" ", e, file=sys.stderr)
        sys.exit(1)


if __name__ == "__main__":
    main()
#!/usr/bin/env python3
"""Скриншоты первого экрана главной: live «до» и preview «после» + клик по CTA (без submit)."""

import json
import os
import subprocess
import sys
import time
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
OUT = Path(os.environ.get("LIREATE_HERO_SHOT_OUT", "/opt/cursor/artifacts/home-hero-tm-bounce"))
ROUTER = ROOT / "pages/home/_preview/router.php"
PORT = int(os.environ.get("LIREATE_HERO_SHOT_PORT", "19092"))
LIVE = os.environ.get("LIREATE_PUBLIC_SITE_URL", "").strip().rstrip("/")
if not LIVE:
    raise SystemExit("Set LIREATE_PUBLIC_SITE_URL for live before screenshots")
VIEWPORTS = (("1440", 1440, 900), ("390", 390, 844))


def start_php_server():
    env = os.environ.copy()
    for key in ("LIREATE_PUBLIC_SITE_URL", "LIREATE_PUBLIC_SITE_HOST"):
        env.pop(key, None)
    proc = subprocess.Popen(
        ["php", "-S", "127.0.0.1:{0}".format(PORT), str(ROUTER)],
        cwd=str(ROOT),
        env=env,
        stdout=subprocess.DEVNULL,
        stderr=subprocess.DEVNULL,
    )
    time.sleep(0.6)
    return proc


def shot_viewport(page, url, path, w, h):
    page.set_viewport_size({"width": w, "height": h})
    page.goto(url, wait_until="networkidle", timeout=120000)
    page.evaluate(
        """() => {
        document.querySelectorAll('.reveal').forEach(el => el.classList.add('visible'));
        window.scrollTo(0, 0);
    }"""
    )
    page.screenshot(path=str(path), full_page=False)


def main():
    OUT.mkdir(parents=True, exist_ok=True)
    try:
        from playwright.sync_api import sync_playwright
    except ImportError:
        print("BLOCKER: playwright missing")
        return 2

    report = {"live": LIVE, "preview": "http://127.0.0.1:{0}/".format(PORT), "modal_click": {}}
    proc = start_php_server()
    try:
        with sync_playwright() as p:
            browser = p.chromium.launch()
            page = browser.new_page()
            for suffix, w, h in VIEWPORTS:
                before = OUT / "before-first-screen-{0}.png".format(suffix)
                shot_viewport(page, LIVE + "/", before, w, h)
                print("wrote", before)
            preview_url = "http://127.0.0.1:{0}/".format(PORT)
            for suffix, w, h in VIEWPORTS:
                after = OUT / "after-first-screen-{0}.png".format(suffix)
                shot_viewport(page, preview_url, after, w, h)
                print("wrote", after)
            page.set_viewport_size({"width": 1440, "height": 900})
            page.goto(preview_url, wait_until="networkidle", timeout=120000)
            cta = page.locator(".lh4-hero-lead-cta").first
            cta.wait_for(state="visible", timeout=15000)
            cta.click()
            page.wait_for_timeout(400)
            modal = page.locator("#modal-mail-qa")
            report["modal_click"] = {
                "visible": modal.is_visible(),
                "has_in": modal.evaluate("el => el.classList.contains('in')"),
                "tomail": page.locator(".js-ap-tomail").input_value(),
            }
            browser.close()
    finally:
        proc.terminate()
        proc.wait(timeout=5)

    out_json = OUT / "capture-report.json"
    out_json.write_text(json.dumps(report, ensure_ascii=False, indent=2), encoding="utf-8")
    ok = report["modal_click"].get("visible") and report["modal_click"].get("has_in")
    print(json.dumps(report, ensure_ascii=False, indent=2))
    return 0 if ok else 1


if __name__ == "__main__":
    sys.exit(main())
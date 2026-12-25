#!/usr/bin/env python3
"""Screenshots /avtorskie_prava/ before & after milk (local PHP preview of branch)."""
from __future__ import annotations

import json
import os
import pathlib
import signal
import subprocess
import tempfile
import time

from playwright.sync_api import sync_playwright

REPO = pathlib.Path(__file__).resolve().parents[1]
OUT = pathlib.Path("/opt/cursor/artifacts/avtorskie-milk-v1")
PORT = int(os.environ.get("LIREATE_AV_PREVIEW_PORT", "9882"))


def _tree(web_base: pathlib.Path):
    web_base.mkdir(parents=True, exist_ok=True)
    link = web_base / "avtorskie_prava"
    if link.is_symlink() or link.exists():
        link.unlink()
    link.symlink_to(REPO / "pages/services/avtorskie-prava-design", target_is_directory=True)
    for name in ("template", "_shared"):
        dst = web_base / name
        if dst.is_symlink() or dst.exists():
            dst.unlink()
        dst.symlink_to(
            REPO / name if name == "template" else REPO / "pages/services/_shared",
            target_is_directory=True,
        )


def run():
    OUT.mkdir(parents=True, exist_ok=True)
    web_base = pathlib.Path(tempfile.mkdtemp(prefix="lireate-capture-av-"))
    _tree(web_base)
    base = "http://127.0.0.1:{0}/avtorskie_prava/".format(PORT)
    proc = subprocess.Popen(
        ["php", "-S", "127.0.0.1:{0}".format(PORT), "-t", str(web_base)],
        cwd=str(REPO),
        stdout=subprocess.DEVNULL,
        stderr=subprocess.DEVNULL,
    )
    time.sleep(0.8)
    report = {"files": [], "url": base}
    strip_js = """() => {
      document.querySelectorAll('link[href*="milk-avtorskie"], link[href*="home-font-v1"]').forEach(el => el.remove());
      document.body.classList.remove('lireate-avtorskie-milk-v1');
    }"""

    try:
        with sync_playwright() as p:
            browser = p.chromium.launch(args=["--no-sandbox"])
            for phase in ("before", "after"):
                for vp_name, width in (("1440", 1440), ("390", 390)):
                    height = 900 if width > 400 else 844
                    page = browser.new_page(viewport={"width": width, "height": height})
                    page.goto(base, wait_until="domcontentloaded", timeout=90000)
                    page.wait_for_timeout(2000)
                    if phase == "before":
                        page.evaluate(strip_js)
                        page.wait_for_timeout(400)
                    for tag, full in (
                        ("top", False),
                        ("full", True),
                    ):
                        fname = "avtorskie-prava-{0}-{1}-{2}.png".format(phase, tag, vp_name)
                        path = OUT / fname
                        page.screenshot(path=str(path), full_page=full)
                        report["files"].append(str(path))
                    page.close()
            browser.close()
    finally:
        if proc.poll() is None:
            proc.send_signal(signal.SIGTERM)
            proc.wait(timeout=5)

    (OUT / "report.json").write_text(
        json.dumps(report, ensure_ascii=False, indent=2), encoding="utf-8"
    )
    print(json.dumps(report, ensure_ascii=False, indent=2))


if __name__ == "__main__":
    run()
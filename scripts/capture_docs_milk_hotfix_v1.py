#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""Screenshots: local PHP preview (branch assets), /docs + /avtorskie_prava/."""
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
OUT = pathlib.Path("/opt/cursor/artifacts/docs-milk-hotfix-v1")
DOCS_PREVIEW = "/pages/docs/_preview/index.php"
PORT = int(os.environ.get("LIREATE_DOCS_PREVIEW_PORT", "9878"))


def _start_server(web_base: pathlib.Path, port: int):
    return subprocess.Popen(
        ["php", "-S", "127.0.0.1:{0}".format(port), "-t", str(web_base)],
        cwd=str(REPO),
        stdout=subprocess.DEVNULL,
        stderr=subprocess.DEVNULL,
    )


def _setup_avtorskie_tree(web_base: pathlib.Path):
    web_base.mkdir(parents=True, exist_ok=True)
    slug = "avtorskie-prava-design"
    path = "avtorskie_prava"
    target = REPO / "pages/services" / slug
    link = web_base / path
    if link.is_symlink() or link.exists():
        link.unlink()
    link.symlink_to(target, target_is_directory=True)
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
    preview_base = pathlib.Path(tempfile.mkdtemp(prefix="lireate-avtorskie-preview-"))
    _setup_avtorskie_tree(preview_base)
    base_docs = "http://127.0.0.1:{0}".format(PORT)
    base_av = "http://127.0.0.1:{0}".format(PORT + 1)
    docs_proc = _start_server(REPO, PORT)
    av_proc = _start_server(preview_base, PORT + 1)
    time.sleep(0.8)
    report = {"files": [], "base_docs": base_docs, "base_av": base_av}

    try:
        with sync_playwright() as p:
            browser = p.chromium.launch(args=["--no-sandbox"])
            for vp_name, width in (("1440", 1440), ("390", 390)):
                height = 900 if width > 400 else 844
                page = browser.new_page(viewport={"width": width, "height": height})
                page.goto(base_docs + DOCS_PREVIEW, wait_until="domcontentloaded", timeout=90000)
                page.wait_for_timeout(1500)
                fname = "docs-after-{0}.png".format(vp_name)
                path = OUT / fname
                page.screenshot(path=str(path), full_page=False)
                report["files"].append(str(path))
                page.close()

            for vp_name, width in (("1440", 1440), ("390", 390)):
                height = 900 if width > 400 else 844
                page = browser.new_page(viewport={"width": width, "height": height})
                page.goto(base_docs + DOCS_PREVIEW, wait_until="domcontentloaded", timeout=90000)
                page.wait_for_timeout(800)
                page.evaluate(
                    """() => {
                  document.querySelectorAll('link[href*="site-warm-v1"], link[href*="bg-unify"]').forEach(el => el.remove());
                  document.body.classList.remove('lireate-site-warm-v1');
                }"""
                )
                page.wait_for_timeout(400)
                fname = "docs-before-{0}.png".format(vp_name)
                path = OUT / fname
                page.screenshot(path=str(path), full_page=False)
                report["files"].append(str(path))
                page.close()

            for vp_name, width in (("1440", 1440), ("390", 390)):
                height = 900 if width > 400 else 844
                page = browser.new_page(viewport={"width": width, "height": height})
                page.goto(base_av + "/avtorskie_prava/", wait_until="domcontentloaded", timeout=90000)
                page.wait_for_timeout(2500)
                fname = "avtorskie-prava-after-{0}.png".format(vp_name)
                path = OUT / fname
                page.screenshot(path=str(path), full_page=False)
                report["files"].append(str(path))
                page.close()
            browser.close()
    finally:
        for proc in (docs_proc, av_proc):
            if proc.poll() is None:
                proc.send_signal(signal.SIGTERM)
                try:
                    proc.wait(timeout=5)
                except subprocess.TimeoutExpired:
                    proc.kill()

    (OUT / "report.json").write_text(
        json.dumps(report, ensure_ascii=False, indent=2), encoding="utf-8"
    )
    print(json.dumps(report, ensure_ascii=False, indent=2))


if __name__ == "__main__":
    run()
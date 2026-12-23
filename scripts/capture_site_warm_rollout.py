#!/usr/bin/env python3
# pragma: allowlist secret
"""Before/after screenshots: live vs +injected site-warm CSS (no POST mail.php)."""

from __future__ import annotations

import json
import os
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

REPO = Path(__file__).resolve().parents[1]
DEFAULT_OUT = "/opt/cursor/artifacts/site-warm-rollout"
OUT = Path(os.environ.get("LIREATE_CAPTURE_OUT", DEFAULT_OUT))
FONT_CSS = REPO / "template/css/lireate-home-font-v1.css"
SITE_WARM = REPO / "template/css/lireate-site-warm-v1.css"

# (file_tag, url_path) — file_tag used in PNG names: {tag}-before-1440.png
PAGES = (
    ("team", "/team/"),
    ("contacts", "/contacts/"),
    ("o_kompanii", "/o_kompanii/"),
    ("news", "/news/"),
    ("blog-article", "/patentnaya_ekspertiza_v_sude_voprosy_i_materialy/"),
    ("registraciya-tovarnogo-znaka", "/registraciya_tovarnogo_znaka/"),
    ("registraciya-programm-evm", "/registraciya_programm_evm/"),
    ("vozrazhenie-protiv-registracii", "/vozrazhenie_protiv_registracii_tovarnogo_znaka/"),
    ("nsp-zapatentovat-nazvanie", "/zapatentovat_nazvanie/"),
    ("avtorskie-prava", "/avtorskie_prava/"),
)

# «После» без инъекции: на проде warm не применяется (исключения в PHP).
SKIP_WARM_INJECT_TAGS = frozenset(("nsp-zapatentovat-nazvanie", "avtorskie-prava"))


def _live_url() -> str:
    explicit = os.environ.get("LIREATE_PUBLIC_SITE_URL", "").strip().rstrip("/")
    if explicit:
        return explicit
    return ""


def _block_forms(route):
    if route.request.method == "POST" and "mail.php" in route.request.url:
        return route.abort()
    return route.continue_()


def _inject(page, origin: str):
    font = FONT_CSS.read_text(encoding="utf-8").replace(
        "url('/template/", "url('{0}/template/".format(origin)
    )
    warm = SITE_WARM.read_text(encoding="utf-8")
    page.add_style_tag(content=font + "\n" + warm)
    page.evaluate(
        "document.body && document.body.classList.add('lireate-site-warm-v1','lireate-theme-light-v4')"
    )


HSCROLL_JS = """
() => {
  const sw = Math.max(document.documentElement.scrollWidth, document.body.scrollWidth);
  const cw = document.documentElement.clientWidth;
  return { scrollWidth: sw, clientWidth: cw, ok: sw <= cw + 1 };
}
"""


def capture(browser, report: dict):
    live = _live_url()
    if not live:
        raise SystemExit("Set LIREATE_PUBLIC_SITE_URL for capture")
    report["liveUrl"] = live
    report["outputDir"] = str(OUT)
    report["method"] = (
        "Playwright on live URL; «before» = current production HTML; "
        "«after» = same page + injected lireate-home-font-v1.css and "
        "lireate-site-warm-v1.css + body.lireate-site-warm-v1 (excluded URLs: no inject on «after»)."
    )
    report["files"] = []
    hscroll = {}

    for tag, path in PAGES:
        report.setdefault("paths", []).append({"tag": tag, "path": path})
        for phase, warm in (("before", False), ("after", True)):
            inject = warm and tag not in SKIP_WARM_INJECT_TAGS
            for vp_name, width in (("1440", 1440), ("390", 390)):
                height = 900 if width > 400 else 844
                page = browser.new_page(viewport={"width": width, "height": height})
                page.route("**/*", _block_forms)
                page.goto(live + path, wait_until="domcontentloaded", timeout=120000)
                page.wait_for_timeout(2200)
                page.evaluate("window.scrollTo(0, 0)")
                page.wait_for_timeout(400)
                if inject:
                    _inject(page, live)
                    page.wait_for_timeout(700)
                fname = "{0}-{1}-{2}.png".format(tag, phase, vp_name)
                fpath = OUT / fname
                page.screenshot(path=str(fpath), full_page=False)
                report["files"].append(str(fpath))
                if inject and vp_name == "390" and tag == "team":
                    hscroll["team390"] = page.evaluate(HSCROLL_JS)
                page.close()

    report["horizontalOverflowTeam390"] = hscroll.get("team390")
    if hscroll.get("team390") and not hscroll["team390"].get("ok"):
        report["errors"] = ["horizontal overflow on /team/ @390 after warm inject"]


def main():
    OUT.mkdir(parents=True, exist_ok=True)
    report = {}
    with sync_playwright() as p:
        browser = p.chromium.launch(args=["--no-sandbox"])
        capture(browser, report)
        browser.close()
    out = OUT / "capture-manifest.json"
    out.write_text(json.dumps(report, ensure_ascii=False, indent=2), encoding="utf-8")
    print("saved", OUT)
    print("manifest", out)
    print("count", len(report.get("files", [])))
    if report.get("errors"):
        for e in report["errors"]:
            print("FAIL", e, file=sys.stderr)
        sys.exit(1)


if __name__ == "__main__":
    main()
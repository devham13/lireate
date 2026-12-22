#!/usr/bin/env python3
# pragma: allowlist secret
"""Browser QA for built new-service pages (overflow, contrast, links, h1, images).

Usage:
  php -S 127.0.0.1:8780 pages/new-service-pages/dev-router.php &
  python3 scripts/lireate_new_services_browser_qa.py --base http://127.0.0.1:8780
  python3 scripts/lireate_new_services_browser_qa.py --base http://127.0.0.1:8780 --slug a,b
"""
from __future__ import annotations

import argparse
import json
import math
import re
import subprocess
import sys
import time
from pathlib import Path

SCRIPTS = Path(__file__).resolve().parent
REPO = SCRIPTS.parent
BUILT = REPO / "pages" / "new-service-pages" / "built"
CATALOG = "uslugi_po_tovarnym_znakam"

VIEWPORTS = (
    (320, 700),
    (390, 844),
    (1024, 800),
    (1440, 900),
)

SELECTORS = "h1, h2, h3, h4, p, li, button, a.sk-btn, .sk-detail-h3"

JS_CHECKS = r"""
(SELECTORS) => {
  const vw = window.innerWidth;
  const tol = 2;
  const overflow = [];
  document.querySelectorAll(SELECTORS).forEach((el) => {
    if (!el.offsetParent && el.getAttribute('aria-hidden') === 'true') return;
    const st = getComputedStyle(el);
    if (st.visibility === 'hidden' || st.display === 'none') return;
    const r = el.getBoundingClientRect();
    if (r.width < 2 || r.height < 2) return;
  if (el.closest('.sk-detail-table-wrap')) return;
    if (r.right > vw + tol) {
      overflow.push({
        tag: el.tagName.toLowerCase(),
        right: Math.round(r.right),
        vw,
        cls: (el.className || '').slice(0, 80),
        text: (el.innerText || '').slice(0, 60),
      });
    }
  });

  const tables = [];
  document.querySelectorAll('.sk-detail-table-wrap').forEach((wrap) => {
    const wr = wrap.getBoundingClientRect();
    if (wr.right > vw + tol) {
      tables.push({ issue: 'wrap_overflow', right: Math.round(wr.right), vw });
    }
  });

  const blueLinks = [];
  document.querySelectorAll('a').forEach((a) => {
    const c = getComputedStyle(a).color;
    const m = c.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)/);
    if (m && m[1] === '0' && m[2] === '0' && m[3] === '238') {
      blueLinks.push((a.innerText || '').slice(0, 40));
    }
  });

  const h1Issues = [];
  const h1 = document.querySelector('.sk-hero-copy h1');
  if (h1) {
    const full = h1.textContent.replace(/\s+/g, ' ').trim();
    const words = full.split(' ').filter(Boolean);
    const walk = document.createTreeWalker(h1, NodeFilter.SHOW_TEXT);
    let n;
    while ((n = walk.nextNode())) {
      const raw = n.textContent || '';
      if (!raw.trim() || /\s/.test(raw)) continue;
      const piece = raw.trim();
      if (!words.includes(piece)) {
        if (piece.length <= 3) h1Issues.push({ orphan: piece, full });
        else h1Issues.push({ split: piece, full });
      }
    }
  }

  const broken = [];
  document.querySelectorAll('img').forEach((img) => {
    const src = img.getAttribute('src') || '';
    if (!img.complete || img.naturalWidth > 0) return;
    const r = img.getBoundingClientRect();
    if (r.bottom < 0 || r.top > window.innerHeight * 1.2) return;
    broken.push(src);
  });

  return { overflow, tables, blueLinks, h1Issues, broken };
}
"""

JS_CONTRAST = r"""
() => {
  function lum(rgb) {
    const a = rgb.map((v) => {
      v /= 255;
      return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
    });
    return 0.2126 * a[0] + 0.7152 * a[1] + 0.0722 * a[2];
  }
  function parse(c) {
    const m = c.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)/);
    if (!m) return null;
    return [+m[1], +m[2], +m[3]];
  }
  function ratio(fg, bg) {
    const l1 = lum(fg) + 0.05;
    const l2 = lum(bg) + 0.05;
    return l1 > l2 ? l1 / l2 : l2 / l1;
  }
  function bgOf(el) {
    let n = el;
    while (n && n !== document.body) {
      const b = parse(getComputedStyle(n).backgroundColor);
      if (b && !(b[0] === 255 && b[1] === 255 && b[2] === 255)) return b;
      n = n.parentElement;
    }
    return [255, 255, 255];
  }
  const bad = [];
  const scope = '.sk-intro, .sk-detail, .sk-services, .sk-faq, .sk-contact';
  document.querySelectorAll(scope + ' h1,' + scope + ' h2,' + scope + ' h3,' + scope + ' p,' + scope + ' li,' + scope + ' a:not(.sk-btn),' + scope + ' .sk-svc-card').forEach((el) => {
    const st = getComputedStyle(el);
    if (st.display === 'none' || st.visibility === 'hidden') return;
    if (el.closest('.sk-hero--slopek')) return;
    if (el.classList.contains('sk-h2-accent') || el.classList.contains('sk-label')) return;
    if (el.tagName === 'A' && !(el.innerText || '').trim() && !el.getAttribute('aria-label')) return;
    if ((el.innerText || '').trim() === '' && el.tagName !== 'IMG') return;
    if (st.webkitBackgroundClip === 'text' || st.backgroundClip === 'text') return;
    const fg = parse(st.color);
    if (!fg) return;
    if (fg[0] === 0 && fg[1] === 0 && fg[2] === 0 && st.color.indexOf('0)') >= 0) return;
    if (!fg) return;
    const bg = bgOf(el);
    const r = ratio(fg, bg);
    const large = parseFloat(st.fontSize) >= 18 || st.fontWeight >= 600;
    const need = large ? 3.0 : 4.5;
    if (r < need - 0.05) {
      bad.push({ tag: el.tagName, ratio: Math.round(r * 100) / 100, need, sample: (el.innerText || '').slice(0, 40) });
    }
  });
  return bad;
}
"""

def built_slugs(extra_catalog: bool = True) -> list[str]:
    slugs = sorted(
        p.name
        for p in BUILT.iterdir()
        if p.is_dir() and p.name != "_lireate_nsp_shared" and (p / "index.php").is_file()
    )
    if extra_catalog and CATALOG not in slugs and (BUILT / CATALOG).is_dir():
        slugs.append(CATALOG)
    return slugs


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("--base", default="http://127.0.0.1:8780")
    parser.add_argument("--slug", default="", help="comma-separated slugs")
    parser.add_argument("--start-server", action="store_true")
    parser.add_argument("--port", type=int, default=8782)
    args = parser.parse_args()

    try:
        from playwright.sync_api import sync_playwright
    except ImportError:
        print("FAIL: pip install playwright && python3 -m playwright install chromium")
        return 2

    slugs = [s.strip() for s in args.slug.split(",") if s.strip()] if args.slug else built_slugs()
    server = None
    base = args.base
    if args.start_server:
        port = args.port
        base = f"http://127.0.0.1:{port}"
        server = subprocess.Popen(
            ["php", "-S", f"127.0.0.1:{port}", "pages/new-service-pages/dev-router.php"],
            cwd=REPO,
            stdout=subprocess.DEVNULL,
            stderr=subprocess.DEVNULL,
        )
        time.sleep(1.2)

    failures: list[str] = []
    try:
        with sync_playwright() as pw:
            browser = pw.chromium.launch()
            for slug in slugs:
                path = slug if slug.endswith("/") else slug + "/"
                url = base.rstrip("/") + "/" + path.lstrip("/")
                for w, h in VIEWPORTS:
                    page = browser.new_page(viewport={"width": w, "height": h})
                    page.goto(url, wait_until="networkidle", timeout=120000)
                    page.wait_for_timeout(500)
                    page.evaluate(
                        """async () => {
                      const delay = (ms) => new Promise((r) => setTimeout(r, ms));
                      const h = document.body.scrollHeight;
                      for (let y = 0; y < h; y += 400) {
                        window.scrollTo(0, y);
                        await delay(60);
                      }
                      window.scrollTo(0, 0);
                      await delay(200);
                    }"""
                    )
                    data = page.evaluate(JS_CHECKS, SELECTORS)
                    contrast = page.evaluate(JS_CONTRAST)
                    prefix = f"{slug}@{w}x{h}"
                    if data["overflow"]:
                        failures.append(f"{prefix}: overflow " + json.dumps(data["overflow"][:5], ensure_ascii=False))
                    if data["tables"]:
                        failures.append(f"{prefix}: table " + json.dumps(data["tables"], ensure_ascii=False))
                    if data["blueLinks"]:
                        failures.append(f"{prefix}: blue links " + str(data["blueLinks"][:5]))
                    if data["broken"]:
                        failures.append(f"{prefix}: broken images " + str(data["broken"][:5]))
                    if data["h1Issues"]:
                        failures.append(f"{prefix}: h1 words " + json.dumps(data["h1Issues"][:5], ensure_ascii=False))
                    if contrast:
                        failures.append(f"{prefix}: contrast " + json.dumps(contrast[:5], ensure_ascii=False))
                    page.close()
            browser.close()
    finally:
        if server:
            server.terminate()

    if failures:
        print("BROWSER_QA_FAIL")
        for line in failures:
            print(" -", line)
        return 1
    print("BROWSER_QA_OK", len(slugs), "pages", len(VIEWPORTS), "viewports each")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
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
import os
import re
import subprocess
import sys
import time
from pathlib import Path
from urllib.parse import parse_qs, urlparse

SCRIPTS = Path(__file__).resolve().parent
REPO = SCRIPTS.parent
DEFAULT_BUILT = REPO / "pages" / "new-service-pages" / "built"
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

  const tableCells = [];
  if (vw <= 390) {
    document.querySelectorAll('.sk-detail-table td, .sk-detail-table th, .sk-table-caption').forEach((el) => {
      const st = getComputedStyle(el);
      if (st.display === 'none' || st.visibility === 'hidden') return;
      const r = el.getBoundingClientRect();
      if (r.width < 2) return;
      if (r.right > vw + tol) {
        tableCells.push({
          tag: el.tagName.toLowerCase(),
          right: Math.round(r.right),
          vw,
          label: (el.getAttribute('data-label') || el.innerText || '').slice(0, 40),
        });
      }
    });
  }

  const blueLinks = [];
  document.querySelectorAll('a').forEach((a) => {
    const c = getComputedStyle(a).color;
    const m = c.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)/);
    if (!m) return;
    const r = +m[1], g = +m[2], b = +m[3];
    if (r === 0 && g === 0 && b === 238) {
      blueLinks.push((a.innerText || '').slice(0, 40));
    }
    if (r === 126 && g === 184 && b === 255) {
      blueLinks.push('sky:' + (a.innerText || '').slice(0, 30));
    }
  });

  const dupParas = [];
  const seen = {};
  document.querySelectorAll('p, li').forEach((el) => {
    if (el.closest('.sk-hero')) return;
    const st = getComputedStyle(el);
    if (st.display === 'none' || st.visibility === 'hidden') return;
    if (el.closest('.sk-contact-form-panel')) return;
    if (el.closest('.sk-other')) return;
    const t = (el.innerText || '').replace(/\s+/g, ' ').trim();
    if (t.length <= 80) return;
    seen[t] = (seen[t] || 0) + 1;
  });
  Object.keys(seen).forEach((t) => {
    if (seen[t] > 1) dupParas.push(t.slice(0, 72) + '…');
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

  return { overflow, tables, tableCells, blueLinks, dupParas, h1Issues, broken };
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
  function opaqueBg(el) {
    let n = el;
    while (n && n !== document.body) {
      const st = getComputedStyle(n);
      const b = parse(st.backgroundColor);
      if (b && !(b[0] === 255 && b[1] === 255 && b[2] === 255 && st.backgroundColor.indexOf('0)') < 0)) {
        return b;
      }
      n = n.parentElement;
    }
    return [255, 255, 255];
  }
  function bgOf(el) {
    return opaqueBg(el);
  }
  function gradientStops(el) {
    const st = getComputedStyle(el);
    const img = st.backgroundImage || '';
    if (!img || img === 'none') return null;
    const stops = [];
    const re = /rgb\((\d+),\s*(\d+),\s*(\d+)\)/g;
    let m;
    while ((m = re.exec(img))) {
      stops.push([+m[1], +m[2], +m[3]]);
    }
    return stops.length ? stops : null;
  }
  function visible(el) {
    const st = getComputedStyle(el);
    if (st.display === 'none' || st.visibility === 'hidden') return false;
    const r = el.getBoundingClientRect();
    return r.width > 1 && r.height > 1;
  }
  const bad = [];
  const nodes = new Set();
  document.querySelectorAll('a[href], button').forEach((el) => nodes.add(el));

  nodes.forEach((el) => {
    if (!visible(el)) return;
    if (el.classList.contains('sk-h2-accent') || el.classList.contains('sk-label')) return;
    if (el.tagName === 'A' && !(el.innerText || '').trim() && !(el.getAttribute('aria-label') || '').trim()) return;
    if (el.tagName === 'A' && !(el.innerText || '').trim() && (el.getAttribute('aria-label') || '').trim()) return;

    const st = getComputedStyle(el);
    if (st.webkitBackgroundClip === 'text' || st.backgroundClip === 'text') return;
    const fg = parse(st.color);
    if (!fg) return;
    if (fg[0] === 0 && fg[1] === 0 && fg[2] === 0 && st.color.indexOf('0)') >= 0) return;

    const isBtn = el.matches('a, button, .sk-btn, .sk-potter-cta') || el.classList.contains('sk-btn');
    const large = parseFloat(st.fontSize) >= 18 || (parseInt(st.fontWeight, 10) || 400) >= 600;
    const needSolid = large ? 3.0 : 4.5;

    const stops = gradientStops(el);
    const ownBg = parse(st.backgroundColor);
    let btnBg =
      ownBg && !(ownBg[0] === 255 && ownBg[1] === 255 && ownBg[2] === 255 && st.backgroundColor.indexOf('0)') >= 0)
        ? ownBg
        : opaqueBg(el);
    if (el.classList.contains('sk-faq-q')) {
      const faqSec = el.closest('.sk-faq');
      if (faqSec) {
        const fb = parse(getComputedStyle(faqSec).backgroundColor);
        if (fb) btnBg = fb;
      }
    }
    if (el.tagName === 'A' || el.tagName === 'BUTTON') {
      if (stops && st.backgroundImage && st.backgroundImage !== 'none') {
        let minR = 99;
        stops.forEach((bgc) => {
          minR = Math.min(minR, ratio(fg, bgc));
        });
        if (minR < 3.0 - 0.05) {
          bad.push({
            tag: el.tagName,
            ratio: Math.round(minR * 100) / 100,
            need: 3,
            gradient: true,
            sample: (el.innerText || '').slice(0, 40),
          });
        }
        return;
      }
      const r = ratio(fg, btnBg);
      if (r < needSolid - 0.05) {
        bad.push({ tag: el.tagName, ratio: Math.round(r * 100) / 100, need: needSolid, sample: (el.innerText || '').slice(0, 40) });
      }
      return;
    }
  });
  return bad;
}
"""

JS_MARKDOWN_LEAK = (
    SCRIPTS.joinpath("lireate_new_services_browser_qa_markdown.js").read_text(encoding="utf-8")
)


def built_dir() -> Path:
    override = os.environ.get("LIREATE_NSP_BUILT_DIR", "").strip()
    return Path(override) if override else DEFAULT_BUILT


def viewports_from_arg(widths: str) -> list[tuple[int, int]]:
    if not widths.strip():
        return list(VIEWPORTS)
    out: list[tuple[int, int]] = []
    for part in widths.split(","):
        w = int(part.strip())
        out.append((w, 844 if w <= 400 else 900))
    return out


def _origin_prefixes(base: str) -> list[str]:
    parsed = urlparse(base)
    host = parsed.netloc or "127.0.0.1"
    port = parsed.port
    if port:
        return [f"http://{host}:{port}", f"http://127.0.0.1:{port}"]
    return [f"http://{host}", "http://127.0.0.1"]


def _parse_post_data(raw: str) -> dict[str, str]:
    if not raw:
        return {}
    if "Content-Disposition" in raw or raw.strip().startswith("------"):
        fields: dict[str, str] = {}
        for part in re.split(r"-{2,}[^\r\n]*\r?\n", raw):
            if "name=" not in part:
                continue
            m = re.search(r'name="([^"]+)"(?:\r?\n\r?\n)([\s\S]*?)$', part)
            if m:
                fields[m.group(1)] = m.group(2).strip()
        return fields
    parsed = parse_qs(raw, keep_blank_values=True)
    return {k: (v[0] if v else "") for k, v in parsed.items()}


def _check_form_submission(page, slug: str) -> list[str]:
    errs: list[str] = []
    form = page.locator("#lireate-lead-form")
    if form.count() == 0:
        return errs
    posts: list[str] = []

    def on_route(route, request):
        if request.method == "POST" and "mail.php" in request.url:
            posts.append(request.post_data or "")
            route.fulfill(status=200, content_type="application/json", body='["success"]')
        else:
            route.continue_()

    page.route("**/mail.php", on_route)
    page.evaluate(
        """() => {
      const f = document.getElementById('lireate-lead-form');
      if (!f || typeof window.lireateUtmFill !== 'function') return;
      window.lireateUtmFill(f);
      const ensure = (name, val) => {
        let el = f.querySelector('input[name="' + name + '"]');
        if (!el) { el = document.createElement('input'); el.type='hidden'; el.name=name; f.appendChild(el); }
        el.value = val;
      };
      ensure('utm_source', 'qa');
      ensure('utm_medium', 'test');
      ensure('utm_campaign', 'nsp');
      ensure('yclid', 'yclid-qa');
      ensure('ym_uid', 'clientid-qa');
    }"""
    )
    page.fill("#lf-phone", "+7 960 048-49-57")
    page.click("button[type=submit]", timeout=5000)
    page.wait_for_timeout(800)
    if posts:
        errs.append(f"{slug}: form POST without consent")
    posts.clear()
    page.check("#lf-consent")
    page.click("button[type=submit]", timeout=5000)
    page.wait_for_timeout(1200)
    page.unroute("**/mail.php", on_route)
    if len(posts) != 1:
        errs.append(f"{slug}: expected 1 POST with consent, got {len(posts)}")
        return errs
    data = _parse_post_data(posts[0])
    for key in ("mail_token", "consent_request", "tomail", "utm_source", "yclid", "ym_uid"):
        if not (data.get(key) or "").strip():
            errs.append(f"{slug}: missing form field {key}")
    topic = page.locator("#lireate-lead-form").get_attribute("data-lead-topic")
    if topic and not (data.get("tomail") or "").strip() and not (data.get("consent_form") or "").strip():
        errs.append(f"{slug}: missing lead topic in POST")
    return errs


def built_slugs(extra_catalog: bool = True) -> list[str]:
    nsp_built = built_dir()
    slugs = sorted(
        p.name
        for p in nsp_built.iterdir()
        if p.is_dir() and p.name != "_lireate_nsp_shared" and (p / "index.php").is_file()
    )
    if extra_catalog and CATALOG not in slugs and (nsp_built / CATALOG).is_dir():
        slugs.append(CATALOG)
    return slugs


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("--base", default="http://127.0.0.1:8780")
    parser.add_argument("--slug", default="", help="comma-separated slugs")
    parser.add_argument("--start-server", action="store_true")
    parser.add_argument("--port", type=int, default=8782)
    parser.add_argument("--widths", default="", help="comma viewport widths e.g. 390,1440")
    args = parser.parse_args()
    viewports = viewports_from_arg(args.widths)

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
    origins = _origin_prefixes(base)
    try:
        with sync_playwright() as pw:
            browser = pw.chromium.launch()
            for slug in slugs:
                path = slug if slug.endswith("/") else slug + "/"
                url = base.rstrip("/") + "/" + path.lstrip("/")
                asset_bad: list[str] = []
                page_errors: list[str] = []

                for w, h in viewports:
                    page = browser.new_page(viewport={"width": w, "height": h})

                    def _on_err(exc):
                        page_errors.append(str(exc))

                    def _on_resp(resp):
                        u = resp.url
                        if not any(u.startswith(p) for p in origins):
                            return
                        low = urlparse(u).path.lower()
                        if not re.search(r"\.(js|css)(\?|$)", low):
                            return
                        if resp.status != 200:
                            asset_bad.append(f"{resp.status} {u}")
                            return
                        ct = (resp.headers.get("content-type") or "").lower()
                        if "text/html" in ct:
                            asset_bad.append(f"html-js-css {u}")

                    page.on("pageerror", _on_err)
                    page.on("response", _on_resp)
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
                    md_leaks = page.evaluate(JS_MARKDOWN_LEAK)
                    prefix = f"{slug}@{w}x{h}"
                    if data["overflow"]:
                        failures.append(f"{prefix}: overflow " + json.dumps(data["overflow"][:5], ensure_ascii=False))
                    if data["tables"]:
                        failures.append(f"{prefix}: table " + json.dumps(data["tables"], ensure_ascii=False))
                    if data["tableCells"]:
                        failures.append(
                            f"{prefix}: table_cells " + json.dumps(data["tableCells"][:8], ensure_ascii=False)
                        )
                    if data["blueLinks"]:
                        failures.append(f"{prefix}: blue links " + str(data["blueLinks"][:5]))
                    if data["dupParas"]:
                        failures.append(f"{prefix}: dup_paragraph " + json.dumps(data["dupParas"][:3], ensure_ascii=False))
                    if data["broken"]:
                        failures.append(f"{prefix}: broken images " + str(data["broken"][:5]))
                    if data["h1Issues"]:
                        failures.append(f"{prefix}: h1 words " + json.dumps(data["h1Issues"][:5], ensure_ascii=False))
                    if contrast:
                        failures.append(f"{prefix}: contrast " + json.dumps(contrast[:8], ensure_ascii=False))
                    if md_leaks:
                        failures.append(f"{prefix}: markdown_leak " + json.dumps(md_leaks, ensure_ascii=False))
                    for pe in page_errors[:5]:
                        failures.append(f"{prefix}: pageerror {pe[:160]}")
                    for ab in asset_bad[:8]:
                        failures.append(f"{prefix}: asset {ab}")
                    page.close()

                if slug != CATALOG:
                    form_page = browser.new_page(viewport={"width": 1440, "height": 900})
                    form_page.goto(url, wait_until="networkidle", timeout=120000)
                    form_page.wait_for_timeout(400)
                    failures.extend(_check_form_submission(form_page, slug))
                    form_page.close()
            browser.close()
    finally:
        if server:
            server.terminate()

    if failures:
        print("BROWSER_QA_FAIL")
        for line in failures:
            print(" -", line)
        return 1
    print("BROWSER_QA_OK", len(slugs), "pages", len(viewports), "viewports each")
    print("FORM_QA_OK")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
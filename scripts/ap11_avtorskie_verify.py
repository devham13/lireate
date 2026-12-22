#!/usr/bin/env python3
"""QA screenshots for avtorskie-prava-design (ap11). Requires playwright + PHP preview."""

from __future__ import print_function

import json
import os
import subprocess
import sys
import time
from pathlib import Path

REPO = Path(__file__).resolve().parents[1]
SERVICE = REPO / 'pages/services/avtorskie-prava-design'
OUT = Path(os.environ.get('AP11_ARTIFACT_DIR', '/cursor/stores/self/artifacts'))
WIDTHS = (1440, 1024, 768, 390)
BLOCKS = (
    ('full', None),
    ('cases', '#cases'),
    ('reviews', '#otzyvy'),
    ('team', '#komanda'),
    ('media', '#media'),
)

REVEAL_CSS = """
.sk-reveal, html.sk-reveal-io .sk-reveal:not(.sk-reveal--in) {
  opacity: 1 !important;
  transform: none !important;
  filter: none !important;
}
"""

PHP_BIN = 'php'


def start_php():
    env = os.environ.copy()
    site = env.get('LIREATE_PUBLIC_SITE_URL', '')
    if not site:
        print('BLOCKER: LIREATE_PUBLIC_SITE_URL required for case/team images')
        return None, None
    cmd = [
        PHP_BIN, '-S', '127.0.0.1:8787', '-t', str(SERVICE), str(SERVICE / 'preview-router.php'),
    ]
    proc = subprocess.Popen(cmd, cwd=str(SERVICE), env=env, stdout=subprocess.PIPE, stderr=subprocess.PIPE)
    time.sleep(0.8)
    return proc, 'http://127.0.0.1:8787/'


def stop_php(proc):
    if proc and proc.poll() is None:
        proc.terminate()
        try:
            proc.wait(timeout=5)
        except Exception:
            proc.kill()


def run_pass(pass_id, base_url):
    from playwright.sync_api import sync_playwright

    OUT.mkdir(parents=True, exist_ok=True)
    report = {'pass': pass_id, 'widths': {}, 'issues': [], 'links_ok': True}

    with sync_playwright() as p:
        browser = p.chromium.launch()
        for w in WIDTHS:
            page = browser.new_page(viewport={'width': w, 'height': 1200 if w > 500 else 2400})
            page.goto(base_url, wait_until='domcontentloaded', timeout=120000)
            page.add_style_tag(content=REVEAL_CSS)
            page.evaluate("""() => {
              document.querySelectorAll('.sk-reveal').forEach(el => el.classList.add('sk-reveal--in'));
            }""")
            for sel in ['#cases', '#otzyvy', '#komanda', '#media']:
                loc = page.locator(sel)
                if loc.count():
                    loc.scroll_into_view_if_needed()
            page.wait_for_timeout(800)
            # lazy images
            page.evaluate("""async () => {
              const imgs = Array.from(document.querySelectorAll('img[loading="lazy"]'));
              await Promise.all(imgs.map(img => {
                if (img.complete && img.naturalWidth) return Promise.resolve();
                return new Promise(res => { img.onload = img.onerror = () => res(); });
              }));
            }""")
            page.wait_for_timeout(400)

            scroll_w = page.evaluate('() => document.documentElement.scrollWidth')
            client_w = page.evaluate('() => document.documentElement.clientWidth')
            if scroll_w > client_w + 2:
                report['issues'].append({'width': w, 'type': 'horizontal_scroll', 'scrollWidth': scroll_w})

            team_hrefs = page.evaluate("""() => {
              const sec = document.querySelector('#komanda');
              if (!sec) return [];
              return Array.from(sec.querySelectorAll('a[href]')).map(a => a.getAttribute('href'));
            }""")
            if team_hrefs:
                report['issues'].append({'width': w, 'type': 'team_links', 'hrefs': team_hrefs})

            media_bad = page.evaluate("""() => {
              const imgs = Array.from(document.querySelectorAll('#media .sk-ap-media-logo img'));
              return imgs.filter(i => !i.naturalWidth).map(i => i.src);
            }""")
            if media_bad:
                report['issues'].append({'width': w, 'type': 'broken_media_logos', 'srcs': media_bad})

            cases_bad = page.evaluate("""() => {
              const imgs = Array.from(document.querySelectorAll('#cases .sk-ap-case-media img'));
              return imgs.filter(i => !i.naturalWidth).map(i => i.src);
            }""")
            if cases_bad:
                report['issues'].append({'width': w, 'type': 'broken_case_images', 'srcs': cases_bad})

            w_report = {'screenshots': {}}
            for name, selector in BLOCKS:
                if pass_id == 'final' and w in (1440, 390):
                    fname = 'ap11-%s-%s.png' % (name, w)
                else:
                    fname = '%s-%s-%s.png' % (pass_id, name, w)
                path = OUT / fname
                if selector:
                    loc = page.locator(selector)
                    if loc.count():
                        loc.screenshot(path=str(path))
                else:
                    page.screenshot(path=str(path), full_page=True)
                w_report['screenshots'][name] = str(path)
            report['widths'][str(w)] = w_report
        browser.close()
    return report


def main():
    pass_id = sys.argv[1] if len(sys.argv) > 1 else 'pass1'
    rename_final = pass_id == 'final'
    if rename_final:
        pass_id = 'final'

    try:
        from playwright.sync_api import sync_playwright  # noqa: F401
    except ImportError:
        print('BLOCKER: pip install playwright && python -m playwright install chromium')
        return 2

    proc, base = start_php()
    if not base:
        return 2
    try:
        report = run_pass(pass_id, base)
    finally:
        stop_php(proc)

    log_path = OUT / ('ap11-%s-report.json' % pass_id)
    log_path.write_text(json.dumps(report, ensure_ascii=False, indent=2), encoding='utf-8')
    print(json.dumps({'pass': pass_id, 'issues': report['issues'], 'log': str(log_path)}, ensure_ascii=False))
    return 1 if report['issues'] else 0


if __name__ == '__main__':
    sys.exit(main())
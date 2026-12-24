#!/usr/bin/env node
/**
 * Patent catalog tools (4 URLs) — prod HTML + repo CSS/JS route (warm v3 mobile fix).
 * OUT: patent-tools-after-v3/after-{slug}-{1440|390}.png
 */
import fs from 'fs';
import path from 'path';
import { chromium } from 'playwright';

const REPO = process.env.LIREATE_REPO
  ? path.resolve(process.env.LIREATE_REPO)
  : path.resolve(path.dirname(new URL(import.meta.url).pathname), '..');
const _site = process.env.LIREATE_PUBLIC_SITE_URL;
if (!_site) {
  console.error('LIREATE_PUBLIC_SITE_URL required');
  process.exit(2);
}
const HOST = _site.replace(/\/$/, '');
const OUT =
  process.env.LIREATE_OUT_DIR || '/opt/cursor/artifacts/patent-tools-after-v3';

fs.mkdirSync(OUT, { recursive: true });

function readRepo(rel) {
  return fs.readFileSync(path.join(REPO, rel), 'utf8');
}

const ROUTE_CSS = [
  ['lireate-patent-tools-warm-v1.css', 'template/css/lireate-patent-tools-warm-v1.css'],
  ['lireate-patent-center-v1.css', 'template/css/lireate-patent-center-v1.css'],
  ['lireate-sidebar-menu-01.css', 'template/css/lireate-sidebar-menu-01.css'],
  ['lireate-sitewide-sidebar-v7.css', 'template/css/lireate-sitewide-sidebar-v7.css'],
  ['lireate-site-warm-v1.css', 'template/css/lireate-site-warm-v1.css'],
  ['lireate-qa-v6.css', 'template/css/lireate-qa-v6.css'],
];

const ROUTE_JS = [
  ['lireate-qa-v6.js', 'template/js/lireate-qa-v6.js'],
  ['lireate-sitewide-sidebar-v7.js', 'template/js/lireate-sitewide-sidebar-v7.js'],
  ['lireate-sidebar-menu-modal.js', 'template/js/lireate-sidebar-menu-modal.js'],
];

const TOOLS = [
  { slug: 'poshliny-registraciya', path: '/patentnye-zadachi/poshliny-registraciya/' },
  { slug: 'redaktor-mktu', path: '/patentnye-zadachi/redaktor-mktu/' },
  { slug: 'adres-zayavitelya', path: '/patentnye-zadachi/adres-zayavitelya/' },
  { slug: 'fail-slovesnogo-znaka', path: '/patentnye-zadachi/fail-slovesnogo-znaka/' },
];

const WARM_HREF = '/template/css/lireate-patent-tools-warm-v1.css?v=20261224d';

async function setup(page) {
  await page.route('**/*', async (route) => {
    const req = route.request();
    let pathname = '';
    try {
      pathname = new URL(req.url()).pathname;
    } catch {
      await route.continue();
      return;
    }
    for (const [name, rel] of ROUTE_CSS) {
      if (pathname.includes(`/template/css/${name}`)) {
        await route.fulfill({
          status: 200,
          contentType: 'text/css; charset=utf-8',
          body: readRepo(rel),
        });
        return;
      }
    }
    for (const [name, rel] of ROUTE_JS) {
      if (pathname.includes(`/template/js/${name}`)) {
        await route.fulfill({
          status: 200,
          contentType: 'application/javascript; charset=utf-8',
          body: readRepo(rel),
        });
        return;
      }
    }
    await route.continue();
  });
}

async function applyWarmDom(page) {
  await page.evaluate((warmHref) => {
    const b = document.body;
    b.classList.add(
      'lireate-site-warm-v1',
      'lx-patent-tool',
      'lx-patent-tool-no-topnav',
      'lsv7-managed',
      'lsv7-sidebar-present',
      'lireate-svc-body',
    );
    document.querySelectorAll('.lx-nav-shell, .lx-bg-glow').forEach((el) => el.remove());
    if (!document.querySelector(`link[href*="lireate-patent-tools-warm-v1"]`)) {
      const link = document.createElement('link');
      link.rel = 'stylesheet';
      link.href = warmHref;
      document.head.appendChild(link);
    }
  }, WARM_HREF);
}

const viewports = [
  [1440, 900, '1440'],
  [390, 844, '390'],
];

const browser = await chromium.launch({ headless: true });

for (const tool of TOOLS) {
  const page = await browser.newPage();
  await setup(page);
  for (const [w, h, tag] of viewports) {
    await page.setViewportSize({ width: w, height: h });
    await page.goto(`${HOST}${tool.path}`, { waitUntil: 'networkidle', timeout: 120000 });
    await applyWarmDom(page);
    await page.waitForTimeout(tag === '390' ? 2200 : 1500);
    const metrics = await page.evaluate(() => {
      const toggle = document.querySelector('.lsv7-mobile-toggle');
      const result =
        document.querySelector('[data-lx-patent-result]') ||
        document.querySelector('[data-lx-mktu-result]') ||
        document.querySelector('.lx-result-panel');
      const footer = document.querySelector('.lx-patent-footer-shell');
      function overlap(a, bb) {
        if (!a || !bb) return null;
        const ar = a.getBoundingClientRect();
        const br = bb.getBoundingClientRect();
        const x = Math.max(0, Math.min(ar.right, br.right) - Math.max(ar.left, br.left));
        const y = Math.max(0, Math.min(ar.bottom, br.bottom) - Math.max(ar.top, br.top));
        return x * y;
      }
      const toggleR = toggle ? toggle.getBoundingClientRect() : null;
      const resultR = result ? result.getBoundingClientRect() : null;
      const footerR = footer ? footer.getBoundingClientRect() : null;
      const toolSec = document.querySelector('.lx-section--tool');
      const toolR = toolSec ? toolSec.getBoundingClientRect() : null;
      const gap =
        toolR && footerR ? Math.round(footerR.top - toolR.bottom) : null;
      return {
        menu: !!document.querySelector('#leftSideBar.lsv7-sidebar, #leftSideBar'),
        toggleBottom: toggleR ? Math.round(toggleR.bottom) : null,
        toggleTop: toggleR ? Math.round(toggleR.top) : null,
        resultTop: resultR ? Math.round(resultR.top) : null,
        toggleResultOverlap: result ? overlap(toggle, result) : null,
        toolToFooterGap: gap,
      };
    });
    const file = path.join(OUT, `after-${tool.slug}-${tag}.png`);
    await page.screenshot({ path: file, fullPage: tag === '390' });
    console.log(JSON.stringify({ file, tool: tool.slug, vp: tag, ...metrics }));
    if (tag === '390' && metrics.toggleResultOverlap > 4) {
      console.error('WARN overlap menu/result', tool.slug, metrics.toggleResultOverlap);
    }
    if (tag === '1440' && !metrics.menu) {
      console.error('FAIL: sidebar missing', tool.slug);
      process.exitCode = 2;
    }
  }
  await page.close();
}

await browser.close();
console.log('DONE', OUT);
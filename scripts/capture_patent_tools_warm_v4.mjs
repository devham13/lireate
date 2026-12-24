#!/usr/bin/env node
/** Patent catalog tools — prod + repo CSS route. OUT: patent-tools-after-v4/ */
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
  process.env.LIREATE_OUT_DIR || '/opt/cursor/artifacts/patent-tools-after-v4';
const WARM_HREF = '/template/css/lireate-patent-tools-warm-v1.css?v=20261224d';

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
    const warm = document.querySelector('link[href*="lireate-patent-tools-warm-v1"]');
    if (warm) warm.href = warmHref;
    else {
      const link = document.createElement('link');
      link.rel = 'stylesheet';
      link.href = warmHref;
      document.head.appendChild(link);
    }
  }, WARM_HREF);
}

function desktopMetrics() {
  const tool = document.querySelector('.lx-section--tool');
  const grid = document.querySelector('.lx-tool-grid');
  const actions = document.querySelector('.lx-actions');
  const footerInner = document.querySelector('.lx-patent-footer-inner');
  const tr = tool ? tool.getBoundingClientRect() : null;
  const gr = grid ? grid.getBoundingClientRect() : null;
  const fr = footerInner ? footerInner.getBoundingClientRect() : null;
  const buttons = actions
    ? Array.from(actions.querySelectorAll('.lx-btn, button')).map((btn) => {
        const r = btn.getBoundingClientRect();
        const vis =
          r.width > 0 &&
          r.height > 0 &&
          r.bottom > 0 &&
          r.top < window.innerHeight &&
          r.right > 0 &&
          r.left < window.innerWidth;
        return { text: (btn.textContent || '').trim(), vis, w: Math.round(r.width) };
      })
    : [];
  const result =
    document.querySelector('[data-lx-patent-result]') ||
    document.querySelector('[data-lx-mktu-result]') ||
    document.querySelector('.lx-result-panel');
  const rr = result ? result.getBoundingClientRect() : null;
  return {
    menu: !!document.querySelector('#leftSideBar'),
    toolWidth: tr ? Math.round(tr.width) : null,
    gridWidth: gr ? Math.round(gr.width) : null,
    footerWidth: fr ? Math.round(fr.width) : null,
    widthDelta: gr && fr ? Math.abs(Math.round(gr.width - fr.width)) : null,
    resultVisible: rr ? rr.width > 40 && rr.height > 20 : false,
    buttons,
  };
}

const screenshotVps = [
  [1440, 900, '1440'],
  [390, 844, '390'],
];
const checkVps = [
  [1440, 900, '1440'],
  [1280, 800, '1280'],
];

const browser = await chromium.launch({ headless: true });

for (const tool of TOOLS) {
  const page = await browser.newPage();
  await setup(page);
  for (const [w, h, tag] of checkVps) {
    await page.setViewportSize({ width: w, height: h });
    await page.goto(`${HOST}${tool.path}`, { waitUntil: 'networkidle', timeout: 120000 });
    await applyWarmDom(page);
    await page.waitForTimeout(1200);
    const m = await page.evaluate(desktopMetrics);
    console.log(JSON.stringify({ check: tool.slug, vp: tag, ...m }));
    const printBtn = (m.buttons || []).find((b) => /Печать/i.test(b.text));
    if (tag !== '390' && printBtn && !printBtn.vis) {
      console.error('FAIL print not visible', tool.slug, tag);
      process.exitCode = 2;
    }
    if (tag !== '390' && m.widthDelta > 8) {
      console.error('WARN tool/footer width mismatch', tool.slug, tag, m.widthDelta);
    }
  }
  for (const [w, h, tag] of screenshotVps) {
    await page.setViewportSize({ width: w, height: h });
    await page.goto(`${HOST}${tool.path}`, { waitUntil: 'networkidle', timeout: 120000 });
    await applyWarmDom(page);
    await page.waitForTimeout(tag === '390' ? 2200 : 1500);
    const file = path.join(OUT, `after-${tool.slug}-${tag}.png`);
    await page.screenshot({ path: file, fullPage: tag === '390' });
    console.log(JSON.stringify({ file, tool: tool.slug, vp: tag }));
  }
  await page.close();
}

await browser.close();
console.log('DONE', OUT);
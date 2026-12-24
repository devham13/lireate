#!/usr/bin/env node
/**
 * Before/after top-of-page screenshots (prod HTML).
 * After = нормальная загрузка prod + удаление crumb nav в DOM + inject CSS ветки
 * (route.fulfill ломает вёрстку на reg TZ — нулевые размеры hero).
 */
import fs from 'fs';
import path from 'path';
import { chromium } from 'playwright';
import { PNG } from 'pngjs';

const REPO = path.resolve(path.dirname(new URL(import.meta.url).pathname), '..');
const HOST = (
  process.env.LIREATE_PUBLIC_SITE_URL || '[REDACTED]' // pragma: allowlist secret
).replace(/\/$/, '');
const OUT = path.join(REPO, 'artifacts/no-breadcrumbs');
const ONLY_AFTER = process.env.LIREATE_SCREENSHOTS_AFTER_ONLY === '1';
const HIDE_CSS = fs.readFileSync(
  path.join(REPO, 'template/css/lireate-no-visible-breadcrumbs-v1.css'),
  'utf8',
);
const TOPNAV_CSS = fs.readFileSync(
  path.join(REPO, 'pages/services/_shared/lireate-svc-topnav-center.css'),
  'utf8',
);
const TOPNAV_VER = '20261224-topnav2';
const REVEAL_FIX =
  'body.lireate-theme-light-v4 .l4-reveal{opacity:1!important;transform:none!important;transition:none!important}';

const TOPNAV_CENTER_SLUGS = new Set([
  'service-kitae',
  'service-reg',
  'zashchita-av',
  'patent-tool',
]);

const PAGES = [
  ['home', '/'],
  ['news-list', '/news/'],
  ['news-article', '/news/kak-zaregistrirovat-tovarnyj-znak/'],
  ['team', '/team/'],
  ['contacts', '/contacts/'],
  ['docs', '/docs/'],
  ['uslugi', '/uslugi/'],
  ['avtorskie-prava', '/avtorskie_prava/'],
  ['zashchita-av', '/zashchita_avtorskih_prav/'],
  ['patent-catalog', '/patentnye-zadachi/'],
  ['patent-tool', '/patentnye-zadachi/poshliny-registraciya/'],
  ['service-kitae', '/registraciya_tovarnogo_znaka_v_kitae/'],
  ['service-reg', '/registraciya_tovarnogo_znaka/'],
];

const VIEWPORTS = [
  { name: '1440', width: 1440, height: 900 },
  { name: '390', width: 390, height: 844 },
];

const TOPNAV_BAND_H = 400;

fs.mkdirSync(OUT, { recursive: true });

function stripCrumbNavInDom() {
  document
    .querySelectorAll('nav[aria-label="Хлебные крошки"]')
    .forEach((n) => n.remove());
  document.querySelectorAll('.sk-breadcrumb').forEach((n) => n.closest('p')?.remove());
  document.querySelectorAll('.breadcrumb_wrap').forEach((n) => n.remove());
}

async function waitForPageReady(page) {
  await page.waitForLoadState('networkidle', { timeout: 120000 }).catch(() => {});
  await page.evaluate(async () => {
    if (document.fonts?.ready) {
      await document.fonts.ready;
    }
  });
  await page
    .waitForFunction(
      () => {
        const h1 = document.querySelector('h1, .lx-hero h1, #lireate-home-light-v4 h1');
        if (h1) {
          const r = h1.getBoundingClientRect();
          const op = parseFloat(getComputedStyle(h1).opacity || '1');
          if (r.width > 40 && r.height > 12 && op > 0.05) return true;
        }
        const main =
          document.querySelector('.lireate-svc-page') ||
          document.querySelector('.lireate-public-cms-content') ||
          document.querySelector('#lireate-home-light-v4') ||
          document.querySelector('.lireate-blog-page');
        if (main) {
          const r = main.getBoundingClientRect();
          if (r.width > 80 && r.height > 80) return true;
        }
        return document.body?.innerText?.trim().length > 200;
      },
      { timeout: 60000 },
    )
    .catch(() => {});
  await page.waitForTimeout(600);
}

async function applyAfterBranchPreview(page, slug) {
  await page.evaluate(stripCrumbNavInDom);
  const css = [HIDE_CSS, REVEAL_FIX, TOPNAV_CENTER_SLUGS.has(slug) ? TOPNAV_CSS : ''].join('\n');
  await page.addStyleTag({ content: css, id: 'lireate-after-preview' });
  if (TOPNAV_CENTER_SLUGS.has(slug)) {
    await page.evaluate((ver) => {
      let m = document.querySelector('meta[name="lireate-topnav-center"]');
      if (!m) {
        m = document.createElement('meta');
        m.setAttribute('name', 'lireate-topnav-center');
        document.head.appendChild(m);
      }
      m.setAttribute('content', ver);
    }, TOPNAV_VER);
  }
  await waitForPageReady(page);
}

async function shotViewportTop(page, filePath, vp, bandH) {
  const h = Math.min(bandH, vp.height);
  await page.screenshot({
    path: filePath,
    clip: { x: 0, y: 0, width: vp.width, height: h },
  });
}

function validatePng(filePath, { minBytes = 15000, minDistinct = 24 } = {}) {
  const stat = fs.statSync(filePath);
  if (stat.size < minBytes) {
    throw new Error(`too small ${stat.size} < ${minBytes}: ${filePath}`);
  }
  const buf = fs.readFileSync(filePath);
  const png = PNG.sync.read(buf);
  const step = Math.max(1, Math.floor((png.width * png.height) / 8000));
  const seen = new Set();
  for (let i = 0; i < png.width * png.height; i += step) {
    const idx = i * 4;
    const key = `${png.data[idx]},${png.data[idx + 1]},${png.data[idx + 2]}`;
    seen.add(key);
    if (seen.size >= minDistinct) return { bytes: stat.size, distinct: seen.size };
  }
  throw new Error(`flat image distinct=${seen.size} < ${minDistinct}: ${filePath}`);
}

const browser = await chromium.launch({ headless: true });
const failures = [];

for (const vp of VIEWPORTS) {
  const context = await browser.newContext({
    viewport: { width: vp.width, height: vp.height },
    locale: 'ru-RU',
  });

  for (const [slug, pathname] of PAGES) {
    const url = HOST + pathname;
    const hasTopnav = TOPNAV_CENTER_SLUGS.has(slug);
    const minBytesFull = vp.width >= 1000 ? 25000 : 8000;
    const minBytesBand = vp.width >= 1000 ? 20000 : 6000;

    if (!ONLY_AFTER) {
      const beforePage = await context.newPage();
      try {
        await beforePage.goto(url, { waitUntil: 'domcontentloaded', timeout: 120000 });
        await waitForPageReady(beforePage);
        const beforeFull = path.join(OUT, `${slug}-before-${vp.name}.png`);
        await beforePage.screenshot({ path: beforeFull, fullPage: false });
        validatePng(beforeFull, { minBytes: minBytesFull });
        if (hasTopnav) {
          const beforeTop = path.join(OUT, `${slug}-topnav-before-${vp.name}.png`);
          await shotViewportTop(beforePage, beforeTop, vp, TOPNAV_BAND_H);
          validatePng(beforeTop, { minBytes: minBytesBand });
        }
        console.log('ok before', slug, vp.name);
      } catch (err) {
        failures.push(`before ${slug} ${vp.name}: ${err.message}`);
        console.warn('before fail', slug, vp.name, err.message);
      }
      await beforePage.close();
    }

    const afterPage = await context.newPage();
    try {
      await afterPage.goto(url, { waitUntil: 'domcontentloaded', timeout: 120000 });
      await waitForPageReady(afterPage);
      await applyAfterBranchPreview(afterPage, slug);
      const afterFull = path.join(OUT, `${slug}-after-${vp.name}.png`);
      await afterPage.screenshot({ path: afterFull, fullPage: false });
      validatePng(afterFull, { minBytes: minBytesFull });
      if (hasTopnav) {
        const afterTop = path.join(OUT, `${slug}-topnav-after-${vp.name}.png`);
        await shotViewportTop(afterPage, afterTop, vp, TOPNAV_BAND_H);
        validatePng(afterTop, { minBytes: minBytesBand });
      }
      console.log('ok after', slug, vp.name);
    } catch (err) {
      failures.push(`after ${slug} ${vp.name}: ${err.message}`);
      console.warn('after fail', slug, vp.name, err.message);
    }
    await afterPage.close();
  }
  await context.close();
}

await browser.close();

if (failures.length) {
  console.error('VALIDATION FAILURES:\n' + failures.join('\n'));
  process.exit(2);
}
console.log('Saved screenshots to', OUT);
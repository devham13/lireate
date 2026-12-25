#!/usr/bin/env node
/** PR #309 preview: after-branch screenshots for selected URLs (1440 + 390). */
import fs from 'fs';
import path from 'path';
import { chromium } from 'playwright';
import { PNG } from 'pngjs';

const REPO = path.resolve(path.dirname(new URL(import.meta.url).pathname), '..');
const HOST = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
if (!HOST) process.exit(2);
const OUT = path.join(REPO, 'artifacts/no-breadcrumbs/pr309-preview');
const HIDE_CSS = fs.readFileSync(path.join(REPO, 'template/css/lireate-no-visible-breadcrumbs-v1.css'), 'utf8');
const TOPNAV_CSS = fs.readFileSync(path.join(REPO, 'pages/services/_shared/lireate-svc-topnav-center.css'), 'utf8');
const REVEAL_FIX =
  'body.lireate-theme-light-v4 .l4-reveal{opacity:1!important;transform:none!important;transition:none!important}';

const PAGES = [
  ['service-reg', '/registraciya_tovarnogo_znaka/'],
  ['dogovory', '/dogovory/'],
  ['patent-tool', '/patentnye-zadachi/poshliny-registraciya/'],
  ['avtorskie-prava', '/avtorskie_prava/'],
  ['docs', '/docs/'],
];
const VPs = [
  { name: '1440', width: 1440, height: 900 },
  { name: '390', width: 390, height: 844 },
];
const TOPNAV = new Set(['service-reg', 'dogovory', 'patent-tool']);
const BAND = 400;

fs.mkdirSync(OUT, { recursive: true });

function stripCrumbNavInDom() {
  document.querySelectorAll('nav[aria-label="Хлебные крошки"]').forEach((n) => n.remove());
  document.querySelectorAll('.sk-breadcrumb').forEach((n) => n.remove());
  document.querySelectorAll('.breadcrumb_wrap, .lu-crumbs').forEach((n) => n.remove());
}

async function waitReady(page) {
  await page.waitForLoadState('networkidle', { timeout: 120000 }).catch(() => {});
  await page.evaluate(async () => {
    if (document.fonts?.ready) await document.fonts.ready;
  });
  await page.waitForFunction(
    () => {
      const h1 = document.querySelector('h1');
      if (h1) {
        const r = h1.getBoundingClientRect();
        if (r.width > 30 && r.height > 10) return true;
      }
      return (document.body?.innerText?.length || 0) > 120;
    },
    { timeout: 60000 },
  );
  await page.waitForTimeout(700);
}

async function applyAfter(page, slug) {
  await page.evaluate(stripCrumbNavInDom);
  const css = [HIDE_CSS, REVEAL_FIX, TOPNAV.has(slug) ? TOPNAV_CSS : ''].join('\n');
  await page.addStyleTag({ content: css });
  await waitReady(page);
}

function validatePng(filePath, minBytes) {
  const stat = fs.statSync(filePath);
  if (stat.size < minBytes) throw new Error(`small ${stat.size} < ${minBytes}`);
  const png = PNG.sync.read(fs.readFileSync(filePath));
  const step = Math.max(1, Math.floor((png.width * png.height) / 6000));
  const seen = new Set();
  for (let i = 0; i < png.width * png.height; i += step) {
    const idx = i * 4;
    seen.add(`${png.data[idx]},${png.data[idx + 1]},${png.data[idx + 2]}`);
    if (seen.size >= 20) return;
  }
  throw new Error(`flat image ${filePath}`);
}

const browser = await chromium.launch({ headless: true });
for (const vp of VPs) {
  for (const [slug, pathname] of PAGES) {
    const page = await browser.newPage({ viewport: { width: vp.width, height: vp.height } });
    const url = HOST + pathname;
    await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 120000 });
    await waitReady(page);
    await applyAfter(page, slug);
    const minB = vp.width > 500 ? 20000 : 6000;
    const after = path.join(OUT, `${slug}-after-${vp.name}.png`);
    await page.screenshot({ path: after, fullPage: false });
    validatePng(after, minB);
    if (TOPNAV.has(slug)) {
      const band = path.join(OUT, `${slug}-topnav-after-${vp.name}.png`);
      await page.screenshot({
        path: band,
        clip: { x: 0, y: 0, width: vp.width, height: Math.min(BAND, vp.height) },
      });
      validatePng(band, minB * 0.5);
    }
    console.log('ok', slug, vp.name);
    await page.close();
  }
}
await browser.close();
console.log('OUT', OUT);
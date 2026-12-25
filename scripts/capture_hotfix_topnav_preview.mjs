#!/usr/bin/env node
/** Hotfix topnav-center: prod HTML + branch CSS via addStyleTag (1440 + 390). */
import fs from 'fs';
import path from 'path';
import { chromium } from 'playwright';
import { PNG } from 'pngjs';

const REPO = path.resolve(path.dirname(new URL(import.meta.url).pathname), '..');
const HOST = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
if (!HOST) {
  console.error('LIREATE_PUBLIC_SITE_URL required');
  process.exit(2);
}
const OUT =
  process.env.LIREATE_OUT_DIR ||
  path.join(REPO, 'artifacts/hotfix-topnav-center/preview');
const TOPNAV_CSS = fs.readFileSync(
  path.join(REPO, 'pages/services/_shared/lireate-svc-topnav-center.css'),
  'utf8',
);
const REVEAL_FIX =
  'body.lireate-theme-light-v4 .l4-reveal{opacity:1!important;transform:none!important;transition:none!important}';

const PAGES = [
  ['reg-tz', '/registraciya_tovarnogo_znaka/'],
  ['prodlenie', '/prodlenie_tovarnogo_znaka/'],
  ['patent-poshliny-reg', '/patentnye-zadachi/poshliny-registraciya/'],
  ['dogovory', '/dogovory/'],
];
const VPs = [
  { name: '1440', width: 1440, height: 900 },
  { name: '390', width: 390, height: 844 },
];
const BAND = 420;

fs.mkdirSync(OUT, { recursive: true });

async function waitReady(page) {
  await page.waitForLoadState('networkidle', { timeout: 120000 }).catch(() => {});
  await page.evaluate(async () => {
    if (document.fonts?.ready) await document.fonts.ready;
  });
  await page.waitForTimeout(800);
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
    await page.evaluate(() => {
      if (!document.body.classList.contains('lireate-svc-topnav-center')) {
        document.body.classList.add('lireate-svc-topnav-center');
      }
    });
    await page.addStyleTag({ content: [TOPNAV_CSS, REVEAL_FIX].join('\n') });
    await waitReady(page);
    const minB = vp.width > 500 ? 15000 : 5000;
    const band = path.join(OUT, `${slug}-topnav-${vp.name}.png`);
    await page.screenshot({
      path: band,
      clip: { x: 0, y: 0, width: vp.width, height: Math.min(BAND, vp.height) },
    });
    validatePng(band, minB * 0.4);
    console.log('ok', slug, vp.name, band);
    await page.close();
  }
}
await browser.close();
console.log('OUT', OUT);
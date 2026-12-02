#!/usr/bin/env node
/**
 * Before: live site. After: local PHP preview (home 19080, news 19081).
 * Usage: node scripts/capture_home_center_news8.mjs /opt/cursor/artifacts/home-center-news8 [before|after]
 */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';

const outDir = process.argv[2];
const phase = process.argv[3] || 'before';
const liveBase = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
if (!outDir || (phase === 'before' && !liveBase)) {
  console.error('Usage: LIREATE_PUBLIC_SITE_URL=... node capture_home_center_news8.mjs <outDir> [before|after]');
  process.exit(2);
}
fs.mkdirSync(outDir, { recursive: true });

const homeLive = `${liveBase}/`;
const newsLive = `${liveBase}/news/`;
const homeLocal = 'http://127.0.0.1:19080/';
const newsLocal = 'http://127.0.0.1:19081/';

const homeWidths = [
  { w: 1024, tag: '1024' },
  { w: 1440, tag: '1440' },
  { w: 1920, tag: '1920' },
  { w: 390, h: 844, tag: '390' },
];
const newsWidths = [
  { w: 1440, tag: '1440' },
  { w: 390, h: 844, tag: '390' },
];

const browser = await chromium.launch({ headless: true });

async function shot(page, file, url) {
  await page.goto(url, { waitUntil: 'networkidle', timeout: 120000 });
  await page.waitForTimeout(2000);
  await page.locator('#lireate-home-light-v4, .lh4-root').first().scrollIntoViewIfNeeded().catch(() => {});
  await page.waitForTimeout(400);
  await page.screenshot({ path: file, fullPage: false });
}

for (const { w, h, tag } of homeWidths) {
  const page = await browser.newPage({ viewport: { width: w, height: h || 900 } });
  const url = phase === 'before' ? homeLive : homeLocal;
  await shot(page, path.join(outDir, `home-${tag}-${phase}.png`), url);
  await page.close();
}

for (const { w, h, tag } of newsWidths) {
  const page = await browser.newPage({ viewport: { width: w, height: h || 900 } });
  const url = phase === 'before' ? newsLive : newsLocal;
  await page.goto(url, { waitUntil: 'networkidle', timeout: 120000 });
  await page.waitForTimeout(2000);
  const rubric = page.locator('.lireate-blog-list-card-rubric a').first();
  const rubricText = (await rubric.count()) ? await rubric.textContent() : '';
  await page.screenshot({
    path: path.join(outDir, `news-${tag}-${phase}.png`),
    fullPage: false,
  });
  if (phase === 'after' && /^\s*8\s*$/.test(rubricText || '')) {
    console.error(`FAIL news-${tag}: rubric still shows category id "${rubricText.trim()}"`);
    process.exitCode = 1;
  }
  await page.close();
}

await browser.close();
console.log('OK capture', phase, outDir);
#!/usr/bin/env node
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';

const outDir = process.argv[2];
const base = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
if (!outDir || !base) {
  console.error('Usage: LIREATE_PUBLIC_SITE_URL=... node capture_findtz_no_collapse.mjs <outDir>');
  process.exit(2);
}
fs.mkdirSync(outDir, { recursive: true });

const browser = await chromium.launch({ headless: true });
for (const { w, h, tag } of [
  { w: 1440, h: 900, tag: '1440' },
  { w: 390, h: 844, tag: '390' },
]) {
  const page = await browser.newPage({ viewport: { width: w, height: h } });
  await page.goto(`${base}/findtz/`, { waitUntil: 'networkidle', timeout: 120000 });
  await page.waitForTimeout(2000);
  const collapseVisible = await page.locator('#collapseSide').isVisible().catch(() => false);
  if (collapseVisible) {
    console.error(`FAIL collapse visible at ${tag}`);
    process.exit(1);
  }
  await page.screenshot({ path: path.join(outDir, `findtz-${tag}.png`) });
  await page.close();
}
await browser.close();
console.log('OK findtz no collapse');
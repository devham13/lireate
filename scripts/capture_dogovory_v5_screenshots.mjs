#!/usr/bin/env node
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';

const base = (process.argv[2] || '').replace(/\/$/, '');
const outDir = process.argv[3] || '/opt/cursor/artifacts/dogovory-v5';
if (!base) {
  console.error('Usage: node capture_dogovory_v5_screenshots.mjs <baseUrl> [outDir]');
  process.exit(2);
}
fs.mkdirSync(outDir, { recursive: true });
const url = `${base}/dogovory/`;

const browser = await chromium.launch({ headless: true });
for (const [w, h, tag] of [
  [1440, 900, '1440'],
  [390, 844, '390'],
]) {
  const page = await browser.newPage({ viewport: { width: w, height: h } });
  await page.goto(url, { waitUntil: 'networkidle', timeout: 120000 });
  await page.waitForTimeout(1500);
  for (const mode of ['top', 'full']) {
    if (mode === 'top') {
      await page.evaluate(() => window.scrollTo(0, 0));
      await page.waitForTimeout(300);
    }
    await page.screenshot({
      path: path.join(outDir, `dogovory-${tag}-${mode}.png`),
      fullPage: mode === 'full',
    });
  }
  await page.close();
}
await browser.close();
console.log('saved to', outDir);
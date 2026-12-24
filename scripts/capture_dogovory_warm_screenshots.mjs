#!/usr/bin/env node
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';

const base = (process.argv[2] || '').replace(/\/$/, '');
const outDir = process.argv[3] || '/opt/cursor/artifacts/dogovory-warm';
const label = process.argv[4] || 'after';
const nameVer = process.argv[5] || '';
const verSuffix = nameVer ? `-${nameVer}` : '';

if (!base) {
  console.error('Usage: node capture_dogovory_warm_screenshots.mjs <baseUrl> [outDir] [label]');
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
  const shots =
    nameVer === 'v3' || nameVer === 'v4'
      ? [{ id: 'top', scroll: 0 }]
      : [
          { id: 'top', scroll: 0 },
          { id: 'full', scroll: null },
        ];

  for (const shot of shots) {
    if (shot.scroll === 'mid') {
      await page.evaluate(() => {
        const max = document.documentElement.scrollHeight - window.innerHeight;
        window.scrollTo(0, Math.max(0, max / 2));
      });
      await page.waitForTimeout(900);
    } else if (shot.scroll === 0) {
      await page.evaluate(() => window.scrollTo(0, 0));
      await page.waitForTimeout(300);
    }
    await page.screenshot({
      path: path.join(outDir, `dogovory-${label}-${tag}-${shot.id}${verSuffix}.png`),
      fullPage: shot.id === 'full',
    });
    if ((nameVer === 'v3' || nameVer === 'v4') && tag === '1440' && shot.id === 'top') {
      const nav = await page.$('nav.lx-breadcrumbs--in-page');
      if (nav) {
        const box = await nav.boundingBox();
        if (box) {
          const pad = 24;
          const clip = {
            x: Math.max(0, box.x - pad),
            y: Math.max(0, box.y - pad),
            width: Math.min(w, box.width + pad * 2),
            height: box.height + pad * 2,
          };
          await page.screenshot({
            path: path.join(outDir, `dogovory-${label}-1440-breadcrumbs-crop${verSuffix}.png`),
            clip,
          });
        }
      }
    }
  }
  await page.close();
}
await browser.close();
console.log('saved to', outDir, 'label', label);
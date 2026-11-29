#!/usr/bin/env node
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';

const base = (process.argv[2] || process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
const out = process.argv[3];
if (!base || !out) {
  console.error('Usage: node capture_seo_findtz_ui.mjs <baseUrl> <outDir>');
  process.exit(2);
}
fs.mkdirSync(out, { recursive: true });

const widths = [320, 375, 768, 1440];
const browser = await chromium.launch({ headless: true });
const metrics = [];

for (const w of widths) {
  const page = await browser.newPage({ viewport: { width: w, height: w < 768 ? 800 : 900 } });
  await page.goto(`${base}/findtz/`, { waitUntil: 'domcontentloaded', timeout: 120000 });
  await page.waitForTimeout(2000);
  if (w < 768) {
    const t = page.locator('.lsv7-mobile-toggle, .hamburger').first();
    if (await t.count()) await t.click().catch(() => {});
    await page.waitForTimeout(400);
  }
  await page.screenshot({ path: path.join(out, `findtz-${w}.png`), fullPage: false });
  const m = await page.evaluate(() => {
    const body = getComputedStyle(document.body);
    const p = document.querySelector('main p, .lireate-svc-page p, p');
    const form = document.querySelector('form');
    const scrollX = document.documentElement.scrollWidth > window.innerWidth + 2;
    return {
      bodyFont: body.fontFamily,
      pFont: p ? getComputedStyle(p).fontSize + ' ' + getComputedStyle(p).fontFamily : null,
      inter: document.fonts.check('16px Inter'),
      scrollX,
      hasForm: !!form,
      policyLinks: [...document.querySelectorAll('a[href]')]
        .map((a) => a.getAttribute('href'))
        .filter((h) => h && /private_data|politika_konfidencialnosti/.test(h)),
    };
  });
  metrics.push({ width: w, ...m });
  await page.close();
}

fs.writeFileSync(path.join(out, 'findtz-ui-metrics.json'), JSON.stringify(metrics, null, 2));
console.log(JSON.stringify(metrics, null, 2));
await browser.close();
#!/usr/bin/env node
import { chromium } from 'playwright';
import fs from 'fs';

const base = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
if (!base) {
  console.error('Set LIREATE_PUBLIC_SITE_URL');
  process.exit(2);
}
const browser = await chromium.launch({ headless: true });
const page = await browser.newPage();
await page.goto(`${base}/`, { waitUntil: 'domcontentloaded', timeout: 120000 });
await page.waitForTimeout(2500);

const data = await page.evaluate(() => {
  const legacy = document.getElementById('lireate-home');
  const lh4 = document.querySelector('.lh4-root, .lireate-home-light-v4');
  const out = { hasLegacy: !!legacy, hasLh4: !!lh4, bodyClass: document.body.className };
  if (legacy) {
    const cs = getComputedStyle(legacy);
    out.legacy = {
      display: cs.display,
      visibility: cs.visibility,
      height: cs.height,
      textLen: (legacy.textContent || '').trim().length,
      duplicateH1: (legacy.textContent || '').includes('Зарегистрируем') &&
        !!document.querySelector('.lh4-root h1, h1'),
    };
  }
  return out;
});

fs.mkdirSync('/cursor/stores/self/seo-sprint', { recursive: true });
fs.writeFileSync('/cursor/stores/self/seo-sprint/home-legacy-lireate-home.json', JSON.stringify(data, null, 2));
console.log(JSON.stringify(data, null, 2));
await browser.close();
#!/usr/bin/env node
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';

const base = (process.argv[2] || process.env.LIREATE_PUBLIC_SITE_URL || '').replace(
  /\/$/,
  '',
);
const out = process.argv[3];
if (!base || !out) {
  console.error('Usage: node capture_seo_dogovory_ui.mjs <baseUrl> <outDir>');
  process.exit(2);
}
fs.mkdirSync(out, { recursive: true });

const browser = await chromium.launch({ headless: true });
const page = await browser.newPage({ viewport: { width: 1440, height: 900 } });
await page.goto(`${base}/dogovory/`, {
  waitUntil: 'domcontentloaded',
  timeout: 120000,
});
await page.waitForTimeout(2000);
await page.screenshot({
  path: path.join(out, 'dogovory-1440.png'),
  fullPage: false,
});
const snippet = await page.evaluate(() => {
  const text = document.body.innerText;
  const lic = text.match(/[Лл]ицензи[^\n]{0,120}/g) || [];
  return { licenseMentions: lic.slice(0, 6) };
});
fs.writeFileSync(
  path.join(out, 'dogovory-ui-snippet.json'),
  JSON.stringify(snippet, null, 2),
);
console.log(JSON.stringify(snippet, null, 2));
await browser.close();
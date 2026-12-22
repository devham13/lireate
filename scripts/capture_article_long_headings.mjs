#!/usr/bin/env node
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const OUT = process.env.ARTIFACT_DIR || '/opt/cursor/artifacts';
const BASE = (
  process.env.LIREATE_PUBLIC_SITE_URL ||
  (process.env.PUBLIC_SITE_HOST ? `https://${process.env.PUBLIC_SITE_HOST}` : '')
).replace(/\/$/, '');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const articlePath =
  process.env.LONG_HEADING_ARTICLE_PATH ||
  '/registraciya_tovarnogo_znaka_na_fizicheskoe_lico/';

fs.mkdirSync(OUT, { recursive: true });

const browser = await puppeteer.launch({
  executablePath: chrome,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage'],
});
try {
  for (const [name, vp] of [
    ['v4-article-long-headings-1440.png', { width: 1440, height: 900 }],
    ['v4-article-long-headings-390.png', { width: 390, height: 844, isMobile: true }],
  ]) {
    const page = await browser.newPage();
    await page.setViewport(vp);
    await page.goto(BASE + articlePath, { waitUntil: 'networkidle2', timeout: 120000 });
    await page.screenshot({ path: path.join(OUT, name), fullPage: false });
    await page.close();
  }
} finally {
  await browser.close();
}
console.log('OK', OUT);
#!/usr/bin/env node
/**
 * Локальный захват подвала для footer-unify (preview / php -S).
 * node scripts/capture_footer_unify.mjs <outDir> [before|after]
 */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const REPO = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const base = (process.env.LIREATE_PREVIEW_BASE || 'http://127.0.0.1:8787').replace(/\/$/, '');
const outDir = process.argv[2];
const phase = process.argv[3] || 'after';

if (!outDir) {
  console.error('Usage: LIREATE_PREVIEW_BASE=http://127.0.0.1:8787 node scripts/capture_footer_unify.mjs <outDir> [before|after]');
  process.exit(2);
}
fs.mkdirSync(outDir, { recursive: true });

const pages = [
  { slug: 'uslugi', url: '/template/page/uslugi/_preview/index.php' },
  { slug: 'portfolio', url: '/pages/portfolio/_preview/index.php' },
  { slug: 'reviews', url: '/pages/reviews/_preview/index.php' },
  { slug: 'team', url: '/pages/team/_preview/index.php' },
];
const widths = [1920, 1440, 390];

async function shot(page, file) {
  const footer = page.locator('footer.lx-site-footer');
  await footer.waitFor({ state: 'visible', timeout: 20000 });
  await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight));
  await page.waitForTimeout(400);
  await footer.screenshot({ path: file });
}

async function main() {
  const browser = await chromium.launch();
  for (const { slug, url } of pages) {
    for (const w of widths) {
      const ctx = await browser.newContext({ viewport: { width: w, height: 900 } });
      const page = await ctx.newPage();
      const target = `${base}${url}`;
      const res = await page.goto(target, { waitUntil: 'networkidle' });
      if (!res || res.status() >= 400) {
        throw new Error(`${target} HTTP ${res ? res.status() : 'fail'}`);
      }
      const file = path.join(outDir, `${slug}-footer-${w}-${phase}.png`);
      await shot(page, file);
      await ctx.close();
      console.log('wrote', file);
    }
  }
  await browser.close();
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
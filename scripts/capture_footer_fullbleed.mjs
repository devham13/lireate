#!/usr/bin/env node
/**
 * QA: full-bleed lx-site-footer — локальный router (scripts/light_v4_screenshot_router.php).
 *
 *   LIREATE_PREVIEW_BASE=http://127.0.0.1:8787 \\
 *   node scripts/capture_footer_fullbleed.mjs /opt/cursor/artifacts/footer-fullbleed/after
 */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const base = (process.env.LIREATE_PREVIEW_BASE || 'http://127.0.0.1:8787').replace(/\/$/, '');
const outDir = process.argv[2];
if (!outDir) {
  console.error('Usage: node scripts/capture_footer_fullbleed.mjs <outDir>');
  process.exit(2);
}
fs.mkdirSync(outDir, { recursive: true });

const pages = [
  { slug: 'uslugi', url: '/template/page/uslugi/_preview/index.php' },
  { slug: 'team', url: '/team' },
  { slug: 'contacts', url: '/contacts' },
  { slug: 'reviews', url: '/reviews' },
  { slug: 'portfolio', url: '/portfolio' },
  { slug: 'docs', url: '/docs' },
  { slug: 'blog-article', url: '/blog-article' },
  { slug: 'service-reg-tm', url: '/tm' },
];

const widths = [
  { w: 1920, h: 900 },
  { w: 1440, h: 900 },
  { w: 390, h: 844 },
];

async function scrollToBottom(page) {
  await page.waitForSelector('footer.lx-site-footer', { timeout: 45000 });
  await page.evaluate(async () => {
    const delay = (ms) => new Promise((r) => setTimeout(r, ms));
    let last = 0;
    for (let i = 0; i < 35; i++) {
      window.scrollTo(0, document.documentElement.scrollHeight);
      await delay(160);
      const h = document.documentElement.scrollHeight;
      if (h === last) break;
      last = h;
    }
    window.scrollTo(0, Math.max(0, document.documentElement.scrollHeight - window.innerHeight));
  });
  await page.waitForTimeout(400);
}

async function main() {
  const browser = await chromium.launch({ args: ['--no-sandbox'] });
  for (const { slug, url } of pages) {
    for (const { w, h } of widths) {
      const ctx = await browser.newContext({
        viewport: { width: w, height: h },
        ignoreHTTPSErrors: true,
      });
      const page = await ctx.newPage();
      const target = `${base}${url}`;
      const res = await page.goto(target, { waitUntil: 'domcontentloaded', timeout: 120000 });
      if (!res || res.status() >= 400) {
        throw new Error(`${target} HTTP ${res ? res.status() : 'fail'}`);
      }
      await page.waitForTimeout(800);
      await scrollToBottom(page);
      const file = path.join(outDir, `${slug}-footer-${w}-after.png`);
      await page.screenshot({ path: file, fullPage: false });
      console.log('wrote', file);
      await ctx.close();
    }
  }
  await browser.close();
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
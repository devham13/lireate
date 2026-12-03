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
  { slug: 'partners', url: '/partners' },
  { slug: 'o_kompanii', url: '/o_kompanii' },
  { slug: 'blog-article', url: '/blog-article' },
  { slug: 'service-reg-tm', url: '/tm' },
];

const widths = [
  { w: 1920, h: 900 },
  { w: 1440, h: 900 },
  { w: 390, h: 844 },
];

async function scrollToBottom(page) {
  await page.waitForSelector('footer.lx-site-footer', { timeout: 90000 });
  await page.evaluate(async () => {
    const delay = (ms) => new Promise((r) => setTimeout(r, ms));
    const footer = document.querySelector('footer.lx-site-footer');
    if (!footer) {
      return;
    }
    let last = 0;
    for (let i = 0; i < 80; i++) {
      footer.scrollIntoView({ block: 'end', behavior: 'instant' });
      window.scrollTo(0, document.documentElement.scrollHeight);
      await delay(120);
      const h = document.documentElement.scrollHeight;
      if (h === last) {
        break;
      }
      last = h;
    }
    const maxY = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
    window.scrollTo(0, maxY);
    await delay(200);
    let rect = footer.getBoundingClientRect();
    for (let j = 0; j < 8; j++) {
      if (rect.bottom > window.innerHeight - 2) {
        window.scrollBy(0, rect.bottom - window.innerHeight + 2);
      } else if (rect.top < window.innerHeight - rect.height - 4) {
        window.scrollBy(0, rect.top - (window.innerHeight - rect.height - 2));
      }
      await delay(80);
      rect = footer.getBoundingClientRect();
    }
  });
  await page.waitForTimeout(500);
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
      await page.waitForFunction(
        () =>
          document.body.classList.contains('lsv7-managed') ||
          document.getElementById('leftSideBar'),
        { timeout: 45000 }
      );
      await page.waitForTimeout(800);
      await page.addStyleTag({
        content:
          '.lx-mobile-bar{display:none!important} body.lireate-svc-body{padding-bottom:0!important} body.lireate-svc-body footer.lx-site-footer{padding-bottom:32px!important}',
      });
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
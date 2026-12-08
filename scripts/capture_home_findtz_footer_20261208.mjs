#!/usr/bin/env node
/**
 * Скриншоты подвала: главная (preview), findtz (live + patched CSS), эталон prodlenie (live).
 * node scripts/capture_home_findtz_footer_20261208.mjs /opt/cursor/artifacts/home-findtz-footer-20261208
 */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';
const REPO = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const outDir = process.argv[2] || '/opt/cursor/artifacts/home-findtz-footer-20261208';
const HOST = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');

const widths = [
  { tag: '1440', w: 1440, h: 900 },
  { tag: '390', w: 390, h: 844 },
];

const BRANCH_CSS = [
  'template/page/news/lireate-blog-footer.css',
  'template/page/news/lireate-blog-footer-light-v4.css',
  'template/css/lireate-site-footer-fullbleed-v1.css',
  'pages/services/proverka-tovarnogo-znaka/assets/findtz-topnav-center.css',
];

function readRepo(rel) {
  return fs.readFileSync(path.join(REPO, rel), 'utf8');
}

async function footerShot(page, file) {
  const footer = page.locator('footer.lx-site-footer').first();
  await footer.waitFor({ state: 'visible', timeout: 60000 });
  await footer.scrollIntoViewIfNeeded();
  await page.waitForTimeout(400);
  await footer.screenshot({ path: file });
}

async function captureLive(browser, slug, urlPath, opts = {}) {
  const { patchFindtz = false, patchHomeFooter = false } = opts;
  const findtzCss = patchFindtz ? readRepo(BRANCH_CSS[3]) : '';
  for (const { tag, w, h } of widths) {
    const ctx = await browser.newContext({
      viewport: { width: w, height: h },
      ignoreHTTPSErrors: true,
    });
    await ctx.route('**/*', async (route) => {
      const u = route.request().url();
      if (patchFindtz && u.includes('findtz-topnav-center.css')) {
        return route.fulfill({
          status: 200,
          contentType: 'text/css; charset=utf-8',
          body: findtzCss,
        });
      }
      return route.continue();
    });
    const page = await ctx.newPage();
    await page.goto(`${HOST}${urlPath}`, { waitUntil: 'domcontentloaded', timeout: 120000 });
    if (patchHomeFooter) {
      for (const rel of BRANCH_CSS.slice(0, 3)) {
        await page.addStyleTag({ content: readRepo(rel) });
      }
      await page.evaluate(() => {
        document.body.classList.add('lireate-footer-unify-v1');
      });
    }
    const file = path.join(outDir, `${slug}-${tag}.png`);
    await footerShot(page, file);
    await ctx.close();
    console.log('saved', file);
  }
}

async function main() {
  if (!HOST) {
    console.error('Set LIREATE_PUBLIC_SITE_URL for live captures');
    process.exit(2);
  }
  fs.mkdirSync(outDir, { recursive: true });
  const browser = await chromium.launch();
  try {
    await captureLive(browser, 'home-before', '/', {});
    await captureLive(browser, 'home-after', '/', { patchHomeFooter: true });
    await captureLive(browser, 'findtz-after', '/findtz/', { patchFindtz: true });
    await captureLive(browser, 'prodlenie-ref', '/prodlenie_tovarnogo_znaka/', {});
  } finally {
    await browser.close();
  }
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
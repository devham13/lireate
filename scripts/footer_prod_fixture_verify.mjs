#!/usr/bin/env node
/**
 * Prod parity: saved live HTML + текущий fullbleed CSS (link подменяется на localhost).
 *   LIREATE_PREVIEW_BASE=http://127.0.0.1:8787 node scripts/footer_prod_fixture_verify.mjs
 */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';

const base = (process.env.LIREATE_PREVIEW_BASE || 'http://127.0.0.1:8787').replace(/\/$/, '');
const fixtureDir = '/opt/cursor/artifacts/footer-prod-parity/live-html';
const files = ['reviews.html', 'portfolio.html', 'team.html', 'contacts.html'];

const results = [];
const browser = await chromium.launch({ args: ['--no-sandbox'] });
for (const f of files) {
  const html = fs.readFileSync(path.join(fixtureDir, f), 'utf8');
  const patched = html.replace(
    /lireate-site-footer-fullbleed-v1\.css\?v=[^"'"]+/g,
    'lireate-site-footer-fullbleed-v1.css?v=fixture-parity'
  );
  const ctx = await browser.newContext({ viewport: { width: 1920, height: 900 } });
  const page = await ctx.newPage();
  await page.setContent(patched, { waitUntil: 'domcontentloaded', timeout: 120000 });
  await page.evaluate(
    (href) => {
      const link = document.createElement('link');
      link.rel = 'stylesheet';
      link.href = href;
      document.head.appendChild(link);
    },
    `${base}/template/css/lireate-site-footer-fullbleed-v1.css?v=fixture-parity`
  );
  await page.waitForTimeout(800);
  await page.evaluate(() => {
    if (document.body) {
      document.body.classList.add('lireate-theme-light-v4', 'lsv7-managed', 'lireate-footer-unify-v1');
    }
  });
  const footer = await page.$('footer.lx-site-footer');
  if (!footer) {
    results.push({ file: f, ok: false, reason: 'no footer' });
    await ctx.close();
    continue;
  }
  await footer.scrollIntoViewIfNeeded();
  const rect = await footer.boundingBox();
  const sb = await page.evaluate(() => {
    const el = document.getElementById('leftSideBar');
    return el ? Math.round(el.getBoundingClientRect().right) : 0;
  });
  const ok = rect && Math.abs(rect.x - sb) <= 5 && Math.abs(rect.x + rect.width - page.viewportSize().width) <= 20;
  results.push({ file: f, ok, footerX: rect?.x, footerW: rect?.width, sidebar: sb });
  await ctx.close();
}
await browser.close();
console.log(JSON.stringify(results, null, 2));
const bad = results.filter((r) => !r.ok);
if (bad.length) process.exit(1);
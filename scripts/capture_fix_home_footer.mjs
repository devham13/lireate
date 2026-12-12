#!/usr/bin/env node
/**
 * fix-home-footer-1440.png / fix-home-footer-390.png — live / с подменой parity CSS из ветки.
 */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const REPO = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const HOST = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
const outDir = process.env.LIREATE_ARTIFACT_DIR || '/opt/cursor/artifacts';
const parityCss = fs.readFileSync(
  path.join(REPO, 'template/css/lireate-home-footer-parity-v1.css'),
  'utf8',
);

const widths = [
  { tag: '1440', w: 1440, h: 900 },
  { tag: '390', w: 390, h: 844 },
];

async function main() {
  if (!HOST) {
    console.error('Set LIREATE_PUBLIC_SITE_URL');
    process.exit(2);
  }
  fs.mkdirSync(outDir, { recursive: true });
  const browser = await chromium.launch();
  for (const { tag, w, h } of widths) {
    const ctx = await browser.newContext({
      viewport: { width: w, height: h },
      ignoreHTTPSErrors: true,
    });
    await ctx.route('**/lireate-home-footer-parity-v1.css**', (route) =>
      route.fulfill({
        status: 200,
        contentType: 'text/css; charset=utf-8',
        body: parityCss,
      }),
    );
    const page = await ctx.newPage();
    await page.goto(`${HOST}/`, { waitUntil: 'networkidle', timeout: 120000 });
    await page.evaluate(() => {
      const l = document.createElement('link');
      l.rel = 'stylesheet';
      l.href = '/template/css/lireate-home-footer-parity-v1.css?v=branch-qa';
      document.body.appendChild(l);
    });
    await page.waitForTimeout(400);
    const footer = page.locator('footer.lx-site-footer').first();
    await footer.scrollIntoViewIfNeeded();
    const base = process.env.LIREATE_CAPTURE_PREFIX || 'fix2-home-footer';
    const file = path.join(outDir, `${base}-${tag}.png`);
    await footer.screenshot({ path: file });
    console.log('saved', file);
    await ctx.close();
  }
  const refPage = await browser.newPage({ viewport: { width: 390, height: 844 } });
  await refPage.goto(`${HOST}/prodlenie_tovarnogo_znaka/`, {
    waitUntil: 'networkidle',
    timeout: 120000,
  });
  const refFooter = refPage.locator('footer.lx-site-footer').first();
  await refFooter.scrollIntoViewIfNeeded();
  const refFile = path.join(outDir, 'prodlenie-ref-390.png');
  await refFooter.screenshot({ path: refFile });
  console.log('saved', refFile);
  await refPage.close();
  await browser.close();
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
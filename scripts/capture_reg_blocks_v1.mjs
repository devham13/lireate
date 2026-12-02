#!/usr/bin/env node
/**
 * Скриншоты доработки registraciya: до/после, блоки, viewport + full page.
 * node scripts/capture_reg_blocks_v1.mjs <baseUrl> <outSubdir:before|after>
 */
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';

const baseUrl = (process.argv[2] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const phase = process.argv[3] || 'after';
const outRoot = '/opt/cursor/artifacts/reg-blocks-v1';
const outDir = path.join(outRoot, phase);
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';

fs.mkdirSync(outDir, { recursive: true });

const viewports = [
  { w: 1440, h: 900, tag: '1440' },
  { w: 1280, h: 800, tag: '1280' },
  { w: 768, h: 1024, tag: '768' },
  { w: 390, h: 844, tag: '390' },
  { w: 375, h: 812, tag: '375' },
  { w: 320, h: 568, tag: '320' },
];

const blockIds = [
  { id: 'brand-benefits', file: 'block-brand-benefits' },
  { id: 'check-prep', file: 'block-check-prep' },
  { id: 'pricing-brief', file: 'block-cost-scheme' },
  { id: 'cases', file: 'block-cases' },
  { id: 'expertise-notes', file: 'block-expertise-notes' },
];

const consoleErrors = [];

const browser = await puppeteer.launch({
  executablePath: chrome,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage', '--disable-gpu'],
});

async function prime(page) {
  await page.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
  await page.evaluate(() => {
    document.querySelectorAll('.lx-reveal, .lx-pilot-reveal').forEach((el) => {
      el.classList.add('lx-active', 'is-visible');
      el.style.opacity = '1';
      el.style.transform = 'none';
    });
    document.documentElement.classList.add('lx-no-motion');
  });
  await new Promise((r) => setTimeout(r, 650));
}

async function scrollBlockForShot(page, id) {
  await page.evaluate((blockId) => {
    const el = document.getElementById(blockId);
    if (!el) return;
    const nav = document.querySelector('.lx-nav-shell');
    const navH = nav ? Math.ceil(nav.getBoundingClientRect().height) : 96;
    const top = window.scrollY + el.getBoundingClientRect().top - navH - 20;
    window.scrollTo({ top: Math.max(0, top), behavior: 'instant' });
  }, id);
  await new Promise((r) => setTimeout(r, 450));
}

for (const vp of viewports) {
  const page = await browser.newPage();
  page.on('console', (msg) => {
    if (msg.type() === 'error') consoleErrors.push(`[${vp.tag}] ${msg.text()}`);
  });
  page.on('pageerror', (err) => consoleErrors.push(`[${vp.tag}] ${err.message}`));

  await page.setViewport({ width: vp.w, height: vp.h, deviceScaleFactor: 1 });
  await page.goto(baseUrl, { waitUntil: 'networkidle0', timeout: 120000 });
  await prime(page);

  const overflow = await page.evaluate(() => {
    const de = document.documentElement;
    const table = document.querySelector('#pricing-brief .lx-table-wrap');
    const tableOverflow = table ? table.scrollWidth > table.clientWidth + 2 : false;
    return {
      page: de.scrollWidth > de.clientWidth + 2,
      pricingTable: tableOverflow,
    };
  });

  await page.screenshot({
    path: path.join(outDir, `page-${vp.tag}-viewport.png`),
    fullPage: false,
  });
  await page.screenshot({
    path: path.join(outDir, `page-${vp.tag}-full.png`),
    fullPage: true,
  });

  fs.writeFileSync(
    path.join(outDir, `overflow-${vp.tag}.txt`),
    overflow.page ? 'PAGE_HORIZONTAL_OVERFLOW' : overflow.pricingTable ? 'PRICING_TABLE_INNER_SCROLL' : 'ok',
    'utf8',
  );

  if (vp.tag === '1440' || vp.tag === '390') {
    for (const b of blockIds) {
      const el = await page.$(`#${b.id}`);
      if (!el) {
        fs.writeFileSync(path.join(outDir, `${b.file}-${vp.tag}-MISSING.txt`), 'not found', 'utf8');
        continue;
      }
      await scrollBlockForShot(page, b.id);
      await page.evaluate(() => {
        document.querySelectorAll('.lx-nav-shell, .lx-mobile-bar, .lx-dock').forEach((node) => {
          node.setAttribute('data-lx-capture-hidden', '1');
          node.style.setProperty('visibility', 'hidden', 'important');
        });
      });
      await new Promise((r) => setTimeout(r, 120));
      await el.screenshot({ path: path.join(outDir, `${b.file}-${vp.tag}.png`) });
      await page.evaluate(() => {
        document.querySelectorAll('[data-lx-capture-hidden]').forEach((node) => {
          node.style.removeProperty('visibility');
          node.removeAttribute('data-lx-capture-hidden');
        });
      });
    }
  }

  await page.close();
}

await browser.close();

fs.writeFileSync(
  path.join(outDir, 'console-errors.txt'),
  consoleErrors.length ? consoleErrors.join('\n') : 'none',
  'utf8',
);
console.log('Wrote', outDir);
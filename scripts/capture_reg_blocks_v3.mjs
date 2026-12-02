#!/usr/bin/env node
/** Screenshots polish v3: full 1440/390 + block crops. */
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const baseUrl = (process.argv[2] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const outDir = '/opt/cursor/artifacts/reg-blocks-v3';
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const blocks = [
  'brand-benefits',
  'check-prep',
  'pricing-brief',
  'cases',
  'expertise-notes',
];

fs.mkdirSync(outDir, { recursive: true });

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
  await new Promise((r) => setTimeout(r, 700));
}

async function hideChrome(page) {
  await page.evaluate(() => {
    document.querySelectorAll('.lx-nav-shell, .lx-mobile-bar, .lx-dock').forEach((node) => {
      node.setAttribute('data-lx-capture-hidden', '1');
      node.style.setProperty('visibility', 'hidden', 'important');
    });
  });
}

async function showChrome(page) {
  await page.evaluate(() => {
    document.querySelectorAll('[data-lx-capture-hidden]').forEach((node) => {
      node.style.removeProperty('visibility');
      node.removeAttribute('data-lx-capture-hidden');
    });
  });
}

async function scrollBlock(page, id) {
  await page.evaluate((blockId) => {
    const el = document.getElementById(blockId);
    if (!el) return;
    const nav = document.querySelector('.lx-nav-shell');
    const navH = nav ? Math.ceil(nav.getBoundingClientRect().height) : 96;
    const top = window.scrollY + el.getBoundingClientRect().top - navH - 24;
    window.scrollTo({ top: Math.max(0, top), behavior: 'instant' });
  }, id);
  await new Promise((r) => setTimeout(r, 450));
}

for (const vp of [
  { w: 1440, h: 900, tag: '1440' },
  { w: 390, h: 844, tag: '390' },
]) {
  const page = await browser.newPage();
  await page.setViewport({ width: vp.w, height: vp.h });
  await page.goto(baseUrl, { waitUntil: 'networkidle0', timeout: 120000 });
  await prime(page);
  await page.screenshot({ path: path.join(outDir, `page-${vp.tag}-full.png`), fullPage: true });

  for (const id of blocks) {
    const el = await page.$(`#${id}`);
    if (!el) continue;
    await scrollBlock(page, id);
    await hideChrome(page);
    await new Promise((r) => setTimeout(r, 120));
    await el.screenshot({ path: path.join(outDir, `block-${id}-${vp.tag}.png`) });
    await showChrome(page);
  }
  await page.close();
}

await browser.close();
console.log('Wrote', outDir);
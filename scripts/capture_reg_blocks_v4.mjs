#!/usr/bin/env node
/** Screenshots v4: main-column clip on 1440 block shots. */
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';

const baseUrl = (process.argv[2] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const outDir = '/opt/cursor/artifacts/reg-blocks-v4';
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

async function shotBlock(page, id, tag) {
  await scrollBlock(page, id);
  await hideChrome(page);
  await new Promise((r) => setTimeout(r, 120));
  const clip = await page.evaluate((blockId) => {
    const el = document.getElementById(blockId);
    const main = document.querySelector('.lireate-svc-page') || el;
    if (!el || !main) return null;
    const er = el.getBoundingClientRect();
    const mr = main.getBoundingClientRect();
    const pad = 12;
    const x = Math.max(0, Math.floor(mr.left - pad));
    const y = Math.max(0, Math.floor(er.top - pad));
    const w = Math.min(window.innerWidth - x, Math.ceil(mr.width + pad * 2));
    const h = Math.min(Math.ceil(er.height + pad * 2), 1600);
    if (w < 40 || h < 40) return null;
    return { x, y, width: w, height: h };
  }, id);
  const out = path.join(outDir, `block-${id}-${tag}.png`);
  if (clip) {
    await page.screenshot({ path: out, clip });
  } else {
    const el = await page.$(`#${id}`);
    if (el) await el.screenshot({ path: out });
  }
  await showChrome(page);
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
  if (vp.tag === '1440') {
      await shotBlock(page, id, '1440');
    } else {
      await scrollBlock(page, id);
      await hideChrome(page);
      await new Promise((r) => setTimeout(r, 120));
      const el2 = await page.$(`#${id}`);
      if (el2) await el2.screenshot({ path: path.join(outDir, `block-${id}-390.png`) });
      await showChrome(page);
    }
  }
  await page.close();
}

await browser.close();
console.log('Wrote', outDir);
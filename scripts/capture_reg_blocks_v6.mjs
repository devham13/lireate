#!/usr/bin/env node
/** v6: блок-скрины по id (scrollIntoView), варианты ?regv=a|b */
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';

const baseUrl = (process.argv[2] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const blocks = ['brand-benefits', 'cases', 'pricing-brief'];
const variants = ['a', 'b'];
const rootOut = '/opt/cursor/artifacts/reg-blocks-v6';

fs.mkdirSync(rootOut, { recursive: true });

const browser = await puppeteer.launch({
  executablePath: chrome,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage', '--disable-gpu'],
});

async function prime(page) {
  await page.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
  await page.evaluate(() => {
    document.documentElement.classList.add('lx-no-motion', 'lx-reg-motion-ready', 'lx-reg-motion-off');
    document.querySelectorAll('[data-lx-reg-reveal]').forEach((el) => {
      el.classList.add('lx-reg-reveal-visible', 'lx-reg-reveal-armed');
    });
    document.querySelectorAll('[data-lx-reg-stagger] > *').forEach((el) => {
      el.classList.add('lx-reg-stagger-visible');
    });
  });
  await new Promise((r) => setTimeout(r, 500));
}

async function scrollToBlock(page, id) {
  await page.evaluate((blockId) => {
    const el = document.getElementById(blockId);
    if (!el) return false;
    const nav = document.querySelector('.lx-nav-shell');
    const navH = nav ? Math.ceil(nav.getBoundingClientRect().height) : 96;
    el.scrollIntoView({ block: 'start', behavior: 'instant' });
    window.scrollBy(0, -navH - 8);
    return true;
  }, id);
  await page.waitForFunction(
    (blockId) => {
      const el = document.getElementById(blockId);
      if (!el) return false;
      const nav = document.querySelector('.lx-nav-shell');
      const navH = nav ? nav.getBoundingClientRect().height : 96;
      const top = el.getBoundingClientRect().top;
      return top >= navH - 4 && top <= navH + 80;
    },
    { timeout: 8000 },
    id
  ).catch(() => {});
  await new Promise((r) => setTimeout(r, 350));
}

async function hideChrome(page) {
  await page.evaluate(() => {
    document.querySelectorAll('.lx-nav-shell, .lx-mobile-bar, .lx-dock, .lx-reg-v6-preview-switch').forEach((node) => {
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

async function shotBlock(page, id, tag, outDir) {
  await scrollToBlock(page, id);
  await hideChrome(page);
  await new Promise((r) => setTimeout(r, 120));
  const handle = await page.$(`#${id}`);
  const out = path.join(outDir, `block-${id}-${tag}.png`);
  if (handle) {
    await handle.screenshot({ path: out });
  }
  await showChrome(page);
}

for (const variant of variants) {
  const outDir = path.join(rootOut, variant);
  fs.mkdirSync(outDir, { recursive: true });
  const url = baseUrl + (baseUrl.includes('?') ? '&' : '?') + 'regv=' + variant;

  for (const vp of [
    { w: 1440, h: 900, tag: '1440' },
    { w: 390, h: 844, tag: '390' },
  ]) {
    const page = await browser.newPage();
    await page.setViewport({ width: vp.w, height: vp.h });
    await page.goto(url, { waitUntil: 'networkidle0', timeout: 120000 });
    await prime(page);
    for (const id of blocks) {
      if (!(await page.$(`#${id}`))) continue;
      await shotBlock(page, id, vp.tag, outDir);
    }
    await page.close();
  }
}

await browser.close();
console.log('Wrote', rootOut);
#!/usr/bin/env node
/** v7: блок-скрины после settle анимаций */
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';

const baseUrl = (process.argv[2] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const blocks = ['brand-benefits', 'cases', 'pricing-brief'];
const variants = ['c', 'd', 'e'];
const rootOut = '/opt/cursor/artifacts/reg-blocks-v8';

fs.mkdirSync(rootOut, { recursive: true });

const browser = await puppeteer.launch({
  executablePath: chrome,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage', '--disable-gpu'],
});

async function settle(page) {
  await page.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
  await page.evaluate(() => {
    document.documentElement.classList.add('lx-no-motion', 'lx-reg-motion-ready', 'lx-reg-motion-off');
    document.querySelectorAll('[data-lx-reg-reveal]').forEach((el) => {
      el.classList.add('lx-reg-reveal-visible', 'lx-reg-reveal-armed');
    });
    document.querySelectorAll('[data-lx-reg-stagger] > *').forEach((el) => {
      el.classList.add('lx-reg-stagger-visible');
    });
    document.querySelectorAll('.lx-reg-brand-aside-list li').forEach((li) => {
      li.classList.remove('lx-reg-aside-queued');
      li.classList.add('lx-reg-aside-in');
    });
    document.querySelectorAll('.lx-reveal').forEach((el) => el.classList.add('lx-active'));
    document.querySelectorAll('[data-lx-reg-e-journey]').forEach((el) => el.classList.add('lx-reg-e-journey--visible'));
    document.querySelectorAll('[data-lx-reg-d-card]').forEach((card, idx) => {
      const btn = card.querySelector('[data-lx-reg-d-toggle]');
      const body = card.querySelector('.lx-reg-d-card-body');
      if (!btn || !body) return;
      const open = idx === 0;
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open) body.removeAttribute('hidden');
      else body.setAttribute('hidden', '');
    });
    const layoutMatch = document.body.className.match(/\blx-reg-layout-([cde])\b/);
    const layoutV = layoutMatch ? layoutMatch[1] : '';
    document.querySelectorAll('[data-lx-reg-brand-panel]').forEach((panel) => {
      panel.removeAttribute('hidden');
      panel.classList.remove('lx-reg-panel-leave');
      if (layoutV === 'e') {
        const on = panel.getAttribute('data-lx-reg-brand-panel') === 'mp';
        panel.classList.toggle('lx-reg-brand-panel--active', on);
        panel.classList.toggle('lx-reg-panel-active', on);
        panel.style.opacity = on ? '1' : '0';
        panel.style.visibility = on ? 'visible' : 'hidden';
        panel.style.position = on ? 'relative' : 'absolute';
        panel.style.pointerEvents = on ? 'auto' : 'none';
      } else if (layoutV === 'd') {
        panel.classList.add('lx-reg-brand-panel--active', 'lx-reg-panel-active');
        panel.style.opacity = '1';
        panel.style.visibility = 'visible';
        panel.style.position = 'relative';
      }
    });
    const mp = document.getElementById('lx-reg-brand-tab-mp');
    if (mp && layoutV === 'e') mp.checked = true;
  });
  await new Promise((r) => setTimeout(r, 1200));
}

async function scrollToBlock(page, id) {
  await page.evaluate((blockId) => {
    const el = document.getElementById(blockId);
    if (!el) return;
    const nav = document.querySelector('.lx-nav-shell');
    const navH = nav ? Math.ceil(nav.getBoundingClientRect().height) : 96;
    el.scrollIntoView({ block: 'start', behavior: 'instant' });
    window.scrollBy(0, -navH - 8);
  }, id);
  await new Promise((r) => setTimeout(r, 450));
}

async function hideChrome(page) {
  await page.evaluate(() => {
    document.querySelectorAll('.lx-nav-shell, .lx-mobile-bar, .lx-dock, .lx-reg-v6-preview-switch').forEach((node) => {
      node.style.setProperty('visibility', 'hidden', 'important');
    });
  });
}

async function showChrome(page) {
  await page.evaluate(() => {
    document.querySelectorAll('.lx-nav-shell, .lx-mobile-bar, .lx-dock, .lx-reg-v6-preview-switch').forEach((node) => {
      node.style.removeProperty('visibility');
    });
  });
}

async function shotBlock(page, id, tag, outDir) {
  await scrollToBlock(page, id);
  await hideChrome(page);
  await new Promise((r) => setTimeout(r, 150));
  const handle = await page.$(`#${id}`);
  if (handle) {
    await handle.screenshot({ path: path.join(outDir, `block-${id}-${tag}.png`) });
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
    await settle(page);
    for (const id of blocks) {
      if (await page.$(`#${id}`)) {
        await shotBlock(page, id, vp.tag, outDir);
      }
    }
    await page.close();
  }
}

await browser.close();
console.log('Wrote', rootOut);
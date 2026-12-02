#!/usr/bin/env node
/** v10: C/D brand-benefits — settle без «все панели активны» */
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';

const baseUrl = (process.argv[2] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const variants = ['c', 'd'];
const rootOut = '/opt/cursor/artifacts/reg-blocks-v10';

fs.mkdirSync(rootOut, { recursive: true });

const browser = await puppeteer.launch({
  executablePath: chrome,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage', '--disable-gpu'],
});

async function settle(page, variant) {
  await page.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
  await page.evaluate((v) => {
    document.documentElement.classList.add('lx-no-motion', 'lx-reg-motion-ready', 'lx-reg-motion-off');
    document.querySelectorAll('[data-lx-reg-reveal]').forEach((el) => {
      el.classList.add('lx-reg-reveal-visible', 'lx-reg-reveal-armed');
    });
    document.querySelectorAll('.lx-reg-brand-aside-list li').forEach((li) => {
      li.classList.remove('lx-reg-aside-queued');
      li.classList.add('lx-reg-aside-in');
    });
    document.querySelectorAll('[data-lx-reg-e-journey]').forEach((el) => el.classList.add('lx-reg-e-journey--visible'));

    document.querySelectorAll('[data-lx-reg-brand-panel]').forEach((panel) => {
      panel.style.removeProperty('opacity');
      panel.style.removeProperty('visibility');
      panel.style.removeProperty('position');
      panel.style.removeProperty('pointer-events');
      panel.style.removeProperty('height');
    });

    if (v === 'd') {
      document.querySelectorAll('[data-lx-reg-d-card]').forEach((card, idx) => {
        const btn = card.querySelector('[data-lx-reg-d-toggle]');
        const body = card.querySelector('.lx-reg-d-card-body');
        if (!btn || !body) return;
        const open = idx === 0;
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) body.removeAttribute('hidden');
        else body.setAttribute('hidden', '');
      });
    } else {
      const mp = document.getElementById('lx-reg-brand-tab-mp');
      if (mp) {
        mp.checked = true;
        mp.dispatchEvent(new Event('change', { bubbles: true }));
      }
    }
  }, variant);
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

async function assertOnePanel(page, variant, tag) {
  const ok = await page.evaluate((v) => {
    const root = document.querySelector('#brand-benefits');
    if (!root || v === 'd') {
      const open = root ? root.querySelectorAll('.lx-reg-d-card-body:not([hidden])').length : 0;
      return v === 'd' ? open === 1 : false;
    }
    let count = 0;
    root.querySelectorAll('[data-lx-reg-brand-panel]').forEach((p) => {
      const s = getComputedStyle(p);
      const r = p.getBoundingClientRect();
      if (s.display === 'none' || s.visibility === 'hidden') return;
      if (parseFloat(s.opacity) < 0.2) return;
      if (r.height < 48) return;
      count += 1;
    });
    return count === 1;
  }, variant);
  if (!ok) throw new Error(`capture preflight failed: regv=${variant} ${tag} visible panels != 1`);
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
    await settle(page, variant);
    await assertOnePanel(page, variant, vp.tag);
    await scrollToBlock(page, 'brand-benefits');
    await hideChrome(page);
    await new Promise((r) => setTimeout(r, 150));
    const handle = await page.$('#brand-benefits');
    if (handle) {
      await handle.screenshot({ path: path.join(outDir, `block-brand-benefits-${vp.tag}.png`) });
    }
    await showChrome(page);
    await page.close();
  }
}

await browser.close();
console.log('Wrote', rootOut);
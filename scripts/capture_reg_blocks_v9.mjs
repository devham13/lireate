#!/usr/bin/env node
/** v9: только изменённые скрины (brand-benefits C/D) после settle */
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';

const baseUrl = (process.argv[2] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const blocks = ['brand-benefits'];
const variants = ['c', 'd'];
const rootOut = '/opt/cursor/artifacts/reg-blocks-v9';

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
    document.querySelectorAll('.lx-reg-brand-aside-list li').forEach((li) => {
      li.classList.remove('lx-reg-aside-queued');
      li.classList.add('lx-reg-aside-in');
    });
    const layoutMatch = document.body.className.match(/\blx-reg-layout-([cde])\b/);
    const layoutV = layoutMatch ? layoutMatch[1] : '';
    if (layoutV === 'd') {
      document.querySelectorAll('[data-lx-reg-d-card]').forEach((card, idx) => {
        const btn = card.querySelector('[data-lx-reg-d-toggle]');
        const body = card.querySelector('.lx-reg-d-card-body');
        if (!btn || !body) return;
        const open = idx === 0;
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) body.removeAttribute('hidden');
        else body.setAttribute('hidden', '');
      });
    } else if (layoutV === 'c' || layoutV === 'e') {
      const mp = document.getElementById('lx-reg-brand-tab-mp');
      if (mp) {
        mp.checked = true;
        mp.dispatchEvent(new Event('change', { bubbles: true }));
      }
    }
  });
  await new Promise((r) => setTimeout(r, 1200));
}

async function verifyComputed(page) {
  const checks = await page.evaluate(() => {
    const lead = document.querySelector('#brand-benefits.lx-reg-brand--vc .lx-reg-brand-lead');
    const tabs = [...document.querySelectorAll('#brand-benefits.lx-reg-brand--vc .lx-reg-brand-tablist .lx-reg-brand-tab')];
    const inactive = tabs.filter((t) => t.getAttribute('aria-selected') !== 'true' && !t.matches('[for="lx-reg-brand-tab-mp"]') || true);
    const firstInactive = tabs.find((t) => {
      const id = t.getAttribute('for');
      const checked = document.getElementById(id.replace('lx-reg-brand-tab-', 'lx-reg-brand-tab-'))?.checked;
      return id && !document.querySelector(`#${id}`)?.checked;
    });
    const tab2 = document.querySelector('label[for="lx-reg-brand-tab-product"]');
    return {
      leadColor: lead ? getComputedStyle(lead).color : null,
      tab2Color: tab2 ? getComputedStyle(tab2).color : null,
      tab2Bg: tab2 ? getComputedStyle(tab2).backgroundColor : null,
    };
  });
  console.log('computed', JSON.stringify(checks));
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
    if (variant === 'c') await verifyComputed(page);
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
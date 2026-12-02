#!/usr/bin/env node
/** Final C5: только brand-benefits 1440/390 */
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';
import assert from 'node:assert/strict';

const baseUrl = (process.argv[2] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const blockId = 'brand-benefits';
const wantHeading = 'Что даст регистрация вашему бренду';
const rootOut = '/opt/cursor/artifacts/reg-blocks-final-c5';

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
    document.querySelectorAll('[data-lx-reg-brand-panel]').forEach((panel) => {
      panel.style.removeProperty('opacity');
      panel.style.removeProperty('visibility');
      panel.style.removeProperty('position');
      panel.style.removeProperty('pointer-events');
      panel.style.removeProperty('height');
    });
    const mp = document.getElementById('lx-reg-brand-tab-mp');
    if (mp) {
      mp.checked = true;
      mp.dispatchEvent(new Event('change', { bubbles: true }));
    }
  });
  await new Promise((r) => setTimeout(r, 800));
}

async function scrollToBlock(page) {
  await page.evaluate((id) => {
    const el = document.getElementById(id);
    if (!el) return;
    const nav = document.querySelector('.lx-nav-shell');
    const navH = nav ? Math.ceil(nav.getBoundingClientRect().height) : 96;
    el.scrollIntoView({ block: 'start', behavior: 'instant' });
    window.scrollBy(0, -navH - 8);
  }, blockId);
  await new Promise((r) => setTimeout(r, 450));
}

async function assertBlock(page, tag) {
  const info = await page.evaluate(
    ({ id, want }) => {
      const el = document.getElementById(id);
      const h2 = el?.querySelector('h2');
      const text = (h2?.textContent || '').replace(/\s+/g, ' ').trim();
      return { ok: text.includes(want), text };
    },
    { id: blockId, want: wantHeading }
  );
  assert.ok(info.ok, `${tag}: h2="${info.text}"`);
}

async function hideChrome(page) {
  await page.evaluate(() => {
    document
      .querySelectorAll(
        '.lx-nav-shell, .lx-mobile-bar, .lx-dock, .lx-reg-v6-preview-switch, .lx-reg-layout-switcher, [data-lx-reg-preview]'
      )
      .forEach((node) => {
        node.style.setProperty('visibility', 'hidden', 'important');
      });
  });
}

async function showChrome(page) {
  await page.evaluate(() => {
    document
      .querySelectorAll(
        '.lx-nav-shell, .lx-mobile-bar, .lx-dock, .lx-reg-v6-preview-switch, .lx-reg-layout-switcher, [data-lx-reg-preview]'
      )
      .forEach((node) => {
        node.style.removeProperty('visibility');
        node.style.removeProperty('pointer-events');
      });
  });
}

for (const vp of [
  { w: 1440, h: 900, tag: '1440' },
  { w: 390, h: 844, tag: '390' },
]) {
  const page = await browser.newPage();
  await page.setViewport({ width: vp.w, height: vp.h, deviceScaleFactor: 1 });
  await page.goto(baseUrl, { waitUntil: 'networkidle0', timeout: 120000 });
  await settle(page);
  await scrollToBlock(page);
  await assertBlock(page, vp.tag);
  await hideChrome(page);
  const clip = await page.evaluate((id) => {
    const el = document.getElementById(id);
    const rect = el.getBoundingClientRect();
    return {
      x: 0,
      y: Math.max(0, Math.floor(window.scrollY + rect.top)),
      width: Math.round(window.innerWidth),
      height: Math.max(1, Math.ceil(rect.height)),
    };
  }, blockId);
  const outPath = path.join(rootOut, `block-brand-benefits-${vp.tag}.png`);
  await page.screenshot({ path: outPath, clip, captureBeyondViewport: true, type: 'png' });
  if (vp.tag === '390') {
    const buf = fs.readFileSync(outPath);
    assert.strictEqual(buf.readUInt32BE(16), 390, 'PNG width 390');
  }
  await showChrome(page);
  console.log('OK', path.basename(outPath));
  await page.close();
}

await browser.close();
console.log('Wrote', rootOut);
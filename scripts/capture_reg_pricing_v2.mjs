#!/usr/bin/env node
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';
import assert from 'node:assert/strict';

const phase = process.argv[2];
const allowed = new Set(['before', 'after', 'after-closed', 'after-open']);
assert.ok(allowed.has(phase), 'usage: before|after|after-closed|after-open [url]');
const baseUrl = (process.argv[3] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const rootOut = '/opt/cursor/artifacts/reg-pricing-v2';

fs.mkdirSync(rootOut, { recursive: true });

const browser = await puppeteer.launch({
  executablePath: chrome,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage', '--disable-gpu'],
});

function motionOff(page, ph) {
  return page.evaluate((phase) => {
    document.documentElement.classList.add('lx-no-motion');
    document.querySelectorAll('.lx-reveal').forEach((el) => el.classList.add('lx-active'));
    document.querySelectorAll('[data-lx-reg-reveal]').forEach((el) => {
      el.classList.add('lx-reg-reveal-visible', 'lx-reg-reveal-armed');
    });
    document.querySelectorAll('[data-lx-reg-stagger] > *').forEach((el) => {
      el.classList.add('lx-reg-stagger-visible');
    });
    document.querySelectorAll('[data-lx-reg-count]').forEach((el) => {
      el.setAttribute('data-lx-reg-count-done', '1');
    });
    if (phase === 'after-open') {
      document.querySelectorAll('#pricing .lx-reg-pricing-v2-tile').forEach((el) => el.removeAttribute('open'));
      const openEl =
        document.querySelector('#pricing-mkty-examples') || document.querySelector('#pricing .lx-reg-pricing-v2-tile');
      if (openEl) openEl.setAttribute('open', '');
    } else if (phase === 'after-closed' || phase === 'after') {
      document.querySelectorAll('#pricing .lx-reg-pricing-v2-tile').forEach((el) => el.removeAttribute('open'));
    }
  }, ph);
}

for (const vp of [
  { w: 1440, h: 900, tag: '1440' },
  { w: 390, h: 844, tag: '390' },
]) {
  const page = await browser.newPage();
  await page.setViewport({ width: vp.w, height: vp.h, deviceScaleFactor: 1 });
  await page.goto(baseUrl, { waitUntil: 'networkidle0', timeout: 120000 });
  await page.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
  await motionOff(page, phase);

  const clip = await page.evaluate((ph) => {
    const root = document.querySelector(ph === 'before' ? '#pricing' : '.lx-reg-pricing-v2');
    if (!root) return null;
    if (ph === 'before') {
      const label = root.querySelector('.lx-section-label');
      const grid = root.querySelector('.lx-price-grid');
      if (label && grid) {
        const top = label.getBoundingClientRect().top + window.scrollY;
        const nextP = grid.nextElementSibling;
        const end =
          nextP && nextP.tagName === 'P'
            ? nextP.getBoundingClientRect().bottom + window.scrollY
            : grid.getBoundingClientRect().bottom + window.scrollY;
        return {
          x: 0,
          y: Math.max(0, Math.floor(top - 12)),
          width: Math.round(window.innerWidth),
          height: Math.ceil(end - top + 32),
        };
      }
    }
    root.scrollIntoView({ block: 'start', behavior: 'instant' });
    const nav = document.querySelector('.lx-nav-shell');
    const navH = nav ? Math.ceil(nav.getBoundingClientRect().height) : 96;
    window.scrollBy(0, -navH - 8);
    const rect = root.getBoundingClientRect();
    const y = Math.max(0, Math.floor(window.scrollY + rect.top));
    const h = Math.min(Math.ceil(rect.height + 24), ph === 'after-open' ? 1400 : 1200);
    return { x: 0, y, width: Math.round(window.innerWidth), height: h };
  }, phase);

  assert.ok(clip, 'clip missing');
  const suffix = phase === 'before' ? 'before' : phase === 'after' ? 'after' : phase;
  const out = path.join(rootOut, `pricing-fees-${suffix}-${vp.tag}.png`);
  await page.screenshot({ path: out, clip, captureBeyondViewport: true, type: 'png' });
  if (vp.tag === '390') assert.strictEqual(fs.readFileSync(out).readUInt32BE(16), 390);
  console.log('OK', path.basename(out), clip.y, clip.height);
  await page.close();
}

await browser.close();
console.log('Wrote', rootOut, phase);
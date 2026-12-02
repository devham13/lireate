#!/usr/bin/env node
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';
import assert from 'node:assert/strict';

const phase = process.argv[2];
assert.ok(phase === 'before' || phase === 'after-closed' || phase === 'after-open', 'usage: before|after-closed|after-open');
const baseUrl = (process.argv[3] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const rootOut = '/opt/cursor/artifacts/reg-risks-cards';
fs.mkdirSync(rootOut, { recursive: true });

const browser = await puppeteer.launch({
  executablePath: chrome,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage', '--disable-gpu'],
});

for (const vp of [
  { w: 1440, h: 900, tag: '1440' },
  { w: 390, h: 844, tag: '390' },
]) {
  const page = await browser.newPage();
  await page.setViewport({ width: vp.w, height: vp.h, deviceScaleFactor: 1 });
  await page.goto(baseUrl, { waitUntil: 'networkidle0', timeout: 120000 });
  await page.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
  await page.evaluate((ph) => {
    document.documentElement.classList.add('lx-no-motion');
    document.querySelectorAll('.lx-reveal').forEach((el) => el.classList.add('lx-active'));
    document.querySelectorAll('[data-lx-reg-stagger] > *').forEach((el) => el.classList.add('lx-reg-stagger-visible'));
    if (ph === 'after-open') {
      const d = document.querySelector('#risks .lx-reg-risks-details');
      if (d) d.setAttribute('open', '');
    } else if (ph !== 'before') {
      document.querySelectorAll('#risks .lx-reg-risks-details').forEach((el) => el.removeAttribute('open'));
    }
  }, phase);

  const clip = await page.evaluate((ph) => {
    const sec = document.getElementById('risks');
    if (!sec) return null;
    let topEl = sec.querySelector('h2');
    let bottomEl = sec;
    if (ph === 'before') {
      const h3s = sec.querySelectorAll(':scope > h3');
      if (h3s.length) bottomEl = h3s[h3s.length - 1].nextElementSibling || h3s[h3s.length - 1];
      else bottomEl = sec.querySelector('p:last-of-type') || sec;
    } else {
      bottomEl = sec.querySelector('.lx-reg-risks-cards') || sec;
    }
    topEl.scrollIntoView({ block: 'start', behavior: 'instant' });
    const nav = document.querySelector('.lx-nav-shell');
    const navH = nav ? Math.ceil(nav.getBoundingClientRect().height) : 96;
    window.scrollBy(0, -navH - 8);
    const top = (topEl || sec).getBoundingClientRect().top + window.scrollY;
    const bottom = bottomEl.getBoundingClientRect().bottom + window.scrollY;
    return {
      x: 0,
      y: Math.max(0, Math.floor(top - 8)),
      width: Math.round(window.innerWidth),
      height: Math.min(Math.ceil(bottom - top + 20), ph === 'after-open' ? 900 : 1100),
    };
  }, phase);

  assert.ok(clip, 'clip missing');
  const out = path.join(rootOut, `risks-${phase}-${vp.tag}.png`);
  await page.screenshot({ path: out, clip, captureBeyondViewport: true, type: 'png' });
  if (vp.tag === '390') assert.strictEqual(fs.readFileSync(out).readUInt32BE(16), 390);
  console.log('OK', path.basename(out));
  await page.close();
}

await browser.close();
console.log('Wrote', rootOut, phase);
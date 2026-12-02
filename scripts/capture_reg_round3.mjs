#!/usr/bin/env node
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';
import assert from 'node:assert/strict';

const baseUrl = (process.argv[2] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const rootOut = '/opt/cursor/artifacts/reg-round3';
fs.mkdirSync(rootOut, { recursive: true });

const browser = await puppeteer.launch({
  executablePath: chrome,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage', '--disable-gpu'],
});

async function prep(page, opts = {}) {
  await page.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
  await page.evaluate((o) => {
    document.documentElement.classList.add('lx-no-motion', 'lx-reg-motion-off');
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
    document.querySelectorAll('#pricing .lx-reg-pricing-v2-card').forEach((el) => {
      el.style.opacity = '1';
      el.style.transform = 'none';
    });
    if (o.pricingOpen) {
      document.querySelectorAll('#pricing .lx-reg-pricing-v2-tile').forEach((el) => el.removeAttribute('open'));
      const mk = document.querySelector('#pricing-mkty-examples');
      if (mk) mk.setAttribute('open', '');
    } else {
      document.querySelectorAll('#pricing .lx-reg-pricing-v2-tile').forEach((el) => el.removeAttribute('open'));
    }
    if (o.risksOpen) {
      const d = document.querySelector('#risks .lx-reg-risks-details');
      if (d) d.setAttribute('open', '');
    }
  }, opts);
  await new Promise((r) => setTimeout(r, 120));
}

async function clipAndShot(page, name, getClip) {
  const clip = await page.evaluate(getClip);
  assert.ok(clip, `clip missing: ${name}`);
  const out = path.join(rootOut, name);
  await page.screenshot({ path: out, clip, captureBeyondViewport: true, type: 'png' });
  if (name.includes('-390')) {
    assert.strictEqual(fs.readFileSync(out).readUInt32BE(16), 390);
  }
  console.log('OK', name, clip.height);
}

for (const vp of [
  { w: 1440, h: 900, tag: '1440' },
  { w: 390, h: 844, tag: '390' },
]) {
  for (const [label, prepOpts, clipFn] of [
    [
      `trust-region-after-${vp.tag}.png`,
      {},
      () => {
        const when = document.getElementById('when');
        const pricing = document.getElementById('pricing');
        if (!when || !pricing) return null;
        const trust = document.getElementById('trust');
        const topEl = when.querySelector('.lx-section-label') || when;
        topEl.scrollIntoView({ block: 'start', behavior: 'instant' });
        const nav = document.querySelector('.lx-nav-shell');
        const navH = nav ? Math.ceil(nav.getBoundingClientRect().height) : 96;
        window.scrollBy(0, -navH - 8);
        const top = topEl.getBoundingClientRect().top + window.scrollY - (trust ? 0 : 0);
        const grid = document.querySelector('.lx-reg-pricing-v2-grid') || document.querySelector('.lx-price-grid');
        const foot = pricing.querySelector('.lx-reg-pricing-v2-footnote');
        const bottomEl = foot || grid || pricing;
        const bottom = bottomEl.getBoundingClientRect().bottom + window.scrollY;
        return {
          x: 0,
          y: Math.max(0, Math.floor(top - 12)),
          width: Math.round(window.innerWidth),
          height: Math.min(Math.ceil(bottom - top + 32), 2200),
        };
      },
    ],
    [
      `pricing-closed-${vp.tag}.png`,
      {},
      () => {
        const el = document.querySelector('.lx-reg-pricing-v2');
        if (!el) return null;
        el.scrollIntoView({ block: 'start', behavior: 'instant' });
        const nav = document.querySelector('.lx-nav-shell');
        const navH = nav ? Math.ceil(nav.getBoundingClientRect().height) : 96;
        window.scrollBy(0, -navH - 8);
        const rect = el.getBoundingClientRect();
        return {
          x: 0,
          y: Math.max(0, Math.floor(window.scrollY + rect.top)),
          width: Math.round(window.innerWidth),
          height: Math.min(Math.ceil(rect.height + 24), 1200),
        };
      },
    ],
    [
      `pricing-open-${vp.tag}.png`,
      { pricingOpen: true },
      () => {
        const el = document.querySelector('.lx-reg-pricing-v2');
        if (!el) return null;
        el.scrollIntoView({ block: 'start', behavior: 'instant' });
        const nav = document.querySelector('.lx-nav-shell');
        const navH = nav ? Math.ceil(nav.getBoundingClientRect().height) : 96;
        window.scrollBy(0, -navH - 8);
        const rect = el.getBoundingClientRect();
        return {
          x: 0,
          y: Math.max(0, Math.floor(window.scrollY + rect.top)),
          width: Math.round(window.innerWidth),
          height: Math.min(Math.ceil(rect.height + 24), 1400),
        };
      },
    ],
    [
      `risks-open-${vp.tag}.png`,
      { risksOpen: true },
      () => {
        const sec = document.getElementById('risks');
        if (!sec) return null;
        const h2 = sec.querySelector('h2');
        h2.scrollIntoView({ block: 'start', behavior: 'instant' });
        const nav = document.querySelector('.lx-nav-shell');
        const navH = nav ? Math.ceil(nav.getBoundingClientRect().height) : 96;
        window.scrollBy(0, -navH - 8);
        const top = h2.getBoundingClientRect().top + window.scrollY;
        const cards = sec.querySelector('.lx-reg-risks-cards');
        const bottom = cards.getBoundingClientRect().bottom + window.scrollY;
        return {
          x: 0,
          y: Math.max(0, Math.floor(top - 8)),
          width: Math.round(window.innerWidth),
          height: Math.min(Math.ceil(bottom - top + 20), 1000),
        };
      },
    ],
    [
      `cta-after-${vp.tag}.png`,
      {},
      () => {
        const aside =
          document.querySelector('#terms .lx-mid-cta') ||
          [...document.querySelectorAll('aside.lx-mid-cta')].find((el) =>
            (el.textContent || '').includes('Нужен ориентир под ваш знак')
          );
        if (!aside) return null;
        aside.scrollIntoView({ block: 'center', behavior: 'instant' });
        const rect = aside.getBoundingClientRect();
        return {
          x: 0,
          y: Math.max(0, Math.floor(window.scrollY + rect.top - 8)),
          width: Math.round(window.innerWidth),
          height: Math.ceil(rect.height + 16),
        };
      },
    ],
  ]) {
    const page = await browser.newPage();
    await page.setViewport({ width: vp.w, height: vp.h, deviceScaleFactor: 1 });
    await page.goto(baseUrl, { waitUntil: 'networkidle0', timeout: 120000 });
    await prep(page, prepOpts);
    await clipAndShot(page, label, clipFn);
    await page.close();
  }
}

await browser.close();

const html = await fetch(baseUrl).then((r) => r.text());
const hasSwitcher = html.includes('lx-reg-v6-preview-switch');
fs.writeFileSync(
  path.join(rootOut, 'curl-no-debug-grep.txt'),
  `lx-reg-v6-preview-switch in default HTML: ${hasSwitcher ? 'FOUND (bad)' : 'not found (ok)'}\n`
);
console.log('Wrote', rootOut);
if (hasSwitcher) process.exit(1);
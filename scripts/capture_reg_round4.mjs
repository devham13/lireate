#!/usr/bin/env node
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';
import assert from 'node:assert/strict';

const mode = process.argv[2] || 'all';
const baseUrl = (process.argv[3] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const rootOut = '/opt/cursor/artifacts/reg-round4';
fs.mkdirSync(rootOut, { recursive: true });

const browser = await puppeteer.launch({
  executablePath: chrome,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage', '--disable-gpu'],
});

async function prep(page) {
  await page.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
  await page.evaluate(() => {
    document.documentElement.classList.add('lx-no-motion', 'lx-reg-motion-off');
    document.querySelectorAll('.lx-reveal').forEach((el) => el.classList.add('lx-active'));
    document.querySelectorAll('[data-lx-reg-reveal]').forEach((el) => {
      el.classList.add('lx-reg-reveal-visible', 'lx-reg-reveal-armed');
    });
    document.querySelectorAll('[data-lx-reg-stagger] > *').forEach((el) => {
      el.classList.add('lx-reg-stagger-visible');
    });
    document.querySelectorAll('.lx-reg-pricing-v2-card, .lx-price-card').forEach((el) => {
      el.style.opacity = '1';
      el.style.transform = 'none';
    });
  });
  await new Promise((r) => setTimeout(r, 150));
}

async function shot(page, name, clipFn) {
  const clip = await page.evaluate(clipFn);
  assert.ok(clip, `no clip: ${name}`);
  const out = path.join(rootOut, name);
  await page.screenshot({ path: out, clip, captureBeyondViewport: true, type: 'png' });
  if (name.includes('-390')) assert.strictEqual(fs.readFileSync(out).readUInt32BE(16), 390);
  console.log('OK', name, clip.height);
}

const jobs = [];

if (mode === 'all' || mode === 'cta') {
  for (const tag of ['1440', '390']) {
    const w = tag === '1440' ? 1440 : 390;
    const h = tag === '1440' ? 900 : 844;
    jobs.push(async () => {
      const page = await browser.newPage();
      await page.setViewport({ width: w, height: h, deviceScaleFactor: 1 });
      await page.goto(baseUrl, { waitUntil: 'networkidle0', timeout: 120000 });
      await prep(page);
      await shot(page, `cta-after-${tag}.png`, () => {
        const aside = document.querySelector('#terms .lx-mid-cta');
        if (!aside) return null;
        aside.scrollIntoView({ block: 'center', behavior: 'instant' });
        const rect = aside.getBoundingClientRect();
        return {
          x: 0,
          y: Math.max(0, Math.floor(window.scrollY + rect.top - 8)),
          width: Math.round(window.innerWidth),
          height: Math.ceil(rect.height + 16),
        };
      });
      await page.close();
    });
  }
}

if (mode === 'all' || mode === 'trust216') {
  for (const tag of ['1440', '390']) {
    const w = tag === '1440' ? 1440 : 390;
    const h = tag === '1440' ? 900 : 844;
    jobs.push(async () => {
      const page = await browser.newPage();
      await page.setViewport({ width: w, height: h, deviceScaleFactor: 1 });
      await page.goto(baseUrl, { waitUntil: 'networkidle0', timeout: 120000 });
      await prep(page);
      await shot(page, `trust-region-after-${tag}.png`, () => {
        const narrow = window.innerWidth < 500;
        const reviews =
          document.querySelector('section.lx-reviews') ||
          document.querySelector('#reviews') ||
          [...document.querySelectorAll('section')].find((s) =>
            (s.textContent || '').includes('реальные кейсы по регистрации')
          );
        const pricing = document.getElementById('pricing');
        const when = document.getElementById('when');
        if (!reviews || !pricing) return null;
        const grid = pricing.querySelector('.lx-reg-pricing-v2-grid, .lx-price-grid');
        if (!grid) return null;
        const cards = grid.querySelectorAll('.lx-reg-pricing-v2-card, .lx-price-card');
        if (cards.length < 4) return null;
        reviews.scrollIntoView({ block: 'end', behavior: 'instant' });
        const reviewsBottom = reviews.getBoundingClientRect().bottom + window.scrollY;
        const stitchTop = when ? when.getBoundingClientRect().top + window.scrollY : reviewsBottom;
        const top = Math.max(
          0,
          Math.floor(Math.min(reviewsBottom - (narrow ? 120 : 180), stitchTop - (narrow ? 24 : 40)))
        );
        pricing.scrollIntoView({ block: 'start', behavior: 'instant' });
        const pricingTop = pricing.querySelector('.lx-section-label, h2');
        const gridBottom = grid.getBoundingClientRect().bottom + window.scrollY;
        const foot = pricing.querySelector('.lx-reg-pricing-v2-footnote') || pricing.querySelector('h3 + .lx-price-grid + p');
        const bottom = (foot || grid).getBoundingClientRect().bottom + window.scrollY + 20;
        const maxH = narrow ? 2800 : 2200;
        const height = Math.min(Math.ceil(bottom - top), maxH);
        if (height < 500) return null;
        return {
          x: 0,
          y: top,
          width: Math.round(window.innerWidth),
          height,
        };
      });
      await page.close();
    });
  }
}

for (const job of jobs) await job();
await browser.close();
console.log('Wrote', rootOut, mode);
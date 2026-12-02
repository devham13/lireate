#!/usr/bin/env node
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';
import assert from 'node:assert/strict';

const phase = process.argv[2];
assert.ok(phase === 'before' || phase === 'after', 'usage: before|after');
const baseUrl = (process.argv[3] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const rootOut = '/opt/cursor/artifacts/reg-cta-messengers';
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
  await page.evaluate(() => {
    document.querySelectorAll('.lx-reveal').forEach((el) => el.classList.add('lx-active'));
  });

  const clip = await page.evaluate(() => {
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
  });

  assert.ok(clip, 'CTA aside missing');
  const out = path.join(rootOut, `cta-terms-${phase}-${vp.tag}.png`);
  await page.screenshot({ path: out, clip, captureBeyondViewport: true, type: 'png' });
  if (vp.tag === '390') assert.strictEqual(fs.readFileSync(out).readUInt32BE(16), 390);
  console.log('OK', path.basename(out));
  await page.close();
}

await browser.close();
console.log('Wrote', rootOut, phase);
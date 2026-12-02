#!/usr/bin/env node
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';

const mode = process.argv[2];
const baseUrl = (process.argv[3] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const rootOut = '/opt/cursor/artifacts/reg-stages-accordion';
const anchorPath = path.join(rootOut, 'program-anchor.json');

fs.mkdirSync(rootOut, { recursive: true });

const browser = await puppeteer.launch({
  executablePath: chrome,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage', '--disable-gpu'],
});

async function settle(page) {
  await page.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
  await page.evaluate(() => {
    document.documentElement.classList.add('lx-no-motion');
    document.querySelectorAll('.lx-reveal').forEach((el) => el.classList.add('lx-active'));
  });
  await new Promise((r) => setTimeout(r, 350));
}

async function clipProgram(page) {
  return page.evaluate(() => {
    const el = document.getElementById('program');
    if (!el) return null;
    const accordion = el.querySelector('.lx-reg-stages-accordion');
    const target = accordion || el;
    target.scrollIntoView({ block: 'start', behavior: 'instant' });
    const rect = target.getBoundingClientRect();
    const nav = document.querySelector('.lx-nav-shell');
    const navH = nav ? Math.ceil(nav.getBoundingClientRect().height) : 96;
    window.scrollBy(0, -navH - 8);
    const rect2 = target.getBoundingClientRect();
    const y = Math.max(0, Math.floor(window.scrollY + rect2.top));
    const h = Math.min(Math.ceil(rect2.height + 80), 2200);
    return { x: 0, y, width: Math.round(window.innerWidth), height: h };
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

  if (mode === 'before') {
    const hasAccordion = await page.evaluate(() => !!document.querySelector('#program .lx-reg-stages-accordion'));
    assert.ok(!hasAccordion, vp.tag + ': accordion already present in before');
  }

  if (mode === 'after-closed') {
    await page.evaluate(() => {
      document.querySelectorAll('#program .lx-reg-stage-panel').forEach((d) => d.removeAttribute('open'));
    });
    await new Promise((r) => setTimeout(r, 400));
  }

  if (mode === 'after-open') {
    await page.evaluate(() => {
      document.querySelectorAll('#program .lx-reg-stage-panel').forEach((d) => d.removeAttribute('open'));
      const first = document.querySelector('#program .lx-reg-stage-panel');
      if (first) first.setAttribute('open', '');
    });
    await new Promise((r) => setTimeout(r, 400));
  }

  const clip = await clipProgram(page);
  assert.ok(clip, 'missing #program');
  const outPath = path.join(rootOut, `program-${mode}-${vp.tag}.png`);
  await page.screenshot({ path: outPath, clip, captureBeyondViewport: true, type: 'png' });

  let anchors = fs.existsSync(anchorPath) ? JSON.parse(fs.readFileSync(anchorPath, 'utf8')) : {};
  anchors[`${mode}-${vp.tag}`] = clip;
  fs.writeFileSync(anchorPath, JSON.stringify(anchors, null, 2));
  console.log('OK', path.basename(outPath));
  await page.close();
}

await browser.close();

const html = spawnSync('curl', ['-sS', baseUrl], { encoding: 'utf8', maxBuffer: 8 * 1024 * 1024 });
assert.equal(html.status, 0, 'curl failed');
const phrases = [
  'Проверка обозначения и подбор классов МКТУ',
  'странице <a href="/findtz/">/findtz/</a>',
  'Оплата финальных пошлин и получение свидетельства',
];
const report = phrases.map((p) => `${p}: ${html.stdout.includes(p) ? 'present' : 'MISSING'}`);
fs.writeFileSync(path.join(rootOut, 'seo-html-grep.txt'), report.join('\n') + '\n');
console.log(report.join('\n'));
console.log('Wrote', rootOut, mode);

#!/usr/bin/env node
/** Скриншот места блока «Опыт и факты» (#trust) до/после удаления */
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';
import assert from 'node:assert/strict';

const phase = process.argv[2];
assert.ok(phase === 'before' || phase === 'after', 'usage: capture_reg_remove_trust.mjs before|after [url]');
const baseUrl = (process.argv[3] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const rootOut = '/opt/cursor/artifacts/reg-remove-facts';
const anchorPath = path.join(rootOut, 'trust-anchor.json');

fs.mkdirSync(rootOut, { recursive: true });

const browser = await puppeteer.launch({
  executablePath: chrome,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage', '--disable-gpu'],
});

async function hideChrome(page) {
  await page.evaluate(() => {
    document.querySelectorAll('.lx-nav-shell, .lx-mobile-bar, .lx-dock, .lx-reg-v6-preview-switch').forEach((node) => {
      node.style.setProperty('visibility', 'hidden', 'important');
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
  await page.evaluate(() => {
    document.documentElement.classList.add('lx-no-motion');
    document.querySelectorAll('.lx-reveal').forEach((el) => el.classList.add('lx-active'));
    document.querySelectorAll('[data-lx-reg-reveal]').forEach((el) => {
      el.classList.add('lx-reg-reveal-visible', 'lx-reg-reveal-armed');
    });
  });
  await new Promise((r) => setTimeout(r, 400));

  if (phase === 'before') {
    const info = await page.evaluate(() => {
      const trust = document.getElementById('trust');
      if (!trust) return { error: 'missing #trust' };
      trust.scrollIntoView({ block: 'center', behavior: 'instant' });
      const rect = trust.getBoundingClientRect();
      return {
        y: Math.max(0, Math.floor(window.scrollY + rect.top - 24)),
        width: Math.round(window.innerWidth),
        height: Math.max(1, Math.ceil(rect.height + 48)),
        h2: trust.querySelector('h2')?.textContent?.trim(),
      };
    });
    assert.ok(!info.error, vp.tag + ': ' + info.error);
    assert.ok(info.h2 && info.h2.includes('Опыт и факты'), vp.tag + ': expected trust heading');
    const clip = { x: 0, y: info.y, width: info.width, height: info.height };
    await hideChrome(page);
    const outPath = path.join(rootOut, `trust-region-${phase}-${vp.tag}.png`);
    await page.screenshot({ path: outPath, clip, captureBeyondViewport: true, type: 'png' });
    let anchors = {};
    if (fs.existsSync(anchorPath)) {
      anchors = JSON.parse(fs.readFileSync(anchorPath, 'utf8'));
    }
    anchors[vp.tag] = clip;
    fs.writeFileSync(anchorPath, JSON.stringify(anchors, null, 2));
    console.log('OK', path.basename(outPath), clip);
  } else {
    assert.ok(fs.existsSync(anchorPath), 'run before phase first');
    const anchors = JSON.parse(fs.readFileSync(anchorPath, 'utf8'));
    const clip = anchors[vp.tag];
    assert.ok(clip, 'missing anchor for ' + vp.tag);
    await page.evaluate((y) => {
      window.scrollTo(0, Math.max(0, y - 40));
    }, clip.y);
    await new Promise((r) => setTimeout(r, 350));
    const gone = await page.evaluate(() => !document.getElementById('trust'));
    assert.ok(gone, vp.tag + ': #trust still present after removal');
    await hideChrome(page);
    const outPath = path.join(rootOut, `trust-region-${phase}-${vp.tag}.png`);
    await page.screenshot({ path: outPath, clip, captureBeyondViewport: true, type: 'png' });
    console.log('OK', path.basename(outPath), clip);
  }
  await page.close();
}

await browser.close();
console.log('Wrote', rootOut, phase);
#!/usr/bin/env node
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';

const base = (process.argv[2] || '').replace(/\/$/, '');
const outDir = process.argv[3] || '/opt/cursor/artifacts/dogovory-v6';
if (!base) {
  console.error('Usage: node capture_dogovory_v6_screenshots.mjs <baseUrl> [outDir]');
  process.exit(2);
}
fs.mkdirSync(outDir, { recursive: true });
const url = `${base}/dogovory/`;

function assertNavVisible(page, tag, metrics) {
  const pill = metrics.pill;
  const shell = metrics.shell;
  const vh = metrics.viewportHeight;
  const reasons = [];
  if (!pill || pill.height <= 30) {
    reasons.push(`pill height ${pill?.height ?? 0} <= 30`);
  }
  if (pill && (pill.boxTop < -2 || pill.boxTop >= vh || pill.bottom <= 0)) {
    reasons.push(`pill box outside viewport (top=${pill.boxTop}, bottom=${pill.bottom})`);
  }
  if (shell && shell.display === 'none') {
    reasons.push('shell display none');
  }
  if (pill && (pill.visibility === 'hidden' || Number(pill.opacity) < 0.05)) {
    reasons.push(`pill visibility=${pill.visibility} opacity=${pill.opacity}`);
  }
  if (reasons.length) {
  throw new Error(`lx-nav-pill not visible at ${tag}: ${reasons.join('; ')}`);
}
}

const browser = await chromium.launch({ headless: true });
const computedReport = {};

for (const [w, h, tag] of [
  [1440, 900, '1440'],
  [390, 844, '390'],
]) {
  const page = await browser.newPage({ viewport: { width: w, height: h } });
  await page.goto(url, { waitUntil: 'networkidle', timeout: 120000 });
  await page.waitForTimeout(1500);

  const metrics = await page.evaluate(() => {
    const shell = document.querySelector('.lx-nav-shell');
    const pill = document.querySelector('.lx-nav-pill');
    const csShell = shell ? getComputedStyle(shell) : null;
    const csPill = pill ? getComputedStyle(pill) : null;
    const pillBox = pill ? pill.getBoundingClientRect() : null;
    const shellBox = shell ? shell.getBoundingClientRect() : null;
    return {
      viewportHeight: window.innerHeight,
      shell: shell && csShell
        ? {
            display: csShell.display,
            visibility: csShell.visibility,
            opacity: csShell.opacity,
            position: csShell.position,
            top: csShell.top,
            transform: csShell.transform,
            height: csShell.height,
            box: shellBox,
          }
        : null,
      pill: pill && csPill && pillBox
        ? {
            display: csPill.display,
            visibility: csPill.visibility,
            opacity: csPill.opacity,
            position: csPill.position,
            top: csPill.top,
            transform: csPill.transform,
            height: pillBox.height,
            width: pillBox.width,
            boxTop: pillBox.top,
            bottom: pillBox.bottom,
            left: pillBox.left,
          }
        : null,
    };
  });

  assertNavVisible(page, tag, metrics);
  computedReport[tag] = metrics;

  for (const mode of ['top', 'full']) {
    if (mode === 'top') {
      await page.evaluate(() => window.scrollTo(0, 0));
      await page.waitForTimeout(300);
    }
    await page.screenshot({
      path: path.join(outDir, `dogovory-${tag}-${mode}.png`),
      fullPage: mode === 'full',
    });
  }
  await page.close();
}

await browser.close();
const reportPath = path.join(outDir, 'computed-nav-styles.json');
fs.writeFileSync(reportPath, JSON.stringify(computedReport, null, 2));
console.log('saved to', outDir);
console.log('computed styles:', reportPath);
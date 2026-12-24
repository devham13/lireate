#!/usr/bin/env node
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';

const base = (process.argv[2] || '').replace(/\/$/, '');
const outDir = process.argv[3] || '/opt/cursor/artifacts/dogovory-v7';
if (!base) {
  console.error('Usage: node capture_dogovory_v7_screenshots.mjs <baseUrl> [outDir]');
  process.exit(2);
}
fs.mkdirSync(outDir, { recursive: true });
const url = `${base}/dogovory/`;

function assertNavVisible(tag, metrics) {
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
  if (reasons.length) {
    throw new Error(`lx-nav-pill not visible at ${tag}: ${reasons.join('; ')}`);
  }
}

function assertNoVisibleBreadcrumbs(tag, crumb) {
  if (!crumb) {
    return;
  }
  if (crumb.visible) {
    throw new Error(`visible breadcrumbs at ${tag} (display=${crumb.display}, height=${crumb.height})`);
  }
}

const browser = await chromium.launch({ headless: true });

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
    const navCrumb = document.querySelector('nav.lx-breadcrumbs--in-page');
    const csShell = shell ? getComputedStyle(shell) : null;
    const csPill = pill ? getComputedStyle(pill) : null;
    const pillBox = pill ? pill.getBoundingClientRect() : null;
    let crumb = null;
    if (navCrumb) {
      const cs = getComputedStyle(navCrumb);
      const box = navCrumb.getBoundingClientRect();
      crumb = {
        display: cs.display,
        visibility: cs.visibility,
        height: box.height,
        visible:
          cs.display !== 'none' && cs.visibility !== 'hidden' && box.height > 1,
      };
    }
    return {
      viewportHeight: window.innerHeight,
      shell: shell && csShell
        ? { display: csShell.display, visibility: csShell.visibility }
        : null,
      pill:
        pill && csPill && pillBox
          ? {
              display: csPill.display,
              height: pillBox.height,
              boxTop: pillBox.top,
              bottom: pillBox.bottom,
            }
          : null,
      crumb,
    };
  });

  assertNavVisible(tag, metrics);
  assertNoVisibleBreadcrumbs(tag, metrics.crumb);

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
console.log('saved to', outDir);
#!/usr/bin/env node
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';

const base = (process.argv[2] || '').replace(/\/$/, '');
const outDir = process.argv[3] || '/opt/cursor/artifacts/dogovory-v9';
if (!base) {
  console.error('Usage: node capture_dogovory_v9_screenshots.mjs <baseUrl> [outDir]');
  process.exit(2);
}
fs.mkdirSync(outDir, { recursive: true });
const url = `${base}/dogovory/`;

const browser = await chromium.launch({ headless: true });
const metrics = {};

for (const [w, h, tag, openSidebar] of [
  [1440, 900, '1440', false],
  [390, 844, '390-top', false],
  [390, 844, '390-sidebar-open', true],
]) {
  const page = await browser.newPage({ viewport: { width: w, height: h } });
  await page.goto(url, { waitUntil: 'networkidle', timeout: 120000 });
  await page.waitForTimeout(1500);
  if (openSidebar) {
    const toggle = await page.$('.lsv7-mobile-toggle');
    if (toggle) {
      await toggle.click();
      await page.waitForTimeout(600);
    }
  }
  await page.evaluate(() => window.scrollTo(0, 0));
  const m = await page.evaluate(() => {
    const pill = document.querySelector('.lx-nav-pill');
    const toggle = document.querySelector('.lsv7-mobile-toggle');
    const crumb = document.querySelector('nav.lx-breadcrumbs--in-page');
    const icon = document.querySelector('#leftSideBar .lr-menu01-ico, #leftSideBar img, #leftSideBar svg');
    let iconSize = null;
    if (icon) {
      const box = icon.getBoundingClientRect();
      iconSize = { width: box.width, height: box.height };
    }
    return {
      menuToggleText: toggle ? (toggle.textContent || '').trim() : null,
      crumbsVisible: crumb
        ? getComputedStyle(crumb).display !== 'none' && crumb.getBoundingClientRect().height > 1
        : false,
      pillHeight: pill ? pill.getBoundingClientRect().height : 0,
      iconSize,
    };
  });
  metrics[tag] = m;
  if (m.iconSize && (m.iconSize.width > 28 || m.iconSize.height > 28)) {
    await browser.close();
    throw new Error(`sidebar icon too large at ${tag}: ${JSON.stringify(m.iconSize)}`);
  }
  if (tag === '390-top' && m.menuToggleText && !/меню/i.test(m.menuToggleText)) {
    await browser.close();
    throw new Error(`expected Меню toggle at ${tag}, got: ${m.menuToggleText}`);
  }
  if (m.crumbsVisible) {
    await browser.close();
    throw new Error(`visible breadcrumbs at ${tag}`);
  }
  await page.screenshot({
    path: path.join(outDir, `dogovory-${tag}.png`),
    fullPage: false,
  });
  await page.close();
}

await browser.close();
const reportPath = path.join(outDir, 'v9-metrics.json');
fs.writeFileSync(reportPath, JSON.stringify(metrics, null, 2));
console.log('saved to', outDir, reportPath);
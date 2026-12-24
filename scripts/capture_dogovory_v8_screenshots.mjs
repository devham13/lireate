#!/usr/bin/env node
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';

const base = (process.argv[2] || '').replace(/\/$/, '');
const outDir = process.argv[3] || '/opt/cursor/artifacts/dogovory-v8';
if (!base) {
  console.error('Usage: node capture_dogovory_v8_screenshots.mjs <baseUrl> [outDir]');
  process.exit(2);
}
fs.mkdirSync(outDir, { recursive: true });
const url = `${base}/dogovory/`;

function assertNavVisible(tag, metrics) {
  const pill = metrics.pill;
  if (!pill || pill.height <= 30) {
    throw new Error(`lx-nav-pill not visible at ${tag}`);
  }
}

function assertLinksCentered(tag, centering, tolerance = 4) {
  if (!centering) {
    return;
  }
  const diff = Math.abs(centering.leftInset - centering.rightInset);
  if (diff > tolerance) {
    throw new Error(
      `nav links not centered at ${tag}: left=${centering.leftInset.toFixed(1)}px right=${centering.rightInset.toFixed(1)}px (diff ${diff.toFixed(1)} > ${tolerance})`,
    );
  }
}

const browser = await chromium.launch({ headless: true });
const report = {};

for (const [w, h, tag] of [
  [1440, 900, '1440'],
  [1280, 900, '1280'],
  [390, 844, '390'],
]) {
  const page = await browser.newPage({ viewport: { width: w, height: h } });
  await page.goto(url, { waitUntil: 'networkidle', timeout: 120000 });
  await page.waitForTimeout(1500);

  const metrics = await page.evaluate((vw) => {
    const pill = document.querySelector('.lx-nav-pill');
    const links = document.querySelector('.lx-nav-pill .lx-nav-links');
    const shell = document.querySelector('.lx-nav-shell');
    const pillBox = pill ? pill.getBoundingClientRect() : null;
  const shellBox = shell ? shell.getBoundingClientRect() : null;
    let centering = null;
    if (pill && links && vw >= 1151) {
      const lb = links.getBoundingClientRect();
      const pb = pill.getBoundingClientRect();
      centering = {
        leftInset: lb.left - pb.left,
        rightInset: pb.right - lb.right,
        linksWidth: lb.width,
        pillWidth: pb.width,
      };
    }
    return {
      pill: pillBox ? { height: pillBox.height, boxTop: pillBox.top, width: pillBox.width, left: pillBox.left } : null,
      shell: shellBox ? { left: shellBox.left, width: shellBox.width } : null,
      centering,
    };
  }, w);

  assertNavVisible(tag, metrics);
  assertLinksCentered(tag, metrics.centering);
  report[tag] = metrics;

  await page.evaluate(() => window.scrollTo(0, 0));
  await page.waitForTimeout(300);
  await page.screenshot({
    path: path.join(outDir, `dogovory-${tag}-top.png`),
    fullPage: false,
  });
  await page.close();
}

await browser.close();
const reportPath = path.join(outDir, 'nav-centering-metrics.json');
fs.writeFileSync(reportPath, JSON.stringify(report, null, 2));
console.log('saved to', outDir);
console.log('metrics:', reportPath);
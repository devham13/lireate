#!/usr/bin/env node
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');

const outDir = process.argv[2] || '/opt/cursor/artifacts/findtz-no-collapse';
const rawBase = process.env.FINDTZ_PREVIEW_URL || 'file:///opt/cursor/artifacts/findtz-no-collapse/findtz-preview.html';
const isFile = rawBase.startsWith('file:');
const base = isFile ? rawBase : rawBase.replace(/\/?$/, '/');
fs.mkdirSync(outDir, { recursive: true });

const browser = await chromium.launch({ headless: true });
for (const { w, h, tag } of [
  { w: 1440, h: 900, tag: '1440' },
  { w: 390, h: 844, tag: '390' },
]) {
  const page = await browser.newPage({ viewport: { width: w, height: h } });
  await page.goto(base, { waitUntil: isFile ? 'domcontentloaded' : 'networkidle', timeout: 120000 });
  if (isFile) {
    const noCollapse =
      process.env.FINDTZ_NO_COLLAPSE_CSS ||
      path.join(
        repoRoot,
        'pages/services/proverka-tovarnogo-znaka/assets/findtz-sidebar-no-collapse-v1.css'
      );
  const sitewide = path.join(repoRoot, 'template/css/lireate-sitewide-sidebar-v7.css');
    if (fs.existsSync(sitewide)) await page.addStyleTag({ content: fs.readFileSync(sitewide, 'utf8') });
    if (fs.existsSync(noCollapse)) await page.addStyleTag({ content: fs.readFileSync(noCollapse, 'utf8') });
  }
  await page.waitForTimeout(2000);
  const collapseHidden = await page.evaluate(() => {
    const el = document.getElementById('collapseSide');
    if (!el) return true;
    const st = window.getComputedStyle(el);
    return st.display === 'none' || st.visibility === 'hidden' || st.opacity === '0';
  });
  const sidebarInDom = (await page.locator('#leftSideBar').count()) > 0;
  const hero = page.locator('section.lx-hero, .lx-hero').first();
  if (await hero.count()) {
    await hero.screenshot({ path: path.join(outDir, `findtz-hero-${tag}.png`) });
  }
  await page.screenshot({ path: path.join(outDir, `findtz-${tag}.png`), fullPage: false });
  if (!collapseHidden) {
    console.error(`FAIL: collapse control visible at ${tag}`);
    process.exitCode = 1;
  }
  if (!sidebarInDom) {
    console.error(`FAIL: #leftSideBar missing at ${tag}`);
    process.exitCode = 1;
  }
  await page.close();
}
await browser.close();
console.log('OK', outDir);
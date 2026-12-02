#!/usr/bin/env node
/**
 * Live check: left menu + single PD consent on service pages.
 * Usage: LIREATE_PUBLIC_SITE_URL=https://example.test node scripts/capture_left_menu_restore.mjs <outDir>
 */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';

const outDir = process.argv[2];
const base = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
if (!outDir) {
  console.error('Usage: node capture_left_menu_restore.mjs <outDir>');
  process.exit(2);
}
fs.mkdirSync(outDir, { recursive: true });

const pages = [
  { slug: 'registraciya', url: `${base}/registraciya_tovarnogo_znaka/` },
  { slug: 'prodlenie', url: `${base}/prodlenie_tovarnogo_znaka/` },
];

const widths = [
  { w: 1440, h: 900, tag: '1440' },
  { w: 390, h: 844, tag: '390' },
];

const browser = await chromium.launch({ headless: true });
const report = [];

for (const pg of pages) {
  for (const { w, h, tag } of widths) {
    const page = await browser.newPage({ viewport: { width: w, height: h } });
    await page.goto(pg.url, { waitUntil: 'networkidle', timeout: 120000 });
    await page.waitForTimeout(2500);
    const sidebar = page.locator('#leftSideBar');
    let sidebarVisible = false;
    try {
      await sidebar.waitFor({ state: 'attached', timeout: 15000 });
      sidebarVisible = await sidebar.isVisible();
    } catch {
      sidebarVisible = false;
    }
    if (tag === '390' && !sidebarVisible) {
      const menuBtn = page.locator('.lsv7-burger, [aria-controls="leftSideBar"]').first();
      if (await menuBtn.count()) {
        await menuBtn.click();
        await page.waitForTimeout(800);
        sidebarVisible = await sidebar.isVisible();
      }
    }
    await page.locator('#contact').scrollIntoViewIfNeeded().catch(() => {});
    await page.waitForTimeout(400);
    const consentCount = await page.locator(
      'form input[type="checkbox"], .lx-form-panel input[type="checkbox"]'
    ).count();
    const pdLinks = await page.locator(
      'a[href*="/private_data"], a[href*="/politika_konfidencialnosti"]'
    ).count();
    await page.screenshot({
      path: path.join(outDir, `${pg.slug}-${tag}-viewport.png`),
      fullPage: false,
    });
    report.push({
      page: pg.slug,
      width: tag,
      sidebarVisible,
      consentCheckboxes: consentCount,
      policyLinks: pdLinks,
    });
    await page.close();
  }
}

await browser.close();
fs.writeFileSync(path.join(outDir, 'report.json'), JSON.stringify(report, null, 2));
const failed = report.filter((r) => !r.sidebarVisible || r.consentCheckboxes !== 1);
if (failed.length) {
  console.error('FAIL', JSON.stringify(failed, null, 2));
  process.exit(1);
}
console.log('OK', JSON.stringify(report, null, 2));
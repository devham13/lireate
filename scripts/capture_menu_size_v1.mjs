#!/usr/bin/env node
/**
 * Sidebar menu screenshots: open drawer, expand «Товарный знак».
 * Usage: node scripts/capture_menu_size_v1.mjs <baseUrl> <outDir> [--inject-menu-size]
 */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const repoRoot = path.resolve(__dirname, '..');
const baseUrl = (process.argv[2] || '').replace(/\/$/, '');
const outDir = process.argv[3];
const injectMenuSize = process.argv.includes('--inject-menu-size');

if (!baseUrl || !outDir) {
  console.error(
    'Usage: node scripts/capture_menu_size_v1.mjs <baseUrl> <outDir> [--inject-menu-size]',
  );
  process.exit(2);
}

fs.mkdirSync(outDir, { recursive: true });

const pages = [
  { key: 'home', path: '/' },
  { key: 'reg', path: '/registraciya_tovarnogo_znaka/' },
  { key: 'news', path: '/news' },
];

const menuSizeCss = fs.readFileSync(
  path.join(repoRoot, 'template/css/lireate-sidebar-menu-size-v1.css'),
  'utf8',
);

const browser = await chromium.launch({ headless: true });
const metrics = [];

for (const spec of pages) {
  for (const viewport of [1440, 390]) {
    const page = await browser.newPage();
  if (injectMenuSize) {
    await page.route('**/*', async (route) => {
      const url = route.request().url();
      if (url.includes('lireate-sidebar-menu-size-v1.css')) {
        await route.fulfill({
          status: 200,
          contentType: 'text/css; charset=utf-8',
          body: menuSizeCss,
        });
        return;
      }
      await route.continue();
    });
  }
    await page.setViewportSize({ width: viewport, height: viewport === 390 ? 844 : 900 });
    const url = baseUrl + spec.path;
    await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 120000 });
    await page.waitForTimeout(2500);

    if (injectMenuSize) {
      await page.addStyleTag({ content: menuSizeCss });
    }

    if (viewport === 390) {
      const toggle = page.locator('.lsv7-mobile-toggle, button.hamburger, [data-toggle="offcanvas"]').first();
      if (await toggle.count()) {
        await toggle.click({ timeout: 15000 }).catch(() => {});
        await page.waitForTimeout(600);
      }
      await page.evaluate(() => {
        document.body.classList.add('lsv7-open', 'lsv7-managed');
        const bar = document.getElementById('leftSideBar');
        if (bar) bar.classList.add('lsv7-sidebar');
      });
      await page.waitForTimeout(400);
    }

    const tzBtn = page.locator('#leftSideNav .js-question').filter({ hasText: 'Товарный знак' }).first();
    if (await tzBtn.count()) {
      await tzBtn.click({ timeout: 10000 }).catch(() => {});
      await page.waitForTimeout(500);
    }

    const clip = await page.evaluate(() => {
      const bar = document.getElementById('leftSideBar');
      if (!bar) return null;
      const r = bar.getBoundingClientRect();
      return {
        x: Math.max(0, r.x),
        y: Math.max(0, r.y),
        width: Math.min(r.width, window.innerWidth),
        height: Math.min(r.height, window.innerHeight),
      };
    });

    const file = path.join(outDir, `menu-${spec.key}-${viewport}.png`);
    if (clip && clip.width > 20 && clip.height > 20) {
      await page.screenshot({ path: file, clip });
    } else {
      await page.screenshot({ path: file, fullPage: false });
    }

    const px = await page.evaluate(() => {
      const pick = (sel) => {
        const el = document.querySelector(sel);
        if (!el) return null;
        const cs = getComputedStyle(el);
        return {
          fontSize: cs.fontSize,
          lineHeight: cs.lineHeight,
        };
      };
      const subDot = document.querySelector('#leftSideNav .leftSideNaviInSection');
      let dotVisible = false;
      if (subDot) {
        const before = getComputedStyle(subDot, '::before');
        dotVisible =
          before.content && before.content !== 'none' && before.display !== 'none' && before.width !== '0px';
      }
      return {
        main: pick('#leftSideNav .leftSideNaviButton'),
        sub: pick('#leftSideNav .js-answer .leftSideNaviInSection, #leftSideNav a.leftSideNaviInSection'),
        title: pick('#leftSideNav .leftSideTitle'),
        tel: pick('#leftSideBar a.leftSideTel'),
        dotPseudoVisible: dotVisible,
        inter: document.fonts ? document.fonts.check('16px Inter') : null,
      };
    });

    metrics.push({ page: spec.key, viewport, url, px, shot: path.basename(file) });
    await page.close();
  }
}

fs.writeFileSync(path.join(outDir, 'metrics.json'), JSON.stringify(metrics, null, 2));
console.log(JSON.stringify({ outDir, injectMenuSize, metrics }, null, 2));
await browser.close();
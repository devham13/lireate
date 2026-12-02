#!/usr/bin/env node
/**
 * Footer alignment QA: before/after home footer + cross-page audit.
 * Usage:
 *   LIREATE_PUBLIC_SITE_URL=https://… node scripts/capture_footer_center.mjs <outDir> [before|after|audit]
 */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const REPO = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const liveBase = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
const outDir = process.argv[2];
const phase = process.argv[3] || 'after';
const homeCssPath = path.join(REPO, 'template/css/lireate-home-light-v4.css');
const homeCssBody = fs.existsSync(homeCssPath) ? fs.readFileSync(homeCssPath) : null;

if (!outDir || !liveBase) {
  console.error('Usage: LIREATE_PUBLIC_SITE_URL=… node scripts/capture_footer_center.mjs <outDir> [before|after|audit]');
  process.exit(2);
}
fs.mkdirSync(outDir, { recursive: true });

const homeWidths = [1280, 1440, 1920, 2560, 390];
const nc = Date.now();

function footerMetrics(page) {
  return page.evaluate(() => {
    const sb = document.querySelector('#leftSideBar');
    let sideR = 0;
    if (sb) {
      const s = sb.getBoundingClientRect();
      if (s.width > 40 && s.left >= -2) sideR = s.right;
    }
    const foot = document.querySelector('footer.lx-site-footer');
    const probe =
      document.querySelector('#lireate-home-light-v4 .hero .wrap') ||
      document.querySelector('.lh4-root .hero .wrap') ||
      document.querySelector('.lireate-blog-list-page .wrap') ||
      document.querySelector('.lireate-public-cms-content .wrap') ||
      document.querySelector('main .wrap') ||
      document.querySelector('#lireate-home-light-v4');
    const fr = foot?.getBoundingClientRect();
    const pr = probe?.getBoundingClientRect();
    const inner = document.querySelector('footer.lx-site-footer .lx-site-footer-inner');
    const ir = inner?.getBoundingClientRect();
    return {
      vw: window.innerWidth,
      sideR: Math.round(sideR),
      footLeft: fr ? Math.round(fr.left) : null,
      footWidth: fr ? Math.round(fr.width) : null,
      probeLeft: pr ? Math.round(pr.left) : null,
      innerLeft: ir ? Math.round(ir.left) : null,
      edgeDelta: fr && pr ? Math.round(fr.left - pr.left) : null,
    };
  });
}

async function interceptHomeCss(page) {
  if (!homeCssBody) return;
  await page.route('**/lireate-home-light-v4.css**', async (route) => {
    await route.fulfill({
      status: 200,
      contentType: 'text/css; charset=utf-8',
      body: homeCssBody,
    });
  });
  await page.route('**/lireate-bundle-*.css**', async (route, request) => {
    const url = request.url();
    if (!url.includes('lireate-bundle-')) {
      await route.continue();
      return;
    }
    const resp = await route.fetch();
    let css = await resp.text();
    if (css.includes('homefooter1') || css.includes('--lh4-max')) {
      const marker = '/* Home footer: body :not(.lsv7-managed)';
      if (!css.includes(marker) && homeCssBody.includes(marker)) {
        const block = homeCssBody.split(marker)[1];
        const end = block ? marker + block.split('@media (max-width')[0] : '';
        if (end) css += '\n' + end;
      }
    }
    await route.fulfill({ status: 200, contentType: 'text/css; charset=utf-8', body: css });
  });
}

async function shotHome(page, w, tag) {
  const h = w === 390 ? 844 : 900;
  await page.setViewportSize({ width: w, height: h });
  await page.goto(`${liveBase}/?nc=${nc}`, { waitUntil: 'networkidle', timeout: 120000 });
  await page.locator('footer.lx-site-footer').first().scrollIntoViewIfNeeded();
  await page.waitForTimeout(600);
  const file = path.join(outDir, `home-${w}-${tag}.png`);
  await page.screenshot({ path: file });
  const m = await footerMetrics(page);
  console.log(file, JSON.stringify(m));
  return m;
}

async function auditPages(browser) {
  const pages = [
    { slug: 'news', url: `${liveBase}/news?nc=${nc}` },
    { slug: 'team', url: `${liveBase}/team?nc=${nc}` },
    { slug: 'contacts', url: `${liveBase}/contacts/?nc=${nc}` },
    {
      slug: 'service-reg',
      url: `${liveBase}/registraciya_tovarnogo_znaka/?nc=${nc}`,
    },
  ];
  const report = [];
  for (const p of pages) {
    const page = await browser.newPage({ viewport: { width: 1920, height: 900 } });
    await page.goto(p.url, { waitUntil: 'networkidle', timeout: 120000 });
    await page.locator('footer.lx-site-footer').first().scrollIntoViewIfNeeded();
    const m = await footerMetrics(page);
    report.push({ page: p.slug, url: p.url, ...m });
    await page.screenshot({
      path: path.join(outDir, `audit-${p.slug}-1920.png`),
    });
    await page.close();
  }
  fs.writeFileSync(path.join(outDir, 'audit-pages.json'), JSON.stringify(report, null, 2));
  console.log('audit', JSON.stringify(report, null, 2));
}

const browser = await chromium.launch({ headless: true });

if (phase === 'before' || phase === 'after') {
  const tag = phase;
  const ctx = await browser.newContext();
  const page = await ctx.newPage();
  if (phase === 'after') await interceptHomeCss(page);
  const metrics = [];
  for (const w of homeWidths) {
    metrics.push({ width: w, ...(await shotHome(page, w, tag)) });
  }
  if (phase === 'after') {
    await page.setViewportSize({ width: 1920, height: 900 });
    await page.goto(`${liveBase}/news?nc=${nc}`, { waitUntil: 'networkidle', timeout: 120000 });
    await page.locator('footer.lx-site-footer').first().scrollIntoViewIfNeeded();
    await page.screenshot({ path: path.join(outDir, 'news-1920-after.png') });
  }
  fs.writeFileSync(path.join(outDir, `metrics-home-${tag}.json`), JSON.stringify(metrics, null, 2));
  await ctx.close();
}

if (phase === 'audit') await auditPages(browser);

await browser.close();
console.log('OK', outDir);
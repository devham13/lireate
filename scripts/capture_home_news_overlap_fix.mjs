#!/usr/bin/env node
/**
 * QA: перекрытие featured на /news + центровка главной (fix после #214).
 * before: live prod. after: live + подмена CSS из ветки (preview).
 *
 * Usage:
 *   LIREATE_PUBLIC_SITE_URL=https://… node scripts/capture_home_news_overlap_fix.mjs /opt/cursor/artifacts/home-news-overlap-fix [before|after|all]
 */
import { spawnSync } from 'node:child_process';
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const REPO = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const outDir = process.argv[2];
const phaseArg = process.argv[3] || 'all';
const liveBase = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
const HOME_CSS_VERSION = '20261202-homecenter2';
const BLOG_CSS_VERSION = '20261202-newsfeat2';
const IMBALANCE_MAX = 32;
const FEATURED_OVERLAP_MAX_PX = 2;

if (!outDir || !liveBase) {
  console.error(
    'Usage: LIREATE_PUBLIC_SITE_URL=… node scripts/capture_home_news_overlap_fix.mjs <outDir> [before|after|all]'
  );
  process.exit(2);
}
fs.mkdirSync(outDir, { recursive: true });

const homeLive = `${liveBase}/`;
const newsLive = `${liveBase}/news`;
const homeCssPath = path.join(REPO, 'template/css/lireate-home-light-v4.css');
const homeCssBody = fs.readFileSync(homeCssPath);
const blogListCssRepo = path.join(REPO, 'pages/blog/_shared/lireate-blog-list.css');
const blogListCssTpl = path.join(REPO, 'template/page/news/lireate-blog-list.css');
const blogListCssBody = fs.existsSync(blogListCssRepo)
  ? fs.readFileSync(blogListCssRepo)
  : fs.existsSync(blogListCssTpl)
    ? fs.readFileSync(blogListCssTpl)
    : null;
const blogLightV4CssPath = path.join(REPO, 'template/page/news/lireate-blog-light-v4.css');
const blogLightV4CssBody = fs.existsSync(blogLightV4CssPath) ? fs.readFileSync(blogLightV4CssPath) : null;
const qaV6CssPath = path.join(REPO, 'template/css/lireate-qa-v6.css');
const qaV6CssBody = fs.existsSync(qaV6CssPath) ? fs.readFileSync(qaV6CssPath) : null;

const viewports = [
  { w: 1024, tag: '1024' },
  { w: 1280, tag: '1280' },
  { w: 1440, tag: '1440' },
  { w: 1920, tag: '1920' },
  { w: 2560, tag: '2560' },
  { w: 390, h: 844, tag: '390' },
];

const phases = phaseArg === 'all' ? ['before', 'after'] : [phaseArg];
const report = { home: [], news: [], overlapNote: 'overlapPx = max(0, featuredCover.right - featuredBody.left) on desktop grid' };

async function installNewsAfterRoutes(page) {
  await page.route(/\/news\/?(\?.*)?$/i, async (route) => {
    const req = route.request();
    if (req.resourceType() !== 'document') {
      await route.continue();
      return;
    }
    await route.continue();
  });
  if (blogListCssBody) {
    await page.route('**/lireate-blog-list.css*', async (route) => {
      await route.fulfill({
        status: 200,
        contentType: 'text/css',
        body: blogListCssBody,
        headers: { 'Cache-Control': 'no-store' },
      });
    });
  }
  if (blogLightV4CssBody) {
    await page.route('**/lireate-blog-light-v4.css*', async (route) => {
      await route.fulfill({
        status: 200,
        contentType: 'text/css',
        body: blogLightV4CssBody,
        headers: { 'Cache-Control': 'no-store' },
      });
    });
  }
  if (qaV6CssBody) {
    await page.route('**/lireate-qa-v6.css*', async (route) => {
      await route.fulfill({
        status: 200,
        contentType: 'text/css',
        body: qaV6CssBody,
        headers: { 'Cache-Control': 'no-store' },
      });
    });
  }
}

async function homeMetric(page) {
  return page.evaluate(({ imbalanceMax }) => {
    const vw = window.innerWidth;
    const sidebar = document.querySelector('#leftSideBar');
    let paneLeft = 0;
    let sideR = 0;
    if (sidebar) {
      const s = sidebar.getBoundingClientRect();
      if (s.width > 40 && s.left >= -2) {
        paneLeft = s.right;
        sideR = s.right;
      }
    }
    const probe =
      document.querySelector('#lireate-home-light-v4 .hero .wrap') ||
      document.querySelector('.lh4-root .hero .wrap') ||
      document.querySelector('#lireate-home-light-v4') ||
      document.querySelector('.lh4-root');
    if (!probe) return { ok: false, reason: 'no_content_probe', vw, sideR, paneLeft };
    const r = probe.getBoundingClientRect();
    const freeL = Math.max(0, r.left - paneLeft);
    const freeR = Math.max(0, vw - r.right);
    const imbalance = Math.abs(freeL - freeR);
    const desktop = vw >= 1151 && sideR > 0;
    const ok = desktop ? imbalance <= imbalanceMax : imbalance <= 120;
    return {
      ok,
      vw,
      sideR: Math.round(sideR),
      paneLeft: Math.round(paneLeft),
      contentLeft: Math.round(r.left),
      contentRight: Math.round(r.right),
      freeL: Math.round(freeL),
      freeR: Math.round(freeR),
      imbalance: Math.round(imbalance),
      probe: probe.className || probe.id,
    };
  }, { imbalanceMax: IMBALANCE_MAX });
}

async function featuredOverlapMetric(page) {
  return page.evaluate(() => {
    const cover = document.querySelector('.lireate-blog-list-featured-cover');
    const body = document.querySelector('.lireate-blog-list-featured-body');
    const grid = document.querySelector('.lireate-blog-list-featured-grid');
    if (!cover || !body) return { ok: false, reason: 'no_featured' };
    const c = cover.getBoundingClientRect();
    const b = body.getBoundingClientRect();
    const cols = grid ? getComputedStyle(grid).gridTemplateColumns : '';
    const desktopGrid = window.innerWidth >= 961 && cols.includes('fr');
    const overlapPx = desktopGrid ? Math.max(0, c.right - b.left) : 0;
  const title = document.querySelector('.lireate-blog-list-featured-title');
    const titleUnderCover =
      title && desktopGrid
        ? title.getBoundingClientRect().left < c.right - 2 && title.getBoundingClientRect().top < c.bottom
        : false;
    return {
      ok: overlapPx <= 2 && !titleUnderCover,
      overlapPx: Math.round(overlapPx),
      titleUnderCover,
      coverRight: Math.round(c.right),
      bodyLeft: Math.round(b.left),
      desktopGrid,
      vw: window.innerWidth,
    };
  });
}

async function shotHome(page, file, phase) {
  if (phase === 'after') {
    await page.route('**/lireate-home-light-v4.css*', async (route) => {
      await route.fulfill({
        status: 200,
        contentType: 'text/css',
        body: homeCssBody,
        headers: { 'Cache-Control': 'no-store' },
      });
    });
  }
  await page.goto(homeLive, { waitUntil: 'domcontentloaded', timeout: 120000 });
  await page.locator('#lireate-home-light-v4, .lh4-root').first().waitFor({ state: 'visible', timeout: 60000 }).catch(() => {});
  if (phase === 'after') {
    await page.evaluate(({ ver }) => {
      const href = `/template/css/lireate-home-light-v4.css?v=${ver}`;
      let el = document.querySelector('link[href*="lireate-home-light-v4.css"]');
      if (!el) {
        el = document.createElement('link');
        el.rel = 'stylesheet';
        document.head.appendChild(el);
      }
      el.href = href;
    }, { ver: HOME_CSS_VERSION });
  }
  await page.waitForTimeout(1400);
  await page.locator('#lireate-home-light-v4, .lh4-root').first().scrollIntoViewIfNeeded().catch(() => {});
  await page.screenshot({ path: file, fullPage: false });
}

async function shotNews(page, file, phase) {
  if (phase === 'after') {
    await installNewsAfterRoutes(page);
  }
  const url = `${newsLive}?nocache=${Date.now()}`;
  await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 120000 });
  await page.locator('.lireate-blog-list-featured').first().waitFor({ state: 'visible', timeout: 60000 });
  if (phase === 'after') {
    await page.evaluate(({ ver }) => {
      const href = `/template/page/news/lireate-blog-light-v4.css?v=${ver}`;
      let el = document.querySelector('link[href*="lireate-blog-light-v4.css"]');
      if (!el) {
        el = document.createElement('link');
        el.rel = 'stylesheet';
        document.head.appendChild(el);
      }
      el.href = href;
    }, { ver: BLOG_CSS_VERSION });
  }
  await page.waitForTimeout(1200);
  await page.screenshot({ path: file, fullPage: false });
}

const browser = await chromium.launch({ headless: true });
let exitCode = 0;

try {
  for (const phase of phases) {
    for (const { w, h, tag } of viewports) {
      const page = await browser.newPage({ viewport: { width: w, height: h || 900 } });
      const homeFile = path.join(outDir, `home-${tag}-${phase}.png`);
      await shotHome(page, homeFile, phase);
      const metric = await homeMetric(page);
      report.home.push({ tag, phase, metric });
      if (phase === 'after' && w >= 1151 && !metric.ok) exitCode = 1;
      await page.close();

      const newsPage = await browser.newPage({ viewport: { width: w, height: h || 900 } });
      const newsFile = path.join(outDir, `news-${tag}-${phase}.png`);
      await shotNews(newsPage, newsFile, phase);
      const overlap = await featuredOverlapMetric(newsPage);
      report.news.push({ tag, phase, overlap });
      if (phase === 'after' && !overlap.ok) exitCode = 1;
      if (phase === 'before' && w >= 1440 && overlap.overlapPx > FEATURED_OVERLAP_MAX_PX) {
        report.prodFeaturedOverlap1440 = overlap;
      }
      await newsPage.close();
    }
  }
} finally {
  await browser.close();
}

report.generatedAt = new Date().toISOString();
report.homeCssVersionExpected = HOME_CSS_VERSION;
report.blogCssVersionExpected = BLOG_CSS_VERSION;
fs.writeFileSync(path.join(outDir, 'report.json'), JSON.stringify(report, null, 2));
console.log('OK capture', phaseArg, outDir);
process.exit(exitCode);
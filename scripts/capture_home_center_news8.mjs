#!/usr/bin/env node
/**
 * QA: центровка главной + скрытие цифровых рубрик на /news.
 * before: live. after home: live + подмена lireate-home-light-v4.css из ветки.
 * after news: list-cms-shell.php (шаблон ветки).
 *
 * Usage:
 *   LIREATE_PUBLIC_SITE_URL=https://… node scripts/capture_home_center_news8.mjs /opt/cursor/artifacts/home-center-news8-v3 [before|after|all]
 */
import { spawnSync } from 'node:child_process';
import { chromium } from 'playwright';
import fs from 'fs';
import http from 'node:http';
import path from 'path';
import { fileURLToPath } from 'url';

const REPO = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const outDir = process.argv[2];
const phaseArg = process.argv[3] || 'all';
const liveBase = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
const HOME_CSS_VERSION = '20261202-homecenter1';
const IMBALANCE_MAX = 24;
const BLOG_PREVIEW_PORT = 19082;

if (!outDir || !liveBase) {
  console.error(
    'Usage: LIREATE_PUBLIC_SITE_URL=… node scripts/capture_home_center_news8.mjs <outDir> [before|after|all]'
  );
  process.exit(2);
}
fs.mkdirSync(outDir, { recursive: true });

const homeLive = `${liveBase}/`;
const newsLive = `${liveBase}/news`;
const homeCssPath = path.join(REPO, 'template/css/lireate-home-light-v4.css');
const homeCssBody = fs.readFileSync(homeCssPath);

const homeWidths = [
  { w: 1024, tag: '1024' },
  { w: 1440, tag: '1440' },
  { w: 1920, tag: '1920' },
  { w: 390, h: 844, tag: '390' },
];
const newsWidths = [
  { w: 1440, tag: '1440' },
  { w: 390, h: 844, tag: '390' },
];

const phases = phaseArg === 'all' ? ['before', 'after'] : [phaseArg];
const report = { home: [], news: [], afterHomeCss: null };

function startBlogPreviewServer() {
  const server = http.createServer((req, res) => {
    const url = new URL(req.url, `http://127.0.0.1:${BLOG_PREVIEW_PORT}`);
    if (url.pathname.startsWith('/template/') || url.pathname.startsWith('/pages/')) {
      const file = path.join(REPO, url.pathname);
      if (fs.existsSync(file) && fs.statSync(file).isFile()) {
        const ext = path.extname(file);
        const type =
          ext === '.css'
            ? 'text/css'
            : ext === '.js'
              ? 'application/javascript'
              : ext === '.webp' || ext === '.png' || ext === '.jpg'
                ? 'image/' + ext.slice(1)
                : 'application/octet-stream';
        res.writeHead(200, { 'Content-Type': type });
        res.end(fs.readFileSync(file));
        return;
      }
    }
    if (url.pathname === '/' || url.pathname === '/list-cms-shell.php') {
      const php = spawnSync('php', ['-d', 'display_errors=1', path.join(REPO, 'pages/blog/_preview/list-cms-shell.php')], {
        cwd: REPO,
        env: { ...process.env, LIREATE_BLOG_PREVIEW_DOCROOT: REPO, LIREATE_BLOG_PREVIEW_USE_SHARED: '1' },
        encoding: 'utf-8',
      });
      res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
      res.end(php.stdout || php.stderr);
      return;
    }
    res.writeHead(404);
    res.end('not found');
  });
  return new Promise((resolve) => {
    server.listen(BLOG_PREVIEW_PORT, '127.0.0.1', () => resolve(server));
  });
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
    const root =
      document.querySelector('#lireate-home-light-v4.lh4-root') ||
      document.querySelector('#lireate-home-light-v4') ||
      document.querySelector('.lh4-root');
    const probe =
      document.querySelector('#lireate-home-light-v4 .hero .wrap') ||
      document.querySelector('.lh4-root .hero .wrap') ||
      root;
    if (!probe) {
      return { ok: false, reason: 'no_content_probe', vw, sideR, paneLeft };
    }
    const r = probe.getBoundingClientRect();
    const contentLeft = r.left;
    const contentRight = r.right;
    const paneRight = vw;
    const freeL = Math.max(0, contentLeft - paneLeft);
    const freeR = Math.max(0, paneRight - contentRight);
    const imbalance = Math.abs(freeL - freeR);
    const desktop = vw >= 1151 && sideR > 0;
    const ok = desktop ? imbalance <= imbalanceMax : imbalance <= 120;
    return {
      ok,
      vw,
      sideR,
      paneLeft,
      contentLeft: Math.round(contentLeft),
      contentRight: Math.round(contentRight),
      freeL: Math.round(freeL),
      freeR: Math.round(freeR),
      imbalance: Math.round(imbalance),
      probe: probe.className || probe.id,
    };
  }, { imbalanceMax: IMBALANCE_MAX });
}

async function newsTagStats(page) {
  return page.evaluate(() => {
    const tags = [...document.querySelectorAll('.lireate-blog-list-card-tag')].map((el) =>
      (el.textContent || '').trim()
    );
    const numeric = tags.filter((t) => /^\d+$/.test(t));
    return { tags, numericCount: numeric.length, numericSamples: numeric.slice(0, 5) };
  });
}

async function shotHome(page, file, url, phase) {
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
  await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 120000 });
  await page.locator('#lireate-home-light-v4, .lh4-root').first().waitFor({ state: 'visible', timeout: 60000 }).catch(() => {});
  await page.waitForTimeout(1500);
  if (phase === 'after') {
    const linkHref = await page.evaluate(({ ver }) => {
      const href = `/template/css/lireate-home-light-v4.css?v=${ver}`;
      let el = document.querySelector('link[href*="lireate-home-light-v4.css"]');
      if (!el) {
        el = document.createElement('link');
        el.rel = 'stylesheet';
        el.type = 'text/css';
        document.head.appendChild(el);
      }
      el.href = href;
      return el.href;
    }, { ver: HOME_CSS_VERSION });
    await page.waitForTimeout(600);
    report.afterHomeCss = report.afterHomeCss || { linkHref, servedFromRepo: true, versionExpected: HOME_CSS_VERSION };
    const padLeft = await page.evaluate(() => {
      const el = document.querySelector('.container.content');
      return el ? getComputedStyle(el).paddingLeft : null;
    });
    report.afterHomeCss.containerPaddingLeft = padLeft;
    report.afterHomeCss.linkHasExpectedVersion = (linkHref || '').includes(HOME_CSS_VERSION);
  }
  await page.locator('#lireate-home-light-v4, .lh4-root').first().scrollIntoViewIfNeeded().catch(() => {});
  await page.waitForTimeout(400);
  await page.screenshot({ path: file, fullPage: false });
}

let blogServer = null;
if (phases.includes('after')) {
  blogServer = await startBlogPreviewServer();
}

const browser = await chromium.launch({ headless: true });
let exitCode = 0;

try {
  for (const phase of phases) {
    for (const { w, h, tag } of homeWidths) {
      const page = await browser.newPage({ viewport: { width: w, height: h || 900 } });
      const url = homeLive;
      const file = path.join(outDir, `home-${tag}-${phase}.png`);
      await shotHome(page, file, url, phase);
      const metric = await homeMetric(page);
      report.home.push({ tag, phase, metric, homeCssLink: phase === 'after' ? report.afterHomeCss?.linkHref : undefined });
      if (!metric.ok && phase === 'after' && w >= 1151) exitCode = 1;
      await page.close();
    }

    for (const { w, h, tag } of newsWidths) {
      const page = await browser.newPage({ viewport: { width: w, height: h || 900 } });
      const url = phase === 'before' ? newsLive : `http://127.0.0.1:${BLOG_PREVIEW_PORT}/list-cms-shell.php`;
      await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 120000 });
      await page.locator('.lireate-blog-list-featured, .lireate-blog-list-grid').first().waitFor({ state: 'visible', timeout: 60000 }).catch(() => {});
      await page.waitForTimeout(1500);
      await page.screenshot({
        path: path.join(outDir, `news-${tag}-${phase}.png`),
        fullPage: false,
      });
      const cardTag = page.locator('.lireate-blog-list-card-tag').first();
      const closeupPath = path.join(outDir, `news-${tag}-${phase}-featured-closeup.png`);
      if ((await cardTag.count()) > 0) {
        await cardTag.screenshot({ path: closeupPath });
      }
      const rubricText = (await page.locator('.lireate-blog-list-card-rubric a').first().textContent().catch(() => '')) || '';
      const tagStats = await newsTagStats(page);
      report.news.push({ tag, phase, rubricText: rubricText.trim(), ...tagStats });
      if (phase === 'after' && tagStats.numericCount > 0) {
        console.error(`FAIL news-${tag}: numeric card tags still visible`, tagStats.numericSamples);
        exitCode = 1;
      }
      await page.close();
    }
  }
} finally {
  await browser.close();
  if (blogServer) blogServer.close();
}

report.generatedAt = new Date().toISOString();
report.homeCssVersionExpected = HOME_CSS_VERSION;
fs.writeFileSync(path.join(outDir, 'report.json'), JSON.stringify(report, null, 2));
console.log('OK capture', phaseArg, outDir);
process.exit(exitCode);
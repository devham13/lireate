/**
 * SEO audit 2026-12-09: preview (live HTML + PR fixes) vs live, 1440 + 390.
 */
import fs from 'node:fs';
import path from 'node:path';
import puppeteer from 'puppeteer-core';

const OUT = path.resolve('reports/seo-20261209/screenshots');
const PREFIX = process.env.LIREATE_SCREENSHOT_PREFIX || '';
const homePreview = (process.env.LIREATE_PREVIEW_BASE_HOME || 'http://127.0.0.1:19080/home-preview').replace(
  /\/$/,
  '',
);
const articlePreview = (process.env.LIREATE_PREVIEW_BASE_ARTICLE || 'http://127.0.0.1:19082/article').replace(
  /\/$/,
  '',
);
const liveHome = process.env.LIREATE_LIVE_HOME || '';
const liveArticle = process.env.LIREATE_LIVE_ARTICLE || '';
if (!liveHome || !liveArticle) {
  throw new Error('Set LIREATE_LIVE_HOME and LIREATE_LIVE_ARTICLE (see run_seo_audit_20261209_preview.sh)');
}

const shots = [
  { name: 'preview-home-desktop-1440', url: `${homePreview}`, w: 1440, h: 900, home: true },
  { name: 'preview-home-mobile-390', url: `${homePreview}`, w: 390, h: 844, home: true },
  { name: 'live-home-desktop-1440', url: liveHome, w: 1440, h: 900, home: true },
  { name: 'live-home-mobile-390', url: liveHome, w: 390, h: 844, home: true },
  {
    name: 'preview-article-compensation-desktop-1440',
    url: articlePreview,
    w: 1440,
    h: 900,
    article: true,
    networkTemplate: true,
  },
  {
    name: 'preview-article-compensation-mobile-390',
    url: articlePreview,
    w: 390,
    h: 844,
    article: true,
    networkTemplate: true,
  },
  {
    name: 'live-article-compensation-desktop-1440',
    url: liveArticle,
    w: 1440,
    h: 900,
    article: true,
    networkTemplate: true,
  },
  {
    name: 'live-article-compensation-mobile-390',
    url: liveArticle,
    w: 390,
    h: 844,
    article: true,
    networkTemplate: true,
  },
];

async function preparePage(page, shot) {
  const bad = [];
  if (shot.networkTemplate) {
    page.on('response', (res) => {
      const u = res.url();
      if (res.status() === 404 && u.includes('/template/')) {
        bad.push(u);
      }
    });
  }
  await page.goto(shot.url, { waitUntil: 'networkidle2', timeout: 120000 });
  if (shot.home || shot.article) {
    await page
      .waitForFunction(
        () => {
          const nav = document.querySelector('#leftSideNav');
          if (!nav) return false;
          const r = nav.getBoundingClientRect();
          return r.width > 0 && r.height > 0;
        },
        { timeout: 45000 },
      )
      .catch(() => null);
  }
  if (shot.home) {
    await page
      .waitForSelector('.expert-photo img, #lireate-home-light-v4 .hero', { timeout: 45000 })
      .catch(() => null);
  }
  await page.evaluate(() => window.scrollTo(0, 0));
  return bad;
}

async function main() {
  fs.mkdirSync(OUT, { recursive: true });
  const chrome =
    process.env.CHROME_PATH ||
    ['/usr/bin/google-chrome-stable', '/usr/bin/chromium', '/usr/bin/chromium-browser'].find((p) =>
      fs.existsSync(p),
    );
  if (!chrome) throw new Error('Chrome/Chromium not found for puppeteer-core');
  const browser = await puppeteer.launch({
    executablePath: chrome,
    headless: true,
    args: ['--no-sandbox', '--disable-setuid-sandbox'],
  });
  const checks = [];
  for (const shot of shots) {
    const page = await browser.newPage();
    await page.setViewport({ width: shot.w, height: shot.h, deviceScaleFactor: 1 });
    const bad404 = await preparePage(page, shot);
    if (shot.networkTemplate) {
      checks.push({ shot: shot.name, bad404 });
    }
    const file = path.join(OUT, `${PREFIX}${shot.name}.png`);
    await page.screenshot({ path: file, fullPage: true });
    const dims = await page.evaluate(() => ({
      scrollHeight: document.documentElement.scrollHeight,
      hasNav: !!document.querySelector('#leftSideNav'),
      hasHeroImg: !!document.querySelector('.expert-photo img'),
    }));
    await page.close();
    console.log('saved', file, dims);
  }
  await browser.close();
  fs.writeFileSync(path.join(OUT, 'network-check.json'), JSON.stringify(checks, null, 2));
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
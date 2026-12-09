/**
 * SEO audit 2026-12-09: preview (home + article) and live comparison, 1440 + 390.
 */
import fs from 'node:fs';
import path from 'node:path';
import puppeteer from 'puppeteer-core';

const OUT = path.resolve('reports/seo-20261209/screenshots');
const homePreview = (process.env.LIREATE_PREVIEW_BASE_HOME || 'http://127.0.0.1:19080').replace(/\/$/, '');
const articlePreview = (process.env.LIREATE_PREVIEW_BASE_ARTICLE || 'http://127.0.0.1:19082/article').replace(/\/$/, '');
const liveHome = process.env.LIREATE_LIVE_HOME || '';
const liveArticle = process.env.LIREATE_LIVE_ARTICLE || '';
if (!liveHome || !liveArticle) {
  throw new Error('Set LIREATE_LIVE_HOME and LIREATE_LIVE_ARTICLE (see run_seo_audit_20261209_preview.sh)');
}

const shots = [
  { name: 'preview-home-desktop-1440', url: `${homePreview}/`, w: 1440, h: 900, styleCheck: true },
  { name: 'preview-home-mobile-390', url: `${homePreview}/`, w: 390, h: 844, styleCheck: true },
  { name: 'live-home-desktop-1440', url: liveHome, w: 1440, h: 900, styleCheck: true },
  { name: 'live-home-mobile-390', url: liveHome, w: 390, h: 844, styleCheck: true },
  {
    name: 'preview-article-compensation-desktop-1440',
    url: articlePreview,
    w: 1440,
    h: 900,
    networkTemplate: true,
  },
  {
    name: 'preview-article-compensation-mobile-390',
    url: articlePreview,
    w: 390,
    h: 844,
    networkTemplate: true,
  },
  {
    name: 'live-article-compensation-desktop-1440',
    url: liveArticle,
    w: 1440,
    h: 900,
    networkTemplate: true,
  },
  {
    name: 'live-article-compensation-mobile-390',
    url: liveArticle,
    w: 390,
    h: 844,
    networkTemplate: true,
  },
];

async function assertStyled(page, name) {
  const probe = await page.evaluate(() => {
    const h1 = document.querySelector('h1, .lh4-seo-h1');
    const bg = h1 ? getComputedStyle(document.body).backgroundColor : '';
    const hasHome = !!document.querySelector('.lireate-home-light-v4, #lireate-home-light-v4');
    const placeholder = document.body && document.body.innerText.includes('Legacy home placeholder');
    return { hasHome, placeholder, bodyBg: bg, h1: h1 ? true : false };
  });
  if (probe.placeholder) {
    throw new Error(`${name}: legacy placeholder visible`);
  }
  if (name.includes('home') && !probe.hasHome && !name.includes('live')) {
    throw new Error(`${name}: home light v4 block missing`);
  }
  if (name.includes('home') && probe.bodyBg === 'rgba(0, 0, 0, 0)' && probe.bodyBg === 'transparent') {
    /* allow */
  }
}

async function networkCheck(page, url) {
  const bad = [];
  page.on('response', (res) => {
    const u = res.url();
    if (res.status() === 404 && u.includes('/template/')) {
      bad.push(u);
    }
  });
  await page.goto(url, { waitUntil: 'networkidle2', timeout: 120000 });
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
    if (shot.networkTemplate) {
      const bad404 = await networkCheck(page, shot.url);
      checks.push({ shot: shot.name, bad404 });
    } else {
      await page.goto(shot.url, { waitUntil: 'networkidle2', timeout: 120000 });
    }
    if (shot.styleCheck) {
      await assertStyled(page, shot.name);
    }
    const file = path.join(OUT, `${shot.name}.png`);
    await page.screenshot({ path: file, fullPage: true });
    await page.close();
    console.log('saved', file);
  }
  await browser.close();
  fs.writeFileSync(path.join(OUT, 'network-check.json'), JSON.stringify(checks, null, 2));
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
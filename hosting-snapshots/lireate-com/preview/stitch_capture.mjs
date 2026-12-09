import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';
import { spawnSync } from 'child_process';

const here = path.dirname(fileURLToPath(import.meta.url));
const repoShots = path.join(here, 'shots');
const artifactsDir = '/opt/cursor/artifacts';
const base = process.argv[2] || 'http://127.0.0.1:9888';

const jobs = [
  { path: '/en/', slug: 'en-home' },
  { path: '/', slug: 'ru-home' },
];
const viewports = [
  { width: 1440, height: 900, tag: '1440' },
  { width: 390, height: 844, tag: '390' },
];
const MAX_CLIP_H = 15500;
const CHUNK_H = 7200;

function pyStitch(metaPath, outPath) {
  const r = spawnSync('python3', [path.join(here, 'stitch_frames.py'), metaPath, outPath], {
    encoding: 'utf-8',
  });
  if (r.status !== 0) {
    console.error(r.stderr || r.stdout);
    throw new Error('stitch failed');
  }
  return JSON.parse(r.stdout.trim());
}

async function cdpPageShot(page, filePath, clip) {
  const cdp = await page.context().newCDPSession(page);
  const { data } = await cdp.send('Page.captureScreenshot', {
    format: 'png',
    captureBeyondViewport: true,
    clip: { ...clip, scale: 1 },
  });
  fs.writeFileSync(filePath, Buffer.from(data, 'base64'));
}

async function primeLazyContent(page) {
  await page.evaluate(async () => {
    document.querySelectorAll('img').forEach((img) => {
      img.loading = 'eager';
      const ds = img.getAttribute('data-src');
      if (ds) img.src = ds;
    });
  });
  const slow = 280;
  const scrollHeight = await page.evaluate(() => document.body.scrollHeight);
  const vh = await page.evaluate(() => window.innerHeight);
  const step = Math.max(160, Math.floor(vh * 0.35));
  for (let y = 0; y <= scrollHeight; y += step) {
    await page.evaluate((yy) => window.scrollTo(0, yy), y);
    await page.waitForTimeout(slow);
    await page.evaluate(async () => {
      document.querySelectorAll('img').forEach((img) => {
        img.loading = 'eager';
      });
      const vis = [...document.querySelectorAll('img')].filter((img) => {
        const r = img.getBoundingClientRect();
        return r.bottom > 0 && r.top < window.innerHeight;
      });
      await Promise.all(vis.map((img) => (img.decode ? img.decode().catch(() => {}) : Promise.resolve())));
    });
  }
  for (const sel of ['#rewievs', '#team', '#youtube', '#portfolio', '#lcom-cases']) {
    await page.locator(sel).scrollIntoViewIfNeeded({ timeout: 8000 }).catch(() => {});
    await page.waitForTimeout(slow + 120);
  }
  await page.evaluate(() => {
    if (window.teamMainSwiper?.update) window.teamMainSwiper.update();
    if (window.teamThumbsSwiper?.update) window.teamThumbsSwiper.update();
    if (window.portfolioLogosSwiper?.update) window.portfolioLogosSwiper.update();
    window.dispatchEvent(new Event('resize'));
  });
  await page.waitForTimeout(800);
  await page.evaluate(async () => {
    const imgs = [...document.querySelectorAll('img')];
    await Promise.all(imgs.map((img) => (img.decode ? img.decode().catch(() => {}) : Promise.resolve())));
  });
  await page.waitForFunction(
    () => [...document.querySelectorAll('#rewievs .img_box')].filter((i) => i.naturalWidth > 0).length >= 20,
    { timeout: 25000 }
  ).catch(() => {});
  await page.evaluate(() => window.scrollTo(0, 0));
  await page.waitForTimeout(400);
}

async function captureFullPage(page, vp, outPath) {
  const metrics = await page.evaluate(() => ({
    width: document.documentElement.scrollWidth,
    height: document.body.scrollHeight,
  }));
  const tmpDir = path.join(here, '.tmp-stitch', path.basename(outPath, '.png'));
  fs.mkdirSync(tmpDir, { recursive: true });

  if (metrics.height <= MAX_CLIP_H) {
    await cdpPageShot(page, outPath, {
      x: 0,
      y: 0,
      width: vp.width,
      height: metrics.height,
    });
    return { mode: 'single', metrics, frames: 1 };
  }

  const frames = [];
  let y = 0;
  let idx = 0;
  while (y < metrics.height) {
    const h = Math.min(CHUNK_H, metrics.height - y);
    const framePath = path.join(tmpDir, `chunk-${String(idx).padStart(3, '0')}.png`);
    await cdpPageShot(page, framePath, { x: 0, y, width: vp.width, height: h });
    frames.push({ path: framePath, scrollY: y, scrollHeight: metrics.height });
    y += h;
    idx += 1;
  }
  const metaPath = path.join(tmpDir, 'meta.json');
  fs.writeFileSync(metaPath, JSON.stringify({ frames }, null, 2));
  pyStitch(metaPath, outPath);
  return { mode: 'chunked', metrics, frames: frames.length };
}

async function captureJob(browser, urlPath, slug, vp) {
  const page = await browser.newPage({ viewport: { width: vp.width, height: vp.height } });
  await page.addInitScript(() => {
    document.fonts.ready = Promise.resolve();
    if (document.fonts.load) document.fonts.load = async () => [];
  });
  await page.route('**/*', (route) => {
    const u = route.request().url();
    if (/fonts\.googleapis|fonts\.gstatic|mc\.yandex|googletagmanager|mail\.ru|facebook|vk\.com\/js/.test(u)) {
      return route.abort();
    }
    return route.continue();
  });

  const pageUrl = new URL(urlPath, base.endsWith('/') ? base : `${base}/`).href;
  await page.goto(pageUrl, { waitUntil: 'domcontentloaded', timeout: 90000 });
  await page.waitForTimeout(2500);
  await primeLazyContent(page);

  const quality = await page.evaluate(() => ({
    reviewLoaded: [...document.querySelectorAll('#rewievs .img_box')].filter((i) => i.naturalWidth > 0)
      .length,
    reviewTotal: document.querySelectorAll('#rewievs .img_box').length,
    teamBlocks: document.querySelectorAll('#team .team-img').length,
    rutube: document.querySelectorAll('#youtube iframe').length,
  }));

  const outName = `lireate-com-preview-${slug}-full-${vp.tag}.png`;
  const outShots = path.join(repoShots, outName);
  const cap = await captureFullPage(page, vp, outShots);
  fs.copyFileSync(outShots, path.join(artifactsDir, outName));

  await page.close();
  return { slug, vp: vp.tag, quality, cap, out: outShots };
}

async function main() {
  const browser = await chromium.launch({
    args: ['--disable-remote-fonts'],
  });
  const results = [];
  for (const job of jobs) {
    for (const vp of viewports) {
      results.push(await captureJob(browser, job.path, job.slug, vp));
    }
  }
  await browser.close();
  console.log(JSON.stringify(results, null, 2));
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
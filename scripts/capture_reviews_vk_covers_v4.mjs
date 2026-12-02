/**
 * Скриншоты отзывов v4: only after (preview), posters loaded, contact sheet — отдельный PIL-скрипт.
 */
import { chromium } from 'playwright';
import { readFileSync } from 'fs';
import { mkdir } from 'fs/promises';
import path from 'path';
import { fileURLToPath } from 'url';
import { spawn } from 'child_process';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const REPO = path.resolve(__dirname, '..');
const OUT = '/opt/cursor/artifacts/reviews-vk-covers-v4';
const PORT = Number(process.env.LIREATE_PREVIEW_PORT || 8888);
const PREVIEW = `http://127.0.0.1:${PORT}/registraciya_tovarnogo_znaka/#reviews`;

function startPreview() {
  if (process.env.LIREATE_PREVIEW_EXTERNAL === '1') return null;
  return spawn('bash', [path.join(REPO, 'scripts/lireate_service_preview_server.sh')], {
    cwd: REPO,
    detached: true,
    stdio: 'ignore',
    env: { ...process.env, LIREATE_PREVIEW_PORT: String(PORT) },
  });
}

async function waitPreviewReady(page) {
  for (let i = 0; i < 60; i++) {
    try {
      const r = await page.goto(PREVIEW, { waitUntil: 'domcontentloaded', timeout: 6000 });
      const ok = await page.$('#reviews');
      if (r && r.status() < 500 && ok) return;
    } catch {
      // retry
    }
    await new Promise((r) => setTimeout(r, 400));
  }
  throw new Error('preview not ready');
}

async function waitPosters(page) {
  await page.evaluate(async () => {
    const imgs = [...document.querySelectorAll('.lx-review-frame--video .lx-review-video-poster img')];
    const waitOne = (img) =>
      new Promise((resolve) => {
        if (img.complete && img.naturalWidth > 0) return resolve();
        const t = setTimeout(() => resolve(), 10000);
        const done = () => {
          clearTimeout(t);
          resolve();
        };
        img.addEventListener('load', done, { once: true });
        img.addEventListener('error', done, { once: true });
      });
    await Promise.all(imgs.map(waitOne));
  });
  const bad = await page.evaluate(() => {
    return [...document.querySelectorAll('.lx-review-frame--video .lx-review-video-poster img')].filter(
      (img) => !(img.naturalWidth > 0)
    ).length;
  });
  if (bad > 0) throw new Error(`broken posters: ${bad}`);
}

async function shotViewport(page, url, file, w, h) {
  await page.setViewportSize({ width: w, height: h });
  await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 120000 });
  await page.waitForLoadState('load', { timeout: 60000 }).catch(() => {});
  await new Promise((r) => setTimeout(r, 2500));
  await page.evaluate(async () => {
    const imgs = [...document.querySelectorAll('.lx-review-frame--video .lx-review-video-poster img')];
    for (const img of imgs) {
      img.loading = 'eager';
      const src = img.getAttribute('src');
      if (src) img.src = src;
      img.scrollIntoView({ block: 'nearest', inline: 'nearest' });
      await new Promise((r) => setTimeout(r, 80));
    }
    const rail = document.querySelector('.lx-reviews-rail-viewport');
    if (rail) {
      rail.scrollLeft = 0;
      await new Promise((r) => setTimeout(r, 300));
    }
  });
  await waitPosters(page);
  await page.evaluate(() => {
    const el = document.getElementById('reviews');
    if (el) el.scrollIntoView({ block: 'start', behavior: 'instant' });
    window.scrollBy(0, -72);
  });
  await new Promise((r) => setTimeout(r, 800));
  await page.screenshot({ path: file, fullPage: false });
  const buf = readFileSync(file);
  if (buf.length < 12000) throw new Error(file + ' too small');
  console.log('OK', file, buf.length);
}

await mkdir(OUT, { recursive: true });
const prev = startPreview();
if (prev) prev.unref();

const browser = await chromium.launch({
  headless: true,
  channel: 'chrome',
  args: ['--no-sandbox', '--disable-dev-shm-usage'],
});
const page = await browser.newPage();
await waitPreviewReady(page);

await shotViewport(page, PREVIEW, `${OUT}/after-reviews-1440.png`, 1440, 900);
await shotViewport(page, PREVIEW, `${OUT}/after-reviews-390.png`, 390, 844);

await browser.close();
if (prev) {
  try {
    process.kill(-prev.pid);
  } catch {
    /* already exited */
  }
}
console.log('done v4 captures');
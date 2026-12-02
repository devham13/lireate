/**
 * Скриншоты отзывов v3: viewport целиком (sidebar v7), preview + proxy /images.
 */
import { chromium } from 'playwright';
import { readFileSync } from 'fs';
import { mkdir, readdir } from 'fs/promises';
import path from 'path';
import { fileURLToPath } from 'url';
import { spawn } from 'child_process';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const REPO = path.resolve(__dirname, '..');
const OUT = '/opt/cursor/artifacts/reviews-vk-covers-v3';
const COVERS = path.join(
  REPO,
  'pages/services/registraciya-tovarnogo-znaka/assets/reviews/covers'
);
const PORT = Number(process.env.LIREATE_PREVIEW_PORT || 8888);
const PREVIEW = `http://127.0.0.1:${PORT}/registraciya_tovarnogo_znaka/#reviews`;

const liveHost = process.env.LIREATE_PUBLIC_SITE_HOST
  || (() => {
    try {
      const u = new URL(process.env.LIREATE_PUBLIC_SITE_URL || '');
      return u.hostname;
    } catch {
      return '';
    }
  })();
if (!liveHost) throw new Error('Need LIREATE_PUBLIC_SITE_HOST or LIREATE_PUBLIC_SITE_URL');
const LIVE = `https://${liveHost}/registraciya_tovarnogo_znaka/#reviews`;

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

async function waitPosters(page, strict = true) {
  await page.evaluate(async () => {
    const imgs = [...document.querySelectorAll('.lx-review-frame--video .lx-review-video-poster img')];
    const waitOne = (img) =>
      new Promise((resolve) => {
        if (img.complete && img.naturalWidth > 0) return resolve();
        const t = setTimeout(() => resolve(), 8000);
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
    const visible = [...document.querySelectorAll('.lx-review-frame--video')].filter((frame) => {
      const r = frame.getBoundingClientRect();
      return r.width > 20 && r.right > 40 && r.left < window.innerWidth - 20;
    });
    return visible.filter((frame) => {
      const img = frame.querySelector('.lx-review-video-poster img');
      return !img || !(img.naturalWidth > 0);
    }).length;
  });
  if (strict && bad > 0) throw new Error(`broken posters: ${bad}`);
  if (!strict && bad > 0) console.warn('warn broken posters (non-strict):', bad);
}

async function shotViewport(page, url, file, w, h, strictPosters = true) {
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
      await new Promise((r) => setTimeout(r, 200));
      rail.scrollLeft = rail.scrollWidth;
      await new Promise((r) => setTimeout(r, 400));
      rail.scrollLeft = 0;
    }
  });
  await waitPosters(page, strictPosters);
  const sidebar = await page.$('.lsn-shell, [class*="lsn-"], .lsv7-sidebar');
  if (!sidebar) console.warn('warn: sidebar node not found');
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

await shotViewport(page, LIVE, `${OUT}/before-reviews-1440.png`, 1440, 900, false);
await shotViewport(page, LIVE, `${OUT}/before-reviews-390.png`, 390, 844, false);
await shotViewport(page, PREVIEW, `${OUT}/after-reviews-1440.png`, 1440, 900, true);
await shotViewport(page, PREVIEW, `${OUT}/after-reviews-390.png`, 390, 844, true);

await browser.close();
if (prev) {
  try {
    process.kill(-prev.pid);
  } catch {
    /* already exited */
  }
}

const files = (await readdir(COVERS)).filter((f) => f.endsWith('.webp')).sort();
if (files.length !== 25) console.warn('warn covers count', files.length);
const b2 = await chromium.launch({ headless: true, channel: 'chrome', args: ['--no-sandbox'] });
const p2 = await b2.newPage();
const cols = 5;
const html = `<!doctype html><style>
body{margin:0;background:#111;font-family:sans-serif}
.grid{display:grid;grid-template-columns:repeat(${cols},180px);gap:8px;padding:8px}
.cell img{width:180px;height:320px;object-fit:contain;background:#0b1220}
</style><div class="grid">${files
  .map((f) => `<div class="cell"><img src="file://${path.join(COVERS, f)}"></div>`)
  .join('')}</div>`;
await p2.setContent(html, { waitUntil: 'load' });
await p2.screenshot({ path: `${OUT}/covers-contact-sheet.png`, fullPage: true });
await b2.close();
console.log('done v3');
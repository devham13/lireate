/**
 * Скриншоты блока отзывов: live (before) и live + CSS/обложки ветки (after), с CMS sidebar.
 */
import { chromium } from 'playwright';
import { readFileSync } from 'fs';
import { mkdir, readFile, readdir } from 'fs/promises';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const REPO = path.resolve(__dirname, '..');
const OUT = '/opt/cursor/artifacts/reviews-vk-covers-v2';
const COVERS = path.join(
  REPO,
  'pages/services/registraciya-tovarnogo-znaka/assets/reviews/covers'
);
const CSS_PATH = path.join(REPO, 'pages/services/registraciya-tovarnogo-znaka/assets/registraciya-landing.css');

if (!process.env.LIREATE_PUBLIC_SITE_HOST) {
  throw new Error('Set LIREATE_PUBLIC_SITE_HOST');
}

const LIVE = `https://${process.env.LIREATE_PUBLIC_SITE_HOST}/registraciya_tovarnogo_znaka/#reviews`;

async function posterMap() {
  const reviews = JSON.parse(
    readFileSync(path.join(REPO, 'pages/services/_shared/reviews.json'), 'utf8')
  );
  const map = {};
  for (const item of reviews.items || []) {
    if (item.id && item.poster_url_jpg) {
      const local = path.join(COVERS, `${item.id}.jpg`);
      map[item.id] = `file://${local}`;
    }
  }
  return map;
}

async function shotSection(page, url, file, w, h, afterMode, cssExtra, posters) {
  await page.setViewportSize({ width: w, height: h });
  await page.goto(url, { waitUntil: 'networkidle', timeout: 120000 });
  if (afterMode) {
    const css = readFileSync(CSS_PATH, 'utf8');
    await page.evaluate(() => document.body.classList.add('registraciya-landing-body'));
    await page.addStyleTag({ content: css + '\n' + (cssExtra || '') });
    await page.evaluate((map) => {
      document.querySelectorAll('.lx-review-frame--video').forEach((frame) => {
        const full = frame.querySelector('.lx-review-full');
        const id = full && full.id ? full.id.replace('lx-review-full-', '') : '';
        const src = id && map[id];
        if (!src) return;
        const img = frame.querySelector('.lx-review-video-poster img');
        if (img) img.src = src;
        const source = frame.querySelector('.lx-review-video-poster source');
        if (source) source.remove();
      });
    }, posters);
  }
  await page.evaluate(() => {
    const el = document.getElementById('reviews');
    if (el) el.scrollIntoView({ block: 'start' });
  });
  await new Promise((r) => setTimeout(r, 1500));
  const section = await page.$('#reviews');
  if (!section) throw new Error('no #reviews');
  await section.screenshot({ path: file });
  const buf = readFileSync(file);
  if (buf.length < 8000) throw new Error(file + ' too small');
  console.log('OK', file, buf.length);
}

await mkdir(OUT, { recursive: true });
const posters = await posterMap();

const browser = await chromium.launch({
  headless: true,
  channel: 'chrome',
  args: ['--no-sandbox', '--disable-dev-shm-usage', '--allow-file-access-from-files'],
});

const extraCss = `
body.registraciya-landing-body .lx-reviews-rail-viewport { max-width: 100%; }
body.registraciya-landing-body .lx-reviews-rail-track { max-width: none; }
`;

const page = await browser.newPage();
await shotSection(page, LIVE, `${OUT}/before-reviews-1440.png`, 1440, 900, false, '', {});
await shotSection(page, LIVE, `${OUT}/before-reviews-390.png`, 390, 844, false, '', {});
await shotSection(page, LIVE, `${OUT}/after-reviews-1440.png`, 1440, 900, true, extraCss, posters);
await shotSection(page, LIVE, `${OUT}/after-reviews-390.png`, 390, 844, true, extraCss, posters);
await page.close();
await browser.close();

// contact sheet
const files = (await readdir(COVERS)).filter((f) => f.endsWith('.webp')).sort();
const { chromium: cr } = await import('playwright');
const b2 = await cr.launch({ headless: true, channel: 'chrome', args: ['--no-sandbox'] });
const p2 = await b2.newPage();
const cols = 5;
const rows = Math.ceil(files.length / cols);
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
console.log('done');
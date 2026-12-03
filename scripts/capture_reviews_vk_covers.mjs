/**
 * Скриншоты блока отзывов: live (до) и preview ветки (после).
 */
import { chromium } from 'playwright';
import { mkdir } from 'fs/promises';
import { readFileSync } from 'fs';

const OUT = '/opt/cursor/artifacts/reviews-vk-covers';

async function shotSection(page, url, file, w, h) {
  await page.setViewportSize({ width: w, height: h });
  await page.goto(url, { waitUntil: 'networkidle', timeout: 90000 });
  await page.evaluate(() => {
    const el = document.getElementById('reviews');
    if (el) el.scrollIntoView({ block: 'start' });
  });
  await new Promise((r) => setTimeout(r, 1200));
  const section = await page.$('#reviews');
  if (!section) throw new Error('no #reviews at ' + url);
  await section.screenshot({ path: file });
  const buf = readFileSync(file);
  if (buf.length < 8000) throw new Error(file + ' too small');
  console.log('OK', file, buf.length);
}

await mkdir(OUT, { recursive: true });

const browser = await chromium.launch({
  headless: true,
  channel: 'chrome',
  args: ['--no-sandbox', '--disable-dev-shm-usage'],
});

if (!process.env.LIREATE_PUBLIC_SITE_HOST) {
  throw new Error('Set LIREATE_PUBLIC_SITE_HOST for live before/after capture');
}
const live = `https://${process.env.LIREATE_PUBLIC_SITE_HOST}/registraciya_tovarnogo_znaka/#reviews`;
const preview = (process.env.LIREATE_PREVIEW_BASE || 'http://127.0.0.1:8888') + '/registraciya_tovarnogo_znaka/#reviews';

const page = await browser.newPage();
await shotSection(page, live, `${OUT}/before-reviews-1440.png`, 1440, 900);
await shotSection(page, live, `${OUT}/before-reviews-390.png`, 390, 844);
await shotSection(page, preview, `${OUT}/after-reviews-1440.png`, 1440, 900);
await shotSection(page, preview, `${OUT}/after-reviews-390.png`, 390, 844);
await page.close();
await browser.close();
console.log('done');
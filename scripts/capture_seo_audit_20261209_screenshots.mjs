/**
 * SEO audit 2026-12-09: desktop 1440 + mobile 390 from local fixture preview.
 * Prerequisite: scripts/run_seo_audit_20261209_preview.sh (fixture php -S on 19081).
 */
import fs from 'node:fs';
import path from 'node:path';
import puppeteer from 'puppeteer-core';

const OUT = path.resolve('reports/seo-20261209/screenshots');
const base = (process.env.LIREATE_PREVIEW_BASE || 'http://127.0.0.1:19081').replace(/\/$/, '');

const shots = [
  { name: 'preview-home-desktop-1440', url: `${base}/`, w: 1440, h: 900 },
  { name: 'preview-home-mobile-390', url: `${base}/`, w: 390, h: 844 },
  {
    name: 'preview-article-compensation-desktop-1440',
    url: `${base}/blog-article`,
    w: 1440,
    h: 900,
  },
  {
    name: 'preview-article-compensation-mobile-390',
    url: `${base}/blog-article`,
    w: 390,
    h: 844,
  },
];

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
    if (shot.name.includes('article')) {
      const bad404 = await networkCheck(page, shot.url);
      checks.push({ shot: shot.name, bad404 });
    } else {
      await page.goto(shot.url, { waitUntil: 'networkidle2', timeout: 120000 });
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
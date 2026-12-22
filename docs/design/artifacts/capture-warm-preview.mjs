import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const outDir = __dirname;
const base = 'http://127.0.0.1:19180/';

const viewports = [
  { name: '1440', width: 1440, height: 900 },
  { name: '390', width: 390, height: 844 },
];

async function shot(page, file, fullPage = false) {
  await page.screenshot({ path: path.join(outDir, file), fullPage });
}

async function fold(page, file) {
  await page.evaluate(() => window.scrollTo(0, 0));
  await page.screenshot({ path: path.join(outDir, file), fullPage: false });
}

(async () => {
  const browser = await chromium.launch();
  for (const vp of viewports) {
    const page = await browser.newPage({ viewport: { width: vp.width, height: vp.height } });
    await page.goto(base, { waitUntil: 'networkidle', timeout: 120000 });
    await shot(page, `warm-preview-home-full-${vp.name}.png`, true);
    await fold(page, `warm-preview-home-fold-${vp.name}.png`);
    await page.close();
  }
  await browser.close();
  console.log('saved to', outDir);
})();
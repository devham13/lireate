import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const outDir = path.dirname(fileURLToPath(import.meta.url));
const base = 'http://127.0.0.1:19180/';

const viewports = [
  { name: '1440', width: 1440, height: 900 },
  { name: '390', width: 390, height: 844 },
];

(async () => {
  const browser = await chromium.launch();
  for (const vp of viewports) {
    const page = await browser.newPage({ viewport: { width: vp.width, height: vp.height } });
    await page.goto(base, { waitUntil: 'networkidle', timeout: 120000 });
    await page.screenshot({
      path: path.join(outDir, `ds2-full-${vp.name}.png`),
      fullPage: true,
    });
    await page.evaluate(() => window.scrollTo(0, 0));
    await page.screenshot({
      path: path.join(outDir, `ds2-top-${vp.name}.png`),
      fullPage: false,
    });
    await page.close();
  }
  await browser.close();
  console.log('saved ds2-* to', outDir);
})();
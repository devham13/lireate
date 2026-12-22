import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const dir = path.dirname(fileURLToPath(import.meta.url));

async function compare(name) {
  const browser = await chromium.launch();
  for (const w of ['1440', '390']) {
    const page = await browser.newPage({
      viewport: { width: w === '1440' ? 1400 : 780, height: w === '1440' ? 520 : 900 },
    });
    const before = path.join(dir, `audit-live-home-${w}-fold.png`);
    const after = path.join(dir, `warm-preview-home-fold-${w}.png`);
    if (!fs.existsSync(before) || !fs.existsSync(after)) continue;
    const html = `<!doctype html><style>*{box-sizing:border-box}body{margin:0;font:14px sans-serif;background:#111;color:#eee;display:flex;gap:8px;padding:8px}figure{margin:0;flex:1}img{width:100%;height:auto;border:1px solid #333}figcaption{margin:8px 0;font-weight:700}</style>
<figure><figcaption>Сейчас (live)</figcaption><img src="file://${before}"></figure>
<figure><figcaption>Предлагается (Warm V5)</figcaption><img src="file://${after}"></figure>`;
    await page.setContent(html);
    await page.screenshot({ path: path.join(dir, `compare-home-fold-${w}.png`) });
    await page.close();
  }
  await browser.close();
}

compare();
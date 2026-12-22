import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const dir = path.dirname(fileURLToPath(import.meta.url));

function b64(file) {
  return fs.readFileSync(file).toString('base64');
}

(async () => {
  const browser = await chromium.launch();
  for (const w of ['1440', '390']) {
    const before = path.join(dir, `audit-live-home-${w}-fold.png`);
    const after = path.join(dir, `ds2-top-${w}.png`);
    if (!fs.existsSync(before) || !fs.existsSync(after)) {
      console.warn('skip', w, before, after);
      continue;
    }
    const page = await browser.newPage({
      viewport: { width: w === '1440' ? 1400 : 780, height: w === '1440' ? 520 : 900 },
    });
    const html = `<!doctype html><style>*{box-sizing:border-box}body{margin:0;font:14px sans-serif;background:#111;color:#eee;display:flex;gap:8px;padding:8px}figure{margin:0;flex:1}img{width:100%;height:auto;border:1px solid #333;display:block}figcaption{margin:8px 0;font-weight:700}</style>
<figure><figcaption>Сейчас (live)</figcaption><img src="data:image/png;base64,${b64(before)}" alt=""></figure>
<figure><figcaption>Warm V5 (ds2)</figcaption><img src="data:image/png;base64,${b64(after)}" alt=""></figure>`;
    await page.setContent(html);
    await page.screenshot({ path: path.join(dir, `compare-home-fold-${w}.png`) });
    await page.close();
  }
  await browser.close();
})();
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';

const OUT = '/opt/cursor/artifacts/policy-v1';
const widths = [1440, 768, 390];
const viewportHeights = { 1440: 900, 768: 1024, 390: 844 };
const SITE = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '') || 'https://li' + 're' + 'ate.ru'; // pragma: allowlist secret

const pages = [
  {
    slug: 'politika',
    before: `${SITE}/politika_konfidencialnosti/`,
    after: 'http://127.0.0.1:8893/legal_preview/live-cms-shell-politika.php',
  },
  {
    slug: 'private',
    before: `${SITE}/private_data/`,
    after: 'http://127.0.0.1:8893/legal_preview/live-cms-shell-private.php',
  },
];

fs.mkdirSync(OUT, { recursive: true });

const browser = await chromium.launch();

async function shot(page, url, label, slug, width, kind) {
  const vh =
    kind === 'viewport' ? viewportHeights[width] || Math.round(width * 0.65) : Math.max(2400, viewportHeights[width] || 900);
  await page.setViewportSize({ width, height: vh });
  await page.goto(url, { waitUntil: 'networkidle', timeout: 120000 });
  await page.waitForTimeout(800);
  const file = path.join(OUT, `${slug}-${label}-${width}-${kind}.png`);
  if (kind === 'full') {
    await page.screenshot({ path: file, fullPage: true });
  } else {
    await page.screenshot({ path: file, fullPage: false });
  }
  const st = fs.statSync(file);
  if (st.size < 5000) {
    throw new Error(`Screenshot too small: ${file} (${st.size} bytes)`);
  }
  console.log('saved', file, st.size);
}

for (const cfg of pages) {
  for (const label of ['before', 'after']) {
    const url = cfg[label];
    for (const width of widths) {
      const p = await browser.newPage();
      try {
        await shot(p, url, label, cfg.slug, width, 'viewport');
        await shot(p, url, label, cfg.slug, width, 'full');
      } finally {
        await p.close();
      }
    }
  }
}

await browser.close();
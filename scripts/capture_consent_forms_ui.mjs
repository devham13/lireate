#!/usr/bin/env node
/**
 * Screenshots consent forms: live before, local PHP fixture after (registraciya).
 * Usage: node capture_consent_forms_ui.mjs <outDir> [before|after]
 */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { spawnSync } from 'child_process';
import { fileURLToPath } from 'url';

const outDir = process.argv[2];
const phase = process.argv[3] || 'before';
const base = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
if (!outDir || !base) {
  console.error('Usage: LIREATE_PUBLIC_SITE_URL=... node capture_consent_forms_ui.mjs <outDir> [before|after]');
  process.exit(2);
}
fs.mkdirSync(outDir, { recursive: true });

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');

async function shot(page, name, url, selector) {
  await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 120000 });
  await page.waitForTimeout(2000);
  const loc = selector ? page.locator(selector).first() : page;
  if (selector && (await loc.count())) {
    await loc.screenshot({ path: path.join(outDir, name) });
  } else {
    await page.screenshot({ path: path.join(outDir, name), fullPage: false });
  }
}

function buildRegistraciyaFixtureHtml(outFile) {
  const svc = path.join(root, 'pages/services/registraciya-tovarnogo-znaka');
  const php = `
$lireate_phone_tel = 'tel:+79600484957';
$lireate_phone_display = '+7 (960) 048-49-57';
$lireate_telegram = 'https://t.me/lireate_patent';
$lireate_whatsapp = 'https://wa.me/79600484957';
$lireate_max = 'https://max.ru/channel_lireate';
chdir(${JSON.stringify(svc)});
$_SERVER['DOCUMENT_ROOT'] = ${JSON.stringify(svc)};
ob_start();
include ${JSON.stringify(path.join(svc, 'blocks/lireate-contact-form.inc.php'))};
$frag = ob_get_clean();
echo '<!DOCTYPE html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><style>body{font-family:system-ui,sans-serif;margin:24px;background:#f3f8ff} label.lx-consent{display:flex!important;gap:10px;margin:8px 0;font-size:13px}</style></head><body class="lireate-theme-light-v4 registraciya-tovarnogo-znaka-page">', $frag, '</body></html>';
`;
  const r = spawnSync('php', ['-r', php], { encoding: 'utf8' });
  if (r.status !== 0) {
    throw new Error(r.stderr || 'php fixture failed');
  }
  fs.writeFileSync(outFile, r.stdout);
  return outFile;
}

const browser = await chromium.launch({ headless: true });
const widths = [
  { w: 1440, tag: '1440' },
  { w: 390, tag: '390' },
];

if (phase === 'before') {
  for (const { w, tag } of widths) {
    const page = await browser.newPage({ viewport: { width: w, height: 900 } });
    await shot(
      page,
      `registraciya-${tag}-before.png`,
      `${base}/registraciya_tovarnogo_znaka/#contact`,
      '#lireate-lead-form, .lx-form-panel--primary'
    );
    await page.close();
  }
} else {
  const fixture = buildRegistraciyaFixtureHtml(path.join(outDir, 'registraciya-form-fixture.html'));
  const fileUrl = 'file://' + fixture;
  for (const { w, tag } of widths) {
    const page = await browser.newPage({ viewport: { width: w, height: 900 } });
    await shot(page, `registraciya-${tag}-after.png`, fileUrl, '#lireate-lead-form');
    await page.close();
  }
}

await browser.close();
console.log('capture_consent_forms_ui:', phase, outDir);
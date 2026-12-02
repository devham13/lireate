#!/usr/bin/env node
/**
 * Compose contact sheets from capture_footer_audit.mjs outputs.
 * Usage: node scripts/footer_audit_build_sheets.mjs <auditRoot>
 */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';

const root = process.argv[2];
if (!root) {
  console.error('Usage: node scripts/footer_audit_build_sheets.mjs <auditRoot>');
  process.exit(2);
}

const afterDir = path.join(root, 'after');
const beforeDir = path.join(root, 'before');

function listPng(dir, suffix) {
  if (!fs.existsSync(dir)) return [];
  return fs
    .readdirSync(dir)
    .filter((f) => f.endsWith(suffix))
    .sort();
}

async function renderSheet(html, outFile, vpW, vpH) {
  const browser = await chromium.launch();
  const page = await browser.newPage({ viewport: { width: vpW, height: vpH } });
  await page.setContent(html, { waitUntil: 'load' });
  await page.screenshot({ path: outFile, fullPage: true });
  await browser.close();
  console.log('wrote', outFile, fs.statSync(outFile).size);
}

function fileUri(p) {
  return 'file://' + p;
}

const footerAfter = listPng(afterDir, '-1920-after.png').filter(
  (f) => !f.includes('hero') && !f.startsWith('article-'),
);

const cols = 3;
const thumbW = 640;
const rows = Math.ceil(footerAfter.length / cols);
const footerHtml = `<!doctype html><html><head><meta charset=utf-8><style>
body{margin:0;background:#111;color:#eee;font:600 14px system-ui}
.grid{display:grid;grid-template-columns:repeat(${cols},${thumbW}px);gap:12px;padding:12px}
.cell img{display:block;width:100%;height:auto;border:1px solid #444}
.label{padding:6px 4px 10px}
</style></head><body><div class="grid">${footerAfter
  .map((f) => {
    const slug = f.replace(/-1920-after\.png$/, '');
    return `<div class="cell"><div class="label">${slug} · 1920 after</div><img src="${fileUri(path.join(afterDir, f))}" alt="${slug}"></div>`;
  })
  .join('')}</div></body></html>`;

await renderSheet(
  footerHtml,
  path.join(root, 'sheet-footer-1920.png'),
  cols * thumbW + 40,
  Math.min(16000, rows * 520 + 80),
);

const articles = ['article-1', 'article-2', 'article-3'];
const artHtml = `<!doctype html><html><head><meta charset=utf-8><style>
body{margin:0;background:#111;color:#eee;font:600 14px system-ui}
.row{display:flex;gap:12px;padding:12px;align-items:flex-start}
.row img{width:700px;height:auto;border:1px solid #444}
.label{width:120px;flex-shrink:0;padding-top:8px}
</style></head><body>
${articles
  .map(
    (a) => `<div class="row">
  <div class="label">${a}<br>1440</div>
  <img src="${fileUri(path.join(beforeDir, `${a}-hero-1440-before.png`))}" alt="before">
  <img src="${fileUri(path.join(afterDir, `${a}-hero-1440-after.png`))}" alt="after">
</div>`,
  )
  .join('')}
</body></html>`;

await renderSheet(artHtml, path.join(root, 'sheet-articles.png'), 1600, 4200);
/**
 * Pixel diff preview-home vs live-home (full page). Writes JSON report.
 */
import fs from 'node:fs';
import path from 'node:path';
import { PNG } from 'pngjs';
import pixelmatch from 'pixelmatch';

const OUT_DIR = path.resolve('reports/seo-20261209/screenshots');
const PREFIX = process.env.LIREATE_SCREENSHOT_PREFIX || '';
const REPORT_BASENAME = process.env.LIREATE_PIXEL_COMPARE_JSON || 'pixel-compare.json';
const pairs = [
  ['preview-home-desktop-1440.png', 'live-home-desktop-1440.png', 'home-desktop-1440'],
  ['preview-home-mobile-390.png', 'live-home-mobile-390.png', 'home-mobile-390'],
  [
    'preview-article-compensation-desktop-1440.png',
    'live-article-compensation-desktop-1440.png',
    'article-desktop-1440',
  ],
].map(([a, b, id]) => [`${PREFIX}${a}`, `${PREFIX}${b}`, id]);

function readPng(file) {
  return PNG.sync.read(fs.readFileSync(file));
}

async function main() {
  const results = [];
  for (const [a, b, id] of pairs) {
    const pa = path.join(OUT_DIR, a);
    const pb = path.join(OUT_DIR, b);
    if (!fs.existsSync(pa) || !fs.existsSync(pb)) {
      results.push({ id, error: 'missing file', pa, pb });
      continue;
    }
    const imgA = readPng(pa);
    const imgB = readPng(pb);
    const w = Math.max(imgA.width, imgB.width);
    const h = Math.max(imgA.height, imgB.height);
    const normA = new PNG({ width: w, height: h });
    const normB = new PNG({ width: w, height: h });
    PNG.bitblt(imgA, normA, 0, 0, imgA.width, imgA.height, 0, 0);
    PNG.bitblt(imgB, normB, 0, 0, imgB.width, imgB.height, 0, 0);
    const diff = new PNG({ width: w, height: h });
    const diffPx = pixelmatch(normA.data, normB.data, diff.data, w, h, {
      threshold: 0.1,
      includeAA: true,
    });
    const total = w * h;
    const diffName = `${PREFIX}diff-${id}.png`;
    const diffPath = path.join(OUT_DIR, diffName);
    fs.writeFileSync(diffPath, PNG.sync.write(diff));
    results.push({
      id: `${PREFIX}${id}`.replace(/\/$/, '') || id,
      width: w,
      height: h,
      previewHeight: imgA.height,
      liveHeight: imgB.height,
      diffPixels: diffPx,
      diffPercent: Number(((diffPx / total) * 100).toFixed(4)),
      diffImage: `reports/seo-20261209/screenshots/${diffName}`,
      pass: diffPx / total < 0.002,
    });
  }
  const report = {
    checkedAt: new Date().toISOString(),
    thresholdNote: 'pass if diff < 0.2% (invisible SEO-only drift)',
    pairs: results,
  };
  const reportPath = path.resolve('reports/seo-20261209/screenshots', REPORT_BASENAME);
  fs.writeFileSync(reportPath, JSON.stringify(report, null, 2));
  console.log(JSON.stringify(report, null, 2));
  const failed = results.filter((r) => !r.pass && !r.error);
  if (failed.length) process.exit(2);
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
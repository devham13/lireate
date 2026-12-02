#!/usr/bin/env node
/**
 * Live findtz URL ($LIREATE_PUBLIC_SITE_URL/findtz/) — before (prod) vs after (route-injected #213 CSS).
 * Outputs: artifacts/findtz-no-collapse-v2/ — 1440 & 390 viewports, hero crop, pixel diff.
 */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';
import { PNG } from 'pngjs';
import pixelmatch from 'pixelmatch';

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const outDir = process.argv[2] || '/opt/cursor/artifacts/findtz-no-collapse-v2';
// pragma: allowlist secret
if (!process.env.LIREATE_PUBLIC_SITE_URL) {
  console.error('Set LIREATE_PUBLIC_SITE_URL to the production site origin (no trailing slash).');
  process.exit(1);
}
const base = process.env.LIREATE_PUBLIC_SITE_URL.replace(/\/$/, '');
const findtzUrl = `${base}/findtz/`;

const cssFileName = 'findtz-sidebar-no-collapse-v1.css';
const patchUrl = `${base}/pages/services/proverka-tovarnogo-znaka/assets/${cssFileName}`;

const cssPath =
  process.env.FINDTZ_COLLAPSE_CSS ||
  path.join(repoRoot, 'pages/services/proverka-tovarnogo-znaka/assets', cssFileName);

let findtzCss = '';
try {
  findtzCss = fs.readFileSync(cssPath, 'utf8');
} catch {
  const { execSync } = await import('child_process');
  findtzCss = execSync(
    `git show cursor/findtz-no-collapse-728c:pages/services/proverka-tovarnogo-znaka/assets/${cssFileName}`,
    { cwd: repoRoot, encoding: 'utf8' }
  );
}

fs.mkdirSync(outDir, { recursive: true });
fs.writeFileSync(path.join(outDir, cssFileName), findtzCss, 'utf8');

const widths = [
  { w: 1440, h: 900, tag: '1440' },
  { w: 390, h: 844, tag: '390' },
];

function collapseState(display, rect) {
  const hidden =
    display === 'none' || display === 'hidden' || (rect && rect.width < 2 && rect.height < 2);
  return { hidden, display, rect };
}

async function setupPatchRoute(page) {
  await page.route(`**/${cssFileName}*`, (route) =>
    route.fulfill({
      status: 200,
      contentType: 'text/css; charset=utf-8',
      headers: { 'Cache-Control': 'no-store' },
      body: findtzCss,
    })
  );
  await page.addInitScript((href) => {
    const attach = () => {
      if (document.querySelector('link[data-findtz-collapse-patch="v2"]')) return;
      const link = document.createElement('link');
      link.rel = 'stylesheet';
      link.href = `${href}?v2-preview=${Date.now()}`;
      link.setAttribute('data-findtz-collapse-patch', 'v2');
      (document.head || document.documentElement).appendChild(link);
    };
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', attach);
    } else {
      attach();
    }
  }, patchUrl);
}

function diffHero(beforePath, afterPath, diffOut) {
  const a = PNG.sync.read(fs.readFileSync(beforePath));
  const b = PNG.sync.read(fs.readFileSync(afterPath));
  const w = Math.min(a.width, b.width);
  const h = Math.min(a.height, b.height);
  const da = new PNG({ width: w, height: h });
  const db = new PNG({ width: w, height: h });
  PNG.bitblt(a, da, 0, 0, w, h, 0, 0);
  PNG.bitblt(b, db, 0, 0, w, h, 0, 0);
  const diff = new PNG({ width: w, height: h });
  const mism = pixelmatch(da.data, db.data, diff.data, w, h, { threshold: 0.15 });
  const ratio = mism / (w * h);
  fs.writeFileSync(diffOut, PNG.sync.write(diff));
  return { mism, pixels: w * h, ratio };
}

const browser = await chromium.launch({ headless: true });
const heroDiffs = [];
const collapseRows = [];
const fails = [];

for (const { w, h, tag } of widths) {
  const heroBefore = path.join(outDir, `findtz-${tag}-before-hero.png`);
  const heroAfter = path.join(outDir, `findtz-${tag}-after-hero.png`);
  const diffOut = path.join(outDir, `findtz-${tag}-hero-diff.png`);

  for (const phase of ['before', 'after']) {
    const page = await browser.newPage({ viewport: { width: w, height: h } });
    if (phase === 'after') {
      await setupPatchRoute(page);
    }
    await page.goto(findtzUrl, { waitUntil: 'domcontentloaded', timeout: 120000 });
    await page.locator('section.lx-hero, .lx-hero').first().waitFor({ state: 'visible', timeout: 60000 });
    if (phase === 'after') {
      await page
        .locator('link[data-findtz-collapse-patch="v2"]')
        .waitFor({ state: 'attached', timeout: 30000 });
      await page.waitForFunction(
        () => {
          const el = document.getElementById('collapseSide');
          if (!el) return true;
          return getComputedStyle(el).display === 'none';
        },
        { timeout: 15000 }
      ).catch(() => {});
    }
    if (phase === 'before' && w >= 1151) {
      await page.locator('#collapseSide').waitFor({ state: 'visible', timeout: 20000 }).catch(() => {});
    }
    await page.waitForTimeout(1500);

    const collapse = await page.evaluate(() => {
      const el = document.getElementById('collapseSide');
      const st = el ? getComputedStyle(el) : null;
      const rect = el?.getBoundingClientRect();
      return {
        hasPatchLink: !!document.querySelector('link[data-findtz-collapse-patch="v2"]'),
        display: st?.display ?? null,
        rect: rect ? { w: rect.width, h: rect.height } : null,
      };
    });
    const st = collapseState(collapse.display, collapse.rect);
    collapseRows.push({ tag, phase, w, ...collapse, ...st });

    const hero = page.locator('section.lx-hero, .lx-hero').first();
    await hero.screenshot({ path: phase === 'before' ? heroBefore : heroAfter });

    await page.screenshot({
      path: path.join(outDir, `findtz-${tag}-${phase}.png`),
      fullPage: false,
    });

    if (phase === 'before' && w >= 1151 && st.hidden) {
      fails.push(`${tag} before: collapse should be visible (desktop)`);
    }
    if (phase === 'after') {
      if (w >= 1151 && !st.hidden) {
        fails.push(`${tag} after: collapse should be hidden (desktop)`);
      }
      if (!collapse.hasPatchLink) {
        fails.push(`${tag} after: patch stylesheet link missing`);
      }
    }

    await page.close();
  }

  const d = diffHero(heroBefore, heroAfter, diffOut);
  heroDiffs.push({ tag, diffFile: path.basename(diffOut), ...d });
  if (d.ratio > 0.02) {
    fails.push(`${tag} hero changed: ${(d.ratio * 100).toFixed(2)}% pixels differ`);
  }
}

await browser.close();

const report = {
  url: findtzUrl,
  patchUrl,
  cssBytes: Buffer.byteLength(findtzCss, 'utf8'),
  heroDiffs,
  collapse: collapseRows,
  fails,
};
fs.writeFileSync(path.join(outDir, 'report.json'), JSON.stringify(report, null, 2));
fs.writeFileSync(path.join(outDir, 'hero-diff-report.json'), JSON.stringify(heroDiffs, null, 2));

if (fails.length) {
  console.error('FAILURES:');
  for (const f of fails) console.error(' ', f);
  process.exitCode = 1;
}
console.log('OK', outDir);
console.log(JSON.stringify({ heroDiffs, collapse: collapseRows, fails }, null, 2));
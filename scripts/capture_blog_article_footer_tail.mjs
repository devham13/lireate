#!/usr/bin/env node
/**
 * Низ страницы статьи: полный скролл до конца, виден хвост под lx-site-footer.
 * before — live; after — output fixes (legacy footer strip + tail trim) на document.
 */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';
import { spawnSync } from 'child_process';

const REPO = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const HOST = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
const outDir = process.env.LIREATE_ARTIFACT_DIR || '/opt/cursor/artifacts';

const ARTICLES = [
  '/chuzhoy_tovarnyiy_znak_v_reklame_i_na_vyiveske_riski_spora/',
  '/kompensatsiya_za_narushenie_prav_chto_proverit_po_deystvuyushchey_redaktsii_zakona/',
];

const widths = [
  { tag: '1440', w: 1440, h: 900 },
  { tag: '390', w: 390, h: 844 },
];

function applyFixesViaPython(html) {
  const py = `import sys\nfrom lireate_seo_output_fixes_lib import apply_output_fixes\nsys.stdout.write(apply_output_fixes(sys.stdin.read()))`;
  const r = spawnSync('python3', ['-c', py], {
    input: html,
    cwd: path.join(REPO, 'scripts'),
    encoding: 'utf8',
    maxBuffer: 25 * 1024 * 1024,
  });
  if (r.status !== 0) throw new Error(r.stderr || 'python fix failed');
  return r.stdout;
}

async function shotDocumentEnd(page, file) {
  await page.locator('footer.lx-site-footer').first().waitFor({ state: 'visible', timeout: 120000 });
  await page.evaluate(() => window.scrollTo(0, document.documentElement.scrollHeight));
  await page.waitForTimeout(600);
  await page.screenshot({ path: file, fullPage: false });
}

async function capturePhase(browser, articlePath, slug, phase, fixedHtml) {
  for (const { tag, w, h } of widths) {
    const ctx = await browser.newContext({
      viewport: { width: w, height: h },
      ignoreHTTPSErrors: true,
    });
    if (phase === 'after' && fixedHtml) {
      await ctx.route(`**${articlePath}**`, (route) => {
        if (route.request().resourceType() === 'document') {
          return route.fulfill({
            status: 200,
            contentType: 'text/html; charset=utf-8',
            body: fixedHtml,
          });
        }
        return route.continue();
      });
    }
    const page = await ctx.newPage();
    await page.goto(`${HOST}${articlePath}`, { waitUntil: 'domcontentloaded', timeout: 120000 });
    const file = path.join(outDir, `blog-article-tail-${phase}-${slug}-${tag}.png`);
    await shotDocumentEnd(page, file);
    console.log('saved', file);
    await ctx.close();
  }
}

async function main() {
  if (!HOST) {
    console.error('Set LIREATE_PUBLIC_SITE_URL');
    process.exit(2);
  }
  fs.mkdirSync(outDir, { recursive: true });
  const browser = await chromium.launch();
  for (const articlePath of ARTICLES) {
    const slug = articlePath
      .replace(/^\//, '')
      .replace(/\/$/, '')
      .slice(0, 36);
    const raw = await fetch(`${HOST}${articlePath}`).then((r) => r.text());
    const fixed = applyFixesViaPython(raw);
    await capturePhase(browser, articlePath, slug, 'before', null);
    await capturePhase(browser, articlePath, slug, 'after', fixed);
  }
  await browser.close();
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
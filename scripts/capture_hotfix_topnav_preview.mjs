#!/usr/bin/env node
/** PR #313: prod vs fixed topnav — bg-unify + topnav-center CSS from branch (1440 + 390). */
import fs from 'fs';
import path from 'path';
import { chromium } from 'playwright';
import { PNG } from 'pngjs';

const REPO = path.resolve(path.dirname(new URL(import.meta.url).pathname), '..');
const HOST = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
if (!HOST) {
  console.error('LIREATE_PUBLIC_SITE_URL required');
  process.exit(2);
}
const OUT =
  process.env.LIREATE_OUT_DIR ||
  path.join(REPO, 'artifacts/hotfix-topnav-center/preview-v2');
const TOPNAV_CSS = fs.readFileSync(
  path.join(REPO, 'pages/services/_shared/lireate-svc-topnav-center.css'),
  'utf8',
);
const BG_UNIFY_CSS = fs.readFileSync(
  path.join(REPO, 'template/css/lireate-site-warm-v1-bg-unify.css'),
  'utf8',
);
const NO_CRUMB_CSS = fs.existsSync(
  path.join(REPO, 'template/css/lireate-no-visible-breadcrumbs-v1.css'),
)
  ? fs.readFileSync(path.join(REPO, 'template/css/lireate-no-visible-breadcrumbs-v1.css'), 'utf8')
  : '';
const REVEAL_FIX =
  'body.lireate-theme-light-v4 .l4-reveal{opacity:1!important;transform:none!important;transition:none!important}';

const PAGES = [
  ['reg-tz', '/registraciya_tovarnogo_znaka/', true],
  ['prodlenie', '/prodlenie_tovarnogo_znaka/', true],
  ['patent-poshliny-reg', '/patentnye-zadachi/poshliny-registraciya/', false],
  ['dogovory', '/dogovory/', true],
];
const VPs = [
  { name: '1440', width: 1440, height: 900 },
  { name: '390', width: 390, height: 844 },
];
const BAND = 480;

fs.mkdirSync(OUT, { recursive: true });

async function waitReady(page) {
  await page.waitForLoadState('networkidle', { timeout: 120000 }).catch(() => {});
  await page.evaluate(async () => {
    if (document.fonts?.ready) await document.fonts.ready;
  });
  await page.waitForTimeout(900);
}

function validatePng(filePath, minBytes) {
  const stat = fs.statSync(filePath);
  if (stat.size < minBytes) throw new Error(`small ${stat.size} < ${minBytes}`);
  const png = PNG.sync.read(fs.readFileSync(filePath));
  const step = Math.max(1, Math.floor((png.width * png.height) / 6000));
  const seen = new Set();
  for (let i = 0; i < png.width * png.height; i += step) {
    const idx = i * 4;
    seen.add(`${png.data[idx]},${png.data[idx + 1]},${png.data[idx + 2]}`);
    if (seen.size >= 20) return;
  }
  throw new Error(`flat image ${filePath}`);
}

async function assertNavVisible(page, expectPill) {
  const info = await page.evaluate(() => {
    const pill = document.querySelector('.lx-nav-shell header.lx-nav-pill, .lx-nav-pill');
    if (!pill) return { found: false };
    const cs = getComputedStyle(pill);
    const r = pill.getBoundingClientRect();
    return {
      found: true,
      display: cs.display,
      visibility: cs.visibility,
      opacity: cs.opacity,
      height: r.height,
      width: r.width,
      top: r.top,
    };
  });
  if (!expectPill) return;
  if (!info.found || info.display === 'none' || info.visibility === 'hidden' || info.height < 28) {
    throw new Error(`lx-nav-pill not visible: ${JSON.stringify(info)}`);
  }
}

async function applyFixedBranchStyles(page) {
  await page.evaluate(() => {
    document.body.classList.add('lireate-site-warm-v1', 'lireate-svc-topnav-center');
    document.querySelectorAll('nav[aria-label="Хлебные крошки"]').forEach((n) => n.remove());
    document.querySelectorAll('.lx-breadcrumbs').forEach((n) => {
      if (n.closest('.lx-nav-pill')) return;
      n.remove();
    });
  });
  const inject = [BG_UNIFY_CSS, TOPNAV_CSS, NO_CRUMB_CSS, REVEAL_FIX].filter(Boolean).join('\n');
  await page.addStyleTag({ content: inject });
  await page.evaluate(() => {
    document.querySelectorAll('link[href*="lireate-site-warm-v1-bg-unify"]').forEach((el) => el.remove());
  });
}

const browser = await chromium.launch({ headless: true });
for (const vp of VPs) {
  for (const [slug, pathname, expectPill] of PAGES) {
    for (const mode of ['prod', 'fixed']) {
      const page = await browser.newPage({ viewport: { width: vp.width, height: vp.height } });
      await page.goto(HOST + pathname, { waitUntil: 'domcontentloaded', timeout: 120000 });
      await waitReady(page);
      if (mode === 'fixed') {
        await applyFixedBranchStyles(page);
        await waitReady(page);
        await assertNavVisible(page, expectPill);
      }
      const minB = vp.width > 500 ? 12000 : 4000;
      const file = path.join(OUT, `${slug}-topnav-${mode}-${vp.name}.png`);
      await page.screenshot({
        path: file,
        clip: { x: 0, y: 0, width: vp.width, height: Math.min(BAND, vp.height) },
      });
      validatePng(file, minB * 0.35);
      console.log('ok', slug, mode, vp.name, file);
      await page.close();
    }
  }
}
await browser.close();
console.log('OUT', OUT);
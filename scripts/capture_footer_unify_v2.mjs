#!/usr/bin/env node
/**
 * Footer-unify QA: BEFORE с прода, AFTER — live-render before HTML + ветка CSS + lx-site-footer (как /team).
 *
 *   LIREATE_PUBLIC_SITE_URL=… LIREATE_PREVIEW_BASE=http://127.0.0.1:8787 \\
 *   node scripts/capture_footer_unify_v2.mjs <outDir> before|after|both
 */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const REPO = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const PROD = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
const LOCAL = (process.env.LIREATE_PREVIEW_BASE || 'http://127.0.0.1:8787').replace(/\/$/, '');
const outRoot = process.argv[2];
const phaseArg = process.argv[3] || 'both';

if (!outRoot) {
  console.error('Usage: node scripts/capture_footer_unify_v2.mjs <outRoot> [before|after|both]');
  process.exit(2);
}

const phases = phaseArg === 'both' ? ['before', 'after'] : [phaseArg];
const widths = [
  { w: 1920, h: 900 },
  { w: 1440, h: 900 },
  { w: 390, h: 844 },
];

const PAGES = [
  { slug: 'uslugi', prodPath: '/uslugi/', fixture: null, bodyClass: 'lireate-uslugi-body' },
  { slug: 'portfolio', prodPath: '/portfolio', fixture: 'portfolio', bodyClass: 'lireate-portfolio-body' },
  { slug: 'reviews', prodPath: '/reviews', fixture: 'reviews', bodyClass: 'lireate-reviews-body' },
  { slug: 'team', prodPath: '/team/', fixture: 'team', bodyClass: 'lireate-team-body' },
];

function extractTeamFooterHtml() {
  const html = fs.readFileSync(path.join(REPO, 'tests/fixtures/live-render/after/team.html'), 'utf8');
  const m = html.match(/<footer class="lx-site-footer"[\s\S]*?<\/footer>/);
  if (!m) throw new Error('lx-site-footer not found in after/team.html');
  return m[0].replace(/\[REDACTED\]/g, PROD);
}

const BRANCH_CSS = [
  'template/css/lireate-cms-pages-light-v4.css',
  'template/page/news/lireate-blog-footer.css',
  'template/page/news/lireate-blog-footer-light-v4.css',
  'template/css/lireate-portfolio-light-v4.css',
  'template/css/lireate-reviews-light-v4.css',
  'template/page/uslugi/lireate-uslugi.css',
];

function localCssRoutes(page) {
  for (const rel of BRANCH_CSS) {
    const abs = path.join(REPO, rel);
    if (!fs.existsSync(abs)) continue;
    const body = fs.readFileSync(abs, 'utf8');
    const pattern = `**/${path.basename(rel)}**`;
    page.route(pattern, async (route) => {
      const url = route.request().url();
      if (!url.includes(path.basename(rel))) {
        await route.continue();
        return;
      }
      await route.fulfill({ status: 200, contentType: 'text/css; charset=utf-8', body });
    });
  }
}

const BLOCK_HOSTS = new Set([
  'mc.yandex.ru',
  'mc.yandex.com',
  'www.google-analytics.com',
  'vk.com',
  'analytics.tiktok.com',
  'cdn.callbackkiller.com',
]);

async function prodRoute(route) {
  const host = new URL(route.request.url()).hostname;
  if (BLOCK_HOSTS.has(host)) return route.abort();
  return route.continue();
}

async function scrollToBottom(page) {
  await page.waitForSelector('#leftSideBar, .lx-public-cms-sidebar, #sidebar-wrapper', { timeout: 25000 }).catch(() => {});
  await page.evaluate(async () => {
    const delay = (ms) => new Promise((r) => setTimeout(r, ms));
    let last = 0;
    for (let i = 0; i < 30; i++) {
      window.scrollTo(0, document.documentElement.scrollHeight);
      await delay(200);
      const h = document.documentElement.scrollHeight;
      if (h === last) break;
      last = h;
    }
    window.scrollTo(0, Math.max(0, document.documentElement.scrollHeight - window.innerHeight));
  });
  await page.waitForTimeout(600);
}

async function shotViewport(page, file) {
  await scrollToBottom(page);
  await page.screenshot({ path: file, fullPage: false });
}

async function captureBefore(browser, { slug, prodPath }, vw, vh, outDir) {
  const ctx = await browser.newContext({ viewport: { width: vw, height: vh }, ignoreHTTPSErrors: true });
  const page = await ctx.newPage();
  page.on('route', prodRoute);
  const q = prodPath.indexOf('?') >= 0 ? '&' : '?';
  const finalUrl = `${PROD}${prodPath}${q}nc=${Date.now()}`;
  const res = await page.goto(finalUrl, { waitUntil: 'domcontentloaded', timeout: 120000 });
  if (!res || res.status() >= 400) throw new Error(`before ${slug}: HTTP ${res && res.status()}`);
  const file = path.join(outDir, `${slug}-footer-${vw}-before.png`);
  await shotViewport(page, file);
  console.log('wrote', file);
  await ctx.close();
}

async function applyFixtureAfter(page, fixture, bodyClass, footerHtml) {
  localCssRoutes(page);
  const url = `${LOCAL}/tests/fixtures/live-render/before/${fixture}.html`;
  await page.goto(url, { waitUntil: 'load', timeout: 120000 });
  await page.waitForTimeout(800);
  await page.evaluate(
    ({ footerHtml, bodyClass }) => {
      document.body.classList.add('lireate-theme-light-v4', 'lsv7-managed', 'lireate-footer-unify-v1', bodyClass);
      const pc = document.querySelector('.page_container');
      if (pc) {
        const tpl = document.createElement('template');
        tpl.innerHTML = footerHtml.trim();
        if (tpl.content.firstElementChild) pc.appendChild(tpl.content.firstElementChild);
      }
      document.querySelectorAll('body > .wrapper footer:not(.lx-site-footer), footer:not(.lx-site-footer)').forEach((el) => {
        if (!el.classList.contains('lx-site-footer')) el.setAttribute('data-lu-hidden', '1');
      });
    },
    { footerHtml, bodyClass }
  );
  const cms = path.join(REPO, 'template/css/lireate-cms-pages-light-v4.css');
  if (fs.existsSync(cms)) {
    await page.addStyleTag({ content: fs.readFileSync(cms, 'utf8') });
  }
}

async function captureAfter(browser, pageDef, vw, vh, outDir, footerHtml) {
  const { slug, prodPath, fixture, bodyClass } = pageDef;
  const ctx = await browser.newContext({ viewport: { width: vw, height: vh }, ignoreHTTPSErrors: true });
  const page = await ctx.newPage();

  if (slug === 'team') {
    page.on('route', prodRoute);
    const sep = prodPath.endsWith('/') ? '?' : '/?';
    await page.goto(`${PROD}${prodPath}${sep}nc=${Date.now()}`, { waitUntil: 'domcontentloaded', timeout: 120000 });
  } else if (slug === 'uslugi') {
    localCssRoutes(page);
    await page.goto(`${LOCAL}/template/page/uslugi/_preview/index.php`, { waitUntil: 'networkidle', timeout: 120000 });
    await page.evaluate(() => {
      document.body.classList.add('lsv7-managed', 'lireate-footer-unify-v1');
    });
  } else if (fixture) {
    await applyFixtureAfter(page, fixture, bodyClass, footerHtml);
  }

  const file = path.join(outDir, `${slug}-footer-${vw}-after.png`);
  await shotViewport(page, file);
  console.log('wrote', file);
  await ctx.close();
}

async function main() {
  if (phases.includes('before') && !PROD) {
    console.error('Set LIREATE_PUBLIC_SITE_URL for before/ shots');
    process.exit(2);
  }
  for (const p of phases) fs.mkdirSync(path.join(outRoot, p), { recursive: true });
  const footerHtml = extractTeamFooterHtml();
  const browser = await chromium.launch({ args: ['--no-sandbox'] });
  for (const phase of phases) {
    const outDir = path.join(outRoot, phase);
    for (const pageDef of PAGES) {
      for (const { w, h } of widths) {
        if (phase === 'before') {
          if (pageDef.slug === 'team') {
            await captureBefore(browser, pageDef, w, h, outDir);
          } else {
            await captureBefore(browser, pageDef, w, h, outDir);
          }
        } else {
          await captureAfter(browser, pageDef, w, h, outDir, footerHtml);
        }
      }
    }
  }
  await browser.close();
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
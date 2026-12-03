#!/usr/bin/env node
/**
 * Footer-unify QA v3: before — прод; after pf/rv — прод HTML + CSS/патч ветки (как post-deploy).
 *
 *   LIREATE_PUBLIC_SITE_URL=… LIREATE_PREVIEW_BASE=http://127.0.0.1:8787 \\
 *   node scripts/capture_footer_unify_v3.mjs <outDir> [before|after|both]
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
  console.error('Usage: node scripts/capture_footer_unify_v3.mjs <outDir> [before|after|both]');
  process.exit(2);
}

const phases = phaseArg === 'both' ? ['before', 'after'] : [phaseArg];
const widths = [
  { w: 1920, h: 900 },
  { w: 1440, h: 900 },
  { w: 390, h: 844 },
];

const PAGES = [
  { slug: 'uslugi', prodPath: '/uslugi/', bodyClass: 'lireate-uslugi-body' },
  { slug: 'portfolio', prodPath: '/portfolio', bodyClass: 'lireate-portfolio-body' },
  { slug: 'reviews', prodPath: '/reviews', bodyClass: 'lireate-reviews-body' },
  { slug: 'team', prodPath: '/team/', bodyClass: 'lireate-team-body' },
];

const BRANCH_CSS = [
  'template/css/lireate-cms-pages-light-v4.css',
  'template/page/news/lireate-blog-footer.css',
  'template/page/news/lireate-blog-footer-light-v4.css',
  'template/css/lireate-portfolio-light-v4.css',
  'template/css/lireate-reviews-light-v4.css',
  'template/page/uslugi/lireate-uslugi.css',
];

const BLOCK_HOSTS = new Set([
  'mc.yandex.ru',
  'mc.yandex.com',
  'www.google-analytics.com',
  'vk.com',
  'analytics.tiktok.com',
  'cdn.callbackkiller.com',
]);

function installBranchRoutes(ctx) {
  return ctx.route('**/*', async (route) => {
    const url = route.request().url();
    const host = new URL(url).hostname;
    if (BLOCK_HOSTS.has(host)) return route.abort();
    const hit = BRANCH_CSS.find((rel) => url.includes(path.basename(rel)));
    if (hit) {
      const abs = path.join(REPO, hit);
      if (fs.existsSync(abs)) {
        return route.fulfill({
          status: 200,
          contentType: 'text/css; charset=utf-8',
          body: fs.readFileSync(abs, 'utf8'),
        });
      }
    }
    return route.continue();
  });
}

async function injectBranchCss(page) {
  for (const rel of BRANCH_CSS) {
    const abs = path.join(REPO, rel);
    if (fs.existsSync(abs)) {
      await page.addStyleTag({ content: fs.readFileSync(abs, 'utf8') });
    }
  }
}

async function fetchTeamFooter(browser) {
  const ctx = await browser.newContext({ ignoreHTTPSErrors: true });
  await installBranchRoutes(ctx);
  const page = await ctx.newPage();
  await page.goto(`${PROD}/team/?nc=${Date.now()}`, { waitUntil: 'domcontentloaded', timeout: 120000 });
  await page.waitForSelector('footer.lx-site-footer', { timeout: 30000 });
  const footerHtml = await page.locator('footer.lx-site-footer').first().evaluate((el) => el.outerHTML);
  await ctx.close();
  return footerHtml;
}

async function saveProdHtml(page, snapDir, slug) {
  fs.mkdirSync(snapDir, { recursive: true });
  const html = await page.content();
  fs.writeFileSync(path.join(snapDir, `${slug}.html`), html, 'utf8');
}

async function applyBranchFooterPatch(page, bodyClass, footerHtml) {
  await page.evaluate(
    ({ footerHtml, bodyClass }) => {
      document.body.classList.add('lireate-theme-light-v4', 'lsv7-managed', 'lireate-footer-unify-v1', bodyClass);
      document.body.classList.remove('lireate-cms-page-dark');
      const pc = document.querySelector('.page_container');
      if (pc) {
        const oldLx = pc.querySelector('footer.lx-site-footer');
        if (oldLx) oldLx.remove();
        const tpl = document.createElement('template');
        tpl.innerHTML = footerHtml.trim();
        const node = tpl.content.firstElementChild;
        if (node) pc.appendChild(node);
      }
      document.querySelectorAll('footer:not(.lx-site-footer)').forEach((f) => {
        f.remove();
      });
    },
    { footerHtml, bodyClass }
  );
  await injectBranchCss(page);
  await page.waitForTimeout(500);
}

async function scrollToBottom(page) {
  await page.waitForSelector('#leftSideBar, .lx-public-cms-sidebar, #sidebar-wrapper', { timeout: 30000 }).catch(() => {});
  await page.evaluate(async () => {
    const delay = (ms) => new Promise((r) => setTimeout(r, ms));
    let last = 0;
    for (let i = 0; i < 35; i++) {
      window.scrollTo(0, document.documentElement.scrollHeight);
      await delay(180);
      const h = document.documentElement.scrollHeight;
      if (h === last) break;
      last = h;
    }
    window.scrollTo(0, Math.max(0, document.documentElement.scrollHeight - window.innerHeight));
  });
  await page.waitForTimeout(500);
}

async function shotViewport(page, file) {
  await scrollToBottom(page);
  await page.screenshot({ path: file, fullPage: false });
}

async function captureBefore(browser, pageDef, vw, vh, outDir) {
  const ctx = await browser.newContext({ viewport: { width: vw, height: vh }, ignoreHTTPSErrors: true });
  await installBranchRoutes(ctx);
  const page = await ctx.newPage();
  const q = pageDef.prodPath.includes('?') ? '&' : '?';
  const url = `${PROD}${pageDef.prodPath}${q}nc=${Date.now()}`;
  const res = await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 120000 });
  if (!res || res.status() >= 400) throw new Error(`before ${pageDef.slug}: HTTP ${res && res.status()}`);
  await page.waitForTimeout(1200);
  const file = path.join(outDir, `${pageDef.slug}-footer-${vw}-before.png`);
  await shotViewport(page, file);
  console.log('wrote', file);
  await ctx.close();
}

async function captureAfter(browser, pageDef, vw, vh, outDir, footerHtml, snapDir) {
  const ctx = await browser.newContext({ viewport: { width: vw, height: vh }, ignoreHTTPSErrors: true });
  await installBranchRoutes(ctx);
  const page = await ctx.newPage();
  const { slug, prodPath, bodyClass } = pageDef;

  if (slug === 'uslugi') {
    await page.goto(`${LOCAL}/template/page/uslugi/_preview/index.php`, { waitUntil: 'networkidle', timeout: 120000 });
    await page.evaluate(() => {
      document.body.classList.add('lsv7-managed', 'lireate-footer-unify-v1');
    });
    await injectBranchCss(page);
  } else if (slug === 'team') {
    const q = prodPath.includes('?') ? '&' : '?';
    await page.goto(`${PROD}${prodPath}${q}nc=${Date.now()}`, { waitUntil: 'domcontentloaded', timeout: 120000 });
    await page.waitForTimeout(1000);
  } else {
    const q = prodPath.includes('?') ? '&' : '?';
    const url = `${PROD}${prodPath}${q}nc=${Date.now()}`;
    await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 120000 });
    await page.waitForSelector('.page_container', { timeout: 60000 });
    if (vw === 1920 && vh === 900) await saveProdHtml(page, snapDir, slug);
    await applyBranchFooterPatch(page, bodyClass, footerHtml);
    const cta = await page.locator('text=Обсудим регистрацию').count();
    if (slug === 'portfolio' && cta < 1) {
      console.warn(`WARN: portfolio CTA not found on prod HTML`);
    }
  }

  const file = path.join(outDir, `${slug}-footer-${vw}-after.png`);
  await shotViewport(page, file);
  console.log('wrote', file);
  await ctx.close();
}

async function main() {
  if (!PROD) {
    console.error('Set LIREATE_PUBLIC_SITE_URL');
    process.exit(2);
  }
  for (const p of phases) fs.mkdirSync(path.join(outRoot, p), { recursive: true });
  const snapDir = path.join(outRoot, 'snapshots');
  const browser = await chromium.launch({ args: ['--no-sandbox'] });
  const footerHtml = await fetchTeamFooter(browser);

  for (const phase of phases) {
    const outDir = path.join(outRoot, phase);
    for (const pageDef of PAGES) {
      for (const { w, h } of widths) {
        if (phase === 'before') await captureBefore(browser, pageDef, w, h, outDir);
        else await captureAfter(browser, pageDef, w, h, outDir, footerHtml, snapDir);
      }
    }
  }
  await browser.close();
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
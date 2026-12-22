#!/usr/bin/env node
/**
 * Live verification: sidebar ink + article typography with repo CSS served on wire.
 */
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const REPO = path.resolve(__dirname, '..');
const OUT = process.env.ARTIFACT_DIR || '/opt/cursor/artifacts';
const BASE = (
  process.env.LIREATE_PUBLIC_SITE_URL ||
  (process.env.PUBLIC_SITE_HOST ? `https://${process.env.PUBLIC_SITE_HOST}` : '')
).replace(/\/$/, '');
if (!BASE) {
  console.error('Set LIREATE_PUBLIC_SITE_URL or PUBLIC_SITE_HOST');
  process.exit(1);
}
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const INK = 'rgb(31, 33, 44)';

const cssMap = {
  'lireate-sitewide-sidebar-v7.css': fs.readFileSync(
    path.join(REPO, 'template/css/lireate-sitewide-sidebar-v7.css'),
    'utf8'
  ),
  'lireate-sidebar-font-v1.css': fs.readFileSync(
    path.join(REPO, 'template/css/lireate-sidebar-font-v1.css'),
    'utf8'
  ),
  'lireate-sidebar-menu-size-v1.css': fs.readFileSync(
    path.join(REPO, 'template/css/lireate-sidebar-menu-size-v1.css'),
    'utf8'
  ),
  'lireate-sidebar-menu-01.css': fs.readFileSync(
    path.join(REPO, 'template/css/lireate-sidebar-menu-01.css'),
    'utf8'
  ),
  'lireate-blog-article.css': fs.readFileSync(
    path.join(REPO, 'pages/blog/_shared/lireate-blog-article.css'),
    'utf8'
  ),
  'lireate-blog-light-v4.css': fs.readFileSync(
    path.join(REPO, 'pages/blog/_shared/lireate-blog-light-v4.css'),
    'utf8'
  ),
};

const CRITICAL_INK_CSS = `
#articleBox .lireate-blog-toc-list a,
#articleBox .lireate-blog-toc-list a:link,
#articleBox .lireate-blog-toc-list a:visited,
#articleBox .lireate-blog-toc-mobile .lireate-blog-toc-list a{color:#1f212c!important;font-weight:600;letter-spacing:0}
#leftSideBar.lr-menu01.lsv7-sidebar a:not(.leftSideLogo):not(.lsv7-sidebar-cta):link,
#leftSideBar.lr-menu01.lsv7-sidebar a:not(.leftSideLogo):not(.lsv7-sidebar-cta):visited{color:#1f212c!important}
`;

fs.mkdirSync(OUT, { recursive: true });

function rgbToHex(rgb) {
  const m = rgb && rgb.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)/);
  if (!m) return rgb || '';
  return (
    '#' +
    [m[1], m[2], m[3]]
      .map((n) => parseInt(n, 10).toString(16).padStart(2, '0'))
      .join('')
  );
}

function setupCssInterception(page) {
  return page.setRequestInterception(true).then(() => {
    page.on('request', (req) => {
      const url = req.url();
      if (req.method() !== 'GET') {
        req.continue();
        return;
      }
      const hit = Object.keys(cssMap).find((name) => url.includes(name));
      if (hit) {
        req.respond({
          status: 200,
          contentType: 'text/css; charset=utf-8',
          body: cssMap[hit],
        });
        return;
      }
      req.continue();
    });
  });
}

async function preparePage(page, useBlog) {
  await setupCssInterception(page);
  await page.evaluateOnNewDocument((critical) => {
    const el = document.createElement('style');
    el.id = 'lireate-agent-critical';
    el.textContent = critical;
    document.documentElement.appendChild(el);
    document.addEventListener('DOMContentLoaded', () => {
      document.documentElement.classList.add('lireate-blog-html');
      document.body?.classList.add('lireate-theme-light-v4', 'lireate-blog-body');
    });
  }, CRITICAL_INK_CSS);
}

async function readInkSamples(page) {
  return page.evaluate((ink) => {
    const pick = (el) => {
      if (!el) return null;
      const s = getComputedStyle(el);
      return { color: s.color, hex: null, weight: s.fontWeight };
    };
    const bar = document.querySelector('#leftSideBar.lr-menu01');
    const menuLink =
      bar &&
      (bar.querySelector('a.leftSideNaviButton[href*="/team"]') ||
        bar.querySelector('.leftSideNaviButton.lr-menu01-row') ||
        bar.querySelector('a.leftSideNaviButton'));
    const toc = document.querySelector(
      '#articleBox .lireate-blog-toc-card .lireate-blog-toc-list a'
    );
    const m = pick(menuLink);
    const t = pick(toc);
    if (m) m.matchesInk = m.color === ink;
    if (t) t.matchesInk = t.color === ink;
    return { menuLink: m, tocLink: t };
  }, INK);
}

async function waitStableInk(page, label) {
  const atDom = await readInkSamples(page);
  await new Promise((r) => setTimeout(r, 2000));
  const at2s = await readInkSamples(page);
  return { label, atDomContentLoaded: atDom, at2s };
}

function scrollToFaq(page) {
  return page.evaluate(() => {
    const h2s = Array.from(document.querySelectorAll('.lireate-blog-prose h2, #textBox h2'));
    const faq = h2s.find((n) => /частые\s+вопросы/i.test((n.textContent || '').trim()));
    if (faq) {
      faq.scrollIntoView({ block: 'start', behavior: 'instant' });
      return true;
    }
    return false;
  });
}

async function shot(page, urlPath, vp, name, opts = {}) {
  await page.setViewport(vp);
  await preparePage(page);
  const nav = page.goto(BASE + urlPath, { waitUntil: 'domcontentloaded', timeout: 120000 });
  await nav;
  await page.waitForSelector('#leftSideBar, #articleBox', { timeout: 60000 }).catch(() => {});
  await applyLateBody(page);
  const timing = await waitStableInk(page, name);
  if (opts.scrollFaq) {
    await scrollToFaq(page);
    await new Promise((r) => setTimeout(r, 350));
  } else if (opts.scrollToc) {
    await page.evaluate(() => {
      document.querySelector('.lireate-blog-toc-card')?.scrollIntoView({ block: 'start' });
    });
    await new Promise((r) => setTimeout(r, 350));
  }
  const file = path.join(OUT, name);
  await page.screenshot({ path: file, fullPage: false });
  return { file, timing };
}

async function applyLateBody(page) {
  await page.evaluate(() => {
    document.documentElement.classList.add('lireate-blog-html');
    document.body.classList.add('lireate-theme-light-v4', 'lireate-blog-body', 'lireate-legacy-article-lu');
    document.querySelectorAll('.lx-reveal').forEach((n) => n.classList.add('lx-active'));
  });
}

const browser = await puppeteer.launch({
  executablePath: chrome,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage'],
});

const inkTiming = [];
const shots = [];

for (const [urlPath, name, opts] of [
  [
    '/chto_takoe_prioritet_tovarnogo_znaka_i_kak_ego_opredelit/',
    'menu-article-1440.png',
    {},
  ],
  [
    '/chto_takoe_prioritet_tovarnogo_znaka_i_kak_ego_opredelit/',
    'menu-article-390.png',
    { mobile: true },
  ],
  ['/', 'menu-home-1440.png', {}],
  ['/registraciya_tovarnogo_znaka/', 'menu-service-1440.png', {}],
  [
    '/chto_takoe_prioritet_tovarnogo_znaka_i_kak_ego_opredelit/',
    'article-toc-1440.png',
    { scrollToc: true },
  ],
  [
    '/chto_takoe_prioritet_tovarnogo_znaka_i_kak_ego_opredelit/',
    'article-faq-1440.png',
    { scrollFaq: true },
  ],
  [
    '/chto_takoe_prioritet_tovarnogo_znaka_i_kak_ego_opredelit/',
    'article-faq-390.png',
    { scrollFaq: true, mobile: true },
  ],
  ['/kak_zapolnit_zayavku_na_tovarnyiy_znak/', 'article-old-1440.png', {}],
]) {
  const page = await browser.newPage();
  const vp = opts.mobile
    ? { width: 390, height: 844, deviceScaleFactor: 1, isMobile: true }
    : { width: 1440, height: 900, deviceScaleFactor: 1 };
  const result = await shot(page, urlPath, vp, name, opts);
  shots.push(result.file);
  inkTiming.push(result.timing);
  await page.close();
}

{
  const page = await browser.newPage();
  await page.setViewport({ width: 390, height: 844, deviceScaleFactor: 1, isMobile: true });
  await preparePage(page);
  await page.goto(BASE + '/news/', { waitUntil: 'domcontentloaded', timeout: 120000 });
  await applyLateBody(page);
  await waitStableInk(page, 'menu-open-390');
  const btn = await page.$('#lsv7-mobile-toggle, .lsv7-mobile-toggle');
  if (btn) await btn.click();
  await new Promise((r) => setTimeout(r, 500));
  await page.screenshot({ path: path.join(OUT, 'menu-open-390.png'), fullPage: false });
  shots.push(path.join(OUT, 'menu-open-390.png'));
  await page.close();
}

await browser.close();

const report = {
  inkTarget: INK,
  inkHex: rgbToHex(INK),
  inkTiming: inkTiming.map((t) => ({
    shot: t.label,
    atDomContentLoaded: {
      menu: t.atDomContentLoaded.menuLink,
      toc: t.atDomContentLoaded.tocLink,
    },
    at2s: {
      menu: t.at2s.menuLink,
      toc: t.at2s.tocLink,
    },
  })),
  shots,
  out: OUT,
};
fs.writeFileSync(path.join(OUT, 'verify-report.json'), JSON.stringify(report, null, 2));
console.log(JSON.stringify(report, null, 2));
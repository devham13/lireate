#!/usr/bin/env node
/**
 * Footer sitewide audit (prod ?nc=) — 1440/1920/390 footer crop + blog article hero.
 * Usage:
 *   LIREATE_PUBLIC_SITE_URL=https://example node scripts/capture_footer_audit.mjs <outDir> before|after
 */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const REPO = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const liveBase = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
const outDir = process.argv[2];
const phase = process.argv[3] || 'before';
const nc = Date.now();
const widths = [1440, 1920, 390];

const cmsCssPath = path.join(REPO, 'template/css/lireate-cms-pages-light-v4.css');
const blogArticleCssPath = path.join(REPO, 'pages/blog/_shared/lireate-blog-article.css');
const cmsCssBody = fs.existsSync(cmsCssPath) ? fs.readFileSync(cmsCssPath, 'utf8') : null;
const blogArticleCssBody = fs.existsSync(blogArticleCssPath)
  ? fs.readFileSync(blogArticleCssPath, 'utf8')
  : null;

if (!outDir) {
  console.error('Usage: node scripts/capture_footer_audit.mjs <outDir> before|after');
  process.exit(2);
}
fs.mkdirSync(outDir, { recursive: true });

/** Left menu routes (hosting leftSideNav). */
const MENU_PAGES = [
  { slug: 'home', path: '/' },
  { slug: 'findtz', path: '/findtz' },
  { slug: 'reg-tz', path: '/registraciya_tovarnogo_znaka' },
  { slug: 'prodlenie-tz', path: '/prodlenie_tovarnogo_znaka/' },
  { slug: 'patent', path: '/patent' },
  { slug: 'uslugi', path: '/uslugi/' },
  { slug: 'portfolio', path: '/portfolio' },
  { slug: 'reviews', path: '/reviews' },
  { slug: 'news', path: '/news' },
  { slug: 'mktu', path: '/mktu' },
  { slug: 'patentnye-zadachi', path: '/patentnye-zadachi/' },
  { slug: 'o-kompanii', path: '/o_kompanii' },
  { slug: 'team', path: '/team' },
  { slug: 'partners', path: '/partners' },
  { slug: 'docs', path: '/docs' },
  { slug: 'contacts', path: '/contacts/' },
];

function metrics(page) {
  return page.evaluate(() => {
    const sb = document.querySelector('#leftSideBar');
    let sideR = 0;
    if (sb) {
      const s = sb.getBoundingClientRect();
      if (s.width > 40 && s.left >= -2) sideR = s.right;
    }
    const foot =
      document.querySelector('footer.lx-site-footer') ||
      document.querySelector('footer.lx-patent-footer-bar') ||
      document.querySelector('.container.content footer') ||
      document.querySelector('body > footer') ||
      document.querySelector('footer');
    const probe =
      document.querySelector('#lireate-home-light-v4 .hero .wrap') ||
      document.querySelector('.lh4-root .hero .wrap') ||
      document.querySelector('.lireate-blog-list-page .wrap') ||
      document.querySelector('.lireate-public-cms-content .wrap') ||
      document.querySelector('main .wrap') ||
      document.querySelector('.page_container .wrap') ||
      document.querySelector('.lireate-blog-main') ||
      document.querySelector('#lireate-home-light-v4');
    const fr = foot?.getBoundingClientRect();
    const pr = probe?.getBoundingClientRect();
    const inner = document.querySelector('footer.lx-site-footer .lx-site-footer-inner');
    const ir = inner?.getBoundingClientRect();
    const docEl = document.documentElement;
    const hScroll = docEl.scrollWidth > docEl.clientWidth + 2;
    return {
      vw: window.innerWidth,
      sideR: Math.round(sideR),
      footLeft: fr ? Math.round(fr.left) : null,
      footWidth: fr ? Math.round(fr.width) : null,
      innerLeft: ir ? Math.round(ir.left) : null,
      probeLeft: pr ? Math.round(pr.left) : null,
      edgeDelta: fr && pr ? Math.round(fr.left - pr.left) : null,
      hScroll,
      footClasses: foot ? foot.className : null,
    };
  });
}

async function interceptPatches(context) {
  if (phase !== 'after') return;
  await context.route('**/lireate-cms-pages-light-v4.css**', async (route) => {
    if (!cmsCssBody) {
      await route.continue();
      return;
    }
    await route.fulfill({
      status: 200,
      contentType: 'text/css; charset=utf-8',
      body: cmsCssBody,
    });
  });
  const contactsCssPath = path.join(REPO, 'pages/kontaktyi/_shared/lireate-contacts.css');
  const partnersCssPath = path.join(REPO, 'pages/partners/_shared/lireate-partners.css');
  if (fs.existsSync(contactsCssPath)) {
    const contactsCssBody = fs.readFileSync(contactsCssPath, 'utf8');
    await context.route('**/lireate-contacts.css**', async (route) => {
      await route.fulfill({ status: 200, contentType: 'text/css; charset=utf-8', body: contactsCssBody });
    });
  }
  if (fs.existsSync(partnersCssPath)) {
    const partnersCssBody = fs.readFileSync(partnersCssPath, 'utf8');
    await context.route('**/lireate-partners.css**', async (route) => {
      await route.fulfill({ status: 200, contentType: 'text/css; charset=utf-8', body: partnersCssBody });
    });
  }
  for (const rel of [
    'template/css/lireate-portfolio-light-v4.css',
    'template/css/lireate-reviews-light-v4.css',
  ]) {
    const fp = path.join(REPO, rel);
    if (!fs.existsSync(fp)) continue;
    const body = fs.readFileSync(fp, 'utf8');
    const name = path.basename(rel);
    await context.route(`**/${name}**`, async (route) => {
      await route.fulfill({ status: 200, contentType: 'text/css; charset=utf-8', body });
    });
  }
  await context.route('**/lireate-blog-article.css**', async (route) => {
    if (!blogArticleCssBody) {
      await route.continue();
      return;
    }
    await route.fulfill({
      status: 200,
      contentType: 'text/css; charset=utf-8',
      body: blogArticleCssBody,
    });
  });
}

const ARTICLE_FALLBACK = [
  '/otvet_na_pretenziyu_pravoobladatelya_tovarnogo_znaka_poryadok_srok_30_dney_i_obrazec',
  '/proverka_tovarnogo_znaka_pered_registraciey_chek_list_po_reestram_rospatenta',
  '/kak_zapolnit_zayavku_na_tovarnyiy_znak',
];

async function discoverArticles(page) {
  const hrefs = [];
  await page.goto(`${liveBase}/news?nc=${nc}`, { waitUntil: 'load', timeout: 120000 });
  await page.waitForTimeout(800);
  const fromList = await page.evaluate(() => {
    const out = [];
    document.querySelectorAll('a[href]').forEach((a) => {
      const h = a.getAttribute('href') || '';
      if (!h || h.includes('news') || h.startsWith('#') || h.includes('max.ru')) return;
      if (h.includes('category=') || h.includes('page=')) return;
      if (h.length < 12 || h.includes('template/')) return;
      const path = h.split('?')[0];
      if (path === '/' || path === '/news' || path === '/news/') return;
      if (!out.includes(path)) out.push(path);
    });
    return out.slice(0, 3);
  });
  for (const p of fromList.length ? fromList : ARTICLE_FALLBACK) {
    hrefs.push(p);
  }
  return hrefs.slice(0, 3).map((h, i) => ({
    slug: `article-${i + 1}`,
    path: h.startsWith('/') ? h : `/${h}`,
  }));
}

async function footerLocator(page) {
  for (const sel of [
    'footer.lx-site-footer',
    'footer.lx-patent-footer-bar',
    '.container.content footer',
    'body > footer',
    'footer',
  ]) {
    const loc = page.locator(sel).first();
    if ((await loc.count()) > 0) return loc;
  }
  return page.locator('footer').last();
}

async function shotFooter(page, slug, w) {
  const h = w === 390 ? 844 : 900;
  await page.setViewportSize({ width: w, height: h });
  const foot = await footerLocator(page);
  await foot.scrollIntoViewIfNeeded({ timeout: 60000 });
  await page.evaluate(() => {
    const f =
      document.querySelector('footer.lx-site-footer') ||
      document.querySelector('footer.lx-patent-footer-bar') ||
      document.querySelector('footer');
    if (f) f.scrollIntoView({ block: 'end', inline: 'nearest' });
  });
  await page.waitForTimeout(500);
  const m = await metrics(page);
  const file = path.join(outDir, `${slug}-${w}-${phase}.png`);
  await page.screenshot({ path: file, fullPage: false });
  const st = fs.existsSync(file) ? fs.statSync(file).size : 0;
  return { slug, width: w, file, bytes: st, viewport: 'full', ...m };
}

async function shotArticleHero(page, slug, w) {
  const h = w === 390 ? 844 : 900;
  await page.setViewportSize({ width: w, height: h });
  await page.goto(`${liveBase}${slug.path}${slug.path.includes('?') ? '&' : '?'}nc=${nc}`, {
    waitUntil: 'load',
    timeout: 120000,
  });
  await page.waitForTimeout(600);
  const file = path.join(outDir, `${slug.slug}-hero-${w}-${phase}.png`);
  await page.screenshot({ path: file, fullPage: false });
  const grid = await page.evaluate(() => {
    const g = document.querySelector('.lireate-blog-grid');
    const main = document.querySelector('.lireate-blog-main');
    const gr = g?.getBoundingClientRect();
    const mr = main?.getBoundingClientRect();
    return {
      grid: gr ? { left: Math.round(gr.left), width: Math.round(gr.width) } : null,
      mainW: mr ? Math.round(mr.width) : null,
      hScroll: document.documentElement.scrollWidth > window.innerWidth + 2,
    };
  });
  return {
    slug: slug.slug,
    width: w,
    file,
    mainW: grid.mainW,
    gridLeft: grid.grid?.left ?? null,
    gridWidth: grid.grid?.width ?? null,
    hScroll: grid.hScroll,
  };
}

const browser = await chromium.launch({ headless: true });
const context = await browser.newContext();
await interceptPatches(context);
const page = await context.newPage();

const articles = await discoverArticles(page);
const allRows = [];

function pageUrl(p) {
  if (p === '/') return `${liveBase}/?nc=${nc}`;
  const base = `${liveBase}${p}`;
  return base.includes('?') ? `${base}&nc=${nc}` : `${base}?nc=${nc}`;
}

for (const p of MENU_PAGES) {
  const cleanUrl = pageUrl(p.path);
  await page.goto(cleanUrl, { waitUntil: 'load', timeout: 120000 });
  for (const w of widths) {
    try {
      const row = await shotFooter(page, p.slug, w);
      row.url = cleanUrl;
      row.page = p.slug;
      allRows.push(row);
      console.log(JSON.stringify(row));
    } catch (e) {
      console.error('fail', p.slug, w, e.message);
    }
  }
}

for (const art of articles) {
  for (const w of widths) {
    try {
      const row = await shotArticleHero(page, art, w);
      allRows.push(row);
      console.log(JSON.stringify(row));
    } catch (e) {
      console.error('article fail', art.slug, w, e.message);
    }
  }
  try {
    await page.goto(`${liveBase}${art.path}${art.path.includes('?') ? '&' : '?'}nc=${nc}`, {
      waitUntil: 'load',
      timeout: 120000,
    });
    for (const w of [1920]) {
      try {
        const row = await shotFooter(page, art.slug, w);
        row.url = `${liveBase}${art.path}`;
        row.page = art.slug;
        allRows.push(row);
      } catch (e) {
        console.error('article footer skip', art.slug, e.message);
      }
    }
  } catch (e) {
    console.error('article page skip', art.slug, e.message);
  }
}

fs.writeFileSync(path.join(outDir, `metrics-${phase}.json`), JSON.stringify(allRows, null, 2));
await browser.close();
console.log('OK', outDir, 'articles', articles.length);
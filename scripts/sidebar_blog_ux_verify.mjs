#!/usr/bin/env node
/**
 * Live verification: sidebar ink + article typography with repo CSS injected.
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

const sidebarCss = [
  'template/css/lireate-sitewide-sidebar-v7.css',
  'template/css/lireate-sidebar-font-v1.css',
  'template/css/lireate-sidebar-menu-size-v1.css',
  'template/css/lireate-sidebar-menu-01.css',
]
  .map((p) => fs.readFileSync(path.join(REPO, p), 'utf8'))
  .join('\n');

const blogCss =
  fs.readFileSync(path.join(REPO, 'pages/blog/_shared/lireate-blog-article.css'), 'utf8') +
  '\n' +
  fs.readFileSync(path.join(REPO, 'pages/blog/_shared/lireate-blog-light-v4.css'), 'utf8');

fs.mkdirSync(OUT, { recursive: true });

const menuPages = [
  { path: '/', label: 'home' },
  { path: '/news/', label: 'news-list' },
  {
    path: '/chto_takoe_prioritet_tovarnogo_znaka_i_kak_ego_opredelit/',
    label: 'article-prioritet',
  },
  {
    path: '/proverka_tovarnogo_znaka_pered_registraciey_chek_list_po_reestram_rospatenta/',
    label: 'article-proverka',
  },
  { path: '/registraciya_tovarnogo_znaka/', label: 'service-tm' },
  { path: '/registraciya_programm_evm/', label: 'service-evm' },
  { path: '/team/', label: 'team' },
  { path: '/contacts/?view=contacts', label: 'contacts' },
  { path: '/reviews/', label: 'reviews' },
  { path: '/patentnye-zadachi/', label: 'patent' },
];

const typographyArticles = [
  '/chto_takoe_prioritet_tovarnogo_znaka_i_kak_ego_opredelit/',
  '/proverka_tovarnogo_znaka_pered_registraciey_chek_list_po_reestram_rospatenta/',
  '/kak_zapolnit_zayavku_na_tovarnyiy_znak/',
  '/otvet_na_pretenziyu_pravoobladatelya_tovarnogo_znaka_poryadok_srok_30_dney_i_obrazec/',
  '/kak_zaschitit_tovarnyiy_znak_i_reputaciyu_biznesa_v_seti/',
];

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

async function injectPatch(page, extraCss) {
  await page.evaluateOnNewDocument(() => {});
  page.__agentCss = extraCss;
}

async function applyPatch(page) {
  const css = page.__agentCss || '';
  await page.evaluate((cssText) => {
    document.body.classList.add('lireate-theme-light-v4');
    let el = document.getElementById('lireate-agent-patch');
    if (!el) {
      el = document.createElement('style');
      el.id = 'lireate-agent-patch';
      document.head.appendChild(el);
    }
    el.textContent = cssText;
    document.querySelectorAll('.lx-reveal').forEach((n) => n.classList.add('lx-active'));
  }, css);
}

async function menuColors(page) {
  return page.evaluate(() => {
    const bar = document.querySelector('#leftSideBar.lr-menu01');
    if (!bar) return { missing: true };
    const pick = (sel) => {
      const el = bar.querySelector(sel);
      if (!el) return null;
      const s = getComputedStyle(el);
      return {
        color: s.color,
        weight: s.fontWeight,
        family: s.fontFamily.split(',')[0].replace(/['"]/g, ''),
      };
    };
    return {
      missing: false,
      section: pick('.leftSideTitle'),
      topLink: pick('.leftSideNaviButton.lr-menu01-row'),
      subLink: pick('.leftSideNaviInSection'),
      social: pick('.lr-menu01-soc a'),
      phone: pick('.lr-menu01-phone-toggle'),
    };
  });
}

const browser = await puppeteer.launch({
  executablePath: chrome,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage'],
});

const menuReport = [];
for (const p of menuPages) {
  const page = await browser.newPage();
  await page.setViewport({ width: 1440, height: 900, deviceScaleFactor: 1 });
  await injectPatch(page, sidebarCss);
  await page.goto(BASE + p.path, { waitUntil: 'networkidle2', timeout: 120000 });
  await applyPatch(page);
  const data = await menuColors(page);
  const row = { page: p.label, url: p.path, ...data };
  if (!data.missing) {
    row.topHex = rgbToHex(data.topLink?.color);
    row.subHex = rgbToHex(data.subLink?.color);
    row.socHex = rgbToHex(data.social?.color);
  }
  menuReport.push(row);
  await page.close();
}

const typoReport = [];
for (const urlPath of typographyArticles) {
  const page = await browser.newPage();
  await page.setViewport({ width: 1440, height: 900, deviceScaleFactor: 1 });
  await injectPatch(page, blogCss);
  await page.goto(BASE + urlPath, { waitUntil: 'networkidle2', timeout: 120000 });
  await applyPatch(page);
  const sample = await page.evaluate(() => {
    const prose = document.querySelector('.lireate-blog-prose');
  const pick = (el) => {
    if (!el) return null;
    const s = getComputedStyle(el);
    return {
      size: s.fontSize,
      weight: s.fontWeight,
      family: s.fontFamily.split(',')[0].replace(/['"]/g, ''),
      spacing: s.letterSpacing,
      color: s.color,
    };
  };
    const h2 = prose && prose.querySelector('h2');
    let h3 = null;
    if (prose) {
      const faq = Array.from(prose.querySelectorAll('h2')).find((n) =>
        /част/i.test(n.textContent || '')
      );
      if (faq && faq.nextElementSibling && faq.nextElementSibling.tagName === 'H3') {
        h3 = faq.nextElementSibling;
      } else {
        h3 = prose.querySelector('h3');
      }
    }
    const p = prose && prose.querySelector('p');
    const a = prose && prose.querySelector('a');
    const toc = document.querySelector(
      '.lireate-blog-toc-card .lireate-blog-toc-list a, .lireate-blog-toc-list a'
    );
    return {
      h2: pick(h2),
      h3: pick(h3),
      p: pick(p),
      link: pick(a),
      toc: pick(toc),
    };
  });
  typoReport.push({ path: urlPath, ...sample });
  await page.close();
}

async function shot(urlPath, vp, name, css, scrollTo) {
  const page = await browser.newPage();
  await page.setViewport(vp);
  await injectPatch(page, css);
  await page.goto(BASE + urlPath, { waitUntil: 'networkidle2', timeout: 120000 });
  await applyPatch(page);
  if (scrollTo) {
    await page.evaluate((sel) => {
      const el = document.querySelector(sel);
      if (el) el.scrollIntoView({ block: 'start' });
    }, scrollTo);
    await new Promise((r) => setTimeout(r, 400));
  }
  const file = path.join(OUT, name);
  await page.screenshot({ path: file, fullPage: false });
  await page.close();
  return file;
}

const shots = [];
shots.push(
  await shot(
    '/chto_takoe_prioritet_tovarnogo_znaka_i_kak_ego_opredelit/',
    { width: 1440, height: 900, deviceScaleFactor: 1 },
    'menu-article-1440.png',
    sidebarCss + blogCss,
    null
  )
);
shots.push(
  await shot(
    '/chto_takoe_prioritet_tovarnogo_znaka_i_kak_ego_opredelit/',
    { width: 390, height: 844, deviceScaleFactor: 1, isMobile: true },
    'menu-article-390.png',
    sidebarCss + blogCss,
    null
  )
);
shots.push(
  await shot('/', { width: 1440, height: 900, deviceScaleFactor: 1 }, 'menu-home-1440.png', sidebarCss, null)
);
shots.push(
  await shot(
    '/registraciya_tovarnogo_znaka/',
    { width: 1440, height: 900, deviceScaleFactor: 1 },
    'menu-service-1440.png',
    sidebarCss,
    null
  )
);

{
  const page = await browser.newPage();
  await page.setViewport({ width: 390, height: 844, deviceScaleFactor: 1, isMobile: true });
  await injectPatch(page, sidebarCss);
  await page.goto(BASE + '/news/', { waitUntil: 'networkidle2', timeout: 120000 });
  const btn = await page.$('#lsv7-mobile-toggle, .lsv7-mobile-toggle');
  if (btn) await btn.click();
  await new Promise((r) => setTimeout(r, 500));
  await page.screenshot({ path: path.join(OUT, 'menu-open-390.png'), fullPage: false });
  await page.close();
}

shots.push(
  await shot(
    '/chto_takoe_prioritet_tovarnogo_znaka_i_kak_ego_opredelit/',
    { width: 1440, height: 900, deviceScaleFactor: 1 },
    'article-toc-1440.png',
    sidebarCss + blogCss,
    '.lireate-blog-toc-card'
  )
);
shots.push(
  await shot(
    '/chto_takoe_prioritet_tovarnogo_znaka_i_kak_ego_opredelit/',
    { width: 1440, height: 900, deviceScaleFactor: 1 },
    'article-faq-1440.png',
    sidebarCss + blogCss,
    'h2#chastye-voprosy, h2[id*="chasty"], .lireate-blog-prose h2'
  )
);
shots.push(
  await shot(
    '/chto_takoe_prioritet_tovarnogo_znaka_i_kak_ego_opredelit/',
    { width: 390, height: 844, deviceScaleFactor: 1, isMobile: true },
    'article-faq-390.png',
    sidebarCss + blogCss,
    'h2#chastye-voprosy, h2[id*="chasty"]'
  )
);
shots.push(
  await shot(
    '/kak_zapolnit_zayavku_na_tovarnyiy_znak/',
    { width: 1440, height: 900, deviceScaleFactor: 1 },
    'article-old-1440.png',
    sidebarCss + blogCss,
    null
  )
);

await browser.close();

const report = { menuReport, typoReport, shots, out: OUT };
fs.writeFileSync(path.join(OUT, 'verify-report.json'), JSON.stringify(report, null, 2));
console.log(JSON.stringify(report, null, 2));
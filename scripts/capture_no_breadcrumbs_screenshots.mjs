#!/usr/bin/env node
/**
 * Before/after top-of-page screenshots (prod HTML; after = branch CSS + strip crumb nav).
 * Output: artifacts/no-breadcrumbs/
 */
import fs from 'fs';
import path from 'path';
import { chromium } from 'playwright';

const REPO = path.resolve(path.dirname(new URL(import.meta.url).pathname), '..');
const HOST = (
  process.env.LIREATE_PUBLIC_SITE_URL || 'https://lireate.ru' // pragma: allowlist secret
).replace(/\/$/, '');
const OUT = path.join(REPO, 'artifacts/no-breadcrumbs');
const HIDE_CSS = fs.readFileSync(
  path.join(REPO, 'template/css/lireate-no-visible-breadcrumbs-v1.css'),
  'utf8',
);
const TOPNAV_CSS = fs.readFileSync(
  path.join(REPO, 'pages/services/_shared/lireate-svc-topnav-center.css'),
  'utf8',
);
const TOPNAV_VER = '20261224-topnav2';

/** slug → pathname with lx-nav-pill (centering screenshots). */
const TOPNAV_CENTER_SLUGS = new Set([
  'service-kitae',
  'service-reg',
  'zashchita-av',
  'patent-tool',
]);

const PAGES = [
  ['home', '/'],
  ['news-list', '/news/'],
  ['news-article', '/news/kak-zaregistrirovat-tovarnyj-znak/'],
  ['team', '/team/'],
  ['contacts', '/contacts/'],
  ['docs', '/docs/'],
  ['uslugi', '/uslugi/'],
  ['avtorskie-prava', '/avtorskie_prava/'],
  ['zashchita-av', '/zashchita_avtorskih_prav/'],
  ['patent-catalog', '/patentnye-zadachi/'],
  ['patent-tool', '/patentnye-zadachi/poshliny-registraciya/'],
  ['service-kitae', '/registraciya_tovarnogo_znaka_v_kitae/'],
  ['service-reg', '/registraciya_tovarnogo_znaka/'],
];

const VIEWPORTS = [
  { name: '1440', width: 1440, height: 900 },
  { name: '390', width: 390, height: 844 },
];

function stripCrumbNav(html) {
  return html
    .replace(/<nav\b[^>]*aria-label=["']Хлебные крошки["'][^>]*>[\s\S]*?<\/nav>\s*/gi, '')
    .replace(/<p\b[^>]*class=["'][^"']*sk-breadcrumb[^"']*["'][^>]*>[\s\S]*?<\/p>\s*/gi, '')
    .replace(/<div\b[^>]*class=["'][^"']*breadcrumb_wrap[^"']*["'][^>]*>[\s\S]*?<\/div>\s*/gi, '');
}

fs.mkdirSync(OUT, { recursive: true });

async function clipTopNav(page, filePath) {
  const box = await page.evaluate(() => {
    const el =
      document.querySelector('.lx-nav-shell') ||
      document.querySelector('header.lx-nav-pill');
    if (!el) return null;
    const r = el.getBoundingClientRect();
    const vw = window.innerWidth;
    return {
      x: Math.max(0, Math.floor(r.x)),
      y: Math.max(0, Math.floor(r.y)),
      width: Math.min(vw, Math.ceil(r.width)),
      height: Math.min(140, Math.ceil(r.height) + 12),
    };
  });
  if (box && box.width > 40 && box.height > 20) {
    await page.screenshot({ path: filePath, clip: box });
    return true;
  }
  const vw = page.viewportSize()?.width || 1440;
  await page.screenshot({ path: filePath, clip: { x: 0, y: 0, width: vw, height: 88 } });
  return false;
}

const browser = await chromium.launch({ headless: true });

for (const vp of VIEWPORTS) {
  const context = await browser.newContext({
    viewport: { width: vp.width, height: vp.height },
    locale: 'ru-RU',
  });
  for (const [slug, pathname] of PAGES) {
    const url = HOST + pathname;
    const beforePage = await context.newPage();
    try {
      await beforePage.goto(url, { waitUntil: 'networkidle', timeout: 120000 });
      await beforePage
        .waitForFunction(
          () => {
            const el =
              document.querySelector('.lx-nav-shell') ||
              document.querySelector('header.lx-nav-pill');
            if (!el) return true;
            return el.getBoundingClientRect().width > 40;
          },
          { timeout: 45000 },
        )
        .catch(() => {});
      await beforePage.waitForTimeout(500);
      await beforePage.screenshot({
        path: path.join(OUT, `${slug}-before-${vp.name}.png`),
        fullPage: false,
      });
      if (TOPNAV_CENTER_SLUGS.has(slug)) {
        await clipTopNav(
          beforePage,
          path.join(OUT, `${slug}-topnav-before-${vp.name}.png`),
        );
      }
    } catch (err) {
      console.warn('before fail', url, err.message);
    }
    await beforePage.close();

    const afterPage = await context.newPage();
    await afterPage.route('**/*', async (route) => {
      const req = route.request();
      if (req.resourceType() !== 'document') {
        await route.continue();
        return;
      }
      try {
        const resp = await route.fetch({ timeout: 90000 });
        let html = await resp.text();
        html = stripCrumbNav(html);
        let inject = `<style id="lireate-no-crumbs-preview">${HIDE_CSS}</style>`;
        if (TOPNAV_CENTER_SLUGS.has(slug)) {
          inject += `<style id="lireate-topnav-center-preview">${TOPNAV_CSS}</style>`;
          inject += `<meta name="lireate-topnav-center" content="${TOPNAV_VER}">`;
        }
        if (html.includes('</head>')) {
          html = html.replace('</head>', `${inject}</head>`);
        }
        await route.fulfill({
          status: resp.status(),
          contentType: 'text/html; charset=utf-8',
          body: html,
        });
      } catch {
        await route.continue();
      }
    });
    try {
      await afterPage.goto(url, { waitUntil: 'networkidle', timeout: 120000 });
      await afterPage
        .waitForFunction(
          () => {
            const el =
              document.querySelector('.lx-nav-shell') ||
              document.querySelector('header.lx-nav-pill');
            if (!el) return true;
            return el.getBoundingClientRect().width > 40;
          },
          { timeout: 45000 },
        )
        .catch(() => {});
      await afterPage.waitForTimeout(500);
      await afterPage.screenshot({
        path: path.join(OUT, `${slug}-after-${vp.name}.png`),
        fullPage: false,
      });
      if (TOPNAV_CENTER_SLUGS.has(slug)) {
        await clipTopNav(
          afterPage,
          path.join(OUT, `${slug}-topnav-after-${vp.name}.png`),
        );
      }
    } catch (err) {
      console.warn('after fail', url, err.message);
    }
    await afterPage.close();
  }
  await context.close();
}

await browser.close();
console.log('Saved screenshots to', OUT);
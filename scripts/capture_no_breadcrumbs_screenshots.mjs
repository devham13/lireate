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
      await beforePage.goto(url, { waitUntil: 'domcontentloaded', timeout: 90000 });
      await beforePage.waitForTimeout(800);
      await beforePage.screenshot({
        path: path.join(OUT, `${slug}-before-${vp.name}.png`),
        fullPage: false,
      });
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
        const inject = `<style id="lireate-no-crumbs-preview">${HIDE_CSS}</style>`;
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
      await afterPage.goto(url, { waitUntil: 'domcontentloaded', timeout: 90000 });
      await afterPage.waitForTimeout(800);
      await afterPage.screenshot({
        path: path.join(OUT, `${slug}-after-${vp.name}.png`),
        fullPage: false,
      });
    } catch (err) {
      console.warn('after fail', url, err.message);
    }
    await afterPage.close();
  }
  await context.close();
}

await browser.close();
console.log('Saved screenshots to', OUT);
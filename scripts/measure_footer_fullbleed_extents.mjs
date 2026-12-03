#!/usr/bin/env node
/**
 * Замер тёмной полосы подвала на строке H-30 + scrollWidth check.
 * LIREATE_PREVIEW_BASE=http://127.0.0.1:8787 node scripts/measure_footer_fullbleed_extents.mjs [out.json]
 */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { PNG } from 'pngjs';
import { fileURLToPath } from 'url';

const REPO = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const base = (process.env.LIREATE_PREVIEW_BASE || 'http://127.0.0.1:8787').replace(/\/$/, '');
const outJson = process.argv[2] || path.join(REPO, '../..', 'opt/cursor/artifacts/footer-fullbleed/metrics.json');

const pages = [
  { slug: 'uslugi', url: '/template/page/uslugi/_preview/index.php' },
  { slug: 'team', url: '/team' },
  { slug: 'contacts', url: '/contacts' },
  { slug: 'reviews', url: '/reviews' },
  { slug: 'portfolio', url: '/portfolio' },
  { slug: 'docs', url: '/docs' },
  { slug: 'partners', url: '/partners' },
  { slug: 'o_kompanii', url: '/o_kompanii' },
  { slug: 'blog-article', url: '/blog-article' },
  { slug: 'service-reg-tm', url: '/tm' },
];

const widths = [
  { w: 1920, h: 900, tol: 3 },
  { w: 1440, h: 900, tol: 3 },
  { w: 390, h: 844, tol: 3 },
];

function isDark(r, g, b) {
  return r <= 28 && g <= 28 && b <= 45 && r + g + b < 80;
}

function scanPngRow(pngPath, rowY) {
  const buf = fs.readFileSync(pngPath);
  const png = PNG.sync.read(buf);
  const y = Math.min(Math.max(0, rowY), png.height - 1);
  let minX = null;
  let maxX = null;
  for (let x = 0; x < png.width; x++) {
    const i = (png.width * y + x) << 2;
    if (isDark(png.data[i], png.data[i + 1], png.data[i + 2])) {
      if (minX === null) minX = x;
      maxX = x;
    }
  }
  return { minX, maxX, width: png.width, height: png.height };
}

async function scrollToFooter(page) {
  await page.waitForSelector('footer.lx-site-footer', { timeout: 90000 });
  await page.evaluate(async () => {
    const delay = (ms) => new Promise((r) => setTimeout(r, ms));
    const footer = document.querySelector('footer.lx-site-footer');
    if (!footer) {
      return;
    }
    let last = 0;
    for (let i = 0; i < 80; i++) {
      footer.scrollIntoView({ block: 'end', behavior: 'instant' });
      window.scrollTo(0, document.documentElement.scrollHeight);
      await delay(120);
      const h = document.documentElement.scrollHeight;
      if (h === last) {
        break;
      }
      last = h;
    }
    const maxY = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
    window.scrollTo(0, maxY);
    await delay(200);
    let rect = footer.getBoundingClientRect();
  for (let j = 0; j < 8; j++) {
      if (rect.bottom > window.innerHeight - 2) {
        window.scrollBy(0, rect.bottom - window.innerHeight + 2);
      } else if (rect.top < window.innerHeight - rect.height - 4) {
        window.scrollBy(0, rect.top - (window.innerHeight - rect.height - 2));
      }
      await delay(80);
      rect = footer.getBoundingClientRect();
    }
  });
  await page.waitForTimeout(500);
}

async function measureOne(page, slug, vw, vh, tol) {
  const layout = await page.evaluate(() => {
    const sb = document.getElementById('leftSideBar');
    const sbRight = sb ? sb.getBoundingClientRect().right : 0;
    const clientW = document.documentElement.clientWidth;
    const sw = document.documentElement.scrollWidth;
    const footer = document.querySelector('footer.lx-site-footer');
    const fr = footer ? footer.getBoundingClientRect() : null;
    return {
      sidebarRight: Math.round(sbRight),
      clientWidth: clientW,
      scrollWidth: sw,
      noHorizontalScroll: sw <= clientW + 1,
      footerLeft: fr ? Math.round(fr.left) : null,
      footerRight: fr ? Math.round(fr.right) : null,
    };
  });

  const expectLeft = vw >= 1151 ? Math.round(layout.sidebarRight) : 0;
  const expectRight = layout.clientWidth - 1;

  const shot = await page.screenshot({ fullPage: false, type: 'png' });
  const tmp = path.join('/tmp', `footer-measure-${slug}-${vw}.png`);
  fs.writeFileSync(tmp, shot);
  const rowY = vh - 30;
  const scan = scanPngRow(tmp, rowY);

  const darkMin = scan.minX;
  const darkMax = scan.maxX;
  const pass =
    scan.minX !== null &&
    Math.abs(darkMin - expectLeft) <= tol &&
    Math.abs(darkMax - expectRight) <= tol &&
    layout.noHorizontalScroll;

  return {
    slug,
    viewport: vw,
    expectLeft,
    expectRight,
    darkMin,
    darkMax,
    footerLeft: layout.footerLeft,
    footerRight: layout.footerRight,
    noHorizontalScroll: layout.noHorizontalScroll,
    scrollWidth: layout.scrollWidth,
    clientWidth: layout.clientWidth,
    pass,
    tol,
    shotTmp: tmp,
  };
}

function printTable(rows) {
  const hdr = 'slug\tvw\texpL\texpR\tdarkL\tdarkR\tfL\tfR\thScroll\tPASS';
  console.log(hdr);
  for (const r of rows) {
    console.log(
      [
        r.slug,
        r.viewport,
        r.expectLeft,
        r.expectRight,
        r.darkMin ?? '—',
        r.darkMax ?? '—',
        r.footerLeft ?? '—',
        r.footerRight ?? '—',
        r.noHorizontalScroll ? 'ok' : 'FAIL',
        r.pass ? 'OK' : 'FAIL',
      ].join('\t')
    );
  }
}

async function main() {
  const browser = await chromium.launch({ args: ['--no-sandbox'] });
  const all = [];
  for (const { slug, url } of pages) {
    for (const { w, h, tol } of widths) {
      const ctx = await browser.newContext({
        viewport: { width: w, height: h },
        ignoreHTTPSErrors: true,
      });
      const page = await ctx.newPage();
      const target = `${base}${url}`;
      const res = await page.goto(target, { waitUntil: 'domcontentloaded', timeout: 120000 });
      if (!res || res.status() >= 400) {
        throw new Error(`${target} HTTP ${res ? res.status() : 'fail'}`);
      }
      await page.waitForFunction(
        () =>
          (document.body.classList.contains('lsv7-managed') &&
            document.body.classList.contains('lireate-theme-light-v4')) ||
          document.getElementById('leftSideBar'),
        { timeout: 45000 }
      );
      await page.waitForTimeout(800);
      await page.addStyleTag({
        content:
          '.lx-mobile-bar{display:none!important} body.lireate-svc-body{padding-bottom:0!important} body.lireate-svc-body footer.lx-site-footer{padding-bottom:32px!important}',
      });
      await scrollToFooter(page);
      const row = await measureOne(page, slug, w, h, tol);
      all.push(row);
      await ctx.close();
    }
  }
  await browser.close();
  printTable(all);
  fs.mkdirSync(path.dirname(outJson), { recursive: true });
  fs.writeFileSync(outJson, JSON.stringify({ measuredAt: new Date().toISOString(), rows: all }, null, 2));
  console.log('wrote', outJson);
  const failed = all.filter((r) => !r.pass);
  if (failed.length) {
    console.error(`BLOCKER: ${failed.length} measurement(s) failed`);
    process.exit(1);
  }
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
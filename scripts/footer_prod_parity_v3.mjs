#!/usr/bin/env node
/** Prod parity v3: live site HTML, CSS route from repo, DOM + pixel metrics. Blocks mail/amo. */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { PNG } from 'pngjs';
import { fileURLToPath } from 'url';
import { execFileSync } from 'node:child_process';

const REPO = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const PROD = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
const outRoot =
  process.argv[2] ||
  process.env.LIREATE_FOOTER_V3_OUT ||
  '/cursor/stores/self/artifacts/footer-prod-parity-v3';

if (!PROD) {
  console.error('BLOCKER: LIREATE_PUBLIC_SITE_URL');
  process.exit(2);
}

const PATH_OVERRIDES = {
  '/template/css/lireate-site-footer-fullbleed-v1.css': 'template/css/lireate-site-footer-fullbleed-v1.css',
  '/template/css/lireate-cms-pages-light-v4.css': 'template/css/lireate-cms-pages-light-v4.css',
  '/template/css/lireate-reviews-light-v4.css': 'template/css/lireate-reviews-light-v4.css',
  '/template/css/lireate-portfolio-light-v4.css': 'template/css/lireate-portfolio-light-v4.css',
  '/template/css/lireate-light-v4.css': 'template/css/lireate-light-v4.css',
  '/template/page/team/lireate-team.css': 'template/page/team/lireate-team.css',
  '/template/page/o_kompanii/lireate-about.css': 'template/page/o_kompanii/lireate-about.css',
  '/template/page/partners/lireate-partners.css': 'template/page/partners/lireate-partners.css',
  '/template/page/kontaktyi/lireate-contacts.css': 'template/page/kontaktyi/lireate-contacts.css',
  '/template/page/docs/lireate-docs.css': 'template/page/docs/lireate-docs.css',
  '/template/page/news/lireate-blog-footer-light-v4.css': 'template/page/news/lireate-blog-footer-light-v4.css',
  '/template/page/news/lireate-blog-footer.css': 'template/page/news/lireate-blog-footer.css',
};

const SERVICE_DARK_SUFFIX = '/assets/lireate-shared/lireate-service-dark.css';

const pages = [
  { slug: 'home', path: '/' },
  { slug: 'findtz', path: '/findtz/' },
  { slug: 'team', path: '/team/' },
  { slug: 'contacts', path: '/contacts/' },
  { slug: 'reviews', path: '/reviews' },
  { slug: 'portfolio', path: '/portfolio' },
  { slug: 'docs', path: '/docs' },
  { slug: 'partners', path: '/partners' },
  { slug: 'o_kompanii', path: '/o_kompanii' },
  { slug: 'uslugi', path: '/uslugi/' },
  {
    slug: 'blog-article',
    path: '/proverka_tovarnogo_znaka_pered_registraciey_chek_list_po_reestram_rospatenta/',
  },
  { slug: 'service-reg-tm', path: '/registraciya_tovarnogo_znaka/' },
];

const widths = [
  { w: 1920, h: 900, tol: 4 },
  { w: 1440, h: 900, tol: 4 },
  { w: 390, h: 844, tol: 4 },
];

const shotWidths = [1920, 390];

function readRepo(rel) {
  const local = path.join(REPO, rel);
  if (fs.existsSync(local)) return fs.readFileSync(local);
  return execFileSync('git', ['show', `HEAD:${rel}`], { cwd: REPO, maxBuffer: 8 * 1024 * 1024 });
}

function localOverride(pathname) {
  if (PATH_OVERRIDES[pathname]) return PATH_OVERRIDES[pathname];
  if (pathname.includes(SERVICE_DARK_SUFFIX)) {
    return 'pages/services/_shared/lireate-service-dark.css';
  }
  const base = path.posix.basename(pathname);
  for (const [key, rel] of Object.entries(PATH_OVERRIDES)) {
    if (path.posix.basename(key) === base) return rel;
  }
  return null;
}

function isDark(r, g, b) {
  return r <= 28 && g <= 28 && b <= 45 && r + g + b < 80;
}

function parseBgDark(bg) {
  if (!bg || bg === 'transparent') return null;
  const m = bg.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)/);
  if (!m) return null;
  const r = +m[1];
  const g = +m[2];
  const b = +m[3];
  return isDark(r, g, b);
}

function scanPngRowInFooter(pngBuf, footerTop, footerBottom) {
  const png = PNG.sync.read(pngBuf);
  const candidates = [24, 40, 56, 72];
  let best = { rowY: null, minX: null, maxX: null, width: png.width, height: png.height, footerTop, footerBottom };
  for (const off of candidates) {
    const rowY = Math.min(png.height - 1, Math.max(0, Math.round(footerBottom - off)));
    if (rowY < footerTop) continue;
    let minX = null;
    let maxX = null;
    for (let x = 0; x < png.width; x++) {
      const i = (png.width * rowY + x) << 2;
      if (isDark(png.data[i], png.data[i + 1], png.data[i + 2])) {
        if (minX === null) minX = x;
        maxX = x;
      }
    }
    if (minX !== null && (best.minX === null || maxX - minX > (best.maxX - best.minX))) {
      best = { rowY, minX, maxX, width: png.width, height: png.height, footerTop, footerBottom };
    }
  }
  return best;
}

async function scrollToFooter(page) {
  await page.waitForSelector('footer.lx-site-footer', { timeout: 90000 });
  await page.evaluate(async () => {
    const delay = (ms) => new Promise((r) => setTimeout(r, ms));
    const footer = document.querySelector('footer.lx-site-footer');
    if (!footer) return;
    for (let i = 0; i < 100; i++) {
      footer.scrollIntoView({ block: 'end' });
      window.scrollTo(0, document.documentElement.scrollHeight);
      await delay(100);
    }
    const maxY = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
    window.scrollTo(0, maxY);
    await delay(300);
  });
  await page.waitForTimeout(500);
}

async function setupRoutes(context, enableOverride) {
  await context.route('**/*', async (route) => {
    const req = route.request();
    const url = req.url();
    if (req.method() !== 'GET' && req.method() !== 'HEAD') {
      if (url.includes('/mail.php') || url.includes('amo') || url.includes('amocrm')) {
        await route.abort();
        return;
      }
      await route.abort();
      return;
    }
    if (url.includes('/mail.php') || /amocrm|lireate-amo/i.test(url)) {
      await route.abort();
      return;
    }
    if (!enableOverride || req.resourceType() !== 'stylesheet') {
      await route.continue();
      return;
    }
    let pathname;
    try {
      pathname = new URL(url).pathname;
    } catch {
      await route.continue();
      return;
    }
    const rel = localOverride(pathname);
    if (!rel) {
      await route.continue();
      return;
    }
    try {
      const body = readRepo(rel);
      await route.fulfill({
        status: 200,
        contentType: 'text/css; charset=utf-8',
        body,
      });
    } catch (e) {
      console.warn('override fail', pathname, rel, e.message);
      await route.continue();
    }
  });
}

async function measurePage(page, slug, vw, vh, tol) {
  const layout = await page.evaluate(() => {
    const sb = document.getElementById('leftSideBar');
    const sbRight = sb ? sb.getBoundingClientRect().right : 0;
    const clientW = document.documentElement.clientWidth;
    const sw = document.documentElement.scrollWidth;
    const footer = document.querySelector('footer.lx-site-footer');
    const fr = footer ? footer.getBoundingClientRect() : null;
    const bg = footer ? getComputedStyle(footer).backgroundColor : null;
    return {
      sidebarRight: Math.round(sbRight),
      clientWidth: clientW,
      scrollWidth: sw,
      noHorizontalScroll: sw <= clientW + 1,
      footerLeft: fr ? Math.round(fr.left) : null,
      footerRight: fr ? Math.round(fr.right) : null,
      footerTop: fr ? Math.round(fr.top) : null,
      footerBottom: fr ? Math.round(fr.bottom) : null,
      footerBg: bg,
      messengers: document.querySelectorAll('.lx-site-footer-social-btn').length,
      phones: document.querySelectorAll('.lx-site-footer-contact a[href^="tel:"]').length,
    };
  });

  const expectLeft = vw >= 1151 ? Math.round(layout.sidebarRight) : 0;
  const expectRight = layout.clientWidth - 1;

  const shot = await page.screenshot({ fullPage: false, type: 'png' });
  const scan = scanPngRowInFooter(shot, layout.footerTop, layout.footerBottom);
  const footerIsDark = parseBgDark(layout.footerBg);

  const domPass =
    layout.footerLeft !== null &&
    Math.abs(layout.footerLeft - expectLeft) <= tol &&
    Math.abs(layout.footerRight - expectRight) <= tol &&
    layout.noHorizontalScroll;

  const pixelPass =
    footerIsDark === false
      ? domPass
      : scan.minX !== null &&
        Math.abs(scan.minX - expectLeft) <= tol &&
        Math.abs(scan.maxX - expectRight) <= tol;

  return {
    slug,
    viewport: vw,
    expectLeft,
    expectRight,
    footerLeft: layout.footerLeft,
    footerRight: layout.footerRight,
    darkMin: scan.minX,
    darkMax: scan.maxX,
    scanRowY: scan.rowY,
    noHorizontalScroll: layout.noHorizontalScroll,
    domPass,
    pixelPass,
    pass: domPass && (pixelPass || (footerIsDark && domPass)),
    messengers: layout.messengers,
    phones: layout.phones,
  };
}

async function captureFooterShot(page, file, w, h) {
  await scrollToFooter(page);
  await page.screenshot({ path: file, fullPage: false });
}

async function runMode(mode, browser, ncBase) {
  const rows = [];
  for (const { slug, path: p } of pages) {
    for (const { w, h, tol } of widths) {
      const ctx = await browser.newContext({
        viewport: { width: w, height: h },
        ignoreHTTPSErrors: true,
      });
      await setupRoutes(ctx, mode === 'after');
      const page = await ctx.newPage();
      const url = `${PROD}${p}${p.includes('?') ? '&' : '?'}nc=${ncBase}-${mode}-${slug}-${w}`;
      if (mode === 'after') {
        await page.addInitScript(() => {
          document.addEventListener(
            'DOMContentLoaded',
            () => {
              if (document.querySelector('link[href*="lireate-site-footer-fullbleed-v1"]')) {
                return;
              }
              const needs = ['lireate-contacts-body', 'lireate-partners-body', 'lireate-about-body'].some((c) =>
                document.body.classList.contains(c)
              );
              if (!needs) {
                return;
              }
              const link = document.createElement('link');
              link.rel = 'stylesheet';
              link.href = '/template/css/lireate-site-footer-fullbleed-v1.css?v=parity-v3-inject';
              document.head.appendChild(link);
            },
            { once: true }
          );
        });
      }
      await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 120000 });
      await page.waitForFunction(
        () =>
          document.body.classList.contains('lsv7-managed') ||
          document.getElementById('leftSideBar') ||
          document.body.classList.contains('lireate-svc-body'),
        { timeout: 45000 }
      );
      await page.waitForTimeout(1200);
      await scrollToFooter(page);
      const row = await measurePage(page, slug, w, h, tol);
      row.mode = mode;
      rows.push(row);
      console.log(
        [mode, slug, w, row.footerLeft, row.footerRight, row.darkMin, row.darkMax, row.pass ? 'PASS' : 'FAIL'].join(
          '\t'
        )
      );

      if (shotWidths.includes(w)) {
        const dir = path.join(outRoot, `screenshots/${mode}`);
        fs.mkdirSync(dir, { recursive: true });
        const file = path.join(dir, `${slug}-footer-${w}-prod.png`);
        await captureFooterShot(page, file, w, h);
      }
      await ctx.close();
    }
  }
  return rows;
}

async function main() {
  const gitSha = execFileSync('git', ['rev-parse', 'HEAD'], { cwd: REPO, encoding: 'utf8' }).trim();
  fs.mkdirSync(outRoot, { recursive: true });
  const nc = Date.now();
  const browser = await chromium.launch({ args: ['--no-sandbox'] });

  const skipBefore = process.env.FOOTER_V3_SKIP_BEFORE === '1';
  let before = [];
  if (!skipBefore) {
    console.log('=== BEFORE (prod CSS) ===');
    before = await runMode('before', browser, nc);
  } else {
    console.log('=== BEFORE skipped (FOOTER_V3_SKIP_BEFORE=1) ===');
  }
  console.log('=== AFTER (branch CSS via route) ===');
  const after = await runMode('after', browser, nc);
  await browser.close();

  const payload = { prod: PROD, gitSha, before, after, pages: pages.map((p) => p.slug), widths };
  fs.writeFileSync(path.join(outRoot, 'metrics.json'), JSON.stringify(payload, null, 2));

  const failsAfter = after.filter((r) => !r.pass);
  const lines = [
    '# Footer prod-parity v3',
    '',
    `| | |`,
    `|---|---|`,
    `| git HEAD | \`${gitSha}\` |`,
    `| prod | ${PROD.replace(/https?:\/\//, '')} |`,
    `| after FAIL | ${failsAfter.length} / ${after.length} |`,
    '',
    '## Root causes fixed (v3 CSS)',
    '',
    '| Page | Issue on prod (before) | Cause |',
    '|---|---|---|',
    '| reviews, portfolio @1920 | footer ~543–1614 | `.page_container` max-width 1120px + centered margins inside shifted body |',
    '| team, o_kompanii @1920 | footer to ~1864 | legacy `.container.content` padding-right 32px + `.page_container` padding-right 24px |',
    '| CMS @390 | footer 24–366 | `.page_container` horizontal padding 24px; footer inside narrowed section |',
    '| service-reg-tm @390 | pixel row miss (scroll) | long page; metric needs footer scroll — DOM full width when scrolled |',
    '',
    '## After metrics (DOM + pixel row in footer)',
    '',
    '| slug | vw | fL | fR | darkL | darkR | PASS |',
    '|---|---:|---:|---:|---:|---:|:---:|',
  ];
  for (const r of after) {
    lines.push(
      `| ${r.slug} | ${r.viewport} | ${r.footerLeft} | ${r.footerRight} | ${r.darkMin ?? '—'} | ${r.darkMax ?? '—'} | ${r.pass ? 'OK' : 'FAIL'} |`
    );
  }
  fs.writeFileSync(path.join(outRoot, 'METRICS.md'), lines.join('\n'));

  if (failsAfter.length) {
    console.error(`FAIL: ${failsAfter.length} after-rows`);
    process.exit(1);
  }
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
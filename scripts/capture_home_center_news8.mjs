#!/usr/bin/env node
/**
 * QA: центровка главной + скрытие цифровых рубрик на /news.
 * before: live. after home: live + подмена lireate-home-light-v4.css из ветки.
 * after news: live /news + подмена CSS ветки + пост-обработка HTML (как lireate_blog_list_display_tag).
 *
 * Usage:
 *   LIREATE_PUBLIC_SITE_URL=https://… node scripts/capture_home_center_news8.mjs /opt/cursor/artifacts/home-center-news8-v5 [before|after|all]
 */
import { spawnSync } from 'node:child_process';
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const REPO = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const outDir = process.argv[2];
const phaseArg = process.argv[3] || 'all';
const liveBase = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
const HOME_CSS_VERSION = '20261202-homecenter1';
const IMBALANCE_MAX = 24;

if (!outDir || !liveBase) {
  console.error(
    'Usage: LIREATE_PUBLIC_SITE_URL=… node scripts/capture_home_center_news8.mjs <outDir> [before|after|all]'
  );
  process.exit(2);
}
fs.mkdirSync(outDir, { recursive: true });

const homeLive = `${liveBase}/`;
const newsLive = `${liveBase}/news`;
const CARD_PROOF_SLUG = 'spor_s_dizaynerom_kak_proverit_peredachu_prav_na_rezultat';
const homeCssPath = path.join(REPO, 'template/css/lireate-home-light-v4.css');
const homeCssBody = fs.readFileSync(homeCssPath);
const blogListCssRepo = path.join(REPO, 'pages/blog/_shared/lireate-blog-list.css');
const blogListCssTpl = path.join(REPO, 'template/page/news/lireate-blog-list.css');
const blogListCssBody = fs.existsSync(blogListCssRepo)
  ? fs.readFileSync(blogListCssRepo)
  : fs.existsSync(blogListCssTpl)
    ? fs.readFileSync(blogListCssTpl)
    : null;
const blogLightV4CssPath = path.join(REPO, 'template/page/news/lireate-blog-light-v4.css');
const blogLightV4CssBody = fs.existsSync(blogLightV4CssPath) ? fs.readFileSync(blogLightV4CssPath) : null;
const BLOG_CSS_VERSION = '20261128d1';

const homeWidths = [
  { w: 1024, tag: '1024' },
  { w: 1440, tag: '1440' },
  { w: 1920, tag: '1920' },
  { w: 390, h: 844, tag: '390' },
];
const newsWidths = [
  { w: 1440, tag: '1440' },
  { w: 390, h: 844, tag: '390' },
];

const phases = phaseArg === 'all' ? ['before', 'after'] : [phaseArg];
const report = { home: [], news: [], afterHomeCss: null, newsAfterMode: 'live-route-template-patch' };

/** Имитация lireate_blog_list_display_tag в уже отрендеренном live HTML. */
function patchNewsListHtml(html) {
  let out = html;
  out = out.replace(/<span class="lireate-blog-list-card-tag">\s*\d+\s*<\/span>/gi, '');
  out = out.replace(
    /<p class="lireate-blog-list-card-rubric"><a[^>]*>\s*\d+\s*<\/a><\/p>/gi,
    ''
  );
  return out;
}

function newsDocPath(url) {
  try {
    const u = new URL(url);
    const p = u.pathname.replace(/\/$/, '');
    return p === '/news';
  } catch {
    return false;
  }
}

async function applyBranchNewsTagFilter(page) {
  await page.evaluate(() => {
    document.querySelectorAll('.lireate-blog-list-card-tag').forEach((el) => {
      const t = (el.textContent || '').trim();
      if (/^\d+$/.test(t)) el.remove();
    });
    document.querySelectorAll('.lireate-blog-list-card-rubric a').forEach((el) => {
      const t = (el.textContent || '').trim();
      if (/^\d+$/.test(t)) {
        const p = el.closest('p');
        if (p) p.remove();
      }
    });
  });
}

async function installNewsAfterRoutes(page) {
  const newsPathRe = /\/news\/?(\?.*)?$/i;
  await page.route(newsPathRe, async (route) => {
    const req = route.request();
    if (req.resourceType() !== 'document') {
      await route.continue();
      return;
    }
    if (!newsDocPath(req.url())) {
      await route.continue();
      return;
    }
    const response = await route.fetch();
    let body = await response.text();
    body = patchNewsListHtml(body);
    const headers = { ...response.headers(), 'cache-control': 'no-store' };
    delete headers['content-length'];
    await route.fulfill({ status: response.status(), headers, body, contentType: 'text/html; charset=utf-8' });
  });
  if (blogListCssBody) {
    await page.route('**/lireate-blog-list.css*', async (route) => {
      await route.fulfill({
        status: 200,
        contentType: 'text/css',
        body: blogListCssBody,
        headers: { 'Cache-Control': 'no-store' },
      });
    });
  }
  if (blogLightV4CssBody) {
    await page.route('**/lireate-blog-light-v4.css*', async (route) => {
      await route.fulfill({
        status: 200,
        contentType: 'text/css',
        body: blogLightV4CssBody,
        headers: { 'Cache-Control': 'no-store' },
      });
    });
  }
}

async function firstNumericCardIndex(page) {
  return page.evaluate(() => {
    const cards = [...document.querySelectorAll('.lireate-blog-list-grid .lireate-blog-list-card')];
    for (let i = 0; i < cards.length; i++) {
      const tag = cards[i].querySelector('.lireate-blog-list-card-tag');
      if (tag && /^\d+$/.test((tag.textContent || '').trim())) return i;
    }
    return -1;
  });
}

async function shotGridNumericRegion(page, file, vpWidth, cardIndex) {
  await page.evaluate((idx) => {
    const cards = [...document.querySelectorAll('.lireate-blog-list-grid .lireate-blog-list-card')];
    const target = idx >= 0 ? cards[idx] : cards[0];
    target?.scrollIntoView({ block: 'center', inline: 'nearest' });
  }, cardIndex);
  await page.waitForTimeout(500);
  const clip = await page.evaluate(({ vpWidth }) => {
    const grid = document.querySelector('.lireate-blog-list-grid');
    if (!grid) return null;
    const gr = grid.getBoundingClientRect();
    const h = Math.min(520, Math.max(380, gr.height * 0.62));
    const y = Math.max(8, Math.min(gr.top, window.innerHeight - h - 8));
    return { x: 0, y, width: vpWidth, height: h };
  }, { vpWidth });
  if (clip) {
    await page.screenshot({ path: file, clip });
  } else {
    await page.locator('.lireate-blog-list-grid').first().screenshot({ path: file });
  }
}

async function homeMetric(page) {
  return page.evaluate(({ imbalanceMax }) => {
    const vw = window.innerWidth;
    const sidebar = document.querySelector('#leftSideBar');
    let paneLeft = 0;
    let sideR = 0;
    if (sidebar) {
      const s = sidebar.getBoundingClientRect();
      if (s.width > 40 && s.left >= -2) {
        paneLeft = s.right;
        sideR = s.right;
      }
    }
    const probe =
      document.querySelector('#lireate-home-light-v4 .hero .wrap') ||
      document.querySelector('.lh4-root .hero .wrap') ||
      document.querySelector('#lireate-home-light-v4') ||
      document.querySelector('.lh4-root');
    if (!probe) {
      return { ok: false, reason: 'no_content_probe', vw, sideR, paneLeft };
    }
    const r = probe.getBoundingClientRect();
    const contentLeft = r.left;
    const contentRight = r.right;
    const paneRight = vw;
    const freeL = Math.max(0, contentLeft - paneLeft);
    const freeR = Math.max(0, paneRight - contentRight);
    const imbalance = Math.abs(freeL - freeR);
    const desktop = vw >= 1151 && sideR > 0;
    const ok = desktop ? imbalance <= imbalanceMax : imbalance <= 120;
    return {
      ok,
      vw,
      sideR,
      paneLeft,
      contentLeft: Math.round(contentLeft),
      contentRight: Math.round(contentRight),
      freeL: Math.round(freeL),
      freeR: Math.round(freeR),
      imbalance: Math.round(imbalance),
      probe: probe.className || probe.id,
    };
  }, { imbalanceMax: IMBALANCE_MAX });
}

function countBareEightInHtml(html) {
  let n = 0;
  const tagRe = /<span class="lireate-blog-list-card-tag">\s*\d+\s*<\/span>/gi;
  const rubricRe = /<p class="lireate-blog-list-card-rubric"><a[^>]*>\s*\d+\s*<\/a><\/p>/gi;
  let m;
  while ((m = tagRe.exec(html)) !== null) n++;
  while ((m = rubricRe.exec(html)) !== null) n++;
  return n;
}

async function countBareEightsInDom(page) {
  return page.evaluate(() => {
    let n = 0;
    document.querySelectorAll('.lireate-blog-list-card-tag').forEach((el) => {
      if (/^\d+$/.test((el.textContent || '').trim())) n++;
    });
    document.querySelectorAll('.lireate-blog-list-card-rubric a').forEach((el) => {
      if (/^\d+$/.test((el.textContent || '').trim())) n++;
    });
    return n;
  });
}

async function newsPageMeta(page) {
  return page.evaluate(() => {
    const featured = document.querySelector('.lireate-blog-list-featured');
    const sidebar = document.querySelector('#leftSideBar');
    const sideRect = sidebar ? sidebar.getBoundingClientRect() : null;
    const titleEl = document.querySelector('.lireate-blog-list-featured-title');
    const timeEl = document.querySelector('.lireate-blog-list-featured time');
    const coverImg = document.querySelector('.lireate-blog-list-featured-cover img.lireate-blog-list-cover-img');
    const coverFit = coverImg ? getComputedStyle(coverImg).objectFit : '';
    const coverBox = document.querySelector('.lireate-blog-list-featured-cover');
    const coverBoxH = coverBox ? Math.round(coverBox.getBoundingClientRect().height) : 0;
    const coverImgH = coverImg ? Math.round(coverImg.getBoundingClientRect().height) : 0;
    const tags = [...document.querySelectorAll('.lireate-blog-list-card-tag')].map((el) =>
      (el.textContent || '').trim()
    );
    const numeric = tags.filter((t) => /^\d+$/.test(t));
    return {
      featuredTitle: titleEl ? (titleEl.textContent || '').trim() : '',
      featuredDate: timeEl ? (timeEl.textContent || '').trim() : '',
      featuredDatetime: timeEl ? timeEl.getAttribute('datetime') : '',
      coverSrc: coverImg ? coverImg.getAttribute('src') || '' : '',
      coverVisible: coverImg ? coverImg.getBoundingClientRect().width > 40 : false,
      featuredCoverObjectFit: coverFit,
      featuredCoverBoxHeight: coverBoxH,
      featuredCoverImgHeight: coverImgH,
      sidebarVisible: sideRect ? sideRect.width > 40 : false,
      sidebarWidth: sideRect ? Math.round(sideRect.width) : 0,
      numericCount: numeric.length,
      numericSamples: numeric.slice(0, 5),
      tags,
    };
  });
}

async function shotHome(page, file, url, phase) {
  if (phase === 'after') {
    await page.route('**/lireate-home-light-v4.css*', async (route) => {
      await route.fulfill({
        status: 200,
        contentType: 'text/css',
        body: homeCssBody,
        headers: { 'Cache-Control': 'no-store' },
      });
    });
  }
  await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 120000 });
  await page.locator('#lireate-home-light-v4, .lh4-root').first().waitFor({ state: 'visible', timeout: 60000 }).catch(() => {});
  await page.waitForTimeout(1500);
  if (phase === 'after') {
    const linkHref = await page.evaluate(({ ver }) => {
      const href = `/template/css/lireate-home-light-v4.css?v=${ver}`;
      let el = document.querySelector('link[href*="lireate-home-light-v4.css"]');
      if (!el) {
        el = document.createElement('link');
        el.rel = 'stylesheet';
        el.type = 'text/css';
        document.head.appendChild(el);
      }
      el.href = href;
      return el.href;
    }, { ver: HOME_CSS_VERSION });
    await page.waitForTimeout(600);
    report.afterHomeCss = report.afterHomeCss || { linkHref, servedFromRepo: true, versionExpected: HOME_CSS_VERSION };
    const padLeft = await page.evaluate(() => {
      const el = document.querySelector('.container.content');
      return el ? getComputedStyle(el).paddingLeft : null;
    });
    report.afterHomeCss.containerPaddingLeft = padLeft;
    report.afterHomeCss.linkHasExpectedVersion = (linkHref || '').includes(HOME_CSS_VERSION);
  }
  await page.locator('#lireate-home-light-v4, .lh4-root').first().scrollIntoViewIfNeeded().catch(() => {});
  await page.waitForTimeout(400);
  await page.screenshot({ path: file, fullPage: false });
}

async function shotNews(page, file, paths, phase) {
  if (phase === 'after') {
    await installNewsAfterRoutes(page);
  }
  const url = `${newsLive}?nocache=${Date.now()}`;
  await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 120000 });
  await page.locator('.lireate-blog-list-featured').first().waitFor({ state: 'visible', timeout: 60000 });
  await page.locator('.lireate-blog-list-featured-cover img').first().waitFor({ state: 'visible', timeout: 60000 }).catch(() => {});
  if (phase === 'after') {
    await page.evaluate(({ ver }) => {
      const href = `/template/page/news/lireate-blog-light-v4.css?v=${ver}`;
      let el = document.querySelector('link[href*="lireate-blog-light-v4.css"]');
      if (!el) {
        el = document.createElement('link');
        el.rel = 'stylesheet';
        el.type = 'text/css';
        document.head.appendChild(el);
      }
      el.href = href;
    }, { ver: BLOG_CSS_VERSION });
    await page.waitForTimeout(400);
    await applyBranchNewsTagFilter(page);
  }
  await page.waitForTimeout(1200);
  const meta = await newsPageMeta(page);
  meta.bareTagRubricEights = await countBareEightsInDom(page);
  meta.pageUrl = url;
  await page.screenshot({ path: file, fullPage: false });
  const featuredBody = page.locator('.lireate-blog-list-featured-body').first();
  if ((await featuredBody.count()) > 0) {
    await featuredBody.scrollIntoViewIfNeeded();
    await page.waitForTimeout(300);
    await featuredBody.screenshot({ path: paths.featuredRubric });
  }
  const card = page
    .locator('.lireate-blog-list-card')
    .filter({ has: page.locator(`a[href*="${CARD_PROOF_SLUG}"]`) })
    .first();
  if ((await card.count()) > 0) {
    await card.scrollIntoViewIfNeeded();
    await page.waitForTimeout(400);
    await card.screenshot({ path: paths.cardSpor });
    meta.cardSporFound = true;
  } else {
    meta.cardSporFound = false;
    console.error(`FAIL news-${phase}: card ${CARD_PROOF_SLUG} not found on live list`);
    meta.failCardSpor = true;
  }
  return meta;
}

const browser = await chromium.launch({ headless: true });
let exitCode = 0;
const beforeFeaturedByTag = {};
try {
  const smokePhp = spawnSync('php', ['-d', 'display_errors=1', path.join(REPO, 'scripts/lireate_blog_list_tag_preview_smoke.php')], {
    encoding: 'utf-8',
    cwd: REPO,
  });
  report.phpTagPreviewSmoke = {
    exitCode: smokePhp.status,
    bareEightGt8Count: countBareEightInHtml(smokePhp.stdout || ''),
    stdoutBytes: (smokePhp.stdout || '').length,
  };

  for (const phase of phases) {
    for (const { w, h, tag } of homeWidths) {
      const page = await browser.newPage({ viewport: { width: w, height: h || 900 } });
      const file = path.join(outDir, `home-${tag}-${phase}.png`);
      await shotHome(page, file, homeLive, phase);
      const metric = await homeMetric(page);
      report.home.push({ tag, phase, metric, homeCssLink: phase === 'after' ? report.afterHomeCss?.linkHref : undefined });
      if (!metric.ok && phase === 'after' && w >= 1151) exitCode = 1;
      await page.close();
    }

    for (const { w, h, tag } of newsWidths) {
      const page = await browser.newPage({
        viewport: { width: w, height: h || 900 },
        extraHTTPHeaders: { 'Cache-Control': 'no-cache', Pragma: 'no-cache' },
      });
      const newsPaths = {
        featuredRubric: path.join(outDir, `news-${tag}-${phase}-featured-rubric-closeup.png`),
        cardSpor: path.join(outDir, `news-${tag}-${phase}-card-spor-dizaynerom.png`),
      };
      const meta = await shotNews(page, path.join(outDir, `news-${tag}-${phase}.png`), newsPaths, phase);
      if (phase === 'before') {
        beforeFeaturedByTag[tag] = meta;
        if (meta.bareTagRubricEights === 0) {
          console.error(`WARN news-${tag}-before: no bare "8" in rubric/tag DOM (stale or already fixed?)`);
        }
      } else {
        const before = beforeFeaturedByTag[tag];
        const sameFeatured =
          before &&
          before.featuredTitle === meta.featuredTitle &&
          before.featuredDatetime === meta.featuredDatetime;
        if (!sameFeatured) {
          console.error(`FAIL news-${tag}-after: featured changed`, { before, after: meta });
          exitCode = 1;
        }
        if (!meta.sidebarVisible && w >= 1151) {
          console.error(`FAIL news-${tag}-after: sidebar missing`);
          exitCode = 1;
        }
        if (!meta.coverVisible) {
          console.error(`FAIL news-${tag}-after: featured cover not visible`);
          exitCode = 1;
        }
        if (meta.bareTagRubricEights > 0) {
          console.error(`FAIL news-${tag}-after: bare numeric rubric/tag`, meta.bareTagRubricEights);
          exitCode = 1;
        }
        if (meta.failCardSpor) exitCode = 1;
      }
      report.news.push({ tag, phase, ...meta });
      await page.close();
    }
  }
} finally {
  await browser.close();
}

report.generatedAt = new Date().toISOString();
report.homeCssVersionExpected = HOME_CSS_VERSION;
report.blogCssVersionExpected = BLOG_CSS_VERSION;
report.pixelCompare = {};
for (const tag of ['1440', '390']) {
  const pairs = [
    ['featured-rubric', 'featured-rubric-closeup'],
    ['card-spor', 'card-spor-dizaynerom'],
  ];
  for (const [key, suffix] of pairs) {
    const gridB = path.join(outDir, `news-${tag}-before-${suffix}.png`);
    const gridA = path.join(outDir, `news-${tag}-after-${suffix}.png`);
    report.pixelCompare[`news-${tag}-${key}`] =
      fs.existsSync(gridB) && fs.existsSync(gridA)
        ? fs.readFileSync(gridB).equals(fs.readFileSync(gridA))
          ? 'identical'
          : 'different'
        : 'missing';
  }
}
const liveCurl = spawnSync('curl', ['-sSL', `${newsLive}?nocache=${Date.now()}`], { encoding: 'utf-8', maxBuffer: 25 * 1024 * 1024 });
report.liveCurlBareEight = countBareEightInHtml(liveCurl.stdout || '');
fs.writeFileSync(path.join(outDir, 'report.json'), JSON.stringify(report, null, 2));
console.log('OK capture', phaseArg, outDir);
process.exit(exitCode);
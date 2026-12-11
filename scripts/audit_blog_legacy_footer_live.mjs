#!/usr/bin/env node
/**
 * Audit live blog articles: lx-site-footer + legacy template/parts/footer strip.
 * node scripts/audit_blog_legacy_footer_live.mjs
 */
const HOST = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
const SITEMAP = `${HOST}/sitemap.xml`;

const STATIC_PREFIXES = [
  '/news',
  '/team',
  '/contacts',
  '/docs',
  '/portfolio',
  '/reviews',
  '/partners',
  '/mktu',
  '/patent',
  '/findtz',
  '/private_data',
  '/politika_konfidencialnosti',
  '/registraciya',
  '/prodlenie',
  '/uslugi',
  '/o_kompanii',
  '/video',
];

function isProbablyArticlePath(pathname) {
  const p = pathname.replace(/\/$/, '') || '/';
  if (p === '/' || p === '/news') return false;
  for (const pref of STATIC_PREFIXES) {
    if (p === pref || p.startsWith(pref + '/')) return false;
  }
  if (/^\/news\/page\/\d+/.test(p)) return false;
  return /^\/[a-z0-9_]+/.test(p);
}

async function fetchText(url) {
  const r = await fetch(url, { redirect: 'follow' });
  return { status: r.status, text: await r.text(), finalUrl: r.url };
}

async function collectArticleUrls() {
  const { text } = await fetchText(SITEMAP);
  const locs = [...text.matchAll(/<loc>([^<]+)<\/loc>/gi)].map((m) => m[1].trim());
  const fromSitemap = new Set();
  for (const u of locs) {
    try {
      const path = new URL(u).pathname;
      if (isProbablyArticlePath(path)) fromSitemap.add(u.replace(/\/$/, '') + '/');
    } catch {
      /* ignore */
    }
  }
  const fromNews = new Set();
  for (let page = 1; page <= 40; page++) {
    const url = page === 1 ? `${HOST}/news` : `${HOST}/news/page/${page}/`;
    const { status, text: html } = await fetchText(url);
    if (status !== 200 || !html.includes('lireate-blog')) break;
    for (const m of html.matchAll(/href="(\/[^"#?]+)"/gi)) {
      const path = m[1];
      if (isProbablyArticlePath(path)) fromNews.add(HOST + path.replace(/\/$/, '') + '/');
    }
    if (!html.includes('/news/page/')) break;
  }
  return { fromSitemap: [...fromSitemap], fromNews: [...fromNews], all: [...new Set([...fromSitemap, ...fromNews])] };
}

function analyzeHtml(html) {
  const bodyMatch = html.match(/<body[^>]*class="([^"]*)"/i);
  const bodyClass = bodyMatch ? bodyMatch[1] : '';
  const hasLx = html.includes('lx-site-footer');
  const footers = [...html.matchAll(/<footer[\s\S]*?<\/footer>/gi)].map((m) => m[0]);
  const hasLegacy =
    footers.some(
      (f) =>
        !/lx-site-footer/i.test(f) &&
        f.includes('topLine') &&
        f.includes('paddingSection') &&
        (f.includes('private_data') || f.includes('politika_konfidencialnosti')),
    );
  const articleMarkers =
    bodyClass.includes('lireate-legacy-article-lu') ||
    bodyClass.includes('lireate-blog') ||
    html.includes('id="articleBox"');
  return { bodyClass, hasLx, hasLegacy, footerCount: footers.length, articleMarkers };
}

async function main() {
  if (!HOST) {
    console.error('Set LIREATE_PUBLIC_SITE_URL');
    process.exit(2);
  }
  const urls = await collectArticleUrls();
  console.log(
    JSON.stringify(
      { host: HOST, sitemapArticles: urls.fromSitemap.length, newsDiscovered: urls.fromNews.length, total: urls.all.length },
      null,
      2,
    ),
  );
  const problematic = [];
  const notArticle = [];
  let checked = 0;
  const concurrency = 8;
  const queue = [...urls.all];
  async function worker() {
    while (queue.length) {
      const url = queue.shift();
      try {
        const { status, text } = await fetchText(url);
        if (status !== 200) continue;
        const a = analyzeHtml(text);
        checked++;
        if (!a.articleMarkers) {
          notArticle.push({ url, ...a });
          continue;
        }
        if (a.hasLegacy || (a.hasLx && a.footerCount > 1)) {
          problematic.push({ url, ...a });
        }
      } catch (e) {
        problematic.push({ url, error: String(e) });
      }
    }
  }
  await Promise.all(Array.from({ length: concurrency }, () => worker()));
  const summary = {
    checked,
    problematicCount: problematic.length,
    notArticleCount: notArticle.length,
    templates: {},
  };
  for (const row of problematic) {
    const key = row.bodyClass || 'unknown';
    summary.templates[key] = (summary.templates[key] || 0) + 1;
  }
  console.log(JSON.stringify(summary, null, 2));
  console.log('--- sample problematic (max 15) ---');
  console.log(JSON.stringify(problematic.slice(0, 15), null, 2));
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
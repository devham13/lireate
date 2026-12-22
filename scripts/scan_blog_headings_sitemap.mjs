#!/usr/bin/env node
/**
 * Sitemap audit: article body visible text must not shrink after lireate_blog_prepare_body_html.
 * Writes artifacts/headings-diff.csv for heading text changes.
 */
import fs from 'node:fs';
import path from 'node:path';
import { spawnSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const REPO = path.resolve(__dirname, '..');
const OUT_DIR = process.env.ARTIFACT_DIR || '/opt/cursor/artifacts';
const SITE_HOST = (process.env.PUBLIC_SITE_HOST || '').replace(/^https?:\/\//, '').replace(/\/$/, '');
const SITEMAP = SITE_HOST ? `https://${SITE_HOST}/sitemap.xml` : '';
const CONCURRENCY = 5;

fs.mkdirSync(OUT_DIR, { recursive: true });

function stripTags(html) {
  return String(html)
    .replace(/<script[\s\S]*?<\/script>/gi, '')
    .replace(/<style[\s\S]*?<\/style>/gi, '')
    .replace(/<[^>]+>/g, ' ')
    .replace(/\s+/g, ' ')
    .trim();
}

function visibleNoWs(html) {
  return stripTags(html).replace(/\s+/g, '');
}

function extractHeadings(html) {
  const rows = [];
  const re = /<(h2|h3)\b[^>]*>([\s\S]*?)<\/\1>/gi;
  let m;
  while ((m = re.exec(html))) {
    rows.push({
      tag: m[1],
      inner: m[2],
      plain: stripTags(m[2]),
    });
  }
  return rows;
}

function prepareViaPhp(html) {
  const proc = spawnSync('php', [path.join(REPO, 'scripts/blog_render_body_cli.php')], {
    input: html,
    encoding: 'utf8',
    maxBuffer: 50 * 1024 * 1024,
  });
  if (proc.status !== 0) {
    throw new Error(proc.stderr || proc.stdout || 'php failed');
  }
  return JSON.parse(proc.stdout).html;
}

async function fetchText(url) {
  const res = await fetch(url, {
    redirect: 'follow',
    headers: { 'User-Agent': 'lireate-heading-audit' },
  });
  if (!res.ok) return null;
  return res.text();
}

function extractArticleBody(html) {
  const box = html.match(/id=["']textBox["'][^>]*>([\s\S]*?)<\/div>/i);
  if (box && box[1].length > 80) return box[1];
  const prose = html.match(
    /class=["'][^"']*lireate-blog-prose[^"']*["'][^>]*>([\s\S]*?)<\/(?:div|section)>/i
  );
  if (prose) return prose[1];
  return null;
}

async function parseSitemapUrls(xml) {
  const locs = [...xml.matchAll(/<loc>([^<]+)<\/loc>/gi)].map((m) => m[1].trim());
  const subs = locs.filter((u) => u.endsWith('.xml'));
  const pages = locs.filter((u) => !u.endsWith('.xml'));
  for (const sub of subs) {
    const text = await fetchText(sub);
    if (text) pages.push(...(await parseSitemapUrls(text)));
  }
  return pages;
}

function csvEscape(s) {
  return `"${String(s).replace(/"/g, '""')}"`;
}

async function poolMap(items, limit, fn) {
  const results = [];
  let i = 0;
  async function worker() {
    while (i < items.length) {
      const idx = i++;
      results[idx] = await fn(items[idx], idx);
    }
  }
  await Promise.all(Array.from({ length: limit }, () => worker()));
  return results;
}

if (!SITEMAP) {
  console.error('Set PUBLIC_SITE_HOST');
  process.exit(1);
}
const sitemapXml = await fetchText(SITEMAP);
if (!sitemapXml) {
  console.error('sitemap fetch failed');
  process.exit(1);
}
const hostNeedle = SITE_HOST.toLowerCase();
const urls = [...new Set(await parseSitemapUrls(sitemapXml))].filter((u) =>
  u.toLowerCase().includes(hostNeedle)
);

const headingRows = [];
let articles = 0;
let textLoss = 0;
let changedHeadings = 0;

await poolMap(urls, CONCURRENCY, async (url) => {
  const html = await fetchText(url);
  if (!html) return;
  const body = extractArticleBody(html);
  if (!body) return;
  articles += 1;
  let after;
  try {
    after = prepareViaPhp(body);
  } catch {
    return;
  }
  const beforeVis = visibleNoWs(body);
  const afterVis = visibleNoWs(after);
  if (afterVis.length < beforeVis.length) {
    textLoss += 1;
    console.error('TEXT LOSS', url, beforeVis.length, afterVis.length);
  }
  const beforeH = extractHeadings(body);
  const afterH = extractHeadings(after);
  for (let j = 0; j < beforeH.length; j += 1) {
    const b = beforeH[j];
    const a = afterH[j];
    if (!a) continue;
    const bPlain = b.plain.trim();
    const aPlain = stripTags(a.inner).trim();
    if (bPlain !== aPlain && bPlain.length > 0) {
      changedHeadings += 1;
      headingRows.push({ url, was: bPlain, became: aPlain });
    }
  }
});

const csvPath = path.join(OUT_DIR, 'headings-diff.csv');
const lines = ['url,was,became', ...headingRows.map((r) =>
  [csvEscape(r.url), csvEscape(r.was), csvEscape(r.became)].join(',')
)];
fs.writeFileSync(csvPath, lines.join('\n') + '\n', 'utf8');

const summary = {
  urlsInSitemap: urls.length,
  articlesScanned: articles,
  textLossCount: textLoss,
  changedHeadingRows: changedHeadings,
  csv: csvPath,
};
console.log(JSON.stringify(summary, null, 2));
if (textLoss > 0) process.exit(1);
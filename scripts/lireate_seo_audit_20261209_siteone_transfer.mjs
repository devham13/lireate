/**
 * Transfer size audit (HTML + subresources) for sitemap URLs. Needs live origin in env.
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import puppeteer from 'puppeteer-core';

function resolveSitemapUrl() {
  if (process.env.LIREATE_SITEMAP_URL) {
    return process.env.LIREATE_SITEMAP_URL.trim();
  }
  // PUBLIC_SITE_HOST — prod (463 URL); LIREATE_PUBLIC_SITE_HOST в cloud часто preview с укороченным sitemap.
  let host = process.env.PUBLIC_SITE_HOST || process.env.LIREATE_PUBLIC_SITE_HOST || '';
  host = host.replace(/^https?:\/\//, '').replace(/\/$/, '');
  if (!host) {
    return '';
  }
  return `https://${host}/sitemap.xml`;
}
const sitemapUrl = resolveSitemapUrl();
if (!sitemapUrl) {
  console.error('BLOCKER: set LIREATE_SITEMAP_URL or LIREATE_PUBLIC_SITE_HOST');
  process.exit(2);
}

const limit = parseInt(process.env.LIREATE_TRANSFER_LIMIT || '463', 10) || 463;
const delayMs = Number(process.env.LIREATE_TRANSFER_DELAY_MS || '200');

async function fetchSitemapUrls(url) {
  const res = await fetch(url, {
    headers: { 'User-Agent': 'LIREATE-SEO-Transfer-Audit/20261209' },
  });
  if (!res.ok) {
    throw new Error(`sitemap HTTP ${res.status} for ${url}`);
  }
  const xml = await res.text();
  const urls = [...xml.matchAll(/<loc>([^<]+)<\/loc>/gi)].map((m) => m[1].trim());
  return urls.slice(0, limit);
}

async function measureUrl(browser, url) {
  const page = await browser.newPage();
  let bytes = 0;
  page.on('response', async (res) => {
    try {
      const buf = await res.buffer();
      bytes += buf.length;
    } catch {
      bytes += Number(res.headers()['content-length'] || 0);
    }
  });
  let status = 0;
  try {
    const nav = await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 45000 });
    await new Promise((r) => setTimeout(r, 1500));
    status = nav ? nav.status() : 0;
  } catch (e) {
    status = 0;
  }
  const meta = await page.evaluate(() => {
    const h1 = document.querySelectorAll('h1').length;
    const title = document.title || '';
    const desc =
      document.querySelector('meta[name="description"]')?.getAttribute('content') || '';
    const body = document.body ? document.body.innerText : '';
    const phoneText = /\+7\s*\(\d{3}\)/.test(body);
    const telLink = !!document.querySelector('a[href^="tel:"]');
    return { h1, title, desc, phoneText, telLink };
  });
  await page.close();
  return { url, status, bytes, ...meta };
}

async function main() {
  const urls = await fetchSitemapUrls(sitemapUrl);
  console.error('sitemap', sitemapUrl, 'url_count', urls.length);
  if (!urls.length) {
    throw new Error('sitemap returned 0 URLs');
  }
  const chrome =
    process.env.CHROME_PATH ||
    ['/usr/bin/google-chrome-stable', '/usr/bin/chromium', '/usr/bin/chromium-browser'].find((p) =>
      fs.existsSync(p),
    );
  const browser = await puppeteer.launch({
    executablePath: chrome,
    headless: true,
    args: ['--no-sandbox', '--disable-setuid-sandbox'],
  });
  const rows = [];
  for (let i = 0; i < urls.length; i++) {
    if (i && delayMs) await new Promise((r) => setTimeout(r, delayMs));
    rows.push(await measureUrl(browser, urls[i]));
    if ((i + 1) % 25 === 0) console.error('transfer', i + 1, '/', urls.length);
  }
  await browser.close();
  const repoTop = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
  const out = path.join(repoTop, 'reports/seo-20261209/siteone-transfer-audit.json');
  fs.mkdirSync(path.dirname(out), { recursive: true });
  const summary = {
    no_h1: rows.filter((r) => r.h1 === 0).map((r) => r.url),
    title_length_bad: rows.filter((r) => r.title && (r.title.length < 30 || r.title.length > 60)).map((r) => ({
      url: r.url,
      len: r.title.length,
    })),
    description_length_bad: rows.filter(
      (r) => r.desc && (r.desc.length < 120 || r.desc.length > 160),
    ).map((r) => ({ url: r.url, len: r.desc.length })),
    phone_not_clickable: rows.filter((r) => r.phoneText && !r.telLink).map((r) => r.url),
    heavy_2_5mb: rows.filter((r) => r.bytes >= 2_500_000).map((r) => ({ url: r.url, bytes: r.bytes })),
  };
  fs.writeFileSync(out, JSON.stringify({ rows, summary }, null, 2));
  console.log(
    JSON.stringify(
      {
        no_h1: summary.no_h1.length,
        title: summary.title_length_bad.length,
        description: summary.description_length_bad.length,
        phone: summary.phone_not_clickable.length,
        heavy: summary.heavy_2_5mb.length,
      },
      null,
      2,
    ),
  );
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
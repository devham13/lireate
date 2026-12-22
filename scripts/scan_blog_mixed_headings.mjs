#!/usr/bin/env node
/** Scan live article HTML for h2/h3 with mixed inner content (TOC pollution risk). */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const indexPath = path.resolve(__dirname, '../data/blog-articles-index.json');
const BASE = process.env.PUBLIC_SITE_HOST
  ? `https://${process.env.PUBLIC_SITE_HOST}`
  : process.env.LIREATE_PUBLIC_SITE_URL || '';
if (!BASE) {
  console.error('Set PUBLIC_SITE_HOST');
  process.exit(1);
}

const raw = JSON.parse(fs.readFileSync(indexPath, 'utf8'));
const rows = Array.isArray(raw) ? raw : raw.articles || [];
const urls = [];
for (const row of rows) {
  const u = row.url || row.slug;
  if (!u) continue;
  urls.push(u.startsWith('http') ? u : BASE.replace(/\/$/, '') + (u.startsWith('/') ? u : '/' + u));
}

function mixed(inner) {
  if (/<br\b/i.test(inner)) return 'br';
  if (/<(p|div|ul|ol|table|blockquote|h[1-6])\b/i.test(inner)) return 'block';
  return '';
}

const hits = [];
for (const url of urls.slice(0, 120)) {
  const res = await fetch(url, { redirect: 'follow' });
  if (!res.ok) continue;
  const html = await res.text();
  const re = /<(h2|h3)\b[^>]*>(.*?)<\/\1>/gis;
  let m;
  while ((m = re.exec(html))) {
    const kind = mixed(m[2]);
    if (kind) {
      hits.push({ url, tag: m[1], kind, sample: m[2].replace(/<[^>]+>/g, ' ').slice(0, 80) });
    }
  }
}
console.log(JSON.stringify(hits, null, 2));
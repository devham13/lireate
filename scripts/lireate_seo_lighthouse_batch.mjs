#!/usr/bin/env node
/**
 * Batch Lighthouse (lab) for priority URLs — JSON summary.
 * Usage: node scripts/lireate_seo_lighthouse_batch.mjs <outDir> [url1 url2 ...]
 */
import { execFileSync } from 'child_process';
import fs from 'fs';
import path from 'path';

const outDir = process.argv[2];
const presetArg = process.argv[3];
const preset =
  presetArg === 'desktop' || presetArg === 'mobile' ? presetArg : 'mobile';
const urls = process.argv.slice(presetArg === 'desktop' || presetArg === 'mobile' ? 4 : 3);
if (!outDir || urls.length === 0) {
  console.error(
    'Usage: node lireate_seo_lighthouse_batch.mjs <outDir> [mobile|desktop] <url> [url...]',
  );
  process.exit(2);
}

fs.mkdirSync(outDir, { recursive: true });

const results = [];

for (const url of urls) {
  const slug = url.replace(/[^a-z0-9]+/gi, '_').slice(0, 80);
  const jsonPath = path.join(outDir, `${slug}.json`);
  const cmd = [
    'npx',
    '--yes',
    'lighthouse@12',
    url,
    '--quiet',
    '--chrome-flags=--headless --no-sandbox --disable-gpu',
    '--output=json',
    `--output-path=${jsonPath}`,
    '--only-categories=performance,accessibility,best-practices,seo',
  ];
  if (preset === 'desktop') {
    cmd.splice(4, 0, '--preset=desktop');
  }
  let err = null;
  try {
    execFileSync(cmd[0], cmd.slice(1), { stdio: 'pipe', timeout: 240000 });
  } catch (e) {
    err = String(e.message || e).slice(0, 500);
  }
  let scores = null;
  if (fs.existsSync(jsonPath)) {
    const j = JSON.parse(fs.readFileSync(jsonPath, 'utf8'));
    const c = j.categories || {};
    scores = {
      performance: Math.round((c.performance?.score ?? 0) * 100),
      accessibility: Math.round((c.accessibility?.score ?? 0) * 100),
      bestPractices: Math.round((c['best-practices']?.score ?? 0) * 100),
      seo: Math.round((c.seo?.score ?? 0) * 100),
      lcp_ms: j.audits?.['largest-contentful-paint']?.numericValue ?? null,
      tbt_ms: j.audits?.['total-blocking-time']?.numericValue ?? null,
      cls: j.audits?.['cumulative-layout-shift']?.numericValue ?? null,
    };
  }
  results.push({ url, scores, error: err });
  console.log(JSON.stringify({ url, scores, error: err }));
}

fs.writeFileSync(path.join(outDir, 'summary.json'), JSON.stringify(results, null, 2));
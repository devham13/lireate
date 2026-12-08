#!/usr/bin/env node
/**
 * Live parity: getComputedStyle(/) vs /prodlenie_tovarnogo_znaka/
 * Optional: route lireate-home-footer-parity-v1.css from repo (branch QA on real home HTML).
 *
 *   LIREATE_PUBLIC_SITE_URL=https://example.test node scripts/verify_home_footer_live_parity.mjs
 *   LIREATE_PUBLIC_SITE_URL=... node scripts/verify_home_footer_live_parity.mjs --patch-parity
 */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const REPO = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const HOST = (process.env.LIREATE_PUBLIC_SITE_URL || '').replace(/\/$/, '');
const patchParity = process.argv.includes('--patch-parity');
const parityCss = fs.readFileSync(
  path.join(REPO, 'template/css/lireate-home-footer-parity-v1.css'),
  'utf8',
);

function sample(page) {
  return page.evaluate(() => {
    const pick = (el) => {
      if (!el) return null;
      const c = getComputedStyle(el);
      return {
        fontSize: c.fontSize,
        marginTop: c.marginTop,
        marginBottom: c.marginBottom,
        display: c.display,
        paddingLeft: c.paddingLeft,
        paddingRight: c.paddingRight,
        backgroundColor: c.backgroundColor,
        width: c.width,
        height: c.height,
      };
    };
    const max = document.querySelector('.lx-site-footer-social-btn--max');
    const contactA = document.querySelector('.lx-site-footer-contact a');
    const pickBg = (el) => {
      if (!el) return null;
      const c = getComputedStyle(el);
      return {
        backgroundImage: c.backgroundImage?.slice(0, 80),
        backgroundColor: c.backgroundColor,
        display: c.display,
        whiteSpace: c.whiteSpace,
        marginBottom: c.marginBottom,
      };
    };
    return {
      meta: pick(document.querySelector('p.lx-site-footer-meta')),
      btn: pick(document.querySelector('.lx-site-footer-social-btn--tg')),
      max: pickBg(max),
      contactLink: pickBg(contactA),
      foot: pick(document.querySelector('footer.lx-site-footer')),
      nav: pick(document.querySelector('.lx-site-footer-nav')),
    };
  });
}

function diff(a, b) {
  const keys = new Set([...Object.keys(a || {}), ...Object.keys(b || {})]);
  const out = [];
  for (const k of keys) {
    if ((a && a[k]) !== (b && b[k])) out.push({ k, home: a?.[k], ref: b?.[k] });
  }
  return out;
}

async function main() {
  if (!HOST) {
    console.error('Set LIREATE_PUBLIC_SITE_URL');
    process.exit(2);
  }
  const browser = await chromium.launch();
  const ctx = await browser.newContext({
    viewport: { width: 390, height: 844 },
    ignoreHTTPSErrors: true,
  });
  if (patchParity) {
    await ctx.route('**/lireate-home-footer-parity-v1.css**', (route) =>
      route.fulfill({
        status: 200,
        contentType: 'text/css; charset=utf-8',
        body: parityCss,
      }),
    );
  }
  const home = await ctx.newPage();
  await home.goto(`${HOST}/`, { waitUntil: 'networkidle', timeout: 120000 });
  if (patchParity) {
    await home.evaluate(() => {
      const l = document.createElement('link');
      l.rel = 'stylesheet';
      l.href = '/template/css/lireate-home-footer-parity-v1.css?v=branch-patch';
      document.body.appendChild(l);
    });
    await home.waitForTimeout(300);
  }
  const homeSample = await sample(home);

  const refPage = await ctx.newPage();
  await refPage.goto(`${HOST}/prodlenie_tovarnogo_znaka/`, {
    waitUntil: 'networkidle',
    timeout: 120000,
  });
  const refSample = await sample(refPage);

  const mismatches = {
    meta: diff(homeSample.meta, refSample.meta),
    btn: diff(homeSample.btn, refSample.btn),
    foot: diff(homeSample.foot, refSample.foot),
    nav: diff(homeSample.nav, refSample.nav),
  };
  console.log(JSON.stringify({ patchParity, homeSample, refSample, mismatches }, null, 2));
  await browser.close();
  const flat = Object.values(mismatches).flat();
  const bad = flat.filter((x) => !['fontSize', 'marginBottom'].includes(x.k) || x.k === 'display' || x.k === 'backgroundColor' || x.k === 'paddingLeft');
  process.exit(bad.length > 3 ? 1 : 0);
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
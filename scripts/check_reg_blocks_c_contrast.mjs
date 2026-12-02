#!/usr/bin/env node
/** Контраст layout C: brand ≥7:1 на тёмном; ссылки и плашки ≥4.5:1 */
import puppeteer from 'puppeteer-core';
import assert from 'node:assert/strict';

const base = (process.argv[2] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const MIN_DARK = 7;
const MIN_STD = 4.5;

function parseRgb(css) {
  if (!css) return null;
  const m = css.match(/rgba?\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)/);
  if (!m) return null;
  return [Number(m[1]), Number(m[2]), Number(m[3])];
}

function luminance([r, g, b]) {
  const lin = [r, g, b].map((c) => {
    const x = c / 255;
    return x <= 0.03928 ? x / 12.92 : ((x + 0.055) / 1.055) ** 2.4;
  });
  return 0.2126 * lin[0] + 0.7152 * lin[1] + 0.0722 * lin[2];
}

function contrastRatio(fg, bg) {
  const L1 = luminance(fg);
  const L2 = luminance(bg);
  const lighter = Math.max(L1, L2);
  const darker = Math.min(L1, L2);
  return (lighter + 0.05) / (darker + 0.05);
}

const browser = await puppeteer.launch({
  executablePath: chrome,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage'],
});

for (const vp of [
  { w: 1440, h: 900, tag: '1440' },
  { w: 390, h: 844, tag: '390' },
]) {
  const page = await browser.newPage();
  await page.setViewport({ width: vp.w, height: vp.h, deviceScaleFactor: 1 });
  await page.goto(base, { waitUntil: 'networkidle0', timeout: 120000 });

  const report = await page.evaluate(() => {
    function parseRgb(css) {
      if (!css) return null;
      const m = css.match(/rgba?\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)/);
      if (!m) return null;
      return [Number(m[1]), Number(m[2]), Number(m[3])];
    }
    const darkFallback = 'rgb(12, 20, 36)';

    function resolveBg(el, scope) {
      let node = el;
      while (node && (scope === node || scope.contains(node))) {
        const bcs = getComputedStyle(node);
        const bg = bcs.backgroundColor;
        const m = bg.match(/rgba?\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)(?:\s*,\s*([\d.]+))?\s*\)/);
        if (m) {
          const a = m[4] !== undefined ? parseFloat(m[4]) : 1;
          if (a >= 0.88) return `rgb(${m[1]}, ${m[2]}, ${m[3]})`;
        }
        node = node.parentElement;
      }
      return darkFallback;
    }

    const rows = [];

    const brand = document.querySelector('#brand-benefits.lx-reg-brand--vc');
    if (brand) {
      const picks = [
        ['brand-pill', brand.querySelector('.lx-section-label')],
        ['brand-h2', brand.querySelector('#lx-reg-brand-title')],
        ['brand-lead', brand.querySelector('.lx-reg-brand-lead')],
      ];
      brand.querySelectorAll('.lx-reg-c-hero-fig').forEach((fig, i) => {
        picks.push([`brand-name-${i}`, fig.querySelector('.lx-reg-v6-fig-name')]);
        picks.push([`brand-role-${i}`, fig.querySelector('.lx-reg-v6-fig-role')]);
      });
      picks
        .filter(([, el]) => el)
        .forEach(([key, el]) => {
          const cs = getComputedStyle(el);
          rows.push({
            key,
            fg: cs.color,
            bg: resolveBg(el, brand),
            min: 7,
            fontSize: cs.fontSize,
          });
        });
    }

    const pricingMain = document.querySelector('#pricing-brief .lx-reg-v6-main');
    if (pricingMain) {
      const factors = pricingMain.querySelector('.lx-reg-cost-factors');
      if (factors) {
        const cs = getComputedStyle(factors);
        rows.push({
          key: 'pricing-factors',
          fg: cs.color,
          bg: resolveBg(factors, pricingMain),
          min: 4.5,
          fontSize: cs.fontSize,
        });
      }
      pricingMain.querySelectorAll('a:not(.lx-btn):not(.lx-msg-btn)').forEach((a, i) => {
        const cs = getComputedStyle(a);
        const inFactors = Boolean(a.closest('.lx-reg-cost-factors'));
        rows.push({
          key: `pricing-link-${i}${inFactors ? '-in-factors' : ''}`,
          fg: cs.color,
          bg: resolveBg(a, inFactors ? factors : pricingMain),
          min: 4.5,
          fontSize: cs.fontSize,
          text: (a.textContent || '').trim().slice(0, 40),
        });
      });
    }

    const casesMain = document.querySelector('#cases .lx-reg-v6-main');
    if (casesMain) {
      const footerLink = casesMain.querySelector('.lireate-vk-cases-footer a.lireate-vk-cases-all');
      if (footerLink) {
        const cs = getComputedStyle(footerLink);
        rows.push({
          key: 'cases-footer-link',
          fg: cs.color,
          bg: resolveBg(footerLink, casesMain),
          min: 4.5,
          fontSize: cs.fontSize,
          text: (footerLink.textContent || '').trim().slice(0, 40),
        });
      }
    }

  const brandMain = document.querySelector('#brand-benefits.lx-reg-brand--vc .lx-reg-brand-stage');
    if (brandMain) {
      brandMain.querySelectorAll('a:not(.lx-btn)').forEach((a, i) => {
        const cs = getComputedStyle(a);
        rows.push({
          key: `brand-link-${i}`,
          fg: cs.color,
          bg: resolveBg(a, brand),
          min: 4.5,
          fontSize: cs.fontSize,
          text: (a.textContent || '').trim().slice(0, 40),
        });
      });
    }

    return rows;
  });

  assert.ok(report.length > 0, vp.tag + ': no contrast samples');
  for (const row of report) {
    const fg = parseRgb(row.fg);
    const bg = parseRgb(row.bg) || [12, 20, 36];
    const min = row.min || MIN_STD;
    assert.ok(fg, `${vp.tag} ${row.key}: bad fg ${row.fg}`);
    const ratio = contrastRatio(fg, bg);
    assert.ok(ratio >= min, `${vp.tag} ${row.key}: contrast ${ratio.toFixed(2)} < ${min} (fg=${row.fg} bg=${row.bg})${row.text ? ' "' + row.text + '"' : ''}`);
    if (row.key.startsWith('brand-name-') || row.key.startsWith('brand-role-')) {
      const px = parseFloat(row.fontSize);
      assert.ok(px >= 13, `${vp.tag} ${row.key}: font-size ${row.fontSize} < 13px`);
    }
    console.log(vp.tag, row.key, 'ratio', ratio.toFixed(2), 'min', min, row.text || '');
  }
  await page.close();
}

console.log('check_reg_blocks_c_contrast: OK');
await browser.close();
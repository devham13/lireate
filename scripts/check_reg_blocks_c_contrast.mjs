#!/usr/bin/env node
/** Контраст текста на тёмном фоне секции C (≥ 7:1) */
import puppeteer from 'puppeteer-core';
import assert from 'node:assert/strict';

const base = (process.argv[2] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const MIN_RATIO = 7;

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
  await page.setViewport({ width: vp.w, height: vp.h });
  await page.goto(base, { waitUntil: 'networkidle0', timeout: 120000 });
  await page.evaluate(() => document.getElementById('brand-benefits')?.scrollIntoView({ block: 'start' }));
  await new Promise((r) => setTimeout(r, 800));

  const samples = await page.evaluate(() => {
    function parseRgb(css) {
      if (!css) return null;
      const m = css.match(/rgba?\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)/);
      if (!m) return null;
      return [Number(m[1]), Number(m[2]), Number(m[3])];
    }
    const root = document.querySelector('#brand-benefits.lx-reg-brand--vc');
    if (!root) return { ok: false, reason: 'no vc section' };
    const picks = [
      ['pill', root.querySelector('.lx-section-label')],
      ['h2', root.querySelector('#lx-reg-brand-title')],
      ['lead', root.querySelector('.lx-reg-brand-lead')],
    ];
    root.querySelectorAll('.lx-reg-c-hero-fig').forEach((fig, i) => {
      picks.push([`name-${i}`, fig.querySelector('.lx-reg-v6-fig-name')]);
      picks.push([`role-${i}`, fig.querySelector('.lx-reg-v6-fig-role')]);
    });
    const darkFallback = 'rgb(12, 20, 36)';
    function resolveBg(el) {
      let node = el;
      while (node && (root === node || root.contains(node))) {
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
    return picks
      .filter(([, el]) => el)
      .map(([key, el]) => {
        const cs = getComputedStyle(el);
        return {
          key,
          fg: cs.color,
          bg: resolveBg(el),
          fontSize: cs.fontSize,
        };
      });
  });

  assert.ok(samples.length > 0, vp.tag + ': no samples');
  for (const row of samples) {
    const fg = parseRgb(row.fg);
    const bg = parseRgb(row.bg) || [18, 24, 32];
    assert.ok(fg, `${vp.tag} ${row.key}: bad fg ${row.fg}`);
    const ratio = contrastRatio(fg, bg);
    assert.ok(ratio >= MIN_RATIO, `${vp.tag} ${row.key}: contrast ${ratio.toFixed(2)} < ${MIN_RATIO} (fg=${row.fg} bg=${row.bg})`);
    if (row.key.startsWith('name-') || row.key.startsWith('role-')) {
      const px = parseFloat(row.fontSize);
      assert.ok(px >= 13, `${vp.tag} ${row.key}: font-size ${row.fontSize} < 13px`);
    }
    console.log(vp.tag, row.key, 'ratio', ratio.toFixed(2), 'size', row.fontSize);
  }
  await page.close();
}

console.log('check_reg_blocks_c_contrast: OK');
await browser.close();
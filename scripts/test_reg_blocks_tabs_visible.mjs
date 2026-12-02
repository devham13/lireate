#!/usr/bin/env node
/** Одна видимая панель вкладок brand-benefits (A–E), 1440 и 390 */
import puppeteer from 'puppeteer-core';
import assert from 'node:assert/strict';

const base = (process.argv[2] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const variants = ['a', 'b', 'c', 'd', 'e'];
const tabs = [
  { id: 'lx-reg-brand-tab-mp', key: 'mp' },
  { id: 'lx-reg-brand-tab-product', key: 'product' },
  { id: 'lx-reg-brand-tab-franchise', key: 'franchise' },
];

const MIN_TAB_CONTRAST = 4.5;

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

async function assertActiveTabContrast(page, vpTag, variant) {
  const sample = await page.evaluate(() => {
    function parseRgb(css) {
      if (!css) return null;
      const m = css.match(/rgba?\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)/);
      if (!m) return null;
      return [Number(m[1]), Number(m[2]), Number(m[3])];
    }
    function effectiveBg(el) {
      let node = el;
      while (node && node !== document.documentElement) {
        const bg = getComputedStyle(node).backgroundColor;
        const rgb = parseRgb(bg);
        if (rgb && !bg.includes('0, 0, 0)') && bg !== 'transparent' && bg !== 'rgba(0, 0, 0, 0)') {
          const alpha = bg.match(/rgba\([^)]+,\s*([\d.]+)\)/);
          if (alpha && parseFloat(alpha[1]) < 0.05) {
            node = node.parentElement;
            continue;
          }
          return { rgb, css: bg };
        }
        node = node.parentElement;
      }
      return { rgb: [255, 255, 255], css: 'white' };
    }
    const input = document.querySelector(
      '#brand-benefits .lx-reg-brand-input:checked'
    );
    if (!input) return { error: 'no checked input' };
    const tab = document.querySelector(`label[for="${input.id}"]`);
    if (!tab) return { error: 'no active tab label' };
    const title = tab.querySelector('.lx-reg-brand-tab-title') || tab;
    const fg = parseRgb(getComputedStyle(title).color);
    const tabStyle = getComputedStyle(tab);
    const tabBg = tabStyle.backgroundColor;
    const tabBgImage = tabStyle.backgroundImage || '';
    let bgInfo = effectiveBg(tab);
    const tabBgRgb = parseRgb(tabBg);
    const hasRedGradient =
      tabBgImage !== 'none' &&
      tabBgImage.includes('gradient') &&
      (tabBgImage.includes('227, 32, 32') ||
        tabBgImage.includes('215, 25, 32') ||
        tabBgImage.includes('e32020') ||
        tabBgImage.includes('d71920'));
    if (hasRedGradient) {
      bgInfo = { rgb: [215, 25, 32], css: tabBgImage };
    } else if (tabBgRgb && tabBg !== 'transparent' && tabBg !== 'rgba(0, 0, 0, 0)') {
      bgInfo = { rgb: tabBgRgb, css: tabBg };
    }
    const tabTransparent =
      !hasRedGradient &&
      (!tabBgRgb ||
        tabBg === 'transparent' ||
        tabBg === 'rgba(0, 0, 0, 0)' ||
        (tabBg.match(/rgba/) && parseFloat(tabBg.split(',').pop()) < 0.08));
    if (tabTransparent) {
      const ind = document.querySelector('#brand-benefits .lx-reg-brand-tab-indicator');
      if (ind) {
        const ir = ind.getBoundingClientRect();
        const tr = tab.getBoundingClientRect();
        const overlaps =
          ir.width > 8 &&
          ir.height > 8 &&
          ir.left < tr.right - 2 &&
          ir.right > tr.left + 2 &&
          ir.top < tr.bottom - 2 &&
          ir.bottom > tr.top + 2;
        const indVis = parseFloat(getComputedStyle(ind).opacity) > 0.35;
        if (overlaps && indVis) {
          bgInfo = { rgb: [215, 25, 32], css: '#d71920 (indicator)' };
        }
      }
    }
    return {
      text: (title.textContent || '').trim(),
      fg,
      bg: bgInfo.rgb,
      bgCss: bgInfo.css,
    };
  });
  assert.ok(!sample.error, `regv=${variant} ${vpTag}: ${sample.error}`);
  assert.ok(sample.fg && sample.bg, `regv=${variant} ${vpTag}: missing colors`);
  const ratio = contrastRatio(sample.fg, sample.bg);
  assert.ok(
    ratio >= MIN_TAB_CONTRAST,
    `regv=${variant} ${vpTag} active tab "${sample.text}" contrast ${ratio.toFixed(2)} < ${MIN_TAB_CONTRAST} (fg rgb ${sample.fg} bg ${sample.bgCss})`
  );
}

async function assertTabsLabels390(page, variant) {
  const issues = await page.evaluate(() => {
    const root = document.querySelector('#brand-benefits .lx-reg-brand-tablist');
    if (!root) {
      return ['missing tablist'];
    }
    const tabs = [...root.querySelectorAll('label.lx-reg-brand-tab')];
    if (tabs.length !== 3) {
      return [`expected 3 tabs, got ${tabs.length}`];
    }
    const out = [];
    const rects = tabs.map((tab, idx) => {
      const title = tab.querySelector('.lx-reg-brand-tab-title') || tab;
      const clipped =
        title.scrollWidth > title.clientWidth + 1 ||
        tab.scrollWidth > tab.clientWidth + 1;
      if (clipped) {
        out.push(
          `tab[${idx}] "${(title.textContent || '').trim()}" clipped (scroll ${title.scrollWidth} vs client ${title.clientWidth})`
        );
      }
      return tab.getBoundingClientRect();
    });
    for (let i = 0; i < rects.length; i++) {
      for (let j = i + 1; j < rects.length; j++) {
        const a = rects[i];
        const b = rects[j];
        const overlap =
          a.right > b.left + 1 &&
          b.right > a.left + 1 &&
          a.bottom > b.top + 1 &&
          b.bottom > a.top + 1;
        if (overlap) {
          out.push(`tabs ${i} and ${j} overlap`);
        }
      }
    }
    return out;
  });
  assert.deepEqual(
    issues,
    [],
    `regv=${variant} 390 tab labels: ${issues.join('; ')}`
  );
}

async function countVisible(page) {
  return page.evaluate(() => {
    const root = document.querySelector('#brand-benefits');
    if (!root) return { mode: 'missing', count: -1 };
    const isD = document.body.classList.contains('lx-reg-layout-d');
    if (isD) {
      const open = root.querySelectorAll('.lx-reg-d-card-body:not([hidden])');
      return { mode: 'd-accordion', count: open.length };
    }
    const panels = root.querySelectorAll('[data-lx-reg-brand-panel]');
    let count = 0;
    panels.forEach((p) => {
      const s = getComputedStyle(p);
      const r = p.getBoundingClientRect();
      if (s.display === 'none' || s.visibility === 'hidden') return;
      if (parseFloat(s.opacity) < 0.2) return;
      if (r.height < 48 || r.width < 40) return;
      count += 1;
    });
    return { mode: 'tabs', count };
  });
}

for (const variant of variants) {
  for (const vp of [
    { w: 1440, h: 900, tag: '1440' },
    { w: 390, h: 844, tag: '390' },
  ]) {
    const page = await browser.newPage();
    await page.setViewport({ width: vp.w, height: vp.h });
    const url = base + (base.includes('?') ? '&' : '?') + 'regv=' + variant;
    await page.goto(url, { waitUntil: 'networkidle0', timeout: 120000 });
    await page.evaluate(() => {
      document.getElementById('brand-benefits')?.scrollIntoView({ block: 'center' });
    });
    await new Promise((r) => setTimeout(r, 400));

    if (variant === 'd') {
      if (vp.tag === '390') {
        await page.close();
        continue;
      }
      await page.waitForSelector('[data-lx-reg-d-toggle]', { timeout: 10000 });
      await new Promise((r) => setTimeout(r, 300));
      let toggles = await page.$$('[data-lx-reg-d-toggle]');
      if (toggles[0]) {
        await toggles[0].click();
        await new Promise((r) => setTimeout(r, 350));
      }
      for (let i = 0; i < 3; i++) {
        toggles = await page.$$('[data-lx-reg-d-toggle]');
        if (toggles[i]) {
          await toggles[i].click();
          await new Promise((r) => setTimeout(r, 350));
          const { count } = await countVisible(page);
          assert.equal(count, 1, `regv=${variant} ${vp.tag} accordion step ${i}: expected 1 open body, got ${count}`);
        }
      }
    } else {
      if (vp.tag === '390' && variant !== 'd') {
        await assertTabsLabels390(page, variant);
      }
      if (variant === 'c' && (vp.tag === '390' || vp.tag === '1440')) {
        await assertActiveTabContrast(page, vp.tag, variant);
      }
      for (const tab of tabs) {
        const label = await page.$(`label[for="${tab.id}"]`);
        assert.ok(label, `regv=${variant} missing label ${tab.id}`);
        await label.click();
        await new Promise((r) => setTimeout(r, 450));
        if (vp.tag === '390' && variant !== 'd') {
          await assertTabsLabels390(page, variant);
        }
        if (variant === 'c' && (vp.tag === '390' || vp.tag === '1440')) {
          await assertActiveTabContrast(page, vp.tag, variant);
        }
        const { count, mode } = await countVisible(page);
        assert.equal(count, 1, `regv=${variant} ${vp.tag} tab ${tab.key}: expected 1 panel (${mode}), got ${count}`);
      }
    }
    await page.close();
  }
}

/* дефолт layout C (без regv) */
{
  const page = await browser.newPage();
  await page.setViewport({ width: 390, height: 844 });
  await page.goto(base, { waitUntil: 'networkidle0', timeout: 120000 });
  await page.evaluate(() => {
    document.getElementById('brand-benefits')?.scrollIntoView({ block: 'center' });
  });
  await new Promise((r) => setTimeout(r, 400));
  await assertTabsLabels390(page, 'default-c');
  await assertActiveTabContrast(page, '390', 'default-c');
  await page.close();
}

{
  const page = await browser.newPage();
  await page.setViewport({ width: 1440, height: 900 });
  await page.goto(base, { waitUntil: 'networkidle0', timeout: 120000 });
  await page.evaluate(() => {
    document.getElementById('brand-benefits')?.scrollIntoView({ block: 'center' });
  });
  await new Promise((r) => setTimeout(r, 400));
  await assertActiveTabContrast(page, '1440', 'default-c');
  await page.close();
}

console.log('test_reg_blocks_tabs_visible: OK');
await browser.close();
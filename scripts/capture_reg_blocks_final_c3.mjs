#!/usr/bin/env node
/** Final C3 (дефолт без regv): 3 блока 1440/390, full-width clip, lazy images */
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';
import assert from 'node:assert/strict';

const baseUrl = (process.argv[2] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const blocks = ['brand-benefits', 'cases', 'pricing-brief'];
const rootOut = '/opt/cursor/artifacts/reg-blocks-final-c3';

fs.mkdirSync(rootOut, { recursive: true });

const browser = await puppeteer.launch({
  executablePath: chrome,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage', '--disable-gpu'],
});

async function settle(page) {
  await page.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
  await page.evaluate(() => {
    document.documentElement.classList.add('lx-no-motion', 'lx-reg-motion-ready', 'lx-reg-motion-off');
    document.querySelectorAll('[data-lx-reg-reveal]').forEach((el) => {
      el.classList.add('lx-reg-reveal-visible', 'lx-reg-reveal-armed');
    });
    document.querySelectorAll('[data-lx-reg-stagger] > *').forEach((el) => {
      el.classList.add('lx-reg-stagger-visible');
    });
    document.querySelectorAll('.lx-reg-brand-aside-list li').forEach((li) => {
      li.classList.remove('lx-reg-aside-queued');
      li.classList.add('lx-reg-aside-in');
    });
    document.querySelectorAll('[data-lx-reg-brand-panel]').forEach((panel) => {
      panel.style.removeProperty('opacity');
      panel.style.removeProperty('visibility');
      panel.style.removeProperty('position');
      panel.style.removeProperty('pointer-events');
      panel.style.removeProperty('height');
    });
    document.querySelectorAll('[data-lx-reg-count]').forEach((el) => {
      el.setAttribute('data-lx-reg-count-done', '1');
    });
    const mp = document.getElementById('lx-reg-brand-tab-mp');
    if (mp) {
      mp.checked = true;
      mp.dispatchEvent(new Event('change', { bubbles: true }));
    }
  });
  await new Promise((r) => setTimeout(r, 800));
}

async function assertOnePanel(page, tag) {
  const count = await page.evaluate(() => {
    const root = document.querySelector('#brand-benefits');
    if (!root) return -1;
    let n = 0;
    root.querySelectorAll('[data-lx-reg-brand-panel]').forEach((p) => {
      const s = getComputedStyle(p);
      const r = p.getBoundingClientRect();
      if (s.display === 'none' || s.visibility === 'hidden') return;
      if (parseFloat(s.opacity) < 0.2) return;
      if (r.height < 48) return;
      n += 1;
    });
    return n;
  });
  assert.strictEqual(count, 1, `preflight ${tag}: visible panels = ${count}, want 1`);
}

async function waitBlockImages(page, blockId) {
  await page.evaluate(async (id) => {
    const root = document.getElementById(id);
    if (!root) return;
    root.querySelectorAll('img').forEach((img) => {
      try {
        img.loading = 'eager';
      } catch (_) {
        /* ignore */
      }
    });
    const imgs = [...root.querySelectorAll('img')];
    for (const img of imgs) {
      await new Promise((resolve) => {
        if (img.complete && img.naturalWidth > 0) {
          resolve();
          return;
        }
        const done = () => resolve();
        img.addEventListener('load', done, { once: true });
        img.addEventListener('error', done, { once: true });
        setTimeout(done, 12000);
      });
      try {
        await img.decode();
      } catch (_) {
        /* ignore */
      }
    }
    root.querySelectorAll('.lireate-vk-case-media, .lireate-vk-case-thumb').forEach((wrap) => {
      const im = wrap.querySelector('img');
      if (!im || im.naturalWidth < 1) {
        const card = wrap.closest('.lireate-vk-case-card');
        wrap.remove();
        if (card) card.classList.add('lireate-vk-case-card--no-media');
      }
    });
  }, blockId);
  await new Promise((r) => setTimeout(r, 200));
}

async function assertNoHorizontalOverflow(page, tag) {
  const overflow = await page.evaluate(() => {
    const doc = document.documentElement;
    return doc.scrollWidth > doc.clientWidth + 2;
  });
  assert.ok(!overflow, `${tag}: horizontal page overflow`);
}

async function scrollToBlock(page, id) {
  await page.evaluate((blockId) => {
    const el = document.getElementById(blockId);
    if (!el) return;
    const nav = document.querySelector('.lx-nav-shell');
    const navH = nav ? Math.ceil(nav.getBoundingClientRect().height) : 96;
    el.scrollIntoView({ block: 'start', behavior: 'instant' });
    window.scrollBy(0, -navH - 8);
  }, id);
  await new Promise((r) => setTimeout(r, 450));
}

async function hideChrome(page) {
  await page.evaluate(() => {
    document.querySelectorAll('.lx-nav-shell, .lx-mobile-bar, .lx-dock, .lx-reg-v6-preview-switch').forEach((node) => {
      node.style.setProperty('visibility', 'hidden', 'important');
    });
  });
}

async function showChrome(page) {
  await page.evaluate(() => {
    document.querySelectorAll('.lx-nav-shell, .lx-mobile-bar, .lx-dock, .lx-reg-v6-preview-switch').forEach((node) => {
      node.style.removeProperty('visibility');
    });
  });
}

for (const vp of [
  { w: 1440, h: 900, tag: '1440' },
  { w: 390, h: 844, tag: '390' },
]) {
  const page = await browser.newPage();
  await page.setViewport({ width: vp.w, height: vp.h, deviceScaleFactor: 1 });
  await page.goto(baseUrl, { waitUntil: 'networkidle0', timeout: 120000 });
  await settle(page);
  await assertOnePanel(page, vp.tag);
  if (vp.tag === '390') {
    await assertNoHorizontalOverflow(page, vp.tag);
  }
  for (const id of blocks) {
    await scrollToBlock(page, id);
    await waitBlockImages(page, id);
    if (vp.tag === '390') {
      await assertNoHorizontalOverflow(page, vp.tag + ':' + id);
    }
    await hideChrome(page);
    await new Promise((r) => setTimeout(r, 150));
    const outPath = path.join(rootOut, `block-${id}-${vp.tag}.png`);
    const clip = await page.evaluate((blockId) => {
      const el = document.getElementById(blockId);
      if (!el) return null;
      const rect = el.getBoundingClientRect();
      /* captureBeyondViewport: clip в координатах документа (не viewport) */
      return {
        x: 0,
        y: Math.max(0, Math.floor(window.scrollY + rect.top)),
        width: Math.round(window.innerWidth),
        height: Math.max(1, Math.ceil(rect.height)),
      };
    }, id);
    assert.ok(clip, `missing block #${id}`);
    if (vp.tag === '390') {
      assert.strictEqual(clip.width, 390, 'viewport clip width must be 390');
    }
    await page.screenshot({ path: outPath, clip, captureBeyondViewport: true });
    await showChrome(page);
  }
  await page.close();
}

await browser.close();
console.log('Wrote', rootOut);
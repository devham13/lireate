#!/usr/bin/env node
/** Final C4: блок-скрины layout C (default), clip в координатах страницы + проверка заголовков */
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';
import path from 'node:path';
import assert from 'node:assert/strict';

const baseUrl = (process.argv[2] || 'http://127.0.0.1:8888/registraciya_tovarnogo_znaka/').replace(/\/?$/, '/');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const blocks = ['brand-benefits', 'cases', 'pricing-brief'];
const rootOut = '/opt/cursor/artifacts/reg-blocks-final-c4';

/** Подстрока ожидаемого H2 для проверки кадра */
const BLOCK_HEADINGS = {
  'brand-benefits': 'Что даст регистрация вашему бренду',
  cases: 'Наши кейсы',
  'pricing-brief': 'Из чего складывается стоимость',
};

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

async function assertBlockFramed(page, id, tag) {
  const want = BLOCK_HEADINGS[id];
  const info = await page.evaluate(
    ({ blockId, wantHeading }) => {
      const el = document.getElementById(blockId);
      if (!el) return { ok: false, reason: 'missing #' + blockId };
      const h2 = el.querySelector('h2');
      const text = (h2?.textContent || '').replace(/\s+/g, ' ').trim();
      if (!text.includes(wantHeading)) {
        return { ok: false, reason: `h2="${text}", want contains "${wantHeading}"` };
      }
      const hero = document.querySelector('.lx-hero, .lx-svc-hero, [class*="hero"]');
      if (hero) {
        const hr = hero.getBoundingClientRect();
        if (hr.bottom > 40 && hr.top < window.innerHeight * 0.4) {
          return { ok: false, reason: 'hero still intersects viewport' };
        }
      }
      const rect = el.getBoundingClientRect();
      if (rect.top > window.innerHeight * 0.55) {
        return { ok: false, reason: `block top ${rect.top}px too far below fold` };
      }
      const heroTitle = document.querySelector('.lx-hero h1, .lx-svc-hero h1');
      const heroInSection =
        heroTitle && el.contains(heroTitle);
      if (heroInSection) {
        return { ok: false, reason: 'hero h1 inside capture section' };
      }
      return { ok: true, h2: text, top: rect.top, scrollY: window.scrollY };
    },
    { blockId: id, wantHeading: want }
  );
  assert.ok(info.ok, `${tag} #${id}: ${info.reason || JSON.stringify(info)}`);
  return info;
}

/** clip для captureBeyondViewport — координаты документа, не viewport */
async function getBlockPageClip(page, id) {
  return page.evaluate((blockId) => {
    const el = document.getElementById(blockId);
    if (!el) return null;
    const rect = el.getBoundingClientRect();
    return {
      x: 0,
      y: Math.max(0, Math.floor(window.scrollY + rect.top)),
      width: Math.round(window.innerWidth),
      height: Math.max(1, Math.ceil(rect.height)),
    };
  }, id);
}

async function hideChrome(page) {
  await page.evaluate(() => {
    document
      .querySelectorAll(
        '.lx-nav-shell, .lx-mobile-bar, .lx-dock, .lx-reg-v6-preview-switch, .lx-reg-layout-switcher, [data-lx-reg-preview]'
      )
      .forEach((node) => {
        node.style.setProperty('visibility', 'hidden', 'important');
        node.style.setProperty('pointer-events', 'none', 'important');
      });
  });
}

async function showChrome(page) {
  await page.evaluate(() => {
    document
      .querySelectorAll(
        '.lx-nav-shell, .lx-mobile-bar, .lx-dock, .lx-reg-v6-preview-switch, .lx-reg-layout-switcher, [data-lx-reg-preview]'
      )
      .forEach((node) => {
        node.style.removeProperty('visibility');
        node.style.removeProperty('pointer-events');
      });
  });
}

function assertPngWidth(filePath, vpTag) {
  const buf = fs.readFileSync(filePath);
  const w = buf.readUInt32BE(16);
  const h = buf.readUInt32BE(20);
  if (vpTag === '390') {
    assert.strictEqual(w, 390, `${filePath}: PNG width ${w}, want 390`);
  }
  assert.ok(h > 120, `${filePath}: suspicious height ${h}`);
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
    await assertBlockFramed(page, id, vp.tag);
    if (vp.tag === '390') {
      await assertNoHorizontalOverflow(page, `${vp.tag}:${id}`);
    }
    await hideChrome(page);
    await new Promise((r) => setTimeout(r, 150));
    const outPath = path.join(rootOut, `block-${id}-${vp.tag}.png`);
    const clip = await getBlockPageClip(page, id);
    assert.ok(clip, `missing block #${id}`);
    if (vp.tag === '390') {
      assert.strictEqual(clip.width, 390, 'viewport clip width must be 390');
    }
    await page.screenshot({ path: outPath, clip, captureBeyondViewport: true, type: 'png' });
    assertPngWidth(outPath, vp.tag);
    await showChrome(page);
    console.log(`OK ${path.basename(outPath)} clip.y=${clip.y} h=${clip.height}`);
  }
  await page.close();
}

await browser.close();
console.log('Wrote', rootOut);
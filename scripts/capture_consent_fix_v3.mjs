#!/usr/bin/env node
/**
 * Local php -S + Playwright → consent-fix screenshots (registraciya + patent).
 * Usage: node scripts/capture_consent_fix_v3.mjs <outDir>
 */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { spawn } from 'child_process';
import { fileURLToPath } from 'url';

const outDir = process.argv[2];
if (!outDir) {
  console.error('Usage: node scripts/capture_consent_fix_v3.mjs <outDir>');
  process.exit(2);
}
fs.mkdirSync(outDir, { recursive: true });

const root = process.env.LIREATE_REPO_ROOT
  ? path.resolve(process.env.LIREATE_REPO_ROOT)
  : path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const port = 9876;
const base = `http://127.0.0.1:${port}`;
const router = path.join(root, 'tests/fixtures/consent-screenshot/router.php');

const php = spawn('php', ['-S', `127.0.0.1:${port}`, '-t', root, router], {
  cwd: root,
  stdio: ['ignore', 'pipe', 'pipe'],
});

function sleep(ms) {
  return new Promise((r) => setTimeout(r, ms));
}

async function waitServer() {
  for (let i = 0; i < 40; i++) {
    try {
      const res = await fetch(`${base}/__consent/registraciya`);
      if (res.ok) {
        const t = await res.text();
        if (t.includes('consent_request') && t.includes('Получить расчёт')) {
          return;
        }
      }
    } catch {
      /* retry */
    }
    await sleep(250);
  }
  throw new Error('php server did not start or registraciya fixture invalid');
}

async function assertFormVisible(page, url, checks) {
  await page.goto(url, { waitUntil: 'networkidle', timeout: 60000 });
  for (const text of checks.texts) {
    const loc = page.getByText(text, { exact: false }).first();
    if ((await loc.count()) === 0) {
      throw new Error(`Missing text "${text}" on ${url}`);
    }
  }
  const cb = page.locator('input[name="consent_request"]').first();
  await cb.waitFor({ state: 'visible', timeout: 15000 });
  if (checks.noMarketing) {
    const mkt = page.locator('.lireate-consent-marketing-combined');
    if ((await mkt.count()) > 0) {
      throw new Error('Marketing checkbox should not be visible');
    }
  }
}

async function shotForm(page, name, selector) {
  const loc = page.locator(selector).first();
  await loc.waitFor({ state: 'visible', timeout: 15000 });
  const box = await loc.boundingBox();
  if (!box || box.width < 80 || box.height < 80) {
    throw new Error(`Target too small for ${name}: ${JSON.stringify(box)}`);
  }
  await loc.screenshot({ path: path.join(outDir, name) });
}

async function pngHasContent(file) {
  const buf = fs.readFileSync(file);
  if (buf.length < 8000) {
    return false;
  }
  return true;
}

try {
  await waitServer();

  const browser = await chromium.launch({ headless: true });
  const widths = [
    { w: 1440, tag: '1440' },
    { w: 390, tag: '390' },
  ];

  for (const { w, tag } of widths) {
    const page = await browser.newPage({ viewport: { width: w, height: 900 } });
    await assertFormVisible(page, `${base}/__consent/registraciya`, {
      texts: ['Получить расчёт', 'персональных данных'],
      noMarketing: true,
    });
    await shotForm(page, `registraciya-${tag}.png`, '.lx-form-panel--primary');
    await page.close();
  }

  for (const { w, tag } of widths) {
    const page = await browser.newPage({ viewport: { width: w, height: 900 } });
    await assertFormVisible(page, `${base}/__consent/patent`, {
      texts: ['Отправить заявку', 'персональных данных'],
      noMarketing: true,
    });
    await shotForm(page, `patent-${tag}.png`, '#lireate-patent-v4 form.ajax_form');
    await page.close();
  }

  await browser.close();

  const expected = [
    'registraciya-1440.png',
    'registraciya-390.png',
    'patent-1440.png',
    'patent-390.png',
  ];
  for (const f of expected) {
    const p = path.join(outDir, f);
    if (!pngHasContent(p)) {
      throw new Error(`PNG too small or missing: ${f}`);
    }
  }

  fs.copyFileSync(
    path.join(root, 'tests/fixtures/consent-screenshot/registraciya.php'),
    path.join(outDir, 'registraciya-fixture-source.php')
  );
  fs.copyFileSync(
    path.join(root, 'tests/fixtures/consent-screenshot/patent.php'),
    path.join(outDir, 'patent-fixture-source.php')
  );

  console.log('capture_consent_fix_v3 OK', outDir);
} finally {
  php.kill('SIGTERM');
}
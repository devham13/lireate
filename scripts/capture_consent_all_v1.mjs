#!/usr/bin/env node
/**
 * Fixture screenshots: single PD consent (1440 + 390). Output: consent-all-v1/
 */
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { spawn } from 'child_process';
import { fileURLToPath } from 'url';

const root = process.env.LIREATE_REPO_ROOT
  ? path.resolve(process.env.LIREATE_REPO_ROOT)
  : path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const outDir = path.join(root, 'consent-all-v1');
fs.mkdirSync(outDir, { recursive: true });

const port = 9879;
const base = `http://127.0.0.1:${port}`;
const router = path.join(root, 'tests/fixtures/consent-screenshot/router.php');
const php = spawn('php', ['-S', `127.0.0.1:${port}`, '-t', root, router], { cwd: root, stdio: 'ignore' });

const pages = [
  { slug: 'registraciya', path: '/__consent/registraciya', selector: '#lireate-lead-form, form.ajax_form' },
  { slug: 'home-lead', path: '/__consent/home-lead', selector: '#lh4-lead-form' },
  { slug: 'patent-modal', path: '/__consent/modal-patent', selector: '.modal-dialog', waitStrip: true },
  { slug: 'patent-v4', path: '/__consent/patent', selector: '#lireate-patent-v4 form.ajax_form, #lireate-patent-v4' },
];

async function waitReady() {
  for (let i = 0; i < 40; i++) {
    try {
      const res = await fetch(`${base}/__consent/registraciya`);
      if (res.ok) return;
    } catch {
      /* retry */
    }
    await new Promise((r) => setTimeout(r, 200));
  }
  throw new Error('fixture server not ready');
}

try {
  await waitReady();
  const browser = await chromium.launch({ headless: true });
  for (const { slug, path: p, selector, waitStrip } of pages) {
    for (const { w, tag } of [
      { w: 1440, tag: '1440' },
      { w: 390, tag: '390' },
    ]) {
      const page = await browser.newPage({ viewport: { width: w, height: 900 } });
      await page.goto(`${base}${p}`, { waitUntil: 'networkidle' });
      if (waitStrip) {
        await page.waitForFunction(
          () => !document.querySelector('.lireate-consent-marketing-combined'),
          undefined,
          { timeout: 5000 }
        );
      }
      const mkt = await page.locator('.lireate-consent-marketing-combined').count();
      if (mkt !== 0) throw new Error(`${slug}: marketing still visible`);
      const box = page.locator(selector).first();
      await box.screenshot({ path: path.join(outDir, `${slug}-${tag}.png`) });
      await page.close();
    }
  }
  await browser.close();
  console.log('capture_consent_all_v1 OK', outDir);
} finally {
  php.kill('SIGTERM');
}
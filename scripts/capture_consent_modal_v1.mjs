#!/usr/bin/env node
import { chromium } from 'playwright';
import fs from 'fs';
import path from 'path';
import { spawn } from 'child_process';
import { fileURLToPath } from 'url';

const outDir = process.argv[2];
if (!outDir) {
  console.error('Usage: node capture_consent_modal_v1.mjs <outDir>');
  process.exit(2);
}
fs.mkdirSync(outDir, { recursive: true });

const root = process.env.LIREATE_REPO_ROOT
  ? path.resolve(process.env.LIREATE_REPO_ROOT)
  : path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const port = 9878;
const base = `http://127.0.0.1:${port}`;
const router = path.join(root, 'tests/fixtures/consent-screenshot/router.php');
const php = spawn('php', ['-S', `127.0.0.1:${port}`, '-t', root, router], { cwd: root, stdio: 'ignore' });

async function waitReady() {
  for (let i = 0; i < 40; i++) {
    try {
      const res = await fetch(`${base}/__consent/modal-patent`);
      const t = await res.text();
      if (t.includes('patent-modal-fixture')) return;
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
  for (const { w, tag } of [
    { w: 1440, tag: '1440' },
    { w: 390, tag: '390' },
  ]) {
    const page = await browser.newPage({ viewport: { width: w, height: 900 } });
    await page.goto(`${base}/__consent/modal-patent`, { waitUntil: 'networkidle' });
    await page.waitForFunction(
      () => !document.querySelector('.lireate-consent-marketing-combined')
    );
    await page.waitForFunction(
      () => document.querySelectorAll('input[name="consent_request"]').length === 1
    );
    const mkt = await page.locator('.lireate-consent-marketing-combined').count();
    if (mkt !== 0) throw new Error('marketing checkbox still visible');
    await page.locator('.modal-dialog').screenshot({ path: path.join(outDir, `patent-modal-${tag}.png`) });
    await page.close();
  }
  const mockPage = await browser.newPage();
  let posted = null;
  await mockPage.route('**/mail.php', (route, request) => {
    posted = request.postData();
    route.fulfill({ status: 422, body: '["error",{"consent_request":"need"}]' });
  });
  await mockPage.goto(`${base}/__consent/modal-patent`, { waitUntil: 'networkidle' });
  await mockPage.waitForFunction(() => !document.querySelector('.lireate-consent-marketing-combined'));
  await mockPage.locator('button[type="submit"]').click();
  await mockPage.waitForTimeout(300);
  if (posted && posted.includes('consent_request=1')) {
    throw new Error('submit without consent should not send consent_request=1');
  }
  posted = null;
  await mockPage.locator('input[name="consent_request"]').check();
  await mockPage.locator('button[type="submit"]').click();
  await mockPage.waitForTimeout(300);
  if (!posted || !posted.includes('consent_request=1')) {
    throw new Error('submit with consent must include consent_request=1');
  }
  await mockPage.close();
  await browser.close();
  console.log('capture_consent_modal_v1 OK', outDir);
} finally {
  php.kill('SIGTERM');
}